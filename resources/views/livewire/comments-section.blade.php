<div class="comments-section">
    @if($isLoading)
        <div class="d-flex justify-content-center align-items-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Chargement...</span>
            </div>
            <span class="ms-3">Chargement des commentaires...</span>
        </div>
    @else
        <!-- Liste des commentaires -->
        @if(!empty($comments))
            <div class="comments-list mb-4" style="max-height: 500px; overflow-y: auto;">
                @foreach($comments as $comment)
                    <div class="card mb-3 {{ $comment['is_own_comment'] ? 'border-primary' : 'border-light' }} shadow-sm">
                        <div class="card-header bg-white py-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong class="text-dark">{{ $comment['user_name'] }}</strong>
                                    @if($comment['is_own_comment'])
                                        <span class="badge bg-primary ms-2 small">Vous</span>
                                    @endif
                                </div>
                                <small class="text-muted">{{ $comment['created_at'] }}</small>
                            </div>
                        </div>
                        <div class="card-body py-3">
                            @if($comment['content'])
                                <p class="mb-2 text-dark">{{ $comment['content'] }}</p>
                            @endif
                            
                            @if(!empty($comment['attachments']))
                                <div class="attachments mt-3">
                                    <h6 class="small fw-bold mb-2">
                                        <i class="fas fa-paperclip me-1"></i>
                                        Pièces jointes
                                    </h6>
                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach($comment['attachments'] as $attachment)
                                            <a href="{{ $attachment['url'] }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                                @if($attachment['is_image'])
                                                    <i class="fas fa-image me-1"></i>
                                                @elseif($attachment['is_document'])
                                                    <i class="fas fa-file-alt me-1"></i>
                                                @else
                                                    <i class="fas fa-file me-1"></i>
                                                @endif
                                                {{ $attachment['filename'] }}
                                                <small class="text-muted ms-1">({{ $attachment['size'] }})</small>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-5 mb-4">
                <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Aucun commentaire</h5>
                <p class="text-muted">Soyez le premier à commenter sur cet élément.</p>
            </div>
        @endif

        <!-- Formulaire d'ajout de commentaire -->
        @if($this->canComment())
            <div class="border-top pt-4 mt-4">
                <h5 class="mb-3 fw-bold">
                    <i class="fas fa-comment-dots me-2"></i>
                    Ajouter un commentaire
                </h5>
                <form wire:submit.prevent="addComment">
                    @error('error')
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ $message }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @enderror

                    <div class="mb-3">
                        <label for="newComment" class="form-label">Votre commentaire</label>
                        <textarea 
                            wire:model="newComment" 
                            class="form-control @error('newComment') is-invalid @enderror" 
                            id="newComment" 
                            rows="4" 
                            placeholder="Tapez votre commentaire ici..."></textarea>
                        @error('newComment')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Upload de fichiers -->
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-paperclip me-1"></i>
                            Pièces jointes (optionnel)
                        </label>
                        <input 
                            type="file" 
                            wire:model="uploadedFiles" 
                            class="form-control" 
                            multiple
                            accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.gif">
                        <small class="text-muted">Formats acceptés: PDF, Word, Excel, Images (max 10MB par fichier)</small>
                    </div>

                    <!-- Liste des fichiers temporaires -->
                    @if(!empty($tempFiles))
                        <div class="mb-3">
                            <label class="form-label small">Fichiers à joindre:</label>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($tempFiles as $index => $file)
                                    <div class="badge bg-primary d-flex align-items-center gap-2">
                                        <i class="fas fa-file me-1"></i>
                                        {{ $file->getClientOriginalName() }}
                                        <button 
                                            type="button" 
                                            wire:click="removeTempFile({{ $index }})" 
                                            class="btn-close btn-close-white" 
                                            style="font-size: 0.6rem;">
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane me-2"></i>
                            Publier le commentaire
                        </button>
                    </div>
                </form>
            </div>
        @else
            <div class="alert alert-info mt-4">
                <i class="fas fa-info-circle me-2"></i>
                Vous n'avez pas l'autorisation de commenter sur cet élément.
            </div>
        @endif
    @endif
</div>

<style>
.comments-section {
    padding: 1.5rem;
    background: #f8f9fa;
    border-radius: 0.5rem;
}

.comments-list {
    scrollbar-width: thin;
    scrollbar-color: #00AE9E #f1f1f1;
}

.comments-list::-webkit-scrollbar {
    width: 8px;
}

.comments-list::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

.comments-list::-webkit-scrollbar-thumb {
    background: #00AE9E;
    border-radius: 4px;
}

.comments-list::-webkit-scrollbar-thumb:hover {
    background: #008a7d;
}

@media (max-width: 768px) {
    .comments-section {
        padding: 1rem;
    }
    
    .comments-list {
        max-height: 400px !important;
    }
}
</style>
