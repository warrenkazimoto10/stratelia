<div>
    @if($showModal)
    <div class="modal fade show" style="display: block; z-index: 10000;" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <!-- Header du Modal -->
                <div class="modal-header bg-primary text-white">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <i class="fas fa-comments fs-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title mb-0">
                                <strong>Discussion Hiérarchique</strong>
                            </h5>
                            @if($element)
                                <small class="text-white-75">
                                    {{ ucfirst(str_replace('_', ' ', $elementType)) }}: {{ $element->code }} - {{ $element->libelle }}
                                </small>
                            @endif
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" wire:click="closeModal"></button>
                </div>

                <!-- Contenu du Modal -->
                <div class="modal-body">
                    @if($isLoading)
                        <div class="d-flex justify-content-center align-items-center py-5">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Chargement...</span>
                            </div>
                            <span class="ms-3">Chargement des commentaires...</span>
                        </div>
                    @else
                        <div class="row">
                            <!-- Colonne de gauche - Participants -->
                            <div class="col-md-4">
                                <h6 class="mb-3">
                                    <i class="fas fa-users me-2"></i>
                                    Participants
                                </h6>
                                
                                @if(!empty($hierarchyOwners))
                                    <div class="list-group">
                                        @foreach($hierarchyOwners as $owner)
                                            <div class="list-group-item">
                                                <div class="d-flex align-items-center">
                                                    <div class="participant-avatar bg-{{ $owner['color'] }} me-3">
                                                        {{ substr($owner['user']->name ?? 'A', 0, 1) }}
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-1">{{ $owner['user']->name ?? 'Non assigné' }}</h6>
                                                        <small class="text-muted">{{ $owner['level'] }}</small>
                                                        @if(isset($owner['is_admin']))
                                                            <span class="badge bg-danger ms-1">Admin</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-muted">Aucun participant trouvé</p>
                                @endif
                            </div>

                            <!-- Colonne de droite - Commentaires -->
                            <div class="col-md-8">
                                <h6 class="mb-3">
                                    <i class="fas fa-comments me-2"></i>
                                    Commentaires
                                </h6>
                                
                                @if(!empty($comments))
                                    <div class="comments-container" style="max-height: 400px; overflow-y: auto;">
                                        @foreach($comments as $comment)
                                            <div class="card mb-3 {{ $comment['is_own_comment'] ? 'border-primary' : '' }}">
                                                <div class="card-header py-2">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div>
                                                            <strong>{{ $comment['user_name'] }}</strong>
                                                            @if($comment['is_own_comment'])
                                                                <span class="badge bg-primary ms-2">Vous</span>
                                                            @endif
                                                        </div>
                                                        <small class="text-muted">{{ $comment['created_at'] }}</small>
                                                    </div>
                                                </div>
                                                <div class="card-body py-2">
                                                    @if($comment['content'])
                                                        <p class="mb-2">{{ $comment['content'] }}</p>
                                                    @endif
                                                    
                                                    @if(!empty($comment['attachments']))
                                                        <div class="attachments">
                                                            <h6 class="text-sm mb-2">
                                                                <i class="fas fa-paperclip me-1"></i>
                                                                Pièces jointes
                                                            </h6>
                                                            <div class="row g-2">
                                                                @foreach($comment['attachments'] as $attachment)
                                                                    <div class="col-md-6">
                                                                        <div class="file-item">
                                                                            <div class="d-flex align-items-center">
                                                                                <div class="me-2">
                                                                                    @if($attachment['is_document'])
                                                                                        <i class="fas fa-file-alt text-primary file-icon"></i>
                                                                                    @elseif($attachment['is_image'])
                                                                                        <i class="fas fa-image text-success file-icon"></i>
                                                                                    @else
                                                                                        <i class="fas fa-file text-secondary file-icon"></i>
                                                                                    @endif
                                                                                </div>
                                                                                <div class="flex-grow-1">
                                                                                    <div class="text-sm font-weight-bold">{{ $attachment['filename'] }}</div>
                                                                                    <small class="text-muted">{{ $attachment['size'] }}</small>
                                                                                </div>
                                                                                <div>
                                                                                    <a href="{{ $attachment['url'] }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                                                        <i class="fas fa-download"></i>
                                                                                    </a>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="text-center py-5">
                                        <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">Aucun commentaire</h5>
                                        <p class="text-muted">Soyez le premier à commenter sur cet élément.</p>
                                    </div>
                                @endif

                                <!-- Zone de saisie -->
                                @if($this->canComment())
                                    <div class="border-top pt-3 mt-3">
                                        <form wire:submit.prevent="addComment">
                                            <div class="mb-3">
                                                <label for="newComment" class="form-label">Votre commentaire</label>
                                                <textarea 
                                                    wire:model="newComment" 
                                                    class="form-control" 
                                                    id="newComment" 
                                                    rows="3" 
                                                    placeholder="Tapez votre commentaire ici..."></textarea>
                                            </div>

                                            <!-- Upload de fichiers -->
                                            <div class="mb-3">
                                                <label for="uploadedFiles" class="form-label">
                                                    <i class="fas fa-paperclip me-1"></i>
                                                    Joindre des fichiers (PDF, Word, Excel, Images)
                                                </label>
                                                <input 
                                                    type="file" 
                                                    wire:model="uploadedFiles" 
                                                    class="form-control" 
                                                    id="uploadedFiles" 
                                                    multiple 
                                                    accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.gif">
                                                <div class="form-text">Taille maximale: 10MB par fichier</div>
                                            </div>

                                            <!-- Fichiers temporaires -->
                                            @if(!empty($tempFiles))
                                                <div class="mb-3">
                                                    <h6 class="text-sm">Fichiers à joindre:</h6>
                                                    <div class="row g-2">
                                                        @foreach($tempFiles as $index => $file)
                                                            <div class="col-md-6">
                                                                <div class="d-flex align-items-center p-2 bg-light rounded">
                                                                    <i class="fas fa-file me-2"></i>
                                                                    <span class="flex-grow-1 text-sm">{{ $file->getClientOriginalName() }}</span>
                                                                    <button 
                                                                        type="button" 
                                                                        class="btn btn-sm btn-outline-danger"
                                                                        wire:click="removeTempFile({{ $index }})">
                                                                        <i class="fas fa-times"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif

                                            <div class="d-flex justify-content-between align-items-center">
                                                <div class="text-muted">
                                                    <small>
                                                        <i class="fas fa-info-circle me-1"></i>
                                                        Seuls les participants à la hiérarchie peuvent commenter
                                                    </small>
                                                </div>
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="fas fa-paper-plane me-2"></i>
                                                    Envoyer
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                @else
                                    <div class="border-top pt-3 mt-3 text-center">
                                        <div class="alert alert-warning mb-0">
                                            <i class="fas fa-lock me-2"></i>
                                            Vous n'avez pas l'autorisation de commenter sur cet élément.
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Overlay -->
    <div class="modal-backdrop fade show"></div>
    @endif
</div>
