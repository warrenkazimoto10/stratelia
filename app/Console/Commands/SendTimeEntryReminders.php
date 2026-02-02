<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\TimeEntryService;
use App\Notifications\TimeEntryReminder;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class SendTimeEntryReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'time-entries:send-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Envoyer des rappels quotidiens pour remplir la feuille de temps';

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
        $this->info('🔔 Envoi des rappels de feuille de temps...');
        
        try {
            $yesterday = Carbon::yesterday();
            $users = User::all();
            $emailsSent = 0;
            
            foreach ($users as $user) {
                // Vérifier si l'utilisateur a rempli sa feuille de temps hier
                $hasEntry = \App\Models\TimeEntry::where('user_id', $user->id)
                    ->where('date', $yesterday->format('Y-m-d'))
                    ->where('is_recurring', false)
                    ->exists();
                
                if (!$hasEntry) {
                    try {
                        $user->notify(new TimeEntryReminder($user, $yesterday));
                        $emailsSent++;
                        $this->info("✅ Rappel envoyé à {$user->name} ({$user->email})");
                    } catch (\Exception $e) {
                        $this->error("❌ Erreur lors de l'envoi à {$user->name}: " . $e->getMessage());
                        Log::error('Erreur envoi rappel feuille de temps', [
                            'user_id' => $user->id,
                            'error' => $e->getMessage()
                        ]);
                    }
                }
            }
            
            $this->info("✅ {$emailsSent} rappel(s) envoyé(s)");
            
            Log::info('Rappels feuille de temps envoyés', [
                'date' => Carbon::today()->format('Y-m-d'),
                'emails_sent' => $emailsSent,
                'users_checked' => $users->count()
            ]);
            
            return 0;
            
        } catch (\Exception $e) {
            $this->error("❌ Erreur lors de l'envoi des rappels: " . $e->getMessage());
            Log::error('Erreur commande rappels feuille de temps', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return 1;
        }
    }
}
