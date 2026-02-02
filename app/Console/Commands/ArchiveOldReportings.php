<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Reporting;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class ArchiveOldReportings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reporting:archive-old';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Archiver automatiquement les reportings de plus de 1 an';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('📦 Archivage des anciens reportings...');
        
        try {
            // Reportings de plus de 1 an (basé sur created_at)
            $oneYearAgo = Carbon::now()->subYear();
            
            $oldReportings = Reporting::where('created_at', '<', $oneYearAgo)->get();
            
            $this->info("📋 {$oldReportings->count()} reporting(s) à archiver");
            
            $archived = 0;
            
            foreach ($oldReportings as $reporting) {
                // Soft delete pour archivage
                $reporting->delete();
                $archived++;
            }
            
            $this->info("✅ {$archived} reporting(s) archivé(s) avec succès");
            
            Log::info('Archivage automatique des reportings terminé', [
                'date' => Carbon::now()->format('Y-m-d'),
                'archived_count' => $archived,
                'threshold_date' => $oneYearAgo->format('Y-m-d')
            ]);
            
            return 0;
            
        } catch (\Exception $e) {
            $this->error("❌ Erreur lors de l'archivage: " . $e->getMessage());
            Log::error('Erreur archivage reportings', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return 1;
        }
    }
}
