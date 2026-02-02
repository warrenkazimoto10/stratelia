<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CheckFailedJobs extends Command
{
    protected $signature = 'queue:check-failed';
    protected $description = 'Afficher les jobs échoués dans la queue';

    public function handle()
    {
        $this->info('🔍 Vérification des jobs échoués...');
        $this->newLine();

        $failedJobs = DB::table('failed_jobs')
            ->orderBy('failed_at', 'desc')
            ->limit(10)
            ->get();

        if ($failedJobs->isEmpty()) {
            $this->info('✅ Aucun job échoué trouvé.');
            return 0;
        }

        $this->warn("⚠️  {$failedJobs->count()} job(s) échoué(s) trouvé(s) :");
        $this->newLine();

        foreach ($failedJobs as $index => $job) {
            $this->line("━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━");
            $this->line("Job #{$job->id}");
            $this->line("Date d'échec : {$job->failed_at}");
            $this->newLine();

            try {
                $payload = json_decode($job->payload, true);
                $className = $payload['displayName'] ?? 'Classe inconnue';
                $this->line("Classe : {$className}");
            } catch (\Exception $e) {
                $this->line("Classe : Impossible de déterminer");
            }

            $this->newLine();
            $this->line("Erreur :");
            $this->error($job->exception);
            $this->newLine();
        }

        $this->line("━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━");
        $this->newLine();
        $this->info("💡 Pour retenter un job échoué : php artisan queue:retry {id}");
        $this->info("💡 Pour retenter tous les jobs : php artisan queue:retry all");
        $this->info("💡 Pour supprimer un job : php artisan queue:forget {id}");

        return 0;
    }
}
