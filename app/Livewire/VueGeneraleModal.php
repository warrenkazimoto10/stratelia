<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Pilier;
use App\Models\ObjectifStrategique;
use App\Models\ObjectifSpecifique;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use Barryvdh\DomPDF\Facade\Pdf;

class VueGeneraleModal extends Component
{
    public $showModal = false;
    public $piliers;
    public $isLoading = true;
    public $searchTerm = '';
    public $selectedPilier = null;
    public $selectedObjectifStrategique = null;
    public $selectedObjectifSpecifique = null;
    public $isExporting = false;
    public $exportProgress = 0;
    public $isExportingPdf = false;
    public $exportPdfProgress = 0;

    protected $listeners = [
        'openVueGeneraleModal' => 'openModal',
        'refreshVueGenerale' => 'loadData'
    ];

    public function mount()
    {
        $this->loadData();
    }

    public function openModal()
    {
        $this->showModal = true;
        $this->loadData();
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetFilters();
    }

    public function loadData()
    {
        try {
            $this->isLoading = true;
            
            $query = Pilier::with([
                'objectifsStrategiques.objectifsSpecifiques.owner',
                'objectifsStrategiques.owner',
                'owner'
            ]);

            if ($this->searchTerm) {
                $query->where(function($q) {
                    $q->where('libelle', 'like', '%' . $this->searchTerm . '%')
                      ->orWhere('code', 'like', '%' . $this->searchTerm . '%')
                      ->orWhereHas('objectifsStrategiques', function($os) {
                          $os->where('libelle', 'like', '%' . $this->searchTerm . '%')
                             ->orWhere('code', 'like', '%' . $this->searchTerm . '%');
                      });
                });
            }

            $this->piliers = $query->get();
            
        } catch (\Exception $e) {
            Log::error('Erreur lors du chargement de la Vue Générale', ['error' => $e->getMessage()]);
            $this->dispatch('showToast', (object)['type' => 'error', 'message' => 'Erreur lors du chargement des données']);
        } finally {
            $this->isLoading = false;
        }
    }

    public function resetFilters()
    {
        $this->searchTerm = '';
        $this->selectedPilier = null;
        $this->selectedObjectifStrategique = null;
        $this->selectedObjectifSpecifique = null;
    }

    public function filterByPilier($pilierId)
    {
        $this->selectedPilier = $pilierId;
        $this->selectedObjectifStrategique = null;
        $this->selectedObjectifSpecifique = null;
    }

    public function filterByObjectifStrategique($objectifStrategiqueId)
    {
        $this->selectedObjectifStrategique = $objectifStrategiqueId;
        $this->selectedObjectifSpecifique = null;
    }

    public function filterByObjectifSpecifique($objectifSpecifiqueId)
    {
        $this->selectedObjectifSpecifique = $objectifSpecifiqueId;
    }

    public function getFilteredPiliers()
    {
        if (!$this->piliers) {
            return collect();
        }

        $filtered = $this->piliers;

        if ($this->selectedPilier) {
            $filtered = $filtered->where('id', $this->selectedPilier);
        }

        if ($this->selectedObjectifStrategique) {
            $filtered = $filtered->filter(function($pilier) {
                return $pilier->objectifsStrategiques->contains('id', $this->selectedObjectifStrategique);
            });
        }

        if ($this->selectedObjectifSpecifique) {
            $filtered = $filtered->filter(function($pilier) {
                return $pilier->objectifsStrategiques->flatMap(function($os) {
                    return $os->objectifsSpecifiques;
                })->contains('id', $this->selectedObjectifSpecifique);
            });
        }

        return $filtered;
    }

    public function calculateEcart($dateEcheance, $dateRealisation)
    {
        if (!$dateEcheance) {
            return null;
        }
        
        $echeance = Carbon::parse($dateEcheance);
        $realisation = $dateRealisation ? Carbon::parse($dateRealisation) : Carbon::now();

        $diffInDays = $echeance->diffInDays($realisation, false);
        $diffRounded = abs(round($diffInDays));
        
        if ($realisation->gt($echeance)) {
            if ($diffRounded == 0) return 'À jour';
            return $diffRounded . ($diffRounded == 1 ? ' jour de retard' : ' jours de retard');
        } else {
            if ($diffRounded == 0) return 'À jour';
            return $diffRounded . ($diffRounded == 1 ? ' jour d\'avance' : ' jours d\'avance');
        }
    }

