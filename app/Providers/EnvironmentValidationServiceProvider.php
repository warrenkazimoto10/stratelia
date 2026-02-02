<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Log;

class EnvironmentValidationServiceProvider extends ServiceProvider
{
    /**
     * Variables d'environnement critiques à valider
     */
    private function getRequiredVariables(): array
    {
        return [
            'APP_KEY' => [
                'required' => true,
                'validator' => fn($value) => !empty($value) && strlen($value) >= 32,
                'message' => 'APP_KEY doit être défini et contenir au moins 32 caractères. Exécutez: php artisan key:generate'
            ],
            'APP_ENV' => [
                'required' => true,
                'validator' => fn($value) => in_array($value, ['local', 'staging', 'production', 'testing']),
                'message' => 'APP_ENV doit être: local, staging, production, ou testing'
            ],
            'APP_DEBUG' => [
                'required' => true,
                'validator' => fn($value) => is_bool($value) || in_array(strtolower($value), ['true', 'false', '1', '0']),
                'message' => 'APP_DEBUG doit être true ou false'
            ],
            'DB_CONNECTION' => [
                'required' => true,
                'validator' => fn($value) => !empty($value),
                'message' => 'DB_CONNECTION doit être défini (mysql, pgsql, sqlite, etc.)'
            ],
            'DB_HOST' => [
                'required' => true,
                'validator' => fn($value) => !empty($value),
                'message' => 'DB_HOST doit être défini'
            ],
            'DB_DATABASE' => [
                'required' => true,
                'validator' => fn($value) => !empty($value),
                'message' => 'DB_DATABASE doit être défini'
            ],
            'DB_USERNAME' => [
                'required' => true,
                'validator' => fn($value) => !empty($value),
                'message' => 'DB_USERNAME doit être défini'
            ],
        ];
    }

    /**
     * Variables conditionnelles (requises selon contexte)
     */
    private function getConditionalVariables(): array
    {
        return [
            'REDIS_HOST' => [
                'condition' => fn() => env('CACHE_STORE') === 'redis' || env('SESSION_DRIVER') === 'redis',
                'validator' => fn($value) => !empty($value),
                'message' => 'REDIS_HOST doit être défini si CACHE_STORE ou SESSION_DRIVER utilise Redis'
            ],
            'MAIL_MAILER' => [
                'condition' => fn() => env('MAIL_ENABLED', false),
                'validator' => fn($value) => !empty($value),
                'message' => 'MAIL_MAILER doit être défini si MAIL_ENABLED est activé'
            ],
        ];
    }

    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Ne valider qu'en production ou staging
        if (!in_array(env('APP_ENV'), ['production', 'staging'])) {
            return;
        }

        $errors = [];
        $requiredVariables = $this->getRequiredVariables();
        $conditionalVariables = $this->getConditionalVariables();

        // Valider les variables requises
        foreach ($requiredVariables as $key => $config) {
            $value = env($key);
            
            if ($config['required'] && empty($value)) {
                $errors[] = "❌ {$key}: Variable manquante. {$config['message']}";
                continue;
            }

            if (!empty($value) && isset($config['validator']) && !$config['validator']($value)) {
                $errors[] = "❌ {$key}: Valeur invalide. {$config['message']}";
            }
        }

        // Valider les variables conditionnelles
        foreach ($conditionalVariables as $key => $config) {
            if ($config['condition']()) {
                $value = env($key);
                
                if (empty($value)) {
                    $errors[] = "❌ {$key}: Variable manquante. {$config['message']}";
                    continue;
                }

                if (isset($config['validator']) && !$config['validator']($value)) {
                    $errors[] = "❌ {$key}: Valeur invalide. {$config['message']}";
                }
            }
        }

        // Validation spéciale pour APP_DEBUG en production
        if (env('APP_ENV') === 'production' && env('APP_DEBUG') === true) {
            $errors[] = "⚠️  APP_DEBUG est activé en production. Cela expose des informations sensibles. Définissez APP_DEBUG=false";
        }

        // Afficher les erreurs
        if (!empty($errors)) {
            $errorMessage = "🔴 ERREURS DE CONFIGURATION ENVIRONNEMENT:\n\n" . implode("\n", $errors);
            
            // Logger l'erreur
            Log::error($errorMessage);
            
            // En production, on peut choisir de lancer une exception ou juste logger
            // Ici, on logge seulement pour ne pas bloquer l'application
            // Décommentez la ligne suivante si vous voulez bloquer le démarrage
            // throw new \RuntimeException($errorMessage);
            
            // Afficher dans la console si en CLI
            if (app()->runningInConsole()) {
                echo "\n" . $errorMessage . "\n\n";
            }
        } else {
            // Logger le succès en production
            if (env('APP_ENV') === 'production') {
                Log::info('✅ Validation de l\'environnement réussie');
            }
        }
    }
}
