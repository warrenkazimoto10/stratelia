<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Locked;
use App\Models\Validation;
use App\Services\ValidationService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ValidationCenter extends Component
{
    public $showValidations = false;
    
    #[Locked]
    public $validationsCollection = null;
    
    public $selectedValidationId = null;
    
    public $showValidationDetails = false;
    public $approvalComments = '';
    public $rejectionReason = '';
    public $stats = [];
    
    /**
     * Computed property pour obtenir les validations formatées
     * Évite la sérialisation Livewire des modèles Eloquent
     * Charge les validations à la volée uniquement quand nécessaire
     */
    public function getValidationsProperty()
    {
        // #region agent log
        file_put_contents('c:\\Users\\ThinkPad\\Downloads\\stratelia-main\\.cursor\\debug.log', json_encode(['id'=>'log_'.time().'_1','timestamp'=>time()*1000,'location'=>'ValidationCenter.php:31','message'=>'getValidationsProperty appelé','data'=>['validationsCollection_null'=>($this->validationsCollection === null),'sessionId'=>'debug-session','runId'=>'run1','hypothesisId'=>'A']])."\n", FILE_APPEND);
        // #endregion
        
        // Charger les validations uniquement si elles n'ont pas encore été chargées
        if ($this->validationsCollection === null) {
            // #region agent log
            file_put_contents('c:\\Users\\ThinkPad\\Downloads\\stratelia-main\\.cursor\\debug.log', json_encode(['id'=>'log_'.time().'_2','timestamp'=>time()*1000,'location'=>'ValidationCenter.php:35','message'=>'Chargement des validations','data'=>['sessionId'=>'debug-session','runId'=>'run1','hypothesisId'=>'A']])."\n", FILE_APPEND);
            // #endregion
            
            $user = Auth::user();
            $validationService = app(ValidationService::class);
            
            try {
                // Filtrer les validations avec des types valides dans le morph map
                $morphMap = \Illuminate\Database\Eloquent\Relations\Relation::morphMap();
                $validTypes = array_keys($morphMap);
                
                // #region agent log
                file_put_contents('c:\\Users\\ThinkPad\\Downloads\\stratelia-main\\.cursor\\debug.log', json_encode(['id'=>'log_'.time().'_3','timestamp'=>time()*1000,'location'=>'ValidationCenter.php:43','message'=>'Avant getPendingValidationsForUser','data'=>['validTypes_count'=>count($validTypes),'validTypes'=>$validTypes,'sessionId'=>'debug-session','runId'=>'run1','hypothesisId'=>'B']])."\n", FILE_APPEND);
                // #endregion
                
                $pendingValidations = $validationService->getPendingValidationsForUser($user);
                
                // #region agent log
                file_put_contents('c:\\Users\\ThinkPad\\Downloads\\stratelia-main\\.cursor\\debug.log', json_encode(['id'=>'log_'.time().'_4','timestamp'=>time()*1000,'location'=>'ValidationCenter.php:48','message'=>'Après getPendingValidationsForUser','data'=>['count'=>$pendingValidations->count(),'sessionId'=>'debug-session','runId'=>'run1','hypothesisId'=>'B']])."\n", FILE_APPEND);
                // #endregion
                
                $this->validationsCollection = $pendingValidations
                    ->filter(function($validation) use ($validTypes) {
                        // Filtrer les validations avec des element_type valides
                        return !$validation->element_type || in_array($validation->element_type, $validTypes);
                    })
                    ->load(['requestedBy', 'validatedBy'])
                    ->map(function($validation) {
                        // Précharger l'élément pour éviter les requêtes N+1
                        try {
                            $validation->getElement();
                        } catch (\Exception $e) {
                            // Ignorer les erreurs de chargement d'élément
                        }
                        return $validation;
                    });
                
                // #region agent log
                file_put_contents('c:\\Users\\ThinkPad\\Downloads\\stratelia-main\\.cursor\\debug.log', json_encode(['id'=>'log_'.time().'_5','timestamp'=>time()*1000,'location'=>'ValidationCenter.php:62','message'=>'Après chargement validationsCollection','data'=>['count'=>$this->validationsCollection->count(),'sessionId'=>'debug-session','runId'=>'run1','hypothesisId'=>'C']])."\n", FILE_APPEND);
                // #endregion
            } catch (\Exception $e) {
                // #region agent log
                file_put_contents('c:\\Users\\ThinkPad\\Downloads\\stratelia-main\\.cursor\\debug.log', json_encode(['id'=>'log_'.time().'_6','timestamp'=>time()*1000,'location'=>'ValidationCenter.php:65','message'=>'Exception dans getValidationsProperty','data'=>['error'=>$e->getMessage(),'trace'=>substr($e->getTraceAsString(),0,500),'sessionId'=>'debug-session','runId'=>'run1','hypothesisId'=>'D']])."\n", FILE_APPEND);
                // #endregion
                
                // En cas d'erreur, retourner une collection vide
                Log::error('Erreur lors du chargement des validations', [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                $this->validationsCollection = collect();
            }
        }
        
        // #region agent log
        file_put_contents('c:\\Users\\ThinkPad\\Downloads\\stratelia-main\\.cursor\\debug.log', json_encode(['id'=>'log_'.time().'_7','timestamp'=>time()*1000,'location'=>'ValidationCenter.php:75','message'=>'Retour getValidationsProperty','data'=>['count'=>$this->validationsCollection ? $this->validationsCollection->count() : 0,'is_collection'=>($this->validationsCollection instanceof \Illuminate\Support\Collection),'sessionId'=>'debug-session','runId'=>'run1','hypothesisId'=>'A']])."\n", FILE_APPEND);
        // #endregion
        
        // S'assurer de toujours retourner une collection, jamais null
        return $this->validationsCollection ?? collect();
    }
    
    /**
     * Computed property pour obtenir la validation sélectionnée
     * Évite la sérialisation Livewire du modèle Eloquent
     */
    public function getSelectedValidationProperty()
    {
        if (!$this->selectedValidationId) {
            return null;
        }
        
        try {
            return Validation::with(['requestedBy', 'validatedBy'])
                ->find($this->selectedValidationId);
        } catch (\Exception $e) {
            return null;
        }
    }

    protected $listeners = [
        'refreshValidations' => 'loadValidations',
        'validationRequested' => 'handleNewValidation'
    ];

    public function mount()
    {
        // #region agent log
        file_put_contents('c:\\Users\\ThinkPad\\Downloads\\stratelia-main\\.cursor\\debug.log', json_encode(['id'=>'log_'.time().'_8','timestamp'=>time()*1000,'location'=>'ValidationCenter.php:94','message'=>'mount() appelé','data'=>['validationsCollection_null'=>($this->validationsCollection === null),'sessionId'=>'debug-session','runId'=>'run1','hypothesisId'=>'E']])."\n", FILE_APPEND);
        // #endregion
        
        // Ne pas charger les validations dans mount() pour éviter la sérialisation Livewire
        // Elles seront chargées à la demande via la computed property
        $this->loadStats();
    }

    public function loadValidations()
    {
        // Réinitialiser la collection pour forcer le rechargement
        $this->validationsCollection = null;
        // Forcer le rechargement en accédant à la computed property
        $this->validations;
    }

    public function loadStats()
    {
        $validationService = app(ValidationService::class);
        $this->stats = $validationService->getValidationStats();
    }

    public function toggleValidations()
    {
        $this->showValidations = !$this->showValidations;
        
        if ($this->showValidations) {
            $this->loadValidations();
        }
    }

    public function openValidationModal($validationId)
    {
        Log::info('🔍 Méthode showValidationDetails appelée', [
            'validation_id' => $validationId,
            'user_id' => auth()->id()
        ]);
        
        $this->selectedValidationId = $validationId;
        
        if ($this->selectedValidation) {
            $this->showValidationDetails = true;
            Log::info('✅ Modal de validation ouvert', [
                'validation_id' => $validationId,
                'element_type' => $this->selectedValidation->element_type
            ]);
        } else {
            Log::warning('⚠️ Validation non trouvée', [
                'validation_id' => $validationId
            ]);
        }
    }

    public function closeValidationDetails()
    {
        $this->showValidationDetails = false;
        $this->selectedValidationId = null;
        $this->approvalComments = '';
        $this->rejectionReason = '';
    }

    public function approveValidation()
    {
        if (!$this->selectedValidation) {
            return;
        }

        try {
            $user = Auth::user();
            $validationService = app(ValidationService::class);
            
            // Gérer les différents types de validation
            if ($this->selectedValidation->type === 'progression_decrease') {
                // Utiliser le service de validation de progression
                $progressionService = app(\App\Services\ProgressionValidationService::class);
                $success = $progressionService->applyProgressionDecrease($this->selectedValidation);
                
                if ($success) {
                    // Marquer la validation comme approuvée
                    $this->selectedValidation->update([
                        'status' => 'approved',
                        'validated_by' => $user->id,
                        'validated_at' => now(),
                        'comments' => $this->approvalComments
                    ]);
                    
                    $this->dispatch('toast', 'success', 'Diminution de progression approuvée et appliquée');
                } else {
                    $this->dispatch('toast', 'error', 'Erreur lors de l\'application de la diminution');
                    return;
                }
            } else {
                // Validation standard (completion, etc.)
                $success = $validationService->approveValidation(
                    $this->selectedValidation,
                    $user,
                    $this->approvalComments
                );
            }

            if ($success) {
                $this->dispatch('showToast', [
                    'type' => 'success',
                    'message' => 'Validation approuvée avec succès.'
                ]);
                
                $this->closeValidationDetails();
                $this->loadValidations();
                $this->loadStats();
            }
        } catch (\Exception $e) {
            $this->dispatch('showToast', [
                'type' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    public function rejectValidation()
    {
        if (!$this->selectedValidation || empty($this->rejectionReason)) {
            $this->dispatch('showToast', [
                'type' => 'error',
                'message' => 'Veuillez fournir une raison de rejet.'
            ]);
            return;
        }

        try {
            $user = Auth::user();
            $validationService = app(ValidationService::class);
            
            // Gérer spécifiquement les validations de type "completion" pour OSP
            if ($this->selectedValidation->type === 'completion' && $this->selectedValidation->element_type === 'objectif_specifique') {
                $objectifSpecifique = $this->selectedValidation->getElement();
                if ($objectifSpecifique) {
                    $ancienneValeur = $objectifSpecifique->taux_avancement_avant_validation 
                        ?? ($this->selectedValidation->validation_data['ancienne_valeur'] ?? 0);
                    
                    // Rejeter la validation
                    $this->selectedValidation->update([
                        'status' => 'rejected',
                        'rejection_reason' => $this->rejectionReason,
                        'validated_at' => now(),
                        'validated_by' => $user->id
                    ]);
                    
                    // Restaurer l'ancienne valeur
                    $objectifSpecifique->update([
                        'taux_avancement' => $ancienneValeur,
                        'statut_validation' => 'refuse',
                        'taux_avancement_avant_validation' => null,
                        'date_realisation' => null
                    ]);
                    
                    // Propagation vers parents avec la valeur restaurée
                    $objectifSpecifique->updateTauxAvancement();
                    
                    $this->dispatch('showToast', [
                        'type' => 'success',
                        'message' => 'Validation rejetée. Progression restaurée à ' . $ancienneValeur . '%.'
                    ]);
                    
                    $this->showRejectModal = false;
                    $this->selectedValidationId = null;
                    $this->rejectionReason = '';
                    $this->loadValidations();
                    $this->loadStats();
                    return;
                }
            }
            
            // Rejet standard
            $success = $validationService->rejectValidation(
                $this->selectedValidation,
                $user,
                $this->rejectionReason
            );

            if ($success) {
                $this->dispatch('showToast', [
                    'type' => 'success',
                    'message' => 'Validation rejetée.'
                ]);
                
                $this->showRejectModal = false;
                $this->closeValidationDetails();
                $this->loadValidations();
                $this->loadStats();
            }
        } catch (\Exception $e) {
            $this->dispatch('showToast', [
                'type' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    public function handleNewValidation($data)
    {
        $this->loadValidations();
        $this->loadStats();
        
        $this->dispatch('showToast', [
            'type' => 'info',
            'message' => 'Nouvelle demande de validation reçue.'
        ]);
    }

    public function getValidationIcon($status)
    {
        return match($status) {
            'approved' => 'fas fa-check-circle text-success',
            'rejected' => 'fas fa-times-circle text-danger',
            'pending' => 'fas fa-clock text-primary',
            default => 'fas fa-question-circle text-secondary'
        };
    }

    public function getValidationColor($status)
    {
        return match($status) {
            'approved' => 'success',
            'rejected' => 'danger',
            'pending' => 'primary',
            default => 'secondary'
        };
    }

    public function canValidate($validation)
    {
        if (!$validation) {
            return false;
        }

        $user = Auth::user();
        return $validation->canBeValidatedBy($user);
    }

    public function quickApprove($validationId)
    {
        try {
            $this->selectedValidationId = $validationId;
            $validation = $this->selectedValidation;
            
            if (!$validation || !$this->canValidate($validation)) {
                $this->dispatch('showToast', [
                    'type' => 'error',
                    'message' => 'Vous n\'êtes pas autorisé à valider cette demande.'
                ]);
                return;
            }

            $user = Auth::user();
            
            \Illuminate\Support\Facades\DB::beginTransaction();
            
            // Gérer spécifiquement les validations de type "completion" pour OSP
            if ($validation->type === 'completion' && $validation->element_type === 'objectif_specifique') {
                $objectifSpecifique = $validation->getElement();
                if ($objectifSpecifique) {
                    // Approuver la validation
                    $validation->update([
                        'status' => 'approved',
                        'validated_at' => now(),
                        'validated_by' => $user->id
                    ]);
                    
                    // Passer l'OSP à 100%
                    $objectifSpecifique->update([
                        'taux_avancement' => 100,
                        'statut_validation' => 'valide',
                        'date_realisation' => now(),
                        'date_validation_100' => now(),
                        'valide_par' => $user->id,
                        'taux_avancement_avant_validation' => null
                    ]);
                    
                    // Propagation vers parents
                    $objectifSpecifique->updateTauxAvancement();
                    
                    // Recharger l'OSP pour s'assurer que la mise à jour est bien prise en compte
                    $objectifSpecifique->refresh();
                    
                    // Notifier le demandeur de l'approbation
                    if ($validation->requestedBy) {
                        $notificationService = app(\App\Services\NotificationService::class);
                        $notificationService->notifyValidationRequired(
                            'objectif_specifique',
                            $objectifSpecifique->id,
                            $user->name . ' a approuvé votre demande',
                            $objectifSpecifique
                        );
                    }
                    
                    \Illuminate\Support\Facades\DB::commit();
                    
                    // Recharger la validation pour avoir les données à jour
                    $validation->refresh();
                    
                    $this->dispatch('showToast', [
                        'type' => 'success',
                        'message' => 'Validation approuvée. Progression passée à 100%.'
                    ]);
                    $this->loadValidations();
                    $this->loadStats();
                    
                    // Déclencher un événement pour rafraîchir les pages concernées
                    $this->dispatch('validation-approved', [
                        'validation_id' => $validation->id,
                        'element_type' => 'objectif_specifique',
                        'element_id' => $objectifSpecifique->id,
                        'taux_avancement' => $objectifSpecifique->taux_avancement,
                        'objectif_strategique_id' => $objectifSpecifique->objectifStrategique?->id,
                        'pilier_id' => $objectifSpecifique->objectifStrategique?->pilier?->id,
                    ]);
                    
                    // Émettre un événement de progression mise à jour
                    $progressData = [
                        'element_type' => 'objectif_specifique',
                        'element_id' => $objectifSpecifique->id,
                        'taux_avancement' => $objectifSpecifique->taux_avancement,
                        'objectif_strategique_id' => $objectifSpecifique->objectifStrategique?->id,
                        'objectif_strategique_taux' => $objectifSpecifique->objectifStrategique?->getCalculatedTauxAvancement(),
                        'pilier_id' => $objectifSpecifique->objectifStrategique?->pilier?->id,
                        'pilier_taux' => $objectifSpecifique->objectifStrategique?->pilier?->getTauxAvancementAttribute(),
                        'timestamp' => now()->timestamp,
                    ];
                    
                    $this->dispatch('progress-updated', $progressData);
                    
                    // Stocker dans le cache pour synchronisation multi-navigateurs
                    $updates = \Illuminate\Support\Facades\Cache::get('progress_updates', []);
                    $updates[] = $progressData;
                    if (count($updates) > 50) {
                        $updates = array_slice($updates, -50);
                    }
                    \Illuminate\Support\Facades\Cache::put('progress_updates', $updates, now()->addMinutes(10));
                    
                    return;
                }
            }

            // Validation standard
            $validationService = app(ValidationService::class);
            $success = $validationService->approveValidation($validation, $user, '');

            \Illuminate\Support\Facades\DB::commit();

            if ($success) {
                $this->dispatch('showToast', [
                    'type' => 'success',
                    'message' => 'Validation approuvée avec succès.'
                ]);
                
                $this->loadValidations();
                $this->loadStats();
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            $this->dispatch('showToast', [
                'type' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    public function openRejectModal($validationId)
    {
        $this->selectedValidationId = $validationId;
        $this->rejectionReason = '';
        $this->showRejectModal = true;
    }

    public $showRejectModal = false;

    public function render()
    {
        // #region agent log
        file_put_contents('c:\\Users\\ThinkPad\\Downloads\\stratelia-main\\.cursor\\debug.log', json_encode(['id'=>'log_'.time().'_9','timestamp'=>time()*1000,'location'=>'ValidationCenter.php:469','message'=>'render() appelé','data'=>['validationsCollection_null'=>($this->validationsCollection === null),'sessionId'=>'debug-session','runId'=>'run1','hypothesisId'=>'B']])."\n", FILE_APPEND);
        // #endregion
        
        // S'assurer que validations est toujours une collection, jamais null
        // La computed property sera évaluée automatiquement par Livewire
        $validations = $this->validations ?? collect();
        
        // #region agent log
        file_put_contents('c:\\Users\\ThinkPad\\Downloads\\stratelia-main\\.cursor\\debug.log', json_encode(['id'=>'log_'.time().'_10','timestamp'=>time()*1000,'location'=>'ValidationCenter.php:475','message'=>'Avant retour render','data'=>['validations_count'=>$validations->count(),'is_collection'=>($validations instanceof \Illuminate\Support\Collection),'sessionId'=>'debug-session','runId'=>'run1','hypothesisId'=>'B']])."\n", FILE_APPEND);
        // #endregion
        
        // Passer validations à la vue - maintenant que Validation est dans le morph map, 
        // Livewire devrait pouvoir sérialiser sans erreur
        return view('livewire.validation-center', [
            'validations' => $validations
        ]);
    }
}
