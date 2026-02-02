<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\ReportingService;
use App\Notifications\ReportingReminder;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class SendReportingReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reporting:send-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Envoyer des rappels par email aux utilisateurs qui n\'ont pas fait leur reporting hebdomadaire';

    protected $reportingService;

    public function __construct(ReportingService $reportingService)
    {
        parent::__construct();
        $this->reportingService = $reportingService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔔 Envoi des rappels de reporting hebdomadaire...');
        
        try {
            // Vérifier que c'est vendredi
            $now = Carbon::now();
            if ($now->dayOfWeek !== Carbon::FRIDAY) {
                $this->warn('⚠️ Les rappels ne sont envoyés que le vendredi.');
                return 0;
            }
            
            // Obtenir les utilisateurs sans reporting
            $usersWithoutReporting = $this->reportingService->getUsersWithoutReporting();
            
            $this->info("📋 " . count($usersWithoutReporting) . " utilisateur(s) à rappeler");
            
            $emailsSent = 0;
            
            foreach ($usersWithoutReporting as $data) {
                $user = is_array($data) && isset($data['user']) ? $data['user'] : $data;
                $pendingReportings = is_array($data) && isset($data['pending_reportings']) ? $data['pending_reportings'] : [];
                
                // Si $user n'est pas un User, skip
                if (!($user instanceof User)) {
                    continue;
                }

                // Respecter la préférence d'email de l'utilisateur pour les rappels de reporting
                if (!($user->email_weekly_reporting_reminders ?? true)) {
                    continue;
                }
                
                if (!empty($pendingReportings)) {
                    try {
                        $user->notify(new ReportingReminder($user, $pendingReportings));
                        $emailsSent++;
                        $this->info("✅ Email envoyé à {$user->name} ({$user->email})");
                    } catch (\Exception $e) {
                        $this->error("❌ Erreur lors de l'envoi à {$user->name}: " . $e->getMessage());
                        Log::error('Erreur envoi rappel reporting', [
                            'user_id' => $user->id,
                            'error' => $e->getMessage()
                        ]);
                    }
                }
            }
            
            $this->info("✅ {$emailsSent} email(s) de rappel envoyé(s)");
            
            Log::info('Rappels de reporting envoyés', [
                'date' => $now->format('Y-m-d'),
                'emails_sent' => $emailsSent,
                'users_checked' => count($usersWithoutReporting)
            ]);
            
            return 0;
            
        } catch (\Exception $e) {
            $this->error("❌ Erreur lors de l'envoi des rappels: " . $e->getMessage());
            Log::error('Erreur commande rappels reporting', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return 1;
        }
    }
}
