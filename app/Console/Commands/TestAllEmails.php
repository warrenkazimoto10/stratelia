<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use App\Mail\ProgressionUpdatedMail;
use App\Mail\ValidationStatusMail;
use App\Notifications\ResetPasswordNotification;
use App\Notifications\ReportingReminder;
use App\Models\User;
use App\Models\ObjectifSpecifique;
use App\Models\ObjectifStrategique;
use App\Models\Pilier;
use App\Models\Validation;
use Illuminate\Support\Str;

class TestAllEmails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:emails {email=moustapha.camara@cieria.com} {--sync : Envoyer les emails de manière synchrone (sans queue)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Envoyer des emails de test pour tous les types d\'emails de l\'application';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        
        $this->info("📧 Envoi des emails de test à : {$email}");
        $this->newLine();

        // Récupérer ou créer un utilisateur de test
        $testUser = User::where('email', $email)->first();
        
        if (!$testUser) {
            $this->warn("⚠️  Utilisateur non trouvé avec l'email {$email}");
            $this->info("Création d'un utilisateur de test temporaire...");
            $testUser = User::create([
                'name' => 'Moustapha Camara (Test)',
                'email' => $email,
                'password' => bcrypt('password'),
                'email_progression_notifications' => true,
                'email_validation_requests' => true,
                'email_validation_results' => true,
                'email_weekly_reporting_reminders' => true,
            ]);
        }

        $this->info("✅ Utilisateur de test : {$testUser->name} (ID: {$testUser->id})");
        $this->newLine();

