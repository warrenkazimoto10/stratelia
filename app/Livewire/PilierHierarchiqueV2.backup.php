<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Pilier;
use App\Models\ObjectifStrategique;
use App\Models\ObjectifSpecifique;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class PilierHierarchiqueV2 extends Component
{
    use WithPagination;

    // Propriétés principales
    public $pilier;
    public $currentView = 'pilier';
    public $selectedObjectifStrategique;
    public $selectedObjectifSpecifique;

    // États des modals
    public $showCreateOSModal = false;
    public $showCreateOSPModal = false;
    public $showEditOSModal = false;
    public $showEditOSPModal = false;

    // Formulaires
    public $newOS = [
        'code' => '',
        'libelle' => '',
        'description' => '',
        'owner_id' => ''
    ];

    public $newOSP = [
        'code' => '',
        'libelle' => '',
        'description' => '',
        'owner_id' => '',
        'taux_avancement' => 0,
        'date_echeance' => '',
        'date_realisation' => ''
    ];

    // Éléments à éditer
    public $editingOS;
    public $editingOSP;
    
    // Propriétés d'édition pour OSP
    public $editOSPCode;
    public $editOSPLibelle;
    public $editOSPDescription;
    public $editOSPOwnerId;
    public $editOSPTauxAvancement;
    public $editOSPDateEcheance;
    public $editOSPDateRealisation;
    
    // Variable pour l'édition d'objectif spécifique
    public $objectifSpecifiqueToEdit;

    // Navigation
    public $breadcrumb = [];

    // Propriétés de recherche pour chaque niveau
    public $searchTerm = '';
    public $filterStatus = '';
    public $filterOwner = '';
    public $filterProgress = '';

    protected $listeners = [
        'openPilierHierarchique' => 'handleOpenPilierHierarchique',
        'refreshComponent' => '$refresh'
    ];

    // Méthode de test pour vérifier que le composant fonctionne
    public function testComponent()
    {
        Log::info('🧪 Test du composant PilierHierarchiqueV2', [
            'user_id' => Auth::id(),
            'pilier_id' => $this->pilier?->id,
            'current_view' => $this->currentView,
            'timestamp' => now()->toISOString()
        ]);
    }

    /**
     * Gestionnaire pour l'événement openPilierHierarchique
     */
    public function handleOpenPilierHierarchique($pilierId, $navigateTo = null)
    {
        try {
            Log::info('🔄 Gestionnaire openPilierHierarchique appelé', [
                'pilier_id' => $pilierId,
                'navigate_to' => $navigateTo,
                'user_id' => Auth::id()
            ]);
            
            // Appeler la méthode openModal avec les paramètres
            $this->openModal([
                'pilierId' => $pilierId,
                'navigateTo' => $navigateTo
            ]);
            
        } catch (\Exception $e) {
            Log::error('❌ Erreur dans handleOpenPilierHierarchique', [
                'error' => $e->getMessage(),
                'pilier_id' => $pilierId,
                'user_id' => Auth::id()
            ]);
            $this->dispatch('toast', 'error', 'Erreur lors de l\'ouverture de la Vue Hiérarchique V2');
        }
    }

    // 🔍 MÉTHODES DE RECHERCHE ET FILTRAGE

    /**
     * Filtrer les objectifs stratégiques selon les critères de recherche
     */
    public function getFilteredObjectifsStrategiques()
    {
        if (!$this->pilier) {
            return collect();
        }

        $objectifs = $this->pilier->objectifsStrategiques();

        // Appliquer la recherche textuelle
        if (!empty($this->searchTerm)) {
            $objectifs->where(function($query) {
                $query->where('code', 'LIKE', '%' . $this->searchTerm . '%')
                      ->orWhere('libelle', 'LIKE', '%' . $this->searchTerm . '%')
                      ->orWhere('description', 'LIKE', '%' . $this->searchTerm . '%');
            });
        }

        // Appliquer le filtre owner
        if (!empty($this->filterOwner)) {
            $objectifs->where('owner_id', $this->filterOwner);
        }

        // Appliquer le filtre progression
        if (!empty($this->filterProgress)) {
            $range = explode('-', $this->filterProgress);
            if (count($range) == 2) {
                $objectifs->havingRaw('taux_avancement >= ? AND taux_avancement <= ?', [
                    (int)$range[0], (int)$range[1]
                ]);
            }
        }

        return $objectifs->get();
    }

    /**
     * Réinitialiser les filtres de recherche
     */
    public function resetSearch()
    {
        $this->searchTerm = '';
        $this->filterStatus = '';
        $this->filterOwner = '';
        $this->filterProgress = '';
    }

    /**
     * Obtenir la liste des owners pour les filtres
     */
    public function getOwnersProperty()
    {
        return User::whereHas('role', function($query) {
            $query->whereIn('nom', ['admin_general', 'owner_os', 'owner_pil', 'owner_action', 'owner_sous_action']);
        })->get();
    }
    
    // Méthode pour ouvrir le modal d'édition d'objectif spécifique
    public function editObjectifSpecifique($objectifSpecifiqueId)
    {
        Log::info('🔄 Édition d\'objectif spécifique', ['id' => $objectifSpecifiqueId]);
        
        try {
            // Récupérer l'objectif spécifique
            $this->objectifSpecifiqueToEdit = ObjectifSpecifique::findOrFail($objectifSpecifiqueId);
            
            // Vérifier les permissions
            if (!$this->canEditObjectifSpecifique($this->objectifSpecifiqueToEdit)) {
                $this->dispatch('toast', [
                    'type' => 'error',
                    'message' => 'Vous n\'avez pas les permissions pour modifier cet objectif spécifique.'
                ]);
                return;
            }
            
            // Ouvrir le modal
            $this->showEditOSPModal = true;
            
            Log::info('✅ Modal d\'édition OSP ouvert', [
                'osp_id' => $objectifSpecifiqueId,
                'osp_code' => $this->objectifSpecifiqueToEdit->code
            ]);
            
        } catch (\Exception $e) {
            Log::error('❌ Erreur lors de l\'ouverture du modal d\'édition OSP', [
                'osp_id' => $objectifSpecifiqueId,
                'error' => $e->getMessage()
            ]);
            
            $this->dispatch('toast', [
                'type' => 'error',
                'message' => 'Erreur lors de l\'ouverture du formulaire d\'édition.'
            ]);
        }
    }

    public function mount($pilierId = null)
    {
        Log::info('🚀 Montage du composant PilierHierarchiqueV2', [
            'pilier_id' => $pilierId,
            'user_id' => Auth::id(),
            'timestamp' => now()->toISOString()
        ]);
        
        if ($pilierId) {
            try {
                $this->pilier = Pilier::with(['owner', 'objectifsStrategiques'])->findOrFail($pilierId);
                $this->updateBreadcrumb();
                
                Log::info('✅ Pilier chargé lors du montage', [
                    'pilier_id' => $this->pilier->id,
                    'pilier_libelle' => $this->pilier->libelle
                ]);
            } catch (\Exception $e) {
                Log::error('❌ Erreur lors du montage', [
                    'error' => $e->getMessage(),
                    'pilier_id' => $pilierId
                ]);
            }
        } else {
            Log::info('ℹ️ Aucun pilier ID fourni lors du montage');
        }
    }

    public function openModal($data = null)
    {
        try {
            // Récupérer les paramètres depuis l'événement Livewire
            $pilierId = null;
            $navigateTo = null;
            
            // Si $data est un tableau (paramètres de l'événement)
            if (is_array($data)) {
                $pilierId = $data['pilierId'] ?? null;
                $navigateTo = $data['navigateTo'] ?? null;
                
                Log::info('🔄 Ouverture modal V2 avec paramètres de l\'événement', [
                    'pilier_id' => $pilierId, 
                    'user_id' => Auth::id(),
                    'navigate_to' => $navigateTo
                ]);
            } 
            // Si $data est un ID simple
            elseif (is_numeric($data)) {
                $pilierId = $data;
                
                Log::info('🔄 Ouverture modal V2 avec ID simple', [
                    'pilier_id' => $pilierId,
                    'user_id' => Auth::id()
                ]);
            }
            // Si aucun paramètre, essayer de récupérer depuis les propriétés Livewire
            else {
                $pilierId = $this->pilier?->id;
                
                Log::info('🔄 Ouverture modal V2 sans paramètres', [
                    'pilier_id' => $pilierId,
                    'user_id' => Auth::id()
                ]);
                
                if (!$pilierId) {
                    throw new \Exception('Aucun pilier spécifié pour l\'ouverture de la modal');
                }
            }
            
            $this->pilier = Pilier::with(['owner', 'objectifsStrategiques'])->findOrFail($pilierId);
            $this->currentView = 'pilier';
            $this->resetSelections();
            $this->updateBreadcrumb();
            
            Log::info('✅ Pilier chargé avec succès', [
                'pilier_id' => $this->pilier->id,
                'pilier_libelle' => $this->pilier->libelle,
                'pilier_code' => $this->pilier->code,
                'owner_id' => $this->pilier->owner_id,
                'objectifs_count' => $this->pilier->objectifsStrategiques->count()
            ]);
            
            // Navigation automatique si spécifiée
            if ($navigateTo) {
                $this->navigateToElement($navigateTo);
            }
            
            $this->dispatch('open-modal', 'pilier-hierarchique-v2-modal');
            
            Log::info('🚀 Événement modal envoyé', ['modal_id' => 'pilier-hierarchique-v2-modal']);
            
        } catch (\Exception $e) {
            Log::error('❌ Erreur lors de l\'ouverture de la modal', [
                'error' => $e->getMessage(),
                'pilier_id' => $pilierId ?? 'unknown',
                'user_id' => Auth::id(),
                'trace' => $e->getTraceAsString()
            ]);
            $this->dispatch('toast', 'error', 'Erreur lors du chargement du pilier');
        }
    }

    public function closeModal()
    {
        $this->dispatch('close-modal', 'pilier-hierarchique-v2-modal');
        $this->resetSelections();
        $this->resetForms();
    }

    // Navigation
    public function naviguerVersObjectifStrategique($objectifId)
    {
        $this->selectedObjectifStrategique = ObjectifStrategique::with(['owner', 'objectifsSpecifiques'])->findOrFail($objectifId);
        $this->currentView = 'objectifStrategique';
        $this->updateBreadcrumb();
        Log::info('Navigation vers Objectif Stratégique', ['os_id' => $objectifId]);
    }

    public function naviguerVersObjectifSpecifique($objectifId)
    {
        $this->selectedObjectifSpecifique = ObjectifSpecifique::with(['owner', 'actions'])->findOrFail($objectifId);
        $this->currentView = 'objectifSpecifique';
        $this->updateBreadcrumb();
        Log::info('Navigation vers Objectif Spécifique', ['osp_id' => $objectifId]);
    }


    public function retourVersPilier()
    {
        $this->currentView = 'pilier';
        $this->resetSelections();
        $this->updateBreadcrumb();
    }

    public function retourVersObjectifStrategique()
    {
        $this->currentView = 'objectifStrategique';
        $this->selectedObjectifSpecifique = null;
        $this->updateBreadcrumb();
    }

    public function retourVersObjectifSpecifique()
    {
        $this->currentView = 'objectifSpecifique';
        $this->updateBreadcrumb();
    }


    /**
     * Navigation automatique vers un élément spécifique
     */
    public function navigateToElement($navigateTo)
    {
        try {
            Log::info('🧭 Navigation automatique vers élément', ['navigate_to' => $navigateTo]);
            
            // Navigation vers Objectif Stratégique
            if (!empty($navigateTo['objectifStrategique'])) {
                $this->navigateToObjectifStrategique($navigateTo['objectifStrategique']);
                
                // Navigation vers Objectif Spécifique si spécifié
                if (!empty($navigateTo['objectifSpecifique'])) {
                    $this->navigateToObjectifSpecifique($navigateTo['objectifSpecifique']);
                    
                }
            }
            
            Log::info('✅ Navigation automatique terminée', ['current_view' => $this->currentView]);
            
        } catch (\Exception $e) {
            Log::error('❌ Erreur lors de la navigation automatique', [
                'error' => $e->getMessage(),
                'navigate_to' => $navigateTo
            ]);
        }
    }

    /**
     * Navigation vers un objectif stratégique par code
     */
    private function navigateToObjectifStrategique($code)
    {
        $objectifStrategique = $this->pilier->objectifsStrategiques()
            ->where('code', $code)
            ->first();
            
        if ($objectifStrategique) {
            $this->selectedObjectifStrategique = $objectifStrategique;
            $this->currentView = 'objectifStrategique';
            $this->updateBreadcrumb();
            Log::info('✅ Navigation vers OS', ['os_code' => $code, 'os_id' => $objectifStrategique->id]);
        } else {
            Log::warning('⚠️ Objectif stratégique non trouvé', ['code' => $code]);
        }
    }

    /**
     * Navigation vers un objectif spécifique par code
     */
    private function navigateToObjectifSpecifique($code)
    {
        if (!$this->selectedObjectifStrategique) {
            Log::warning('⚠️ Pas d\'OS sélectionné pour naviguer vers OSP', ['osp_code' => $code]);
            return;
        }
        
        $objectifSpecifique = $this->selectedObjectifStrategique->objectifsSpecifiques()
            ->where('code', $code)
            ->first();
            
        if ($objectifSpecifique) {
            $this->selectedObjectifSpecifique = $objectifSpecifique;
            $this->currentView = 'objectifSpecifique';
            $this->updateBreadcrumb();
            Log::info('✅ Navigation vers OSP', ['osp_code' => $code, 'osp_id' => $objectifSpecifique->id]);
        } else {
            Log::warning('⚠️ Objectif spécifique non trouvé', ['code' => $code]);
        }
    }


    // Gestion des formulaires
    public function openCreateOSModal()
    {
        Log::info('🚀 Ouverture modal création OS', [
            'user_id' => Auth::id(),
            'pilier_id' => $this->pilier?->id,
            'can_create' => $this->canCreateObjectifStrategique()
        ]);
        
        $this->showCreateOSModal = true;
        $this->resetNewOSForm();
        
        Log::info('✅ Modal création OS ouverte', ['show_create_os_modal' => $this->showCreateOSModal]);
        
        // Dispatcher l'événement pour ouvrir la modal
        $this->dispatch('show-create-os-modal');
    }

    // Méthodes pour l'édition
    public function setObjectifStrategiqueToEdit($objectifStrategiqueId)
    {
        try {
            Log::info('🔧 Édition Objectif Stratégique demandée', [
                'os_id' => $objectifStrategiqueId,
                'user_id' => Auth::id()
            ]);
            
            // Récupérer l'objet complet depuis l'ID
            $objectifStrategique = ObjectifStrategique::findOrFail($objectifStrategiqueId);
            
            Log::info('✅ Objectif Stratégique récupéré', [
                'os_id' => $objectifStrategique->id,
                'os_libelle' => $objectifStrategique->libelle,
                'os_code' => $objectifStrategique->code,
                'os_description' => $objectifStrategique->description,
                'os_owner_id' => $objectifStrategique->owner_id
            ]);
            
            // Assigner l'objet complet et les propriétés dédiées pour l'édition
            $this->editingObjectifStrategique = $objectifStrategique;
            $this->editOSCode = $objectifStrategique->code;
            $this->editOSLibelle = $objectifStrategique->libelle;
            $this->editOSDescription = $objectifStrategique->description;
            $this->editOSOwnerId = $objectifStrategique->owner_id;
            
            $this->showEditOSModal = true;
            
            Log::info('🚀 Modal d\'édition OS ouverte avec données', [
                'editing_os' => $this->editingOS
            ]);
            
            // Dispatcher l'événement pour ouvrir la modal
            $this->dispatch('show-edit-os-modal');
            
        } catch (\Exception $e) {
            Log::error('❌ Erreur lors de l\'ouverture de la modal d\'édition OS', [
                'error' => $e->getMessage(),
                'objectif_strategique_id' => $objectifStrategiqueId,
                'user_id' => Auth::id()
            ]);
            $this->dispatch('toast', 'error', 'Erreur lors du chargement de l\'objectif stratégique pour édition.');
        }
    }

    public function setObjectifSpecifiqueToEdit($objectifSpecifiqueId)
    {
        try {
            $objectifSpecifique = ObjectifSpecifique::findOrFail($objectifSpecifiqueId);
            
            Log::info('🔧 Édition Objectif Spécifique', [
                'osp_id' => $objectifSpecifique->id,
                'osp_code' => $objectifSpecifique->code,
                'osp_libelle' => $objectifSpecifique->libelle,
                'osp_description' => $objectifSpecifique->description,
                'osp_owner_id' => $objectifSpecifique->owner_id,
                'user_id' => Auth::id()
            ]);
            
            // Réinitialiser les propriétés d'édition
            $this->editingOSP = $objectifSpecifique;
            $this->showEditOSPModal = true;
            
            // Initialiser les propriétés d'édition
            $this->editOSPCode = $objectifSpecifique->code;
            $this->editOSPLibelle = $objectifSpecifique->libelle;
            $this->editOSPDescription = $objectifSpecifique->description;
            $this->editOSPOwnerId = $objectifSpecifique->owner_id;
            $this->editOSPTauxAvancement = $objectifSpecifique->taux_avancement ?? 0;
            $this->editOSPDateEcheance = $objectifSpecifique->date_echeance ? $objectifSpecifique->date_echeance->format('Y-m-d') : '';
            $this->editOSPDateRealisation = $objectifSpecifique->date_realisation ? $objectifSpecifique->date_realisation->format('Y-m-d') : '';
            
            // Debug : vérifier que les propriétés sont bien définies
            Log::info('🔍 Propriétés d\'édition définies', [
                'editingOSP_id' => $this->editingOSP->id ?? 'null',
                'editOSPCode' => $this->editOSPCode ?? 'null',
                'editOSPLibelle' => $this->editOSPLibelle ?? 'null',
                'editOSPDescription' => $this->editOSPDescription ?? 'null',
                'editOSPOwnerId' => $this->editOSPOwnerId ?? 'null',
                'showEditOSPModal' => $this->showEditOSPModal
            ]);
            
        } catch (\Exception $e) {
            Log::error('❌ Erreur lors de l\'ouverture de la modal d\'édition OSP', [
                'error' => $e->getMessage(),
                'objectif_specifique_id' => $objectifSpecifiqueId
            ]);
            $this->dispatch('toast', 'error', 'Erreur lors du chargement de l\'objectif spécifique pour édition.');
        }
    }


    public function closeCreateOSModal()
    {
        $this->showCreateOSModal = false;
        $this->resetNewOSForm();
        $this->dispatch('hide-create-os-modal');
    }

    public function closeEditOSModal()
    {
        $this->showEditOSModal = false;
        $this->editingOS = null;
        $this->dispatch('hide-edit-os-modal');
    }

    public function closeEditOSPModal()
    {
        $this->showEditOSPModal = false;
        $this->editingOSP = null;
        
        // Réinitialiser les propriétés d'édition
        $this->editOSPCode = '';
        $this->editOSPLibelle = '';
        $this->editOSPDescription = '';
        $this->editOSPOwnerId = '';
        
        $this->dispatch('hide-edit-osp-modal');
    }

    public function updateObjectifSpecifique()
    {
        if (!$this->editingOSP) {
            $this->dispatch('toast', 'error', 'Aucun objectif spécifique à modifier');
            return;
        }

        if (!$this->canEditObjectifSpecifique($this->editingOSP)) {
            $this->dispatch('toast', 'error', 'Permission refusée');
            return;
        }

        $this->validate([
            'editOSPCode' => 'required|string|max:10',
            'editOSPLibelle' => 'required|string|max:255',
            'editOSPDescription' => 'nullable|string',
            'editOSPOwnerId' => 'required|exists:users,id'
        ]);

        try {
            // Vérifier que l'utilisateur propriétaire existe
            $owner = \DB::table('users')->where('id', $this->editOSPOwnerId)->first();
            if (!$owner) {
                Log::error('❌ Utilisateur propriétaire non trouvé', ['owner_id' => $this->editOSPOwnerId]);
                $this->dispatch('toast', 'error', 'Utilisateur propriétaire non trouvé');
                return;
            }

            // Sauvegarder l'ancien propriétaire pour la notification
            $oldOwnerId = $this->editingOSP->owner_id;
            $newOwnerId = $this->editOSPOwnerId;

            // Mettre à jour l'objectif spécifique avec DB Query Builder
            $updated = \DB::table('objectif_specifiques')
                ->where('id', $this->editingOSP->id)
                ->update([
                    'code' => $this->editOSPCode,
                    'libelle' => $this->editOSPLibelle,
                    'description' => $this->editOSPDescription,
                    'owner_id' => $this->editOSPOwnerId,
                    'taux_avancement' => $this->editOSPTauxAvancement ?? $this->editingOSP->taux_avancement ?? 0,
                    'date_echeance' => $this->editOSPDateEcheance ?: null,
                    'date_realisation' => $this->editOSPDateRealisation ?: null,
                    'updated_at' => now()
                ]);

            if (!$updated) {
                Log::error('❌ Échec de la mise à jour de l\'objectif spécifique', ['osp_id' => $this->editingOSP->id]);
                $this->dispatch('toast', 'error', 'Erreur lors de la mise à jour');
                return;
            }

            // Mettre à jour l'objet local pour la suite
            $this->editingOSP->code = $this->editOSPCode;
            $this->editingOSP->libelle = $this->editOSPLibelle;
            $this->editingOSP->description = $this->editOSPDescription;
            $this->editingOSP->owner_id = $this->editOSPOwnerId;

            // Envoyer notification au nouveau propriétaire s'il est différent
            if ($oldOwnerId != $newOwnerId) {
                Log::info('📧 Envoi notification changement propriétaire OSP', [
                    'old_owner_id' => $oldOwnerId,
                    'new_owner_id' => $newOwnerId,
                    'osp_id' => $this->editingOSP->id,
                    'osp_libelle' => $this->editingOSP->libelle
                ]);

                $context = [
                    'pilier_name' => $this->pilier->libelle,
                    'os_name' => $this->selectedObjectifStrategique->libelle
                ];
                
                $detailedMessage = $this->createDetailedNotificationMessage(
                    'assigned', 
                    'objectif_specifique', 
                    $this->editingOSP->libelle, 
                    $context
                );

                $notificationSent = $this->sendNotification(
                    $newOwnerId,
                    'objectif_specifique_assigned',
                    '📋 Objectif Spécifique assigné',
                    $detailedMessage,
                    ['objectif_id' => $this->editingOSP->id, 'os_id' => $this->selectedObjectifStrategique->id]
                );

                if ($notificationSent) {
                    Log::info('✅ Notification changement propriétaire OSP envoyée avec succès');
                } else {
                    Log::warning('⚠️ Échec de l\'envoi de la notification changement propriétaire OSP');
                }
            }

            // Propager le changement de progression vers les parents
            if ($this->editingOSP) {
                $this->editingOSP->refresh();
                $this->editingOSP->updateTauxAvancement();
            }

            $this->closeEditOSPModal();
            $this->dispatch('toast', 'success', 'Objectif Spécifique modifié avec succès');
            $this->dispatch('refreshComponent');

            Log::info('✅ Objectif Spécifique mis à jour avec succès', [
                'osp_id' => $this->editingOSP->id,
                'new_code' => $this->editOSPCode,
                'new_libelle' => $this->editOSPLibelle
            ]);

        } catch (\Exception $e) {
            Log::error('❌ Erreur mise à jour Objectif Spécifique', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            $this->dispatch('toast', 'error', 'Erreur lors de la modification de l\'objectif spécifique');
        }
    }

    public function updateObjectifStrategique()
    {
        if (!$this->editingObjectifStrategique) {
            $this->dispatch('toast', 'error', 'Aucun objectif à modifier');
            return;
        }

        $this->validate([
            'editOSCode' => 'required|string|max:10',
            'editOSLibelle' => 'required|string|max:255',
            'editOSDescription' => 'nullable|string',
            'editOSOwnerId' => 'required|exists:users,id'
        ]);

        try {
            // Récupérer l'objet depuis la base de données et le mettre à jour
            $objectifStrategique = ObjectifStrategique::findOrFail($this->editingObjectifStrategique->id);
            $objectifStrategique->code = $this->editOSCode;
            $objectifStrategique->libelle = $this->editOSLibelle;
            $objectifStrategique->description = $this->editOSDescription;
            $objectifStrategique->owner_id = $this->editOSOwnerId;
            $objectifStrategique->save();
            
            $this->pilier->updateTauxAvancement();
            $this->closeEditOSModal();
            $this->dispatch('toast', 'success', 'Objectif Stratégique mis à jour avec succès');
            $this->dispatch('refreshComponent');
            
            Log::info('✅ Objectif Stratégique mis à jour', [
                'os_id' => $this->editingObjectifStrategique->id,
                'user_id' => Auth::id(),
                'new_data' => [
                    'code' => $this->editOSCode,
                    'libelle' => $this->editOSLibelle,
                    'description' => $this->editOSDescription,
                    'owner_id' => $this->editOSOwnerId
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('❌ Erreur mise à jour Objectif Stratégique', ['error' => $e->getMessage()]);
            $this->dispatch('toast', 'error', 'Erreur lors de la mise à jour');
        }
    }

    public function openCreateOSPModal()
    {
        $this->showCreateOSPModal = true;
        $this->resetNewOSPForm();
    }

    public function closeCreateOSPModal()
    {
        $this->showCreateOSPModal = false;
        $this->resetNewOSPForm();
    }

    

    // Création
    public function createObjectifStrategique()
    {
        if (!$this->canCreateObjectifStrategique()) {
            $this->dispatch('toast', 'error', 'Permission refusée');
            return;
        }

        $this->validate([
            'newOS.code' => 'required|string|max:10',
            'newOS.libelle' => 'required|string|max:255',
            'newOS.description' => 'nullable|string',
            'newOS.owner_id' => 'required|exists:users,id'
        ]);

        try {
            // Vérifier que l'utilisateur propriétaire existe
            $owner = User::find($this->newOS['owner_id']);
            if (!$owner) {
                Log::error('❌ Utilisateur propriétaire non trouvé', ['owner_id' => $this->newOS['owner_id']]);
                $this->dispatch('toast', 'error', 'Utilisateur propriétaire non trouvé');
                return;
            }
            
            Log::info('👤 Propriétaire trouvé', [
                'owner_id' => $owner->id,
                'owner_name' => $owner->name,
                'owner_email' => $owner->email
            ]);
            
            $objectifStrategique = new ObjectifStrategique();
            $objectifStrategique->pilier_id = $this->pilier->id;
            $objectifStrategique->code = $this->newOS['code'];
            $objectifStrategique->libelle = $this->newOS['libelle'];
            $objectifStrategique->description = $this->newOS['description'];
            $objectifStrategique->owner_id = $this->newOS['owner_id'];
            $objectifStrategique->taux_avancement = 0; // Valeur par défaut, calculée automatiquement
            $objectifStrategique->save();

            // Envoyer notification au propriétaire avec message détaillé
            Log::info('📧 Envoi notification au propriétaire', [
                'owner_id' => $this->newOS['owner_id'],
                'os_id' => $objectifStrategique->id,
                'os_libelle' => $objectifStrategique->libelle,
                'pilier_id' => $this->pilier->id
            ]);
            
            $context = [
                'pilier_name' => $this->pilier->libelle
            ];
            
            $detailedMessage = $this->createDetailedNotificationMessage(
                'assigned', 
                'objectif_strategique', 
                $objectifStrategique->libelle, 
                $context
            );
            
            $notificationSent = $this->sendNotification(
                $this->newOS['owner_id'],
                'objectif_strategique_assigned',
                '🎯 Nouvel Objectif Stratégique assigné',
                $detailedMessage,
                ['objectif_id' => $objectifStrategique->id, 'pilier_id' => $this->pilier->id]
            );
            
            if ($notificationSent) {
                Log::info('✅ Notification envoyée avec succès au propriétaire', [
                    'owner_id' => $this->newOS['owner_id'],
                    'os_id' => $objectifStrategique->id
                ]);
            } else {
                Log::warning('⚠️ Échec de l\'envoi de la notification', [
                    'owner_id' => $this->newOS['owner_id'],
                    'os_id' => $objectifStrategique->id
                ]);
            }

            $this->pilier->updateTauxAvancement();
            $this->closeCreateOSModal();
            $this->dispatch('toast', 'success', 'Objectif Stratégique créé avec succès');
            $this->dispatch('refreshComponent');

        } catch (\Exception $e) {
            Log::error('Erreur création Objectif Stratégique', ['error' => $e->getMessage()]);
            $this->dispatch('toast', 'error', 'Erreur lors de la création');
        }
    }

    public function createObjectifSpecifique()
    {
        if (!$this->canCreateObjectifSpecifique()) {
            $this->dispatch('toast', 'error', 'Permission refusée');
            return;
        }

        $this->validate([
            'newOSP.code' => 'required|string|max:10',
            'newOSP.libelle' => 'required|string|max:255',
            'newOSP.description' => 'nullable|string',
            'newOSP.owner_id' => 'required|exists:users,id'
        ]);

        try {
            // Vérifier que l'utilisateur propriétaire existe
            $owner = User::find($this->newOSP['owner_id']);
            if (!$owner) {
                Log::error('❌ Utilisateur propriétaire non trouvé', ['owner_id' => $this->newOSP['owner_id']]);
                $this->dispatch('toast', 'error', 'Utilisateur propriétaire non trouvé');
                return;
            }
            
            Log::info('👤 Propriétaire OSP trouvé', [
                'owner_id' => $owner->id,
                'owner_name' => $owner->name,
                'owner_email' => $owner->email
            ]);
            
            $objectifSpecifique = new ObjectifSpecifique();
            $objectifSpecifique->objectif_strategique_id = $this->selectedObjectifStrategique->id;
            $objectifSpecifique->code = $this->newOSP['code'];
            $objectifSpecifique->libelle = $this->newOSP['libelle'];
            $objectifSpecifique->description = $this->newOSP['description'];
            $objectifSpecifique->owner_id = $this->newOSP['owner_id'];
            $objectifSpecifique->save();

            // Envoyer notification au propriétaire avec message détaillé
            Log::info('📧 Envoi notification OSP au propriétaire', [
                'owner_id' => $this->newOSP['owner_id'],
                'osp_id' => $objectifSpecifique->id,
                'osp_libelle' => $objectifSpecifique->libelle,
                'os_id' => $this->selectedObjectifStrategique->id
            ]);
            
            $context = [
                'pilier_name' => $this->pilier->libelle,
                'os_name' => $this->selectedObjectifStrategique->libelle
            ];
            
            $detailedMessage = $this->createDetailedNotificationMessage(
                'assigned', 
                'objectif_specifique', 
                $objectifSpecifique->libelle, 
                $context
            );
            
            $notificationSent = $this->sendNotification(
                $this->newOSP['owner_id'],
                'objectif_specifique_assigned',
                '📋 Nouvel Objectif Spécifique assigné',
                $detailedMessage,
                ['objectif_id' => $objectifSpecifique->id, 'os_id' => $this->selectedObjectifStrategique->id]
            );
            
            if ($notificationSent) {
                Log::info('✅ Notification OSP envoyée avec succès au propriétaire', [
                    'owner_id' => $this->newOSP['owner_id'],
                    'osp_id' => $objectifSpecifique->id
                ]);
            } else {
                Log::warning('⚠️ Échec de l\'envoi de la notification OSP', [
                    'owner_id' => $this->newOSP['owner_id'],
                    'osp_id' => $objectifSpecifique->id
                ]);
            }

            $this->selectedObjectifStrategique->updateTauxAvancement();
            $this->closeCreateOSPModal();
            $this->dispatch('toast', 'success', 'Objectif Spécifique créé avec succès');
            $this->dispatch('refreshComponent');

        } catch (\Exception $e) {
            Log::error('❌ Erreur création Objectif Spécifique', ['error' => $e->getMessage()]);
            $this->dispatch('toast', 'error', 'Erreur lors de la création de l\'objectif spécifique');
        }
    }


    // Méthodes de suppression
    public function deleteObjectifStrategique($objectifStrategiqueId)
    {
        try {
            Log::info('🗑️ Demande de suppression Objectif Stratégique', [
                'os_id' => $objectifStrategiqueId,
                'user_id' => Auth::id()
            ]);

            $objectifStrategique = ObjectifStrategique::findOrFail($objectifStrategiqueId);

            if (!$this->canDeleteObjectifStrategique($objectifStrategique)) {
                Log::warning('🚫 Permission refusée pour supprimer OS', ['user_id' => Auth::id(), 'os_id' => $objectifStrategiqueId]);
                $this->dispatch('toast', 'error', 'Permission refusée ou objectif lié');
                return;
            }

            $objectifStrategique->delete();
            $this->pilier->updateTauxAvancement();
            $this->dispatch('toast', 'success', 'Objectif Stratégique supprimé avec succès');
            $this->dispatch('refreshComponent');
            Log::info('✅ Objectif Stratégique supprimé', ['os_id' => $objectifStrategiqueId]);

        } catch (\Exception $e) {
            Log::error('❌ Erreur suppression Objectif Stratégique', ['error' => $e->getMessage(), 'os_id' => $objectifStrategiqueId]);
            $this->dispatch('toast', 'error', 'Erreur lors de la suppression');
        }
    }

    public function deleteObjectifSpecifique($objectifSpecifiqueId)
    {
        try {
            Log::info('🗑️ Demande de suppression Objectif Spécifique', [
                'osp_id' => $objectifSpecifiqueId,
                'user_id' => Auth::id()
            ]);

            $objectifSpecifique = ObjectifSpecifique::findOrFail($objectifSpecifiqueId);

            if (!$this->canDeleteObjectifSpecifique($objectifSpecifique)) {
                Log::warning('🚫 Permission refusée pour supprimer OSP', ['user_id' => Auth::id(), 'osp_id' => $objectifSpecifiqueId]);
                $this->dispatch('toast', 'error', 'Permission refusée ou objectif lié');
                return;
            }

            $objectifSpecifique->delete();
            $this->selectedObjectifStrategique->updateTauxAvancement();
            $this->dispatch('toast', 'success', 'Objectif Spécifique supprimé avec succès');
            $this->dispatch('refreshComponent');
            Log::info('✅ Objectif Spécifique supprimé', ['osp_id' => $objectifSpecifiqueId]);

        } catch (\Exception $e) {
            Log::error('❌ Erreur suppression Objectif Spécifique', ['error' => $e->getMessage(), 'osp_id' => $objectifSpecifiqueId]);
            $this->dispatch('toast', 'error', 'Erreur lors de la suppression');
        }
    }




    /**
     * Mise à jour rapide de la progression d'une sous-action via le slider
     */
    
    /**
     * Mise à jour optimisée du taux d'avancement d'un Objectif Spécifique
     * Note: La progression est maintenant gérée directement dans le modèle ObjectifSpecifique
     */
    private function updateOSPProgress($objectifSpecifique)
    {
        // La progression est maintenant gérée directement dans le modèle
        // Cette méthode est conservée pour compatibilité mais ne fait plus rien
        // car la progression est gérée directement par le modèle ObjectifSpecifique
    }

    /**
     * Mise à jour optimisée du taux d'avancement d'un Objectif Stratégique
     */
    private function updateOSProgress($objectifStrategique)
    {
        try {
            // Calculer le taux d'avancement basé sur les objectifs spécifiques
            $objectifsSpecifiques = $objectifStrategique->objectifsSpecifiques;
            if ($objectifsSpecifiques->count() > 0) {
                $totalProgress = $objectifsSpecifiques->sum('taux_avancement');
                $averageProgress = $totalProgress / $objectifsSpecifiques->count();
                
                $objectifStrategique->taux_avancement = round($averageProgress, 2);
                $objectifStrategique->save();
                
                Log::info('✅ Taux d\'avancement OS mis à jour', [
                    'os_id' => $objectifStrategique->id,
                    'new_progress' => $objectifStrategique->taux_avancement
                ]);
            }
        } catch (\Exception $e) {
            Log::warning('⚠️ Erreur mise à jour OS', ['error' => $e->getMessage(), 'os_id' => $objectifStrategique->id]);
        }
    }

    /**
     * Mise à jour optimisée du taux d'avancement d'un Pilier
     */
    private function updatePilierProgress($pilier)
    {
        try {
            // Calculer le taux d'avancement basé sur les objectifs stratégiques
            $objectifsStrategiques = $pilier->objectifsStrategiques;
            if ($objectifsStrategiques->count() > 0) {
                $totalProgress = $objectifsStrategiques->sum('taux_avancement');
                $averageProgress = $totalProgress / $objectifsStrategiques->count();
                
                $pilier->taux_avancement = round($averageProgress, 2);
                $pilier->save();
                
                Log::info('✅ Taux d\'avancement Pilier mis à jour', [
                    'pilier_id' => $pilier->id,
                    'new_progress' => $pilier->taux_avancement
                ]);
            }
        } catch (\Exception $e) {
            Log::warning('⚠️ Erreur mise à jour Pilier', ['error' => $e->getMessage(), 'pilier_id' => $pilier->id]);
        }
    }


    // Permissions
    public function canCreateObjectifStrategique()
    {
        $user = Auth::user();
        $isAdmin = method_exists($user, 'isAdminGeneral') && $user->isAdminGeneral();
        
        Log::info('🔐 Vérification permission création OS', [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'is_admin' => $isAdmin,
            'method_exists' => method_exists($user, 'isAdminGeneral')
        ]);
        
        return $isAdmin;
    }

    public function canCreateObjectifSpecifique()
    {
        $user = Auth::user();
        return (method_exists($user, 'isAdminGeneral') && $user->isAdminGeneral()) || 
               ($this->selectedObjectifStrategique && $user->id == $this->selectedObjectifStrategique->owner_id);
    }


    public function canEditObjectifStrategique($objectifStrategique)
    {
        $user = Auth::user();
        return (method_exists($user, 'isAdminGeneral') && $user->isAdminGeneral()) || $user->id == $objectifStrategique->owner_id;
    }

    public function canEditObjectifSpecifique($objectifSpecifique)
    {
        $user = Auth::user();
        return (method_exists($user, 'isAdminGeneral') && $user->isAdminGeneral()) || 
               ($this->selectedObjectifStrategique && $user->id == $this->selectedObjectifStrategique->owner_id) ||
               $user->id == $objectifSpecifique->owner_id;
    }


    public function canDeleteObjectifStrategique($objectifStrategique)
    {
        $user = Auth::user();
        $isAdmin = method_exists($user, 'isAdminGeneral') && $user->isAdminGeneral();
        $isOwner = $user->id == $objectifStrategique->owner_id;
        
        Log::info('🔐 Vérification permission suppression OS', [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'is_admin' => $isAdmin,
            'is_owner' => $isOwner,
            'os_id' => $objectifStrategique->id,
            'os_libelle' => $objectifStrategique->libelle
        ]);
        
        // L'admin peut toujours supprimer
        if ($isAdmin) {
            Log::info('✅ Admin autorisé à supprimer');
            return true;
        }
        
        // Le propriétaire peut supprimer s'il n'y a pas d'objectifs spécifiques
        if ($isOwner) {
            $hasChildren = $objectifStrategique->objectifsSpecifiques()->count() > 0;
            Log::info('🔍 Propriétaire - vérification enfants', ['has_children' => $hasChildren]);
            return !$hasChildren;
        }
        
        Log::info('❌ Permission refusée');
        return false;
    }

    public function canDeleteObjectifSpecifique($objectifSpecifique)
    {
        $user = Auth::user();
        $isAdmin = method_exists($user, 'isAdminGeneral') && $user->isAdminGeneral();
        $isOSOwner = $this->selectedObjectifStrategique && $user->id == $this->selectedObjectifStrategique->owner_id;
        $isOSPOwner = $user->id == $objectifSpecifique->owner_id;
        
        Log::info('🔐 Vérification permission suppression OSP', [
            'user_id' => $user->id,
            'is_admin' => $isAdmin,
            'is_os_owner' => $isOSOwner,
            'is_osp_owner' => $isOSPOwner,
            'osp_id' => $objectifSpecifique->id
        ]);
        
        // L'admin peut toujours supprimer
        if ($isAdmin) {
            return true;
        }
        
        // Le propriétaire de l'OS parent ou de l'OSP peut supprimer
        if ($isOSOwner || $isOSPOwner) {
            // Plus besoin de vérifier les enfants car il n'y a plus d'Actions
            return true;
        }
        
        return false;
    }


    // Utilitaires
    private function updateBreadcrumb()
    {
        $this->breadcrumb = [];
        
        // Vérification de sécurité pour le pilier
        if (!$this->pilier) {
            Log::warning('⚠️ Pilier non défini lors de la construction du breadcrumb');
            return;
        }
        
        // Premier niveau : Pilier
        $this->breadcrumb[] = [
            'code' => $this->pilier->code,
            'label' => $this->pilier->libelle,
            'action' => 'retourVersPilier'
        ];
        
        // Deuxième niveau : Objectif Stratégique
        if ($this->selectedObjectifStrategique && $this->pilier) {
            $this->breadcrumb[] = [
                'code' => $this->pilier->code . '.' . $this->selectedObjectifStrategique->code,
                'label' => $this->selectedObjectifStrategique->libelle,
                'action' => 'retourVersObjectifStrategique'
            ];
        }
        
        // Troisième niveau : Objectif Spécifique
        if ($this->selectedObjectifSpecifique && $this->selectedObjectifStrategique && $this->pilier) {
            $this->breadcrumb[] = [
                'code' => $this->pilier->code . '.' . $this->selectedObjectifStrategique->code . '.' . $this->selectedObjectifSpecifique->code,
                'label' => $this->selectedObjectifSpecifique->libelle,
                'action' => 'retourVersObjectifSpecifique'
            ];
        }
        
        Log::info('🔗 Breadcrumb mis à jour', [
            'breadcrumb_count' => count($this->breadcrumb),
            'pilier_id' => $this->pilier->id ?? 'N/A',
            'os_id' => $this->selectedObjectifStrategique->id ?? 'N/A',
            'osp_id' => $this->selectedObjectifSpecifique->id ?? 'N/A'
        ]);
    }

    private function sendNotification($userId, $type, $title, $message, $data = [])
    {
        try {
            $notificationId = DB::table('notifications')->insertGetId([
                'user_id' => $userId,
                'type' => $type,
                'title' => $title,
                'message' => $message,
                'data' => json_encode($data),
                'read_at' => null,
                'priority' => 'normal',
                'channel' => 'database',
                'created_at' => now(),
                'updated_at' => now()
            ]);

            Log::info('✅ Notification envoyée avec succès', [
                'notification_id' => $notificationId,
                'user_id' => $userId,
                'type' => $type,
                'title' => $title,
                'message' => $message
            ]);
            
            return true;

        } catch (\Exception $e) {
            Log::error('❌ Erreur envoi notification', [
                'error' => $e->getMessage(),
                'user_id' => $userId,
                'type' => $type,
                'title' => $title
            ]);
            
            return false;
        }
    }

    // Méthode pour créer des messages de notification détaillés
    private function createDetailedNotificationMessage($action, $elementType, $elementName, $context = [])
    {
        $currentUser = Auth::user();
        $userName = $currentUser->name;
        
        // Fonction helper pour sécuriser l'accès aux clés du contexte
        $safeGet = function($key, $default = '') use ($context) {
            return $context[$key] ?? $default;
        };
        
        $messages = [
            'created' => [
                'objectif_strategique' => "🎯 **{$userName}** vient de créer l'Objectif Stratégique **'{$elementName}'** dans le Pilier **'{$safeGet('pilier_name', 'N/A')}'**",
                'objectif_specifique' => "📋 **{$userName}** vient de créer l'Objectif Spécifique **'{$elementName}'** dans l'Objectif Stratégique **'{$safeGet('os_name', 'N/A')}'** du Pilier **'{$safeGet('pilier_name', 'N/A')}'**",
            ],
            'assigned' => [
                'objectif_strategique' => "🎯 **{$userName}** vient de vous assigner l'Objectif Stratégique **'{$elementName}'** dans le Pilier **'{$safeGet('pilier_name', 'N/A')}'**",
                'objectif_specifique' => "📋 **{$userName}** vient de vous assigner l'Objectif Spécifique **'{$elementName}'** dans l'Objectif Stratégique **'{$safeGet('os_name', 'N/A')}'** du Pilier **'{$safeGet('pilier_name', 'N/A')}'**",
            ],
            'updated' => [
                'objectif_strategique' => "🔄 **{$userName}** vient de modifier l'Objectif Stratégique **'{$elementName}'** dans le Pilier **'{$safeGet('pilier_name', 'N/A')}'**",
                'objectif_specifique' => "🔄 **{$userName}** vient de modifier l'Objectif Spécifique **'{$elementName}'** dans l'Objectif Stratégique **'{$safeGet('os_name', 'N/A')}'** du Pilier **'{$safeGet('pilier_name', 'N/A')}'**",
            ],
            'deleted' => [
                'objectif_strategique' => "🗑️ **{$userName}** vient de supprimer l'Objectif Stratégique **'{$elementName}'** du Pilier **'{$safeGet('pilier_name', 'N/A')}'**",
                'objectif_specifique' => "🗑️ **{$userName}** vient de supprimer l'Objectif Spécifique **'{$elementName}'** de l'Objectif Stratégique **'{$safeGet('os_name', 'N/A')}'** du Pilier **'{$safeGet('pilier_name', 'N/A')}'**",
            ]
        ];
        
        return $messages[$action][$elementType] ?? "**{$userName}** a effectué une action sur **'{$elementName}'**";
    }

    private function resetSelections()
    {
        $this->selectedObjectifStrategique = null;
        $this->selectedObjectifSpecifique = null;
    }

    private function resetForms()
    {
        $this->resetNewOSForm();
        $this->resetNewOSPForm();
    }

    private function resetNewOSForm()
    {
        $this->newOS = [
            'code' => '',
            'libelle' => '',
            'description' => '',
            'owner_id' => ''
        ];
    }

    private function resetNewOSPForm()
    {
        $this->newOSP = [
            'code' => '',
            'libelle' => '',
            'description' => '',
            'owner_id' => ''
        ];
    }


    public function render()
    {
        $users = User::orderBy('name')->get();
        
        // Log pour déboguer
        $user = Auth::user();
        $isAdmin = method_exists($user, 'isAdminGeneral') ? $user->isAdminGeneral() : false;
        
        Log::info('🎨 Rendu du composant PilierHierarchiqueV2', [
            'pilier_id' => $this->pilier?->id,
            'pilier_libelle' => $this->pilier?->libelle,
            'current_view' => $this->currentView,
            'user_id' => $user->id,
            'user_name' => $user->name,
            'is_admin' => $isAdmin,
            'method_exists' => method_exists($user, 'isAdminGeneral'),
            'permissions' => [
                'can_create_os' => $this->canCreateObjectifStrategique(),
                'can_create_osp' => $this->canCreateObjectifSpecifique(),
            ]
        ]);
        
        return view('livewire.pilier-hierarchique-v2.index', [
            'pilier' => $this->pilier,
            'objectifsStrategiques' => $this->pilier ? $this->pilier->objectifsStrategiques : collect(),
            'canCreateOS' => fn() => $this->canCreateObjectifStrategique(),
            'canEditOS' => fn($os) => $this->canEditObjectifStrategique($os),
            'canDeleteOS' => fn($os) => $this->canDeleteObjectifStrategique($os),
            'canCreateOSP' => fn() => $this->canCreateObjectifSpecifique(),
            'canEditOSP' => fn($osp) => $this->canEditObjectifSpecifique($osp),
            'canDeleteOSP' => fn($osp) => $this->canDeleteObjectifSpecifique($osp),
            'users' => User::all(), // Ajout de la liste des utilisateurs
        ]);
    }

    /**
     * Mise à jour de la progression d'un Objectif Spécifique
     */
    public function updateOSPProgress($objectifSpecifiqueId, $newProgress)
    {
        try {
            // Validation des paramètres
            if (!is_numeric($newProgress) || $newProgress < 0 || $newProgress > 100) {
                $this->dispatch('toast', 'error', 'Valeur de progression invalide (0-100)');
                return;
            }

            // Vérifier les permissions
            $objectifSpecifique = ObjectifSpecifique::findOrFail($objectifSpecifiqueId);
            if (!$this->canEditObjectifSpecifique($objectifSpecifique)) {
                $this->dispatch('toast', 'error', 'Permission refusée');
                return;
            }

            // Mettre à jour la progression
            $objectifSpecifique->taux_avancement = $newProgress;
            
            // Gestion de la date de réalisation
            if ($newProgress >= 100) {
                if (!$objectifSpecifique->date_realisation) {
                    $objectifSpecifique->date_realisation = now();
                }
            } else {
                $objectifSpecifique->date_realisation = null;
            }
            
            $objectifSpecifique->save();

            // Propager la progression vers les parents
            $objectifSpecifique->updateTauxAvancement();

            // Émettre l'événement pour mettre à jour les cercles de progression
            $this->dispatch('progress-updated', [
                'osp_progress' => $objectifSpecifique->taux_avancement,
                'os_progress' => $objectifSpecifique->objectifStrategique ? $objectifSpecifique->objectifStrategique->taux_avancement : null,
                'pilier_progress' => $objectifSpecifique->objectifStrategique && $objectifSpecifique->objectifStrategique->pilier ? $objectifSpecifique->objectifStrategique->pilier->taux_avancement : null
            ]);

            $this->dispatch('toast', 'success', 'Progression mise à jour avec succès');
            $this->dispatch('refreshComponent');

        } catch (\Exception $e) {
            Log::error('❌ Erreur mise à jour progression OSP', [
                'error' => $e->getMessage(),
                'objectif_specifique_id' => $objectifSpecifiqueId
            ]);
            
            $this->dispatch('toast', 'error', 'Erreur : ' . $e->getMessage());
        }
    }

    // Propriétés pour l'édition d'objectif stratégique
    public $editingObjectifStrategique = null;
    public $editOSCode = '';
    public $editOSLibelle = '';
    public $editOSDescription = '';
    public $editOSOwnerId = '';

}
