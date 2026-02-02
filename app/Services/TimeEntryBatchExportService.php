<?php

namespace App\Services;

use App\Models\TimeEntry;
use App\Models\User;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use ZipArchive;

class TimeEntryBatchExportService
{
    protected $exportService;

    public function __construct(TimeEntryExportService $exportService)
    {
        $this->exportService = $exportService;
    }

    /**
     * Exporter plusieurs utilisateurs
     */
    public function exportMultipleUsers(array $userIds, Carbon $startDate, Carbon $endDate, string $format = 'excel'): \Illuminate\Http\Response
    {
        $users = User::whereIn('id', $userIds)->get();

        if ($users->isEmpty()) {
            abort(400, 'Aucun utilisateur sélectionné.');
        }

        if ($format === 'zip') {
            return $this->exportAsZip($users, $startDate, $endDate);
        } elseif ($format === 'excel_consolidated') {
            return $this->exportConsolidatedExcel($users, $startDate, $endDate);
        } else {
            // Par défaut, exporter en ZIP avec fichiers individuels
            return $this->exportAsZip($users, $startDate, $endDate);
        }
    }

    /**
     * Exporter en ZIP avec fichiers individuels
     */
    protected function exportAsZip($users, Carbon $startDate, Carbon $endDate): \Illuminate\Http\Response
    {
        $zip = new ZipArchive();
        $zipFilename = 'feuilles_temps_' . date('Y-m-d_H-i-s') . '.zip';
        $zipPath = storage_path('app/exports/' . $zipFilename);

        if (!file_exists(dirname($zipPath))) {
            mkdir(dirname($zipPath), 0755, true);
        }

        if ($zip->open($zipPath, ZipArchive::CREATE) !== TRUE) {
            abort(500, 'Impossible de créer le fichier ZIP.');
        }

        foreach ($users as $user) {
            // Générer PDF pour chaque utilisateur
            $pdf = $this->generatePdfForUser($user, $startDate, $endDate);
            $pdfFilename = 'feuille_temps_' . Str::slug($user->name, '_') . '.pdf';
            $pdfPath = storage_path('app/temp/' . $pdfFilename);
            
            if (!file_exists(dirname($pdfPath))) {
                mkdir(dirname($pdfPath), 0755, true);
            }
            
            file_put_contents($pdfPath, $pdf->output());
            $zip->addFile($pdfPath, $pdfFilename);
        }

        $zip->close();

        // Nettoyer les fichiers temporaires
        foreach ($users as $user) {
            $pdfFilename = 'feuille_temps_' . Str::slug($user->name, '_') . '.pdf';
            $pdfPath = storage_path('app/temp/' . $pdfFilename);
            if (file_exists($pdfPath)) {
                unlink($pdfPath);
            }
        }

        return response()->download($zipPath)->deleteFileAfterSend(true);
    }

    /**
     * Exporter en Excel consolidé (tous les utilisateurs dans un seul fichier)
     */
    protected function exportConsolidatedExcel($users, Carbon $startDate, Carbon $endDate): \Illuminate\Http\Response
    {
        $spreadsheet = new Spreadsheet();
        $spreadsheet->removeSheetByIndex(0); // Supprimer la feuille par défaut

        foreach ($users as $user) {
            $sheet = new \PhpOffice\PhpSpreadsheet\Worksheet\Worksheet($spreadsheet, Str::limit($user->name, 31));
            $spreadsheet->addSheet($sheet);
            $spreadsheet->setActiveSheetIndex($spreadsheet->getSheetCount() - 1);

            $query = TimeEntry::where('user_id', $user->id)
                ->where('is_recurring', false)
                ->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
                ->orderBy('date', 'asc')
                ->orderBy('heure_debut', 'asc');

            $entries = $query->get();

            // En-têtes
            $headers = ['Date', 'Heure début', 'Heure fin', 'Durée (h)', 'Description', 'Élément'];
            $col = 'A';
            foreach ($headers as $header) {
                $sheet->setCellValue($col . '1', $header);
                $sheet->getStyle($col . '1')->getFont()->setBold(true);
                $sheet->getStyle($col . '1')->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('00AE9E');
                $sheet->getStyle($col . '1')->getFont()->getColor()->setRGB('FFFFFF');
                $sheet->getStyle($col . '1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $col++;
            }

            // Données
            $row = 2;
            $totalHours = 0;
            foreach ($entries as $entry) {
                $sheet->setCellValue('A' . $row, $entry->date->format('d/m/Y'));
                $sheet->setCellValue('B' . $row, $entry->heure_debut_formatted);
                $sheet->setCellValue('C' . $row, $entry->heure_fin_formatted);
                $sheet->setCellValue('D' . $row, $entry->getDurationInHours());
                $sheet->setCellValue('E' . $row, $entry->description);
                
                $elementName = 'N/A';
                if ($entry->element_type && $entry->element_id) {
                    $element = $entry->element;
                    if ($element) {
                        $elementName = ($element->code ?? '') . ' - ' . ($element->libelle ?? '');
                    }
                }
                $sheet->setCellValue('F' . $row, $elementName);
                
                $totalHours += $entry->getDurationInHours();
                $row++;
            }

            // Ligne de totaux
            $row++;
            $sheet->setCellValue('A' . $row, 'TOTAL');
            $sheet->setCellValue('D' . $row, round($totalHours, 2));
            $sheet->getStyle('A' . $row . ':F' . $row)->getFont()->setBold(true);
            $sheet->getStyle('A' . $row . ':F' . $row)->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setRGB('E8F5E9');

            // Ajuster la largeur des colonnes
            $sheet->getColumnDimension('A')->setWidth(12);
            $sheet->getColumnDimension('B')->setWidth(12);
            $sheet->getColumnDimension('C')->setWidth(12);
            $sheet->getColumnDimension('D')->setWidth(12);
            $sheet->getColumnDimension('E')->setWidth(50);
            $sheet->getColumnDimension('F')->setWidth(30);
        }

        // Activer la première feuille
        $spreadsheet->setActiveSheetIndex(0);

        // Générer le fichier
        $filename = 'feuilles_temps_consolide_' . date('Y-m-d_H-i-s') . '.xlsx';
        $filepath = storage_path('app/exports/' . $filename);

        if (!file_exists(dirname($filepath))) {
            mkdir(dirname($filepath), 0755, true);
        }

        $writer = new Xlsx($spreadsheet);
        $writer->save($filepath);

        return response()->download($filepath)->deleteFileAfterSend(true);
    }

    /**
     * Générer un PDF pour un utilisateur
     */
    protected function generatePdfForUser(User $user, Carbon $startDate, Carbon $endDate)
    {
        $query = TimeEntry::where('user_id', $user->id)
            ->where('is_recurring', false)
            ->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->orderBy('date', 'asc')
            ->orderBy('heure_debut', 'asc');

        $entries = $query->get();

        $timeEntryService = app(TimeEntryService::class);
        $totals = $timeEntryService->calculateTotals($user, $startDate, $endDate);

        $entriesByDate = $entries->groupBy(function ($entry) {
            return $entry->date->format('Y-m-d');
        });

        $data = [
            'user' => $user,
            'entries' => $entries,
            'entriesByDate' => $entriesByDate,
            'totals' => $totals,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'dateExport' => Carbon::now()->format('d/m/Y à H:i'),
        ];

        return Pdf::loadView('exports.timesheet-pdf', $data)->setPaper('A4', 'portrait');
    }
}
