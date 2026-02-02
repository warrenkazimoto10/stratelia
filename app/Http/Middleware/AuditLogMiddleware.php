<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Services\AuditLogService;

class AuditLogMiddleware
{
    /**
     * Actions à logger automatiquement
     */
    private array $loggableActions = [
        'POST' => ['create', 'store', 'update', 'destroy', 'delete'],
        'PUT' => ['update'],
        'PATCH' => ['update'],
        'DELETE' => ['destroy', 'delete'],
    ];

    /**
     * Routes à ignorer (ne pas logger)
     */
    private array $ignoredRoutes = [
        'api/vue-generale',
        'api/piliers',
    ];

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Ne logger que les méthodes POST, PUT, PATCH, DELETE
        if (!in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            return $response;
        }

        // Vérifier si la route doit être ignorée
        if ($this->shouldIgnoreRoute($request)) {
            return $response;
        }

        // Logger seulement les réponses réussies (2xx)
        if ($response->getStatusCode() >= 200 && $response->getStatusCode() < 300) {
            $this->logRequest($request, $response);
        }

        return $response;
    }

    /**
     * Vérifier si la route doit être ignorée
     */
    private function shouldIgnoreRoute(Request $request): bool
    {
        $path = $request->path();
        
        foreach ($this->ignoredRoutes as $ignored) {
            if (str_contains($path, $ignored)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Logger la requête
     */
    private function logRequest(Request $request, Response $response): void
    {
        try {
            $auditService = app(AuditLogService::class);
            $routeName = $request->route()?->getName();
            $actionName = $request->route()?->getActionMethod();

            // Déterminer le type d'action
            $action = $this->determineAction($request->method(), $actionName);

            // Extraire le modèle si disponible
            $model = $this->extractModel($request);

            // Logger l'action
            $auditService->log(
                $action,
                $model,
                null, // old_values (sera rempli dans les contrôleurs si nécessaire)
                $model ? $model->getAttributes() : null, // new_values
                $this->generateDescription($request, $action, $model),
                [
                    'route' => $routeName,
                    'method' => $request->method(),
                    'status_code' => $response->getStatusCode(),
                ],
                $request
            );
        } catch (\Exception $e) {
            // Ne pas bloquer la requête si le logging échoue
            \Log::error('Erreur lors du logging audit: ' . $e->getMessage());
        }
    }

    /**
     * Déterminer le type d'action
     */
    private function determineAction(string $method, ?string $actionName): string
    {
        if ($actionName) {
            $actionName = strtolower($actionName);
            
            if (str_contains($actionName, 'store') || str_contains($actionName, 'create')) {
                return 'create';
            }
            
            if (str_contains($actionName, 'update')) {
                return 'update';
            }
            
            if (str_contains($actionName, 'destroy') || str_contains($actionName, 'delete')) {
                return 'delete';
            }
        }

        return match($method) {
            'POST' => 'create',
            'PUT', 'PATCH' => 'update',
            'DELETE' => 'delete',
            default => 'unknown',
        };
    }

    /**
     * Extraire le modèle de la requête si disponible
     */
    private function extractModel(Request $request): ?\Illuminate\Database\Eloquent\Model
    {
        // Essayer d'extraire le modèle depuis les paramètres de route
        $routeParameters = $request->route()?->parameters();
        
        if ($routeParameters) {
            foreach ($routeParameters as $parameter) {
                if ($parameter instanceof \Illuminate\Database\Eloquent\Model) {
                    return $parameter;
                }
            }
        }

        return null;
    }

    /**
     * Générer une description
     */
    private function generateDescription(Request $request, string $action, ?\Illuminate\Database\Eloquent\Model $model): string
    {
        $routeName = $request->route()?->getName() ?? $request->path();
        $modelName = $model ? class_basename(get_class($model)) : 'élément';
        
        return match($action) {
            'create' => "Création de {$modelName} via {$routeName}",
            'update' => "Modification de {$modelName} via {$routeName}",
            'delete' => "Suppression de {$modelName} via {$routeName}",
            default => "Action {$action} sur {$modelName} via {$routeName}",
        };
    }
}
