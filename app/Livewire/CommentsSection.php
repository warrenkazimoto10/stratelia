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
use Illuminate\Support\Str;

class CommentsSection extends Component
{
    use WithFileUploads;

    public $model;
    public $newComment = '';
    public $comments = [];
    public $hierarchyOwners = [];
    public $isLoading = false;
    public $uploadedFiles = [];
    public $tempFiles = [];

    protected $listeners = [
        'refreshComments' => 'loadComments'
    ];

    public function mount($model)
    {
        $this->model = $model;
        $this->buildHierarchyOwners();
        $this->loadComments();
    }

    private function buildHierarchyOwners()
    {
        $this->hierarchyOwners = [];
        $currentUser = Auth::user();

        // Déterminer le type d'élément
        $elementType = $this->getElementType();
        
        // Règles de hiérarchie selon le type d'élément
        switch ($elementType) {
            case 'pilier':
                if ($this->model->owner) {
                    $this->hierarchyOwners[] = [
                        'level' => 'Pilier',
                        'code' => $this->model->code,
                        'name' => $this->model->libelle,
                        'user' => $this->model->owner,
                        'color' => 'primary'
                    ];
                }
                break;

            case 'objectif_strategique':
                if ($this->model->owner) {
                    $this->hierarchyOwners[] = [
                        'level' => 'Objectif Stratégique',
                        'code' => $this->model->code,
                        'name' => $this->model->libelle,
                        'user' => $this->model->owner,
                        'color' => 'info'
                    ];
                }
                if ($this->model->pilier && $this->model->pilier->owner) {
                    $this->hierarchyOwners[] = [
                        'level' => 'Pilier Parent',
                        'code' => $this->model->pilier->code,
                        'name' => $this->model->pilier->libelle,
                        'user' => $this->model->pilier->owner,
                        'color' => 'primary'
                    ];
                }
                break;

            case 'objectif_specifique':
                if ($this->model->owner) {
                    $this->hierarchyOwners[] = [
                        'level' => 'Objectif Spécifique',
                        'code' => $this->model->code,
                        'name' => $this->model->libelle,
                        'user' => $this->model->owner,
                        'color' => 'success'
                    ];
                }
                if ($this->model->objectifStrategique && $this->model->objectifStrategique->owner) {
                    $this->hierarchyOwners[] = [
                        'level' => 'Objectif Stratégique Parent',
                        'code' => $this->model->objectifStrategique->code,
                        'name' => $this->model->objectifStrategique->libelle,
                        'user' => $this->model->objectifStrategique->owner,
                        'color' => 'info'
                    ];
                }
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

    private function getElementType()
    {
        if ($this->model instanceof Pilier) {
            return 'pilier';
        } elseif ($this->model instanceof ObjectifStrategique) {
            return 'objectif_strategique';
        } elseif ($this->model instanceof ObjectifSpecifique) {
            return 'objectif_specifique';
        }
        return null;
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
        if (!$this->model) return;

        $this->comments = $this->model->commentsLatest()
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
                'commentable_type' => get_class($this->model),
                'commentable_id' => $this->model->id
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

            // Émettre un événement pour mettre à jour d'autres composants
            $this->dispatch('comment-added');

        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'ajout du commentaire', [
                'error' => $e->getMessage(),
                'model_type' => get_class($this->model),
                'model_id' => $this->model->id
            ]);
            
            $this->addError('error', 'Erreur lors de l\'ajout du commentaire: ' . $e->getMessage());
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
        if (!$this->model || !Auth::check()) return false;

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

    public function render()
    {
        return view('livewire.comments-section');
    }
}
