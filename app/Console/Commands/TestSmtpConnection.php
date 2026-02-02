<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class TestSmtpConnection extends Command
{
    protected $signature = 'test:smtp {email=moustapha.camara@cieria.com}';
    protected $description = 'Tester la connexion SMTP en envoyant un email simple';

    public function handle()
    {
        $email = $this->argument('email');
        
        $this->info("📧 Test de connexion SMTP...");
        $this->info("Configuration actuelle :");
        $this->line("  MAIL_HOST: " . config('mail.mailers.smtp.host'));
        $this->line("  MAIL_PORT: " . config('mail.mailers.smtp.port'));
        $this->line("  MAIL_USERNAME: " . config('mail.mailers.smtp.username'));
        $this->line("  MAIL_ENCRYPTION: " . config('mail.mailers.smtp.encryption'));
        $this->line("  MAIL_FROM_ADDRESS: " . config('mail.from.address'));
        $this->newLine();

        try {
            Mail::raw('Ceci est un test de connexion SMTP depuis Stratelia.', function ($message) use ($email) {
                $message->to($email)
                        ->subject('Test SMTP Stratelia - ' . now()->format('Y-m-d H:i:s'));
            });

            $this->info("✅ Email envoyé avec succès à {$email} !");
            $this->info("📬 Vérifiez votre boîte de réception (et les spams).");
            
            return 0;
        } catch (\Exception $e) {
            $this->error("❌ Erreur lors de l'envoi de l'email :");
            $this->error($e->getMessage());
            $this->newLine();
            $this->warn("Vérifiez :");
            $this->line("  1. Que les paramètres SMTP dans .env sont corrects");
            $this->line("  2. Que le serveur mail.cieria.com est accessible");
            $this->line("  3. Que les identifiants sont valides");
            $this->line("  4. Que le port 465 avec SSL est ouvert");
            
            Log::error('Erreur test SMTP', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return 1;
        }
    }
}