    public function exportToExcel()
    {
        try {
            $this->isExporting = true;
            $this->exportProgress = 0;
            
            $spreadsheet = new Spreadsheet();
            
            // Feuille 1: Vue Générale
            $this->exportProgress = 10;
            $generalSheet = $spreadsheet->getActiveSheet();
            $generalSheet->setTitle('Vue Générale');
            $this->createGeneralSheet($generalSheet);
            
            // Feuilles par pilier
            $pilierIndex = 1;
            $totalPiliers = $this->piliers->count();
            foreach ($this->piliers as $pilier) {
                $this->exportProgress = 10 + (int)(($pilierIndex / ($totalPiliers + 1)) * 80);
                
                $pilierSheet = $spreadsheet->createSheet();
                $pilierSheet->setTitle($pilier->code);
                $this->createPilierSheet($pilierSheet, $pilier);
                
                $pilierIndex++;
            }
            
            // Retourner à la première feuille
            $spreadsheet->setActiveSheetIndex(0);
            
            $this->exportProgress = 90;
            
            $filename = 'vue_generale_' . date('Y-m-d_H-i-s') . '.xlsx';
            $filepath = storage_path('app/exports/' . $filename);
            
            if (!file_exists(dirname($filepath))) mkdir(dirname($filepath), 0755, true);
            
            $writer = new Xlsx($spreadsheet);
            $writer->save($filepath);
            
            $this->exportProgress = 100;
            
            return response()->download($filepath)->deleteFileAfterSend(true);
            
        } catch (\Exception $e) {
            Log::error('Erreur export Excel: ' . $e->getMessage());
            Log::error($e->getTraceAsString());
            $this->dispatch('showToast', (object)['type' => 'error', 'message' => 'Erreur export Excel: ' . $e->getMessage()]);
        } finally {
            $this->isExporting = false;
            $this->exportProgress = 0;
        }
    }
    
