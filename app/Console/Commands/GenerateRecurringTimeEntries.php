<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\TimeEntryService;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class GenerateRecurringTimeEntries extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'time-entries:generate-recurring';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Générer les entrées de temps récurrentes pour aujourd\'hui';

    protected $timeEntryService;

    public function __construct(TimeEntryService $timeEntryService)
    {
        parent::__construct();
        $this->timeEntryService = $timeEntryService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔄 Génération des entrées de temps récurrentes...');
        
        try {
            $count = $this->timeEntryService->generateRecurringEntries();
            
            $this->info("✅ {$count} entrée(s) récurrente(s) générée(s)");
            
            Log::info('Entrées récurrentes générées', [
                'date' => Carbon::today()->format('Y-m-d'),
                'count' => $count,
            ]);
            
            return 0;
            
        } catch (\Exception $e) {
            $this->error("❌ Erreur lors de la génération: " . $e->getMessage());
            Log::error('Erreur génération entrées récurrentes', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return 1;
        }
    }
}
