<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Models\ObjectifSpecifique;

class CheckObjectifSpecifiqueDeadlines extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'osp:check-deadlines';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Vérifier les échéances des objectifs spécifiques et envoyer des notifications de relance';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔍 Vérification des échéances des OSP...');
        
        try {
            // Récupérer tous les OSP avec échéance et taux < 100%
            $osps = ObjectifSpecifique::whereNotNull('date_echeance')
                ->where('taux_avancement', '<', 100)
                ->where('date_echeance', '>', now()) // Pas encore en retard
                ->get();

            $this->info("📋 {$osps->count()} objectifs spécifiques à vérifier");

            $notificationsEnvoyees = 0;

            foreach ($osps as $osp) {
                $dateEcheance = $osp->date_echeance;
                $joursRestants = now()->diffInDays($dateEcheance, false); 
                $taux = $osp->taux_avancement;

                // Vérifier les différents seuils de relance
                if ($this->shouldSendNotification($joursRestants, $taux, $osp->id)) {
                    $this->sendReminderNotification($osp, $joursRestants);
                    $notificationsEnvoyees++;
                }
            }

            // Vérifier les OSP en retard
            $ospsEnRetard = ObjectifSpecifique::whereNotNull('date_echeance')
                ->where('taux_avancement', '<', 100)
                ->where('date_echeance', '<', now())
                ->get();

            foreach ($ospsEnRetard as $osp) {
                $this->sendDelayNotification($osp);
                $notificationsEnvoyees++;
            }

            $this->info("✅ {$notificationsEnvoyees} notifications de relance envoyées");
            
            Log::info('🔔 Vérification des échéances OSP terminée', [
                'osp_verifiees' => $osps->count(),
                'notifications_envoyees' => $notificationsEnvoyees,
                'osp_en_retard' => $ospsEnRetard->count()
            ]);

        } catch (\Exception $e) {
            $this->error("❌ Erreur lors de la vérification des échéances: " . $e->getMessage());
            Log::error('❌ Erreur vérification échéances OSP', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }

    /**
     * Détermine si une notification de relance doit être envoyée
     */
    private function shouldSendNotification($joursRestants, $taux, $ospId): bool
    {
        // Vérifier si une notification a déjà été envoyée récemment
        $derniereNotification = DB::table('notifications')
            ->where('data->osp_id', $ospId)
            ->whereIn('type', ['reminder_1_month', 'reminder_1_week', 'reminder_3_days'])
            ->where('created_at', '>', now()->subDays(1)) // Pas plus d'une notification par jour
            ->first();

        if ($derniereNotification) {
            return false;
        }

        // Seuils de relance
        return ($joursRestants == 30) || ($joursRestants == 7) || ($joursRestants == 3);
    }

    /**
     * Envoie une notification de relance
     */
    private function sendReminderNotification($osp, $joursRestants)
    {
        $type = $this->getReminderType($joursRestants);
        $titre = $this->getReminderTitle($joursRestants);
        $message = $this->getReminderMessage($osp, $joursRestants);

        try {
            DB::table('notifications')->insert([
                'user_id' => $osp->owner_id,
                'type' => $type,
                'title' => $titre,
                'message' => $message,
                'data' => json_encode([
                    'osp_id' => $osp->id,
                    'osp_libelle' => $osp->libelle,
                    'date_echeance' => $osp->date_echeance,
                    'taux_avancement' => $osp->taux_avancement,
                    'jours_restants' => $joursRestants,
                    'reminder_type' => $type
                ]),
                'read_at' => null,
                'priority' => $this->getReminderPriority($joursRestants),
                'channel' => 'database',
                'created_at' => now(),
                'updated_at' => now()
            ]);

        } catch (\Exception $e) {
            Log::error('❌ Erreur envoi notification de relance OSP', [
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Envoie une notification de retard
     */
    private function sendDelayNotification($osp)
    {
        try {
            DB::table('notifications')->insert([
                'user_id' => $osp->owner_id,
                'type' => 'delay_notification',
                'title' => '🚨 OBJECTIF SPÉCIFIQUE EN RETARD !',
                'message' => "Votre objectif spécifique '{$osp->libelle}' est en retard depuis le " . Carbon::parse($osp->date_echeance)->format('d/m/Y') . ". Progression actuelle : {$osp->taux_avancement}%",
                'data' => json_encode([
                    'osp_id' => $osp->id,
                    'osp_libelle' => $osp->libelle,
                    'date_echeance' => $osp->date_echeance,
                    'taux_avancement' => $osp->taux_avancement,
                    'jours_de_retard' => now()->diffInDays($osp->date_echeance),
                    'is_delayed' => true
                ]),
                'read_at' => null,
                'priority' => 'high',
                'channel' => 'database',
                'created_at' => now(),
                'updated_at' => now()
            ]);

        } catch (\Exception $e) {
            Log::error('❌ Erreur envoi notification de retard OSP', [
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Détermine le type de relance selon les jours restants
     */
    private function getReminderType($joursRestants): string
    {
        return match($joursRestants) {
            30 => 'reminder_1_month',
            7 => 'reminder_1_week',
            3 => 'reminder_3_days',
            default => 'reminder_general'
        };
    }

    /**
     * Détermine le titre de la relance
     */
    private function getReminderTitle($joursRestants): string
    {
        return match($joursRestants) {
            30 => '🟡 Relance - 1 mois avant échéance',
            7 => '🟠 Relance - 1 semaine avant échéance',
            3 => '🔴 Relance - 3 jours avant échéance',
            default => '📅 Relance échéance'
        };
    }

    /**
     * Détermine le message de la relance
     */
    private function getReminderMessage($osp, $joursRestants): string
    {
        $libelle = $osp->libelle;
        $taux = $osp->taux_avancement;
        $dateEcheance = Carbon::parse($osp->date_echeance)->format('d/m/Y');

        return match($joursRestants) {
            30 => "Rappel : Votre objectif spécifique '{$libelle}' arrive à échéance dans 1 mois (le {$dateEcheance}). Progression actuelle : {$taux}%. Pensez à accélérer le travail !",
            7 => "URGENT : Votre objectif spécifique '{$libelle}' arrive à échéance dans 1 semaine (le {$dateEcheance}). Progression actuelle : {$taux}%. Action immédiate requise !",
            3 => "CRITIQUE : Votre objectif spécifique '{$libelle}' arrive à échéance dans 3 jours (le {$dateEcheance}). Progression actuelle : {$taux}%. Mobilisation immédiate !",
            default => "Rappel échéance pour '{$libelle}' le {$dateEcheance}. Progression : {$taux}%"
        };
    }

    /**
     * Détermine la priorité de la notification
     */
    private function getReminderPriority($joursRestants): string
    {
        return match($joursRestants) {
            30 => 'normal',
            7 => 'high',
            3 => 'urgent',
            default => 'normal'
        };
    }
}
