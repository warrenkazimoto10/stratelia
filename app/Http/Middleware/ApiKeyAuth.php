<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class ApiKeyAuth
{
    /**
     * Clés API valides avec leurs permissions
     */
    private function getValidApiKeys(): array
    {
        return [
            'powerbi_dev_2024_' . substr(md5('dev_key'), 0, 8) => [
                'name' => 'Development',
                'permissions' => ['read', 'write'],
                'expires_at' => null // Pas d'expiration pour le dev
            ],
            'powerbi_prod_2024_' . substr(md5('prod_key'), 0, 8) => [
                'name' => 'Production',
                'permissions' => ['read'],
                'expires_at' => null // Pas d'expiration pour la prod
            ],
            'powerbi_test_2024_' . substr(md5('test_key'), 0, 8) => [
                'name' => 'Testing',
                'permissions' => ['read', 'write'],
                'expires_at' => null // Pas d'expiration pour les tests
            ]
        ];
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // Récupérer la clé API depuis le header ou le paramètre de requête
        $apiKey = $request->header('X-API-Key') ?? $request->query('api_key');

        // Vérifier si la clé API est fournie
        if (!$apiKey) {
            return $this->unauthorizedResponse('Clé API manquante', 'MISSING_API_KEY');
        }

        $validApiKeys = $this->getValidApiKeys();
        
        // Vérifier si la clé API est valide
        if (!isset($validApiKeys[$apiKey])) {
            return $this->unauthorizedResponse('Clé API invalide', 'INVALID_API_KEY');
        }

        // Vérifier l'expiration de la clé API
        $keyInfo = $validApiKeys[$apiKey];
        if ($keyInfo['expires_at'] && now()->isAfter($keyInfo['expires_at'])) {
            return $this->unauthorizedResponse('Clé API expirée', 'EXPIRED_API_KEY');
        }

        // Ajouter les informations de la clé API à la requête
        $request->merge([
            'api_key_info' => $keyInfo,
            'api_key_name' => $keyInfo['name']
        ]);

        // Log de l'utilisation de la clé API
        $this->logApiUsage($apiKey, $request);

        return $next($request);
    }

    /**
     * Retourne une réponse d'erreur d'autorisation
     */
    private function unauthorizedResponse(string $message, string $code): JsonResponse
    {
        $validApiKeys = $this->getValidApiKeys();
        
        return response()->json([
            'success' => false,
            'error' => $message,
            'message' => 'La clé API fournie n\'est pas valide ou a expiré. Veuillez vérifier votre clé API ou contacter l\'administrateur.',
            'code' => $code,
            'details' => [
                'valid_keys' => array_keys($validApiKeys),
                'documentation' => url('/api/documentation')
            ]
        ], 401);
    }

    /**
     * Log l'utilisation de la clé API pour le monitoring
     */
    private function logApiUsage(string $apiKey, Request $request): void
    {
        $validApiKeys = $this->getValidApiKeys();
        $keyInfo = $validApiKeys[$apiKey];
        
        // Utiliser le cache pour stocker les statistiques d'utilisation
        $cacheKey = "api_usage_{$apiKey}_" . now()->format('Y-m-d-H');
        $usage = Cache::get($cacheKey, [
            'key_name' => $keyInfo['name'],
            'requests_count' => 0,
            'last_request' => null,
            'endpoints_used' => []
        ]);

        $usage['requests_count']++;
        $usage['last_request'] = now()->toISOString();
        $usage['endpoints_used'][] = $request->path();

        // Garder seulement les 100 derniers endpoints pour éviter l'explosion de mémoire
        if (count($usage['endpoints_used']) > 100) {
            $usage['endpoints_used'] = array_slice($usage['endpoints_used'], -100);
        }

        Cache::put($cacheKey, $usage, 3600); // Cache pour 1 heure

        // Log détaillé pour le monitoring
        \Log::info('API Key Usage', [
            'api_key' => substr($apiKey, 0, 10) . '...', // Masquer la clé pour la sécurité
            'key_name' => $keyInfo['name'],
            'endpoint' => $request->path(),
            'method' => $request->method(),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent()
        ]);
    }
}
