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

class TimeEntryExportService
{
    /**
     * Exporter en PDF
     */
    public function exportToPdf(User $user, ?Carbon $startDate = null, ?Carbon $endDate = null): \Illuminate\Http\Response
    {
        $query = TimeEntry::where('user_id', $user->id)
            ->where('is_recurring', false)
            ->orderBy('date', 'asc')
            ->orderBy('heure_debut', 'asc');

        if ($startDate && $endDate) {
            $query->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')]);
        }

        $entries = $query->get();

        // Calculer les totaux
        $timeEntryService = app(TimeEntryService::class);
        $totals = $timeEntryService->calculateTotals($user, $startDate, $endDate);

        // Grouper par date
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

        $pdf = Pdf::loadView('exports.timesheet-pdf', $data);
        $pdf->setPaper('A4', 'portrait');

        $filename = 'feuille_temps_' . Str::slug($user->name, '_') . '_' . date('Y-m-d_H-i-s') . '.pdf';
        
        return $pdf->download($filename);
    }

    /**
     * Exporter en Excel
     */
    public function exportToExcel(User $user, ?Carbon $startDate = null, ?Carbon $endDate = null): \Illuminate\Http\Response
    {
        $query = TimeEntry::where('user_id', $user->id)
            ->where('is_recurring', false)
            ->orderBy('date', 'asc')
            ->orderBy('heure_debut', 'asc');

        if ($startDate && $endDate) {
            $query->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')]);
        }

        $entries = $query->get();

        // Calculer les totaux
        $timeEntryService = app(TimeEntryService::class);
        $totals = $timeEntryService->calculateTotals($user, $startDate, $endDate);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Feuille de temps');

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
            
            $row++;
        }

        // Ligne de totaux
        $row++;
        $sheet->setCellValue('A' . $row, 'TOTAL');
        $sheet->setCellValue('D' . $row, $totals['total_hours']);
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

        // Bordures
        $lastRow = $row;
        $sheet->getStyle('A1:F' . $lastRow)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ]);

        // Générer le fichier
        $filename = 'feuille_temps_' . Str::slug($user->name, '_') . '_' . date('Y-m-d_H-i-s') . '.xlsx';
        $filepath = storage_path('app/exports/' . $filename);

        if (!file_exists(dirname($filepath))) {
            mkdir(dirname($filepath), 0755, true);
        }

        $writer = new Xlsx($spreadsheet);
        $writer->save($filepath);

        return response()->download($filepath)->deleteFileAfterSend(true);
    }
}
