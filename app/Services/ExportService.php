<?php

namespace App\Services;

use App\Models\Reporting;
use App\Models\TimeEntry;
use App\Models\User;
use App\Services\ReportingService;
use App\Services\TimeEntryService;
use App\Services\ActivityLogFormatterService;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Carbon\Carbon;
use ZipArchive;

class ExportService
{
    private ReportingService $reportingService;
    private TimeEntryService $timeEntryService;

    public function __construct(ReportingService $reportingService, TimeEntryService $timeEntryService)
    {
        $this->reportingService = $reportingService;
        $this->timeEntryService = $timeEntryService;
    }

    /**
     * Générer le PDF d'un reporting
     */
    public function generateReportingPdf(int $reportingId): \Illuminate\Http\Response
    {
        $reporting = Reporting::with(['user', 'attachments', 'element'])->findOrFail($reportingId);
        
        // Récupérer les logs sélectionnés
        $selectedLogs = $this->getSelectedLogsForReporting($reporting);
        
        // Générer le nom du fichier
        $nomProprietaire = Str::slug($reporting->user->name, '_');
        $semaineLabel = "Semaine_{$reporting->numero_semaine}_{$reporting->annee}";
        $filename = "Rapport_{$nomProprietaire}_{$semaineLabel}.pdf";
        
        // Générer le PDF
        $pdf = Pdf::loadView('reportings.pdf', compact('reporting', 'selectedLogs'));
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->download($filename);
    }

    /**
     * Générer plusieurs PDFs de reportings en batch
     * Retourne un ZIP avec tous les PDFs
     */
    public function generateBatchReportingPdfs(array $userIds, string $semaineStart): \Illuminate\Http\Response
    {
        // Limiter à 50 utilisateurs max
        $userIds = array_slice($userIds, 0, 50);
        
        // Récupérer les reportings soumis pour ces utilisateurs et cette semaine
        $reportings = Reporting::whereIn('user_id', $userIds)
            ->where('semaine_start', $semaineStart)
            ->where('statut', 'soumis')
            ->with(['user', 'attachments', 'element'])
            ->get();
        
        if ($reportings->isEmpty()) {
            abort(404, 'Aucun reporting trouvé pour les critères spécifiés');
        }
        
        // Créer un ZIP temporaire
        $zipFilename = 'rapports_' . $semaineStart . '_' . time() . '.zip';
        $zipPath = storage_path('app/temp/exports/' . $zipFilename);
        
        // Créer le répertoire s'il n'existe pas
        $zipDir = dirname($zipPath);
        if (!file_exists($zipDir)) {
            mkdir($zipDir, 0755, true);
        }
        
        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            abort(500, 'Impossible de créer le fichier ZIP');
        }
        
        // Générer chaque PDF et l'ajouter au ZIP
        foreach ($reportings as $reporting) {
            try {
                $selectedLogs = $this->getSelectedLogsForReporting($reporting);
                
                $nomProprietaire = Str::slug($reporting->user->name, '_');
                $semaineLabel = "Semaine_{$reporting->numero_semaine}_{$reporting->annee}";
                $pdfFilename = "Rapport_{$nomProprietaire}_{$semaineLabel}.pdf";
                
                // Générer le PDF en mémoire
                $pdf = Pdf::loadView('reportings.pdf', compact('reporting', 'selectedLogs'));
                $pdf->setPaper('A4', 'portrait');
                
                // Sauvegarder temporairement
                $tempPdfPath = storage_path('app/temp/exports/' . uniqid('pdf_') . '.pdf');
                file_put_contents($tempPdfPath, $pdf->output());
                
                // Ajouter au ZIP
                $zip->addFile($tempPdfPath, $pdfFilename);
                
            } catch (\Exception $e) {
                Log::error('Erreur génération PDF batch', [
                    'reporting_id' => $reporting->id,
                    'error' => $e->getMessage()
                ]);
                // Continuer avec les autres reportings
            }
        }
        
        $zip->close();
        
        // Nettoyer les PDFs temporaires
        foreach (glob(storage_path('app/temp/exports/pdf_*.pdf')) as $tempFile) {
            @unlink($tempFile);
        }
        
        return response()->download($zipPath, $zipFilename)->deleteFileAfterSend(true);
    }

    /**
     * Générer le PDF d'une feuille de temps
     */
    public function generateTimeEntryPdf(int $userId, ?Carbon $startDate = null, ?Carbon $endDate = null): \Illuminate\Http\Response
    {
        $user = User::findOrFail($userId);
        
        $query = TimeEntry::where('user_id', $user->id)
            ->where('is_recurring', false)
            ->orderBy('date', 'asc')
            ->orderBy('heure_debut', 'asc');

        if ($startDate && $endDate) {
            $query->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')]);
        }

        $entries = $query->get();
        $totals = $this->timeEntryService->calculateTotals($user, $startDate, $endDate);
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
     * Générer l'Excel d'une feuille de temps
     */
    public function generateTimeEntryExcel(int $userId, ?Carbon $startDate = null, ?Carbon $endDate = null): \Illuminate\Http\Response
    {
        $user = User::findOrFail($userId);
        
        $query = TimeEntry::where('user_id', $user->id)
            ->where('is_recurring', false)
            ->orderBy('date', 'asc')
            ->orderBy('heure_debut', 'asc');

        if ($startDate && $endDate) {
            $query->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')]);
        }

        $entries = $query->get();
        $totals = $this->timeEntryService->calculateTotals($user, $startDate, $endDate);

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

    /**
     * Récupérer les logs sélectionnés pour un reporting
     */
    private function getSelectedLogsForReporting(Reporting $reporting): array
    {
        $selectedLogs = [];
        
        if ($reporting->selected_log_ids && is_array($reporting->selected_log_ids) && count($reporting->selected_log_ids) > 0) {
            // Récupérer les logs sélectionnés spécifiquement
            $logs = \App\Models\AuditLog::whereIn('id', $reporting->selected_log_ids)
                ->with('user')
                ->orderBy('created_at', 'asc')
                ->get();
            
            foreach ($logs as $log) {
                $selectedLogs[] = [
                    'description' => ActivityLogFormatterService::formatLogDescription($log),
                ];
            }
        } else {
            // Si aucun log sélectionné, récupérer tous les logs de la semaine
            $semaineStart = Carbon::parse($reporting->semaine_start);
            $semaineEnd = Carbon::parse($reporting->semaine_end);
            $weeklyLogs = $this->reportingService->getWeeklyActivityLogs($reporting->user, $semaineStart, $semaineEnd);
            
            foreach ($weeklyLogs as $log) {
                $selectedLogs[] = [
                    'description' => $log['description'] ?? '',
                ];
            }
        }
        
        return $selectedLogs;
    }
}
