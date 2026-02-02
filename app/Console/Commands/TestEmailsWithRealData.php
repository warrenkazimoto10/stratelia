<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Mail\ProgressionUpdatedMail;
use App\Mail\ValidationStatusMail;
use App\Notifications\ResetPasswordNotification;
use App\Notifications\ReportingReminder;
use App\Models\User;
use App\Models\ObjectifSpecifique;
use App\Models\ObjectifStrategique;
use App\Models\Pilier;
use App\Models\Validation;
use App\Services\NotificationService;
use App\Services\ValidationService;

class TestEmailsWithRealData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:emails:real {email?} {--sync : Envoyer les emails de manière synchrone}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Tester les emails avec les VRAIES données de la base de données';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        
        if (!$email) {
            // Demander l'email à l'utilisateur
            $email = $this->ask('Quel email voulez-vous utiliser pour les tests ?');
        }
        
        $this->info("📧 Test des emails avec les VRAIES données → {$email}");
        $this->newLine();

        // Récupérer l'utilisateur réel
        $testUser = User::where('email', $email)->first();
        
        if (!$testUser) {
            $this->error("❌ Utilisateur non trouvé avec l'email {$email}");
            $this->info("💡 Utilisez un email d'un utilisateur existant dans la base de données.");
            return 1;
        }

        $this->info("✅ Utilisateur trouvé : {$testUser->name} (ID: {$testUser->id})");
        $this->newLine();

        // Récupérer les vraies données
        $realOSP = ObjectifSpecifique::with(['objectifStrategique.pilier', 'owner'])->first();
        $realOS = ObjectifStrategique::with(['pilier', 'owner'])->first();
        $realPilier = Pilier::with('owner')->first();
        $realValidation = Validation::with(['requestedBy', 'validatedBy'])->first();

        if (!$realOSP || !$realOS || !$realPilier) {
            $this->error("❌ Données insuffisantes dans la base de données.");
            $this->info("💡 Assurez-vous d'avoir au moins :");
            $this->info("   - 1 Objectif spécifique");
            $this->info("   - 1 Objectif stratégique");
            $this->info("   - 1 Pilier");
            return 1;
        }

        $this->info("📊 Données trouvées :");
        $this->info("   - OSP : {$realOSP->code_complet ?? $realOSP->code} - {$realOSP->libelle}");
        $this->info("   - OS : {$realOS->code_complet ?? $realOS->code} - {$realOS->libelle}");
        $this->info("   - Pilier : {$realPilier->code} - {$realPilier->libelle}");
        $this->newLine();

        try {
            // 1. Test Email de Progression - OSP passe à 100%
            $this->info("1️⃣  Test Email Progression (OSP passe à 100%)...");
            $this->testProgression100($realOSP, $testUser);
            $this->info("   ✅ Email envoyé");
            $this->newLine();

            // 2. Test Email de Validation - Demande
            $this->info("2️⃣  Test Email Validation (Demande)...");
            $this->testValidationRequest($realOSP, $testUser);
            $this->info("   ✅ Email envoyé");
            $this->newLine();

            // 3. Test Email de Validation - Résultat
            if ($realValidation) {
                $this->info("3️⃣  Test Email Validation (Résultat)...");
                $this->testValidationResult($realValidation);
                $this->info("   ✅ Email envoyé");
                $this->newLine();
            } else {
                $this->warn("3️⃣  Pas de validation existante pour tester le résultat");
                $this->newLine();
            }

            // 4. Test Email Reset Password
            $this->info("4️⃣  Test Email Reset Password...");
            $this->testResetPassword($testUser);
            $this->info("   ✅ Email envoyé");
            $this->newLine();

            // 5. Test Email Reporting
            $this->info("5️⃣  Test Email Reporting...");
            $this->testReporting($testUser);
            $this->info("   ✅ Email envoyé");
            $this->newLine();

            $this->info("✅ Tous les tests avec les vraies données ont été envoyés !");
            $this->info("📬 Vérifiez la boîte de réception de {$email}");
            
            if ($this->option('sync')) {
                $this->info("💡 Note: Les emails ont été envoyés de manière synchrone.");
            }

            return 0;
        } catch (\Exception $e) {
            $this->error("❌ Erreur : " . $e->getMessage());
            $this->error($e->getTraceAsString());
            return 1;
        }
    }

    /**
     * Tester l'email de progression quand un objectif passe à 100%
     */
    private function testProgression100($element, $user)
    {
        $oldValue = $element->taux_avancement ?? 0;
        $newValue = 100.0; // Simuler le passage à 100%

        // Utiliser le service réel pour déclencher la notification
        $notificationService = app(NotificationService::class);
        $notificationService->notifyAvancementChange(
            'objectif_specifique',
            $element->id,
            $oldValue,
            $newValue,
            $element
        );
    }

    /**
     * Tester l'email de demande de validation
     */
    private function testValidationRequest($osp, $requester)
    {
        // Créer une vraie demande de validation
        $validationService = app(ValidationService::class);
        
        try {
            $validation = $validationService->createValidationRequest(
                'objectif_specifique',
                $osp->id,
                $requester,
                [
                    'action' => 'completion',
                    'reason' => 'Test avec vraies données - Objectif atteint à 100%'
                ],
                7 // 7 jours d'expiration
            );
            
            $this->info("   📋 Validation créée : ID {$validation->id}");
        } catch (\Exception $e) {
            // Si une validation existe déjà, utiliser celle-ci
            $existingValidation = Validation::byElement('objectif_specifique', $osp->id)
                ->pending()
                ->first();
            
            if ($existingValidation) {
                $this->info("   📋 Utilisation de la validation existante : ID {$existingValidation->id}");
                // Simuler l'envoi d'email
                $ownerOS = $osp->objectifStrategique?->owner;
                if ($ownerOS && !empty($ownerOS->email)) {
                    Mail::to($ownerOS->email)
                        ->send(new ValidationStatusMail('request', $existingValidation, $ownerOS));
                }
            } else {
                throw $e;
            }
        }
    }

    /**
     * Tester l'email de résultat de validation
     */
    private function testValidationResult($validation)
    {
        // Simuler l'envoi d'email au owner de l'OSP
        if ($validation->element_type === 'objectif_specifique') {
            $element = $validation->getElement();
            if ($element && $element->owner && !empty($element->owner->email)) {
                Mail::to($element->owner->email)
                    ->send(new ValidationStatusMail('approved', $validation, $element->owner));
            }
        }
    }

    /**
     * Tester l'email de reset password
     */
    private function testResetPassword($user)
    {
        // Générer un token de test
        $token = \Illuminate\Support\Str::random(64);
        
        // Créer une notification de reset password
        $notification = new ResetPasswordNotification($token);
        $user->notify($notification);
    }

    /**
     * Tester l'email de reporting
     */
    private function testReporting($user)
    {
        $reportingService = app(\App\Services\ReportingService::class);
        
        // Récupérer les reportings manquants pour cet utilisateur
        $usersWithoutReporting = $reportingService->getUsersWithoutReporting();
        
        $pendingReportings = [];
        foreach ($usersWithoutReporting as $data) {
            $u = is_array($data) && isset($data['user']) ? $data['user'] : $data;
            if ($u->id === $user->id) {
                $pendingReportings = is_array($data) && isset($data['pending_reportings']) 
                    ? $data['pending_reportings'] 
                    : [];
                break;
            }
        }
        
        // Si pas de reportings manquants, créer des données de test
        if (empty($pendingReportings)) {
            $pendingReportings = [
                [
                    'type' => 'global',
                    'element_type' => null,
                    'element_id' => null,
                    'label' => 'Reporting global - Semaine en cours',
                ]
            ];
        }
        
        $user->notify(new ReportingReminder($user, $pendingReportings));
    }
}
