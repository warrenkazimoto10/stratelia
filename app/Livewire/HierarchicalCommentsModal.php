<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Comment;
use App\Models\CommentAttachment;
use App\Models\User;
use App\Models\Pilier;
use App\Models\ObjectifStrategique;
use App\Models\ObjectifSpecifique;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class HierarchicalCommentsModal extends Component
{
    use WithFileUploads;

    public $showModal = false;
    public $element = null;
    public $elementType = null;
    public $elementId = null;
    public $newComment = '';
    public $comments = [];
    public $hierarchyOwners = [];
    public $isLoading = false;
    public $uploadedFiles = [];
    public $tempFiles = [];

    protected $listeners = [
        'openHierarchicalCommentsModal' => 'openModal',
        'refreshComments' => 'loadComments'
    ];

    public function mount()
    {
        Log::info('🔍 [DEBUG] HierarchicalCommentsModal::mount appelé');
        $this->resetState();
        
        // Test: ouvrir le modal par défaut pour vérifier s'il fonctionne
        // $this->showModal = true;
    }

    public function openModal($elementType, $elementId)
    {
        Log::info('🔍 [DEBUG] HierarchicalCommentsModal::openModal appelé', [
            'elementType' => $elementType,
            'elementId' => $elementId
        ]);
        
        try {
            $this->isLoading = true;
            $this->elementType = $elementType;
            $this->elementId = $elementId;
            
            // Charger l'élément avec toutes les relations nécessaires
            $this->element = $this->loadElement($elementType, $elementId);
            
            if (!$this->element) {
                throw new \Exception("Élément non trouvé: {$elementType} ID {$elementId}");
            }

            // Construire la hiérarchie des owners selon les règles
            $this->buildHierarchyOwners();
            
            // Charger les commentaires
            $this->loadComments();
            
            $this->showModal = true;
            
            Log::info('Modal de commentaires hiérarchiques ouvert', [
                'element_type' => $elementType,
                'element_id' => $elementId,
                'user_id' => Auth::id()
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'ouverture du modal de commentaires', [
                'error' => $e->getMessage(),
                'element_type' => $elementType,
                'element_id' => $elementId
            ]);
            
            $this->addError('error', 'Erreur lors du chargement des commentaires: ' . $e->getMessage());
        } finally {
            $this->isLoading = false;
        }
    }

    private function loadElement($elementType, $elementId)
    {
        switch ($elementType) {
            case 'pilier':
                return Pilier::with(['owner', 'objectifsStrategiques.owner'])->find($elementId);
            case 'objectif_strategique':
                return ObjectifStrategique::with([
                    'owner', 
                    'pilier.owner',
                    'objectifsSpecifiques.owner'
                ])->find($elementId);
            case 'objectif_specifique':
                return ObjectifSpecifique::with([
                    'owner',
                    'objectifStrategique.owner',
                    'objectifStrategique.pilier.owner'
                ])->find($elementId);
            default:
                return null;
        }
    }

    private function buildHierarchyOwners()
    {
        $this->hierarchyOwners = [];
        $currentUser = Auth::user();

        // Règles de hiérarchie selon le type d'élément
        switch ($this->elementType) {
            case 'pilier':
                // Pilier: Owner du pilier + Admins
                if ($this->element->owner) {
                    $this->hierarchyOwners[] = [
                        'level' => 'Pilier',
                        'code' => $this->element->code,
                        'name' => $this->element->libelle,
                        'user' => $this->element->owner,
                        'color' => 'primary'
                    ];
                }
                break;

            case 'objectif_strategique':
                // Objectif Stratégique: Owner de l'OS + Owner du pilier parent + Admins
                if ($this->element->owner) {
                    $this->hierarchyOwners[] = [
                        'level' => 'Objectif Stratégique',
                        'code' => $this->element->code,
                        'name' => $this->element->libelle,
                        'user' => $this->element->owner,
                        'color' => 'info'
                    ];
                }
                if ($this->element->pilier && $this->element->pilier->owner) {
                    $this->hierarchyOwners[] = [
                        'level' => 'Pilier Parent',
                        'code' => $this->element->pilier->code,
                        'name' => $this->element->pilier->libelle,
                        'user' => $this->element->pilier->owner,
                        'color' => 'primary'
                    ];
                }
                break;

            case 'objectif_specifique':
                // Objectif Spécifique: Owner de l'OSP + Owner de l'OS parent + Admins
                if ($this->element->owner) {
                    $this->hierarchyOwners[] = [
                        'level' => 'Objectif Spécifique',
                        'code' => $this->element->code,
                        'name' => $this->element->libelle,
                        'user' => $this->element->owner,
                        'color' => 'success'
                    ];
                }
                if ($this->element->objectifStrategique && $this->element->objectifStrategique->owner) {
                    $this->hierarchyOwners[] = [
                        'level' => 'Objectif Stratégique Parent',
                        'code' => $this->element->objectifStrategique->code,
                        'name' => $this->element->objectifStrategique->libelle,
                        'user' => $this->element->objectifStrategique->owner,
                        'color' => 'info'
                    ];
                }
                break;

                break;
        }

        // Ajouter les admins généraux
        $admins = $this->getAdminGenerals();
        foreach ($admins as $admin) {
            if (!$this->isUserInHierarchy($admin->id)) {
                $this->hierarchyOwners[] = [
                    'level' => 'Administrateur',
                    'code' => 'ADMIN',
                    'name' => 'Administrateur Général',
                    'user' => $admin,
                    'color' => 'danger',
                    'is_admin' => true
                ];
            }
        }
    }

    private function getAdminGenerals()
    {
        return User::whereHas('role', function($query) {
            $query->where('nom', 'admin_general');
        })->get();
    }

    private function isUserInHierarchy($userId)
    {
        foreach ($this->hierarchyOwners as $owner) {
            if ($owner['user'] && $owner['user']->id === $userId) {
                return true;
            }
        }
        return false;
    }

    public function loadComments()
    {
        if (!$this->element) return;

        $this->comments = $this->element->commentsLatest()
            ->with(['user', 'attachments'])
            ->get()
            ->map(function ($comment) {
                return [
                    'id' => $comment->id,
                    'content' => $comment->content,
                    'user_name' => $comment->user->name,
                    'user_id' => $comment->user->id,
                    'created_at' => $comment->formatted_created_at,
                    'is_own_comment' => $comment->user_id === Auth::id(),
                    'attachments' => $comment->attachments->map(function ($attachment) {
                        return [
                            'id' => $attachment->id,
                            'filename' => $attachment->original_filename,
                            'url' => $attachment->url,
                            'size' => $attachment->formatted_size,
                            'is_document' => $attachment->is_document,
                            'is_image' => $attachment->is_image
                        ];
                    })
                ];
            });
    }

    public function addComment()
    {
        $currentUser = Auth::user();
        
        if (!$this->canComment()) {
            $this->addError('error', 'Vous n\'avez pas l\'autorisation de commenter sur cet élément.');
            return;
        }

        if (empty(trim($this->newComment)) && empty($this->tempFiles)) {
            $this->addError('error', 'Veuillez saisir un commentaire ou joindre un fichier.');
            return;
        }

        try {
            // Créer le commentaire
            $comment = Comment::create([
                'content' => $this->newComment,
                'user_id' => $currentUser->id,
                'commentable_type' => $this->getModelClass(),
                'commentable_id' => $this->elementId
            ]);

            // Traiter les fichiers uploadés
            if (!empty($this->tempFiles)) {
                foreach ($this->tempFiles as $file) {
                    $this->processUploadedFile($file, $comment);
                }
            }

            // Recharger les commentaires
            $this->loadComments();
            
            // Réinitialiser le formulaire
            $this->newComment = '';
            $this->tempFiles = [];
            $this->uploadedFiles = [];

            Log::info('Commentaire ajouté avec succès', [
                'comment_id' => $comment->id,
                'element_type' => $this->elementType,
                'element_id' => $this->elementId,
                'user_id' => $currentUser->id
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'ajout du commentaire', [
                'error' => $e->getMessage(),
                'element_type' => $this->elementType,
                'element_id' => $this->elementId
            ]);
            
            $this->addError('error', 'Erreur lors de l\'ajout du commentaire: ' . $e->getMessage());
        }
    }

    private function getModelClass()
    {
        switch ($this->elementType) {
            case 'pilier':
                return Pilier::class;
            case 'objectif_strategique':
                return ObjectifStrategique::class;
            case 'objectif_specifique':
                return ObjectifSpecifique::class;
            default:
                return null;
        }
    }

    private function processUploadedFile($file, $comment)
    {
        try {
            $originalName = $file->getClientOriginalName();
            $extension = $file->getClientOriginalExtension();
            $filename = Str::uuid() . '.' . $extension;
            $path = $file->storeAs('comment-attachments', $filename, 'public');

            CommentAttachment::create([
                'comment_id' => $comment->id,
                'filename' => $filename,
                'original_filename' => $originalName,
                'file_path' => $path,
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
                'file_extension' => $extension,
                'file_type' => $this->getFileType($file->getMimeType())
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur lors du traitement du fichier', [
                'error' => $e->getMessage(),
                'filename' => $file->getClientOriginalName()
            ]);
            throw $e;
        }
    }

    /**
     * Détermine le type de fichier basé sur le MIME type
     */
    private function getFileType($mimeType)
    {
        if (str_starts_with($mimeType, 'image/')) {
            return 'image';
        } elseif (str_starts_with($mimeType, 'application/pdf')) {
            return 'pdf';
        } elseif (str_contains($mimeType, 'word')) {
            return 'word';
        } elseif (str_contains($mimeType, 'excel') || str_contains($mimeType, 'spreadsheet')) {
            return 'excel';
        } else {
            return 'document';
        }
    }

    public function updatedUploadedFiles()
    {
        $this->validate([
            'uploadedFiles.*' => 'file|max:10240|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png,gif'
        ]);

        foreach ($this->uploadedFiles as $file) {
            $this->tempFiles[] = $file;
        }
        
        $this->uploadedFiles = [];
    }

    public function removeTempFile($index)
    {
        if (isset($this->tempFiles[$index])) {
            unset($this->tempFiles[$index]);
            $this->tempFiles = array_values($this->tempFiles);
        }
    }

    public function canComment()
    {
        if (!$this->element || !Auth::check()) return false;

        $currentUser = Auth::user();

        // L'admin général peut toujours commenter
        if ($currentUser && $currentUser->role && $currentUser->role->nom === 'admin_general') {
            return true;
        }

        // Vérifier si l'utilisateur actuel est un owner dans la hiérarchie
        $currentUserId = $currentUser->id;
        
        foreach ($this->hierarchyOwners as $owner) {
            if ($owner['user'] && $owner['user']->id === $currentUserId) {
                return true;
            }
        }

        return false;
    }

    public function closeModal()
    {
        $this->resetState();
    }

    private function resetState()
    {
        $this->showModal = false;
        $this->element = null;
        $this->elementType = null;
        $this->elementId = null;
        $this->newComment = '';
        $this->comments = [];
        $this->hierarchyOwners = [];
        $this->isLoading = false;
        $this->uploadedFiles = [];
        $this->tempFiles = [];
        $this->resetErrorBag();
    }

    public function render()
    {
        return view('livewire.hierarchical-comments-modal');
    }
}