    private function createGeneralSheet($sheet)
    {
        // Logo
        $logoPath = public_path('images/logo-mayelia.png');
        if (file_exists($logoPath)) {
            $drawing = new Drawing();
            $drawing->setName('Logo Mayelia');
            $drawing->setDescription('Logo Mayelia Participations');
            $drawing->setPath($logoPath);
            $drawing->setHeight(50);
            $drawing->setCoordinates('A1');
            $drawing->setWorksheet($sheet);
        }
        
        // Titre
        $sheet->setCellValue('A3', 'VUE GÉNÉRALE HIÉRARCHIQUE - PILOTAGE STRATÉGIQUE');
        $sheet->mergeCells('A3:F3');
        $sheet->getStyle('A3')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getRowDimension('3')->setRowHeight(25);
        
        // Date d'export
        $sheet->setCellValue('A4', 'Export généré le ' . Carbon::now()->format('d/m/Y à H:i'));
        $sheet->mergeCells('A4:F4');
        $sheet->getStyle('A4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A4')->getFont()->setItalic(true);
        
        // En-têtes
        $row = 6;
        $headers = [
            'A' => 'PILIER',
            'B' => 'OBJECTIF STRATÉGIQUE (OS)',
            'C' => 'OBJECTIF SPÉCIFIQUE (OSP)',
            'D' => 'ÉCHÉANCE',
            'E' => 'RÉALISATION',
            'F' => 'PROGRESSION'
        ];
        
        foreach ($headers as $col => $header) {
            $sheet->setCellValue($col . $row, $header);
            $sheet->getStyle($col . $row)->getFont()->setBold(true)->setSize(11);
            $sheet->getStyle($col . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
            $sheet->getStyle($col . $row)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('1e293b');
            $sheet->getStyle($col . $row)->getFont()->getColor()->setRGB('FFFFFF');
            $sheet->getStyle($col . $row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        }
        $sheet->getRowDimension($row)->setRowHeight(25);
        
        // Données
        $dataRow = $row + 1;
        foreach ($this->piliers as $pilier) {
            $baseColor = $pilier->color ?? '#007bff';
            $hex = ltrim($baseColor, '#');
            $r = hexdec(substr($hex, 0, 2));
            $g = hexdec(substr($hex, 2, 2));
            $b = hexdec(substr($hex, 4, 2));
            $pilierBg = sprintf('%02X%02X%02X', $r, $g, $b);
            $pilierBgLight = sprintf('%02X%02X%02X', min(255, $r + 40), min(255, $g + 40), min(255, $b + 40));
            
            if ($pilier->objectifsStrategiques->count() > 0) {
                foreach ($pilier->objectifsStrategiques as $os) {
                    if ($os->objectifsSpecifiques->count() > 0) {
                        foreach ($os->objectifsSpecifiques as $osp) {
                            $sheet->setCellValue('A' . $dataRow, $pilier->code . ' - ' . $pilier->libelle);
                            $sheet->setCellValue('B' . $dataRow, $pilier->code . '.' . $os->code . ' - ' . $os->libelle);
                            $sheet->setCellValue('C' . $dataRow, $pilier->code . '.' . $os->code . '.' . $osp->code . ' - ' . $osp->libelle);
                            $sheet->setCellValue('D' . $dataRow, $osp->date_echeance ? Carbon::parse($osp->date_echeance)->format('d/m/Y') : 'N/A');
                            $sheet->setCellValue('E' . $dataRow, $osp->date_realisation ? Carbon::parse($osp->date_realisation)->format('d/m/Y') : '-');
                            $sheet->setCellValue('F' . $dataRow, number_format($osp->taux_avancement ?? 0, 1) . '%');
                            
                            // Styles avec couleurs hiérarchiques
                            $sheet->getStyle('A' . $dataRow)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB($pilierBgLight);
                            $sheet->getStyle('B' . $dataRow)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB($pilierBgLight);
                            $sheet->getStyle('C' . $dataRow)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB($pilierBgLight);
                            $sheet->getStyle('A' . $dataRow . ':F' . $dataRow)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
                            $sheet->getStyle('A' . $dataRow . ':F' . $dataRow)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
                            
                            $dataRow++;
                        }
                    }
                }
            }
        }
        
        // Formatage des colonnes
        $sheet->getColumnDimension('A')->setWidth(25);
        $sheet->getColumnDimension('B')->setWidth(30);
        $sheet->getColumnDimension('C')->setWidth(35);
        $sheet->getColumnDimension('D')->setWidth(15);
        $sheet->getColumnDimension('E')->setWidth(15);
        $sheet->getColumnDimension('F')->setWidth(15);
    }
    
    private function createPilierSheet($sheet, $pilier)
    {
        $baseColor = $pilier->color ?? '#007bff';
        $hex = ltrim($baseColor, '#');
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));
        $pilierBg = sprintf('%02X%02X%02X', $r, $g, $b);
        $pilierBgLight = sprintf('%02X%02X%02X', min(255, $r + 60), min(255, $g + 60), min(255, $b + 60));
        $osBg = sprintf('%02X%02X%02X', min(255, $r + 80), min(255, $g + 80), min(255, $b + 80));
        
        // Logo
        $logoPath = public_path('images/logo-mayelia.png');
        if (file_exists($logoPath)) {
            $drawing = new Drawing();
            $drawing->setName('Logo Mayelia');
            $drawing->setDescription('Logo Mayelia Participations');
            $drawing->setPath($logoPath);
            $drawing->setHeight(50);
            $drawing->setCoordinates('A1');
            $drawing->setWorksheet($sheet);
        }
        
        // Titre du pilier
        $sheet->setCellValue('A3', 'PILIER: ' . $pilier->code . ' - ' . $pilier->libelle);
        $sheet->mergeCells('A3:H3');
        $sheet->getStyle('A3')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A3')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB($pilierBg);
        $sheet->getStyle('A3')->getFont()->getColor()->setRGB('FFFFFF');
        $sheet->getRowDimension('3')->setRowHeight(30);
        
        // Progression du pilier
        $sheet->setCellValue('A4', 'Progression globale: ' . number_format($pilier->taux_avancement ?? 0, 1) . '%');
        $sheet->mergeCells('A4:H4');
        $sheet->getStyle('A4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A4')->getFont()->setBold(true);
        
        // En-têtes
        $row = 6;
        $headers = [
            'A' => 'OBJECTIF STRATÉGIQUE',
            'B' => 'OBJECTIF SPÉCIFIQUE',
            'C' => 'OWNER OSP',
            'D' => 'ÉCHÉANCE',
            'E' => 'RÉALISATION',
            'F' => 'ÉCART',
            'G' => 'PROGRESSION',
            'H' => 'STATUT'
        ];
        
        foreach ($headers as $col => $header) {
            $sheet->setCellValue($col . $row, $header);
            $sheet->getStyle($col . $row)->getFont()->setBold(true)->setSize(10);
            $sheet->getStyle($col . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
            $sheet->getStyle($col . $row)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('4472C4');
            $sheet->getStyle($col . $row)->getFont()->getColor()->setRGB('FFFFFF');
            $sheet->getStyle($col . $row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        }
        $sheet->getRowDimension($row)->setRowHeight(25);
        
        // Données
        $dataRow = $row + 1;
        foreach ($pilier->objectifsStrategiques as $os) {
            $osRowspan = $os->objectifsSpecifiques->count();
            $firstOspRow = $dataRow;
            
            if ($os->objectifsSpecifiques->count() > 0) {
                foreach ($os->objectifsSpecifiques as $osp) {
                    $sheet->setCellValue('A' . $dataRow, $pilier->code . '.' . $os->code . ' - ' . $os->libelle . ' (' . number_format($os->taux_avancement ?? 0, 1) . '%)');
                    $sheet->setCellValue('B' . $dataRow, $pilier->code . '.' . $os->code . '.' . $osp->code . ' - ' . $osp->libelle);
                    $sheet->setCellValue('C' . $dataRow, $osp->owner->display_name ?? 'Non assigné');
                    $sheet->setCellValue('D' . $dataRow, $osp->date_echeance ? Carbon::parse($osp->date_echeance)->format('d/m/Y') : 'N/A');
                    $sheet->setCellValue('E' . $dataRow, $osp->date_realisation ? Carbon::parse($osp->date_realisation)->format('d/m/Y') : '-');
                    $sheet->setCellValue('F' . $dataRow, $this->calculateEcart($osp->date_echeance, $osp->date_realisation) ?? '-');
                    $sheet->setCellValue('G' . $dataRow, number_format($osp->taux_avancement ?? 0, 1) . '%');
                    $sheet->setCellValue('H' . $dataRow, $osp->taux_avancement >= 100 ? 'Terminé' : ($osp->taux_avancement >= 99 ? 'En attente' : 'En cours'));
                    
                    // Fusionner la cellule OS pour toutes les OSP de cet OS
                    if ($osp === $os->objectifsSpecifiques->first()) {
                        $sheet->mergeCells('A' . $firstOspRow . ':A' . ($firstOspRow + $osRowspan - 1));
                        $sheet->getStyle('A' . $firstOspRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
                    }
                    
                    // Styles
                    $sheet->getStyle('A' . $dataRow)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB($osBg);
                    $sheet->getStyle('B' . $dataRow . ':H' . $dataRow)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB($pilierBgLight);
                    $sheet->getStyle('A' . $dataRow . ':H' . $dataRow)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
                    $sheet->getStyle('A' . $dataRow . ':H' . $dataRow)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
                    
                    $dataRow++;
                }
            } else {
                $sheet->setCellValue('A' . $dataRow, $pilier->code . '.' . $os->code . ' - ' . $os->libelle);
                $sheet->mergeCells('A' . $dataRow . ':H' . $dataRow);
                $sheet->setCellValue('A' . $dataRow, $pilier->code . '.' . $os->code . ' - ' . $os->libelle . ' (Aucun objectif spécifique)');
                $sheet->getStyle('A' . $dataRow)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB($osBg);
                $sheet->getStyle('A' . $dataRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('A' . $dataRow)->getFont()->setItalic(true);
                $dataRow++;
            }
        }
        
        // Formatage des colonnes
        $sheet->getColumnDimension('A')->setWidth(30);
        $sheet->getColumnDimension('B')->setWidth(35);
        $sheet->getColumnDimension('C')->setWidth(20);
        $sheet->getColumnDimension('D')->setWidth(15);
        $sheet->getColumnDimension('E')->setWidth(15);
        $sheet->getColumnDimension('F')->setWidth(18);
        $sheet->getColumnDimension('G')->setWidth(15);
        $sheet->getColumnDimension('H')->setWidth(15);
    }

    public function exportToPdf()
    {
        try {
            $this->isExportingPdf = true;
            $this->exportPdfProgress = 0;
            
            $data = [
                'piliers' => $this->piliers,
                'dateExport' => Carbon::now()->format('d/m/Y à H:i'),
                'calculateEcart' => function($dateEcheance, $dateRealisation) {
                    return $this->calculateEcart($dateEcheance, $dateRealisation);
                }
            ];
            
            $pdf = Pdf::loadView('exports.vue-generale-pdf', $data);
            $pdf->setPaper('A4', 'landscape');
            
            $filename = 'vue_generale_' . date('Y-m-d_H-i-s') . '.pdf';
            $filepath = storage_path('app/exports/' . $filename);
            
            if (!file_exists(dirname($filepath))) mkdir(dirname($filepath), 0755, true);
            
            $pdf->save($filepath);
            
            return response()->download($filepath)->deleteFileAfterSend(true);
            
        } catch (\Exception $e) {
            Log::error('Erreur export PDF: ' . $e->getMessage());
            $this->dispatch('showToast', (object)['type' => 'error', 'message' => 'Erreur export PDF']);
        } finally {
            $this->isExportingPdf = false;
            $this->exportPdfProgress = 0;
        }
    }


    public function render()
    {
        return view('livewire.vue-generale-modal', [
            'filteredPiliers' => $this->getFilteredPiliers()
        ]);
    }
} 