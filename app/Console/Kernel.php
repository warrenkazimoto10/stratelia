<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Vérification quotidienne des échéances des sous-actions
        $schedule->command('sous-actions:check-deadlines')
                ->everyMinute() // Test temporaire - toutes les minutes
                ->withoutOverlapping() // Éviter les exécutions simultanées
                ->runInBackground() // Exécution en arrière-plan
                ->appendOutputTo(storage_path('logs/sous-actions-deadlines.log')); // Log des exécutions
        
        // Envoyer rappels reporting tous les vendredis à 9h00
        $schedule->command('reporting:send-reminders')
                ->weeklyOn(5, '9:00') // Vendredi = 5
                ->withoutOverlapping()
                ->appendOutputTo(storage_path('logs/reporting-reminders.log'));
        
        // Archiver les anciens reportings (mensuel, 1er du mois à 2h00)
        $schedule->command('reporting:archive-old')
                ->monthlyOn(1, '2:00')
                ->withoutOverlapping()
                ->appendOutputTo(storage_path('logs/reporting-archive.log'));
        
        // Générer les entrées récurrentes quotidiennement à 00:00
        $schedule->command('time-entries:generate-recurring')
                ->dailyAt('00:00')
                ->withoutOverlapping()
                ->appendOutputTo(storage_path('logs/time-entries-recurring.log'));
        
        // Envoyer rappels feuille de temps quotidiennement à 9h00
        $schedule->command('time-entries:send-reminders')
                ->dailyAt('09:00')
                ->withoutOverlapping()
                ->appendOutputTo(storage_path('logs/time-entries-reminders.log'));
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
