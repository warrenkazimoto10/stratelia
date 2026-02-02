<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuditLogService
{
    /**
     * Logger une action de création
     */
    public function logCreate(Model $model, ?string $description = null, ?array $metadata = null): AuditLog
    {
        return $this->log('create', $model, null, $model->getAttributes(), $description, $metadata);
    }

    /**
     * Logger une action de modification
     */
    public function logUpdate(Model $model, array $oldValues, array $newValues, ?string $description = null, ?array $metadata = null, ?string $raison = null): AuditLog
    {
        return $this->log('update', $model, $oldValues, $newValues, $description, $metadata, null, $raison);
    }

    /**
     * Logger une action de suppression
     */
    public function logDelete(Model $model, ?string $description = null, ?array $metadata = null): AuditLog
    {
        return $this->log('delete', $model, $model->getAttributes(), null, $description, $metadata);
    }

    /**
     * Logger une action personnalisée
     */
    public function log(string $action, ?Model $model = null, ?array $oldValues = null, ?array $newValues = null, ?string $description = null, ?array $metadata = null, ?Request $request = null, ?string $raison = null): AuditLog
    {
        $request = $request ?? request();
        
        // Filtrer les valeurs sensibles (mots de passe, tokens, etc.)
        $oldValues = $this->filterSensitiveData($oldValues);
        $newValues = $this->filterSensitiveData($newValues);

        return AuditLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'model_type' => $model ? get_class($model) : null,
            'model_id' => $model ? $model->id : null,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'url' => $request->fullUrl(),
            'method' => $request->method(),
            'description' => $description ?? $this->generateDescription($action, $model),
            'metadata' => $metadata,
            'raison' => $raison,
        ]);
    }

    /**
     * Filtrer les données sensibles
     */
    private function filterSensitiveData(?array $data): ?array
    {
        if (!$data) {
            return null;
        }

        $sensitiveKeys = ['password', 'password_confirmation', 'token', 'api_key', 'secret', 'private_key'];
        
        return array_filter($data, function ($key) use ($sensitiveKeys) {
            foreach ($sensitiveKeys as $sensitive) {
                if (stripos($key, $sensitive) !== false) {
                    return false;
                }
            }
            return true;
        }, ARRAY_FILTER_USE_KEY);
    }

    /**
     * Générer une description automatique
     */
    private function generateDescription(string $action, ?Model $model): string
    {
        $modelName = $model ? class_basename(get_class($model)) : 'élément';
        
        return match($action) {
            'create' => "Création de {$modelName}",
            'update' => "Modification de {$modelName}",
            'delete' => "Suppression de {$modelName}",
            'login' => 'Connexion utilisateur',
            'logout' => 'Déconnexion utilisateur',
            default => ucfirst($action) . " sur {$modelName}",
        };
    }

    /**
     * Logger une connexion
     */
    public function logLogin(?Request $request = null): AuditLog
    {
        return $this->log('login', null, null, null, 'Connexion utilisateur', null, $request);
    }

    /**
     * Logger une déconnexion
     */
    public function logLogout(?Request $request = null): AuditLog
    {
        return $this->log('logout', null, null, null, 'Déconnexion utilisateur', null, $request);
    }

    /**
     * Logger un export
     */
    public function logExport(string $type, ?array $filters = null, ?Request $request = null): AuditLog
    {
        return $this->log('export', null, null, null, "Export {$type}", ['filters' => $filters], $request);
    }
}