        try {
            // 1. Test ProgressionUpdatedMail - Objectif Spécifique
            $this->info("1️⃣  Test ProgressionUpdatedMail (Objectif Spécifique)...");
            $this->testProgressionEmail($testUser, 'objectif_specifique');
            $this->info("   ✅ Email envoyé");
            $this->newLine();

            // 2. Test ProgressionUpdatedMail - Objectif Stratégique
            $this->info("2️⃣  Test ProgressionUpdatedMail (Objectif Stratégique)...");
            $this->testProgressionEmail($testUser, 'objectif_strategique');
            $this->info("   ✅ Email envoyé");
            $this->newLine();

            // 3. Test ProgressionUpdatedMail - Pilier
            $this->info("3️⃣  Test ProgressionUpdatedMail (Pilier)...");
            $this->testProgressionEmail($testUser, 'pilier');
            $this->info("   ✅ Email envoyé");
            $this->newLine();

            // 4. Test ValidationStatusMail - Request
            $this->info("4️⃣  Test ValidationStatusMail (Demande de validation)...");
            $this->testValidationEmail($testUser, 'request');
            $this->info("   ✅ Email envoyé");
            $this->newLine();

            // 5. Test ValidationStatusMail - Approved
            $this->info("5️⃣  Test ValidationStatusMail (Validation approuvée)...");
            $this->testValidationEmail($testUser, 'approved');
            $this->info("   ✅ Email envoyé");
            $this->newLine();

            // 6. Test ValidationStatusMail - Rejected
            $this->info("6️⃣  Test ValidationStatusMail (Validation refusée)...");
            $this->testValidationEmail($testUser, 'rejected');
            $this->info("   ✅ Email envoyé");
            $this->newLine();

            // 7. Test ValidationStatusMail - Expired
            $this->info("7️⃣  Test ValidationStatusMail (Validation expirée)...");
            $this->testValidationEmail($testUser, 'expired');
            $this->info("   ✅ Email envoyé");
            $this->newLine();

            // 8. Test ResetPasswordNotification
            $this->info("8️⃣  Test ResetPasswordNotification (Réinitialisation mot de passe)...");
            $this->testPasswordResetEmail($testUser);
            $this->info("   ✅ Email envoyé");
            $this->newLine();

            // 9. Test ReportingReminder
            $this->info("9️⃣  Test ReportingReminder (Rappel reporting hebdomadaire)...");
            $this->testReportingReminderEmail($testUser);
            $this->info("   ✅ Email envoyé");
            $this->newLine();

            $this->info("✅ Tous les emails de test ont été envoyés avec succès !");
            $this->info("📬 Vérifiez la boîte de réception de {$email}");
            $this->newLine();
            if (!$this->option('sync')) {
                $this->comment("💡 Note: Les emails sont envoyés via la queue. Assurez-vous que le worker tourne :");
                $this->comment("   php artisan queue:work");
            } else {
                $this->comment("💡 Note: Les emails ont été envoyés de manière synchrone.");
            }

            return 0;

        } catch (\Exception $e) {
            $this->error("❌ Erreur lors de l'envoi des emails de test : " . $e->getMessage());
            $this->error("Trace : " . $e->getTraceAsString());
            return 1;
        }
    }

    /**
     * Tester l'email de progression
     */
    private function testProgressionEmail(User $user, string $elementType): void
    {
        $element = null;

        switch ($elementType) {
            case 'objectif_specifique':
                $element = ObjectifSpecifique::with(['objectifStrategique.pilier'])->first();
                if (!$element) {
                    // Créer un élément de test minimal
                    $element = new ObjectifSpecifique([
                        'code' => 'OSP-TEST-001',
                        'libelle' => 'Objectif Spécifique de Test',
                        'taux_avancement' => 75.5,
                    ]);
                }
                break;

            case 'objectif_strategique':
                $element = ObjectifStrategique::with('pilier')->first();
                if (!$element) {
                    $element = new ObjectifStrategique([
                        'code' => 'OS-TEST-001',
                        'libelle' => 'Objectif Stratégique de Test',
                        'taux_avancement' => 68.3,
                    ]);
                }
                break;

            case 'pilier':
                $element = Pilier::first();
                if (!$element) {
                    $element = new Pilier([
                        'code' => 'P-TEST-001',
                        'libelle' => 'Pilier de Test',
                        'taux_avancement' => 82.1,
                    ]);
                }
                break;
        }

        if (!$element) {
            throw new \Exception("Impossible de trouver ou créer un élément de type {$elementType}");
        }

        $mail = new ProgressionUpdatedMail(
            $elementType,
            $element,
            65.0, // ancienne valeur
            75.5, // nouvelle valeur
            $user
        );

        if ($this->option('sync')) {
            Mail::to($user->email)->send($mail);
        } else {
            Mail::to($user->email)->queue($mail);
        }
    }

    /**
     * Tester l'email de validation
     */
    private function testValidationEmail(User $user, string $mode): void
    {
        // Récupérer un OSP existant ou créer un de test
        $osp = ObjectifSpecifique::with(['objectifStrategique.pilier'])->first();
        
        if (!$osp) {
            // Essayer de créer un OSP minimal pour le test
            $os = ObjectifStrategique::first();
            if (!$os) {
                $pilier = Pilier::first();
                if (!$pilier) {
                    throw new \Exception("Aucun pilier trouvé. Veuillez créer au moins un pilier pour tester les emails.");
                }
                $os = ObjectifStrategique::create([
                    'code' => 'OS-TEST-VAL',
                    'libelle' => 'Objectif Stratégique de Test pour Validation',
                    'pilier_id' => $pilier->id,
                    'owner_id' => $user->id,
                    'taux_avancement' => 0,
                ]);
            }
            
            $osp = ObjectifSpecifique::create([
                'code' => 'OSP-TEST-VAL',
                'libelle' => 'Objectif Spécifique de Test pour Validation',
                'objectif_strategique_id' => $os->id,
                'owner_id' => $user->id,
                'taux_avancement' => 99,
            ]);
        }

        // Créer une validation de test en base de données pour que getElement() fonctionne
        // Utiliser un ID unique pour éviter les conflits entre tests
        $validationId = 'test-' . $mode . '-' . time();
        
        // Supprimer une éventuelle validation de test existante pour ce mode
        Validation::where('element_id', $osp->id)
            ->where('element_type', 'objectif_specifique')
            ->where('reason', 'LIKE', 'Test de validation pour email%')
            ->where('status', match($mode) {
                'request' => 'pending',
                'approved' => 'approved',
                'rejected' => 'rejected',
                'expired' => 'pending',
                default => 'pending',
            })
            ->delete();

        $validation = Validation::create([
            'type' => 'completion',
            'element_type' => 'objectif_specifique',
            'element_id' => $osp->id,
            'requested_by' => $user->id,
            'validated_by' => $mode !== 'request' ? $user->id : null,
            'status' => match($mode) {
                'request' => 'pending',
                'approved' => 'approved',
                'rejected' => 'rejected',
                'expired' => 'pending',
                default => 'pending',
            },
            'current_value' => 99,
            'requested_value' => 100,
            'reason' => 'Test de validation pour email - ' . $validationId,
            'rejection_reason' => $mode === 'rejected' ? 'Test de refus de validation' : null,
            'requested_at' => now(),
            'validated_at' => in_array($mode, ['approved', 'rejected']) ? now() : null,
            'expires_at' => $mode === 'expired' ? now()->subDays(1) : now()->addDays(7),
        ]);

        $mail = new ValidationStatusMail($mode, $validation, $user);

        if ($this->option('sync')) {
            Mail::to($user->email)->send($mail);
        } else {
            Mail::to($user->email)->queue($mail);
        }
    }

    /**
     * Tester l'email de réinitialisation de mot de passe
     */
    private function testPasswordResetEmail(User $user): void
    {
        // Générer un token de test
        $token = Str::random(64);
        
        // Enregistrer le token dans la table password_reset_tokens
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => bcrypt($token),
                'created_at' => now(),
            ]
        );

        // Envoyer la notification
        $user->notify(new ResetPasswordNotification($token));
    }

    /**
     * Tester l'email de rappel de reporting
     */
    private function testReportingReminderEmail(User $user): void
    {
        // Données de test pour les reportings en attente
        $pendingReportings = [
            [
                'label' => 'Reporting Semaine 1 - Janvier 2026',
                'semaine_start' => now()->startOfWeek()->format('Y-m-d'),
                'semaine_end' => now()->endOfWeek()->format('Y-m-d'),
            ],
            [
                'label' => 'Reporting Semaine 2 - Janvier 2026',
                'semaine_start' => now()->addWeek()->startOfWeek()->format('Y-m-d'),
                'semaine_end' => now()->addWeek()->endOfWeek()->format('Y-m-d'),
            ],
        ];

        $user->notify(new ReportingReminder($user, $pendingReportings));
    }
}
