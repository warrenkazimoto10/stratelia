<?php

namespace App\Services;

use App\Models\Validation;
use App\Models\ObjectifSpecifique;
use App\Models\ObjectifStrategique;
use App\Models\Pilier;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class ProgressionValidationService
{
    /**
     * Vérifie si un utilisateur peut modifier la progression d'un objectif spécifique
     */
    public function canModifyProgression(User $user, ObjectifSpecifique $osp, int $newProgress): array
    {
        $currentProgress = $osp->taux_avancement;
        $isDecrease = $newProgress < $currentProgress;
        $isAdmin = $user->isAdminGeneral();
        
        Log::info('🔐 Vérification permission modification progression OSP', [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'osp_id' => $osp->id,
            'osp_libelle' => $osp->libelle,
            'current_progress' => $currentProgress,
            'new_progress' => $newProgress,
            'is_decrease' => $isDecrease,
            'is_admin' => $isAdmin
        ]);
        
        // L'admin général peut tout faire
        if ($isAdmin) {
            return [
                'can_modify' => true,
                'requires_validation' => false,
                'reason' => 'admin_general'
            ];
        }
        
        // Si c'est une augmentation, autoriser
        if (!$isDecrease) {
            return [
                'can_modify' => true,
                'requires_validation' => false,
                'reason' => 'progression_increase'
            ];
        }
        
        // Si c'est une diminution, bloquer et demander validation
        return [
            'can_modify' => false,
            'requires_validation' => true,
            'reason' => 'progression_decrease_requires_validation'
        ];
    }
    
    /**
     * Crée une demande de validation pour diminution de progression
     */
    public function createProgressionDecreaseValidation(ObjectifSpecifique $osp, User $requester, int $newProgress, string $reason = null): Validation
    {
        // Récupérer le responsable de l'objectif stratégique parent
        $osOwner = $osp->objectifStrategique->owner ?? null;
        
        if (!$osOwner) {
            Log::error('❌ Impossible de créer la validation - Pas de propriétaire d\'OS trouvé', [
                'osp_id' => $osp->id,
                'os_id' => $osp->objectif_strategique_id ?? null
            ]);
            throw new \Exception('Propriétaire de l\'objectif stratégique parent non trouvé');
        }
        
        // Créer la validation
        $validation = Validation::create([
            'type' => 'progression_decrease',
            'element_type' => 'objectif_specifique',
            'element_id' => $osp->id,
            'requested_by' => $requester->id,
            'validated_by' => $osOwner->id,
            'status' => 'pending',
            'current_value' => $osp->taux_avancement,
            'requested_value' => $newProgress,
            'reason' => $reason,
            'requested_at' => now(),
            'expires_at' => now()->addDays(7)
        ]);
        
        // Envoyer notification au propriétaire de l'OS
        $this->notifyValidator($osp, $osOwner, $requester, $newProgress);
        
        return $validation;
    }
    
    /**
     * Applique une diminution de progression après validation
     */
    public function applyProgressionDecrease(Validation $validation): bool
    {
        try {
            DB::beginTransaction();
            
            $osp = ObjectifSpecifique::find($validation->element_id);
            if (!$osp) {
                Log::error('❌ Objectif spécifique non trouvé pour la validation', [
                    'validation_id' => $validation->id,
                    'element_id' => $validation->element_id
                ]);
                return false;
            }
            
            $newProgress = $validation->requested_value;
            
            // Appliquer la nouvelle progression
            $osp->update([
                'taux_avancement' => $newProgress
            ]);
            
            // Mettre à jour les taux des parents
            $this->updateParentProgressRates($osp);
            
            DB::commit();
            return true;
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('❌ Erreur lors de l\'application de la diminution de progression', [
                'validation_id' => $validation->id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }
    
    /**
     * Gère la progression qui atteint 100% (la fige à 99% pour validation si nécessaire)
     */
    public function handleProgressionCompletion(ObjectifSpecifique $osp, User $user, float $oldProgress, float $newProgress): bool
    {
        // Utiliser $newProgress (nouvelle valeur de la requête) au lieu de $osp->taux_avancement (valeur actuelle en DB)
        
        // Si la progression atteint ou dépasse 100%
        if ($newProgress >= 100) {
            // Si l'utilisateur est admin général, pas de validation nécessaire
            if ($user->isAdminGeneral()) {
                $osp->update([
                    'taux_avancement' => 100,
                    'date_realisation' => now(),
                    'statut_validation' => 'valide',
                    'date_validation_100' => now(),
                    'taux_avancement_avant_validation' => null
                ]);
                
                // Logger la progression à 100% validée directement par admin
                $auditService = app(\App\Services\AuditLogService::class);
                $auditService->logUpdate(
                    $osp,
                    ['taux_avancement' => $oldProgress],
                    ['taux_avancement' => 100, 'statut_validation' => 'valide'],
                    "Progression modifiée de {$oldProgress}% à 100% - Validée directement"
                );
                
                // Mettre à jour les taux des parents
                $this->updateParentProgressRates($osp);
                
                return true;
            }
            
            // Déterminer le validateur selon la hiérarchie
            $validator = $osp->getValidator();
            
            if (!$validator) {
                // Pas de validation nécessaire → passer directement à 100%
                $osp->update([
                    'taux_avancement' => 100,
                    'date_realisation' => now(),
                    'statut_validation' => 'valide',
                    'date_validation_100' => now(),
                    'taux_avancement_avant_validation' => null
                ]);
                
                // Logger la progression à 100% validée directement
                $auditService = app(\App\Services\AuditLogService::class);
                $auditService->logUpdate(
                    $osp,
                    ['taux_avancement' => $oldProgress],
                    ['taux_avancement' => 100, 'statut_validation' => 'valide'],
                    "Progression modifiée de {$oldProgress}% à 100% - Validée directement"
                );
                
                // Mettre à jour les taux des parents
                $this->updateParentProgressRates($osp);
                
                return true;
            } else {
                // Validation nécessaire → stocker l'ancienne valeur et figer à 99%
                $osp->update([
                    'taux_avancement' => 99,
                    'taux_avancement_avant_validation' => $oldProgress,
                    'statut_validation' => 'en_attente'
                ]);
                
                // Logger la progression vers 100% avec validation en attente
                $auditService = app(\App\Services\AuditLogService::class);
                $auditService->logUpdate(
                    $osp,
                    ['taux_avancement' => $oldProgress],
                    ['taux_avancement' => 99, 'statut_validation' => 'en_attente'],
                    "Progression modifiée de {$oldProgress}% à 100% - Validation en attente"
                );
                
                // Créer une demande de validation d'achèvement
                $this->createCompletionValidation($osp, $user, $validator, $oldProgress);
                
                // Mettre à jour les taux des parents (avec 99%)
                $this->updateParentProgressRates($osp);
                
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Crée une validation d'achèvement (100%)
     */
    private function createCompletionValidation(ObjectifSpecifique $osp, User $requester, User $validator, float $ancienneValeur): ?Validation
    {
        if (!$validator) {
            Log::error('❌ Impossible de créer la validation d\'achèvement - Validateur non fourni');
            return null;
        }
        
        $validation = Validation::create([
            'type' => 'completion',
            'element_type' => 'objectif_specifique',
            'element_id' => $osp->id,
            'requested_by' => $requester->id,
            'validated_by' => $validator->id,
            'status' => 'pending',
            'current_value' => 99, // Valeur actuelle (figée)
            'requested_value' => 100, // Valeur demandée
            'validation_data' => [
                'ancienne_valeur' => $ancienneValeur, // Ex: 25%
                'nouvelle_valeur_demandee' => 100
            ],
            'reason' => 'Demande d\'achèvement de l\'objectif spécifique',
            'requested_at' => now(),
            'expires_at' => now()->addDays(7)
        ]);
        
        return $validation;
    }
    
    /**
     * Met à jour les taux de progression des éléments parents
     */
    private function updateParentProgressRates(ObjectifSpecifique $osp): void
    {
        try {
            // 1. Mettre à jour l'Objectif Stratégique parent
            if ($osp->objectifStrategique) {
                $os = $osp->objectifStrategique;
                $osProgress = ObjectifSpecifique::where('objectif_strategique_id', $os->id)
                    ->avg('taux_avancement') ?? 0;
                
                $os->update(['taux_avancement' => round($osProgress, 2)]);
                
                Log::info('✅ Taux de progression de l\'OS parent mis à jour', [
                    'os_id' => $os->id,
                    'new_progress' => round($osProgress, 2)
                ]);

                // 2. Mettre à jour le Pilier parent
                if ($os->pilier) {
                    $pilier = $os->pilier;
                    $pilierProgress = ObjectifStrategique::where('pilier_id', $pilier->id)
                        ->avg('taux_avancement') ?? 0;
                    
                    $pilier->update(['taux_avancement' => round($pilierProgress, 2)]);
                    
                    Log::info('✅ Taux de progression du Pilier parent mis à jour', [
                        'pilier_id' => $pilier->id,
                        'new_progress' => round($pilierProgress, 2)
                    ]);
                }
            }
            
        } catch (\Exception $e) {
            Log::error('❌ Erreur lors de la mise à jour des taux parents', [
                'error' => $e->getMessage(),
                'osp_id' => $osp->id
            ]);
        }
    }
    
    /**
     * Envoie une notification au validateur
     */
    private function notifyValidator(ObjectifSpecifique $osp, User $validator, User $requester, int $newProgress): void
    {
        try {
            app(NotificationService::class)->notifyValidationRequired(
                'objectif_specifique',
                $osp->id,
                $requester->name,
                $osp,
                [
                    'validator_name' => $validator->name,
                    'progress_change' => "de {$osp->taux_avancement}% à {$newProgress}%"
                ]
            );
            
        } catch (\Exception $e) {
            Log::error('❌ Erreur notification validateur', ['error' => $e->getMessage()]);
        }
    }
}
