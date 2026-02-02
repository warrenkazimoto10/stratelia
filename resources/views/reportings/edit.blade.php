@extends('layouts.app')

@section('title', 'Modifier le Reporting')

@section('content')
<div class="container-fluid p-0" style="background: #f8fafc; min-height: 100vh;">
    <!-- Header -->
    <div class="header-premium shadow-sm mb-4" style="background: linear-gradient(135deg, #00AE9E 0%, #33C2B5 100%); color: white; padding: 3rem 2rem;">
        <div class="container-fluid">
            <h1 class="display-5 fw-bold mb-2" style="color: white;">
                <i class="fas fa-edit me-2 me-md-3"></i>Modifier le Reporting
            </h1>
            <p class="lead mb-0 d-none d-md-block" style="color: rgba(255,255,255,0.9);">
                Période : Du {{ \Carbon\Carbon::parse($reporting->semaine_start)->format('d/m/Y') }} 
                au {{ \Carbon\Carbon::parse($reporting->semaine_end)->format('d/m/Y') }}
            </p>
        </div>
    </div>

    <div class="container-fluid px-2 px-md-4 py-2 py-md-3">
        @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-4 mb-4" role="alert">
            <h5 class="alert-heading"><i class="fas fa-exclamation-triangle me-2"></i>Erreurs de validation</h5>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif
        
        <form action="{{ route('reportings.update', $reporting) }}" method="POST" enctype="multipart/form-data" id="reportingEditForm">
            @csrf
            @method('PUT')
            <input type="hidden" name="selected_log_ids" id="selected_log_ids" value="{{ json_encode($reporting->selected_log_ids ?? []) }}">
            
            <div class="row g-2 g-md-3">
                <div class="col-12 col-lg-8">
                    <!-- Type de Reporting -->
                    <div class="card border-0 shadow-sm rounded-4 mb-3 mb-md-4">
                        <div class="card-header border-0 bg-white p-2 p-md-4 rounded-top-4">
                            <h5 class="mb-0 fw-bold small">
                                <i class="fas fa-list me-2 text-primary"></i>Type de Reporting
                            </h5>
                        </div>
                        <div class="card-body p-2 p-md-4">
                            <div class="row g-2 g-md-3">
                                <div class="col-6 col-md-6">
                                    <label class="form-check-label d-block p-3 border rounded-3 cursor-pointer" style="background: #f8fafc;">
                                        <input type="radio" name="type" value="global" class="form-check-input" {{ $reporting->type === 'global' ? 'checked' : '' }}>
                                        <div class="ms-3">
                                            <strong class="d-block">Rapport Global</strong>
                                            <small class="text-muted">Tous vos éléments assignés</small>
                                        </div>
                                    </label>
                                </div>
                                <div class="col-6 col-md-6">
                                    <label class="form-check-label d-block p-3 border rounded-3 cursor-pointer" style="background: #f8fafc;">
                                        <input type="radio" name="type" value="element" class="form-check-input" {{ $reporting->type === 'element' ? 'checked' : '' }}>
                                        <div class="ms-3">
                                            <strong class="d-block">Rapport par Élément</strong>
                                            <small class="text-muted">Un élément spécifique</small>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <!-- Sélection d'élément -->
                            <div id="elementSelection" style="display: {{ $reporting->type === 'element' ? 'block' : 'none' }};" class="mt-4">
                                <label class="form-label fw-bold mb-3">Sélectionner l'élément</label>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <select name="element_type" id="element_type" class="form-select">
                                            <option value="">Type d'élément</option>
                                            @if(isset($hasPiliers) && $hasPiliers)
                                            <option value="pilier" {{ $reporting->element_type === 'pilier' ? 'selected' : '' }}>Pilier</option>
                                            @endif
                                            @if(isset($hasObjectifsStrategiques) && $hasObjectifsStrategiques)
                                            <option value="objectif_strategique" {{ $reporting->element_type === 'objectif_strategique' ? 'selected' : '' }}>Objectif Stratégique</option>
                                            @endif
                                            @if(isset($hasObjectifsSpecifiques) && $hasObjectifsSpecifiques)
                                            <option value="objectif_specifique" {{ $reporting->element_type === 'objectif_specifique' ? 'selected' : '' }}>Objectif Spécifique</option>
                                            @endif
                                        </select>
                                    </div>
                                    <div class="col-md-8">
                                        <select name="element_id" id="element_id" class="form-select" {{ $reporting->type === 'element' ? '' : 'disabled' }}>
                                            <option value="">Sélectionner un élément</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contenu du Reporting -->
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-header border-0 bg-white p-4 rounded-top-4">
                            <h5 class="mb-0 fw-bold">
                                <i class="fas fa-edit me-2 text-primary"></i>Contenu du Reporting
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <!-- Activités Réalisées -->
                            <div class="mb-4">
                                <label class="form-label fw-bold mb-2">
                                    <i class="fas fa-tasks me-2 text-success"></i>Activités Réalisées
                                </label>
                                <textarea name="activites_realisees" id="activites_realisees" class="form-control" style="min-height: 300px;">{!! $reporting->activites_realisees !!}</textarea>
                            </div>

                            <!-- Activités automatiques de la semaine - Masquée temporairement -->
                            @if(false && isset($weeklyLogs) && count($weeklyLogs) > 0)
                            <div class="card-modern border-0 shadow-sm rounded-4 mb-3 mb-md-4" style="background: white; overflow: hidden; display: none;">
                                <div class="card-header-modern p-2 p-md-4" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); border-bottom: 2px solid #e2e8f0;">
                                    <h5 class="mb-0 fw-bold text-dark d-flex align-items-center">
                                        <i class="fas fa-magic me-2 text-primary"></i>Activités Automatiques de la Semaine
                                        <span class="badge bg-primary ms-2">{{ count($weeklyLogs) }}</span>
                                    </h5>
                                    <small class="text-muted d-none d-md-inline">Sélectionnez les activités à inclure dans votre rapport</small>
                                </div>
                                <div class="card-body p-2 p-md-4">
                                    <div class="list-group" id="weeklyLogsList">
                                        @foreach($weeklyLogs as $log)
                                        <div class="list-group-item border-0 border-bottom rounded-3 mb-2 p-3">
                                            <div class="form-check">
                                                <input class="form-check-input weekly-log-checkbox" type="checkbox" 
                                                       value="{{ $log['id'] }}" 
                                                       id="log_{{ $log['id'] }}"
                                                       data-description="{{ htmlspecialchars($log['description'], ENT_QUOTES) }}">
                                                <label class="form-check-label w-100" for="log_{{ $log['id'] }}">
                                                    <div class="text-dark" style="line-height: 1.6;">
                                                        {{ $log['description'] }}
                                                    </div>
                                                </label>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                    <button type="button" class="btn btn-primary btn-sm mt-3" onclick="addSelectedLogsToActivities()">
                                        <i class="fas fa-plus me-2"></i>Ajouter les activités sélectionnées
                                    </button>
                                </div>
                            </div>
                            @endif

                            <!-- Difficultés -->
                            <div class="mb-4">
                                <label class="form-label fw-bold mb-2">
                                    <i class="fas fa-exclamation-triangle me-2 text-warning"></i>Difficultés Rencontrées
                                </label>
                                <textarea name="difficultes" id="difficultes" class="form-control" style="min-height: 300px;">{!! $reporting->difficultes !!}</textarea>
                            </div>

                            <!-- Commentaires -->
                            <div class="mb-4">
                                <label class="form-label fw-bold mb-2">
                                    <i class="fas fa-comment me-2 text-info"></i>Commentaires Libres
                                </label>
                                <textarea name="commentaires" id="commentaires" class="form-control" style="min-height: 300px;">{!! $reporting->commentaires !!}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Pièces Jointes Existantes -->
                    @if($reporting->attachments->count() > 0)
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-header border-0 bg-white p-4 rounded-top-4">
                            <h5 class="mb-0 fw-bold">
                                <i class="fas fa-paperclip me-2 text-primary"></i>Pièces Jointes Existantes
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            @foreach($reporting->attachments as $attachment)
                            <div class="d-flex align-items-center justify-content-between p-3 mb-2 rounded-3 bg-light">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-file me-3 text-primary"></i>
                                    <div>
                                        <div class="fw-bold small">{{ $attachment->original_filename }}</div>
                                        <div class="text-muted small">{{ $attachment->formatted_size }}</div>
                                    </div>
                                </div>
                                <div class="btn-group">
                                    <a href="{{ $attachment->file_url }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-download"></i>
                                    </a>
                                    <form action="{{ route('reportings.attachments.destroy', $attachment) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer cette pièce jointe ?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Ajouter de Nouvelles Pièces Jointes -->
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-header border-0 bg-white p-4 rounded-top-4">
                            <h5 class="mb-0 fw-bold">
                                <i class="fas fa-paperclip me-2 text-primary"></i>Ajouter des Pièces Jointes
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="file-upload-area border-2 border-dashed rounded-4 p-5 text-center" style="background: #f8fafc; border-color: #dee2e6 !important;">
                                <i class="fas fa-cloud-upload-alt text-muted mb-3" style="font-size: 3rem;"></i>
                                <p class="mb-2 fw-bold">Glissez-déposez vos fichiers ici</p>
                                <input type="file" name="attachments[]" id="attachments" multiple class="d-none" accept="*/*">
                                <label for="attachments" class="btn btn-primary rounded-pill px-4 py-2 cursor-pointer">
                                    <i class="fas fa-folder-open me-2"></i>Parcourir
                                </label>
                            </div>
                            <div id="filesList" class="mt-3"></div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-4">
                    <!-- Actions -->
                    <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top: 2rem;">
                        <div class="card-header border-0 bg-white p-4 rounded-top-4">
                            <h5 class="mb-0 fw-bold">
                                <i class="fas fa-save me-2 text-primary"></i>Actions
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <button type="submit" name="statut" value="brouillon" class="btn btn-secondary w-100 rounded-pill py-3 mb-3 fw-bold">
                                <i class="fas fa-save me-2"></i>Enregistrer en Brouillon
                            </button>
                            <button type="submit" name="statut" value="soumis" class="btn btn-primary w-100 rounded-pill py-3 fw-bold shadow-sm">
                                <i class="fas fa-check-circle me-2"></i>Soumettre le Reporting
                            </button>
                            <a href="{{ route('reportings.index') }}" class="btn btn-outline-secondary w-100 rounded-pill py-2 mt-3">
                                <i class="fas fa-times me-2"></i>Annuler
                            </a>
                        </div>
                    </div>

                    <!-- Informations -->
                    <div class="card border-0 shadow-sm rounded-4 mt-4">
                        <div class="card-header border-0 bg-white p-4 rounded-top-4">
                            <h5 class="mb-0 fw-bold">
                                <i class="fas fa-info-circle me-2 text-info"></i>Informations
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <p class="small mb-2">
                                <strong>Statut actuel :</strong> 
                                @if($reporting->statut === 'soumis')
                                    <span class="badge bg-success">Soumis</span>
                                @else
                                    <span class="badge bg-secondary">Brouillon</span>
                                @endif
                            </p>
                            @if($reporting->soumis_at)
                            <p class="small mb-2">
                                <strong>Soumis le :</strong> {{ $reporting->soumis_at->format('d/m/Y H:i') }}
                            </p>
                            @endif
                            <p class="small mb-0">
                                <strong>Créé le :</strong> {{ $reporting->created_at->format('d/m/Y H:i') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- CKEditor 5 CSS -->
<link href="https://cdn.ckeditor.com/ckeditor5/41.0.0/classic/ckeditor.css" rel="stylesheet">

@push('scripts')
<!-- CKEditor 5 Script -->
<script src="https://cdn.ckeditor.com/ckeditor5/41.0.0/classic/ckeditor.js"></script>

<script>
// CKEditor instances
let ckEditors = {};
const userAssignmentsEdit = @json($assignments);

// Fonction pour créer des éléments de mention
function createMentionItemsEdit() {
    console.log('📋 Création des éléments de mention à partir des assignations (EDIT):', userAssignmentsEdit);
    const items = [];
    
    userAssignmentsEdit.forEach((assignment, index) => {
        // Récupérer la progression si disponible
        let progression = null;
        if (assignment.taux_avancement !== undefined) {
            progression = assignment.taux_avancement;
        }
        
        const item = {
            id: `@${assignment.type}_${assignment.id}`,
            text: `${assignment.code} - ${assignment.libelle}`,
            code: assignment.code,
            libelle: assignment.libelle,
            type: assignment.type,
            progression: progression
        };
        
        items.push(item);
        console.log(`  ✅ Élément ${index + 1} (EDIT):`, item);
    });
    
    console.log(`📊 Total des éléments assignés (EDIT): ${items.length}`, items);
    return items;
}

// Initialiser CKEditor 5 pour tous les éditeurs
document.addEventListener('DOMContentLoaded', function() {
    const editorConfigs = [
        { textareaId: 'activites_realisees' },
    });

// Gérer les IDs des logs sélectionnés
function updateSelectedLogIds() {
    const checkboxes = document.querySelectorAll('.weekly-log-checkbox:checked');
    const selectedIds = Array.from(checkboxes).map(checkbox => parseInt(checkbox.value));
    document.getElementById('selected_log_ids').value = JSON.stringify(selectedIds);
}

// Pré-remplir les checkboxes avec les IDs existants
document.addEventListener('DOMContentLoaded', function() {
    const selectedIdsInput = document.getElementById('selected_log_ids');
    if (selectedIdsInput && selectedIdsInput.value) {
        try {
            const selectedIds = JSON.parse(selectedIdsInput.value);
            selectedIds.forEach(logId => {
                const checkbox = document.getElementById('log_' + logId);
                if (checkbox) {
                    checkbox.checked = true;
                }
            });
        } catch (e) {
            console.error('Erreur lors du parsing des IDs sélectionnés:', e);
        }
    }
    
    // Ajouter un écouteur sur tous les checkboxes pour mettre à jour les IDs
    const checkboxes = document.querySelectorAll('.weekly-log-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateSelectedLogIds);
    });
    
    // Initialiser les IDs sélectionnés
    updateSelectedLogIds();
});

function addSelectedLogsToActivities() {
    const checkboxes = document.querySelectorAll('.weekly-log-checkbox:checked');
    if (checkboxes.length === 0) {
        showToast('warning', 'Veuillez sélectionner au moins une activité', 'Aucune sélection');
        return;
    }
    
    const activitiesEditor = ckEditors['activites_realisees'];
    const activitiesTextarea = document.getElementById('activites_realisees');
    let currentContent = activitiesEditor ? activitiesEditor.getData() : (activitiesTextarea ? activitiesTextarea.value : '');
    currentContent = currentContent.trim();
    
    let logsContent = '<p><strong>=== ACTIVITÉS AUTOMATIQUES DE LA SEMAINE ===</strong></p><ul>';
    
    checkboxes.forEach((checkbox, index) => {
        const description = checkbox.getAttribute('data-description');
        const elementType = checkbox.getAttribute('data-element-type');
        const elementCode = checkbox.getAttribute('data-element-code');
        const date = checkbox.getAttribute('data-date');
        
        logsContent += `<li>${description}`;
        if (elementCode) {
            logsContent += ` (${elementType}: ${elementCode})`;
        }
        if (date) {
            logsContent += ` [${date}]`;
        }
        logsContent += '</li>';
    });
    
    logsContent += '</ul>';
    
    // Ajouter au contenu existant ou créer nouveau contenu
    if (currentContent) {
        const newContent = currentContent + logsContent;
        if (activitiesEditor) {
            activitiesEditor.setData(newContent);
        } else if (activitiesTextarea) {
            activitiesTextarea.value = newContent;
        }
    } else {
        if (activitiesEditor) {
            activitiesEditor.setData(logsContent);
        } else if (activitiesTextarea) {
            activitiesTextarea.value = logsContent;
        }
    }
    
    // Mettre à jour les IDs des logs sélectionnés
    updateSelectedLogIds();
    
    showToast('success', `${checkboxes.length} activité(s) ajoutée(s) avec succès`, 'Activités ajoutées');
    
    // Décocher les checkboxes après ajout
    checkboxes.forEach(checkbox => {
        checkbox.checked = false;
    });
    
    // Mettre à jour les IDs après avoir décoché
    updateSelectedLogIds();
}
        { textareaId: 'difficultes' },
        { textareaId: 'commentaires' }
    ];
    
    const mentionItems = createMentionItemsEdit();
    
    editorConfigs.forEach(function(config) {
        const textarea = document.getElementById(config.textareaId);
        
        if (!textarea) return;
        
        ClassicEditor
            .create(textarea, {
                toolbar: {
                    items: [
                        'heading', '|',
                        'bold', 'italic', '|',
                        'bulletedList', 'numberedList', '|',
                        'link', 'blockQuote', '|',
                        'undo', 'redo'
                    ],
                    shouldNotGroupWhenFull: true
                },
                heading: {
                    options: [
                        { model: 'paragraph', title: 'Paragraphe', class: 'ck-heading_paragraph' },
                        { model: 'heading1', view: 'h1', title: 'Titre 1', class: 'ck-heading_heading1' },
                        { model: 'heading2', view: 'h2', title: 'Titre 2', class: 'ck-heading_heading2' },
                        { model: 'heading3', view: 'h3', title: 'Titre 3', class: 'ck-heading_heading3' }
                    ]
                },
                language: 'fr',
                removePlugins: ['Title']
            })
            .then(editor => {
                ckEditors[config.textareaId] = editor;
                
                // Implémenter la fonctionnalité de mention "@"
                implementMentionFeatureEdit(editor, mentionItems);
                
                // Sauvegarder automatiquement le contenu
                editor.model.document.on('change:data', () => {
                    textarea.value = editor.getData();
                });
            })
            .catch(error => {
                console.error('Erreur lors de l\'initialisation de CKEditor:', error);
            });
    });
    
    // S'assurer que les textareas sont remplis avant soumission du formulaire
    const form = document.getElementById('reportingEditForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            // Mettre à jour le contenu des éditeurs CKEditor
            Object.keys(ckEditors).forEach(function(textareaId) {
                const editor = ckEditors[textareaId];
                const textarea = document.getElementById(textareaId);
                if (textarea && editor) {
                    textarea.value = editor.getData();
                }
            });
            
            // Mettre à jour les IDs des logs sélectionnés
            updateSelectedLogIds();
            
            // Vérifier que le statut est bien défini
            const formData = new FormData(this);
            const statut = formData.get('statut');
            if (!statut) {
                e.preventDefault();
                alert('Erreur: Veuillez cliquer sur "Enregistrer en Brouillon" ou "Soumettre le Reporting"');
                return false;
            }
        });
    }
    
    // Pré-remplir les checkboxes avec les IDs existants
    const selectedIdsInput = document.getElementById('selected_log_ids');
    if (selectedIdsInput && selectedIdsInput.value) {
        try {
            const selectedIds = JSON.parse(selectedIdsInput.value);
            selectedIds.forEach(logId => {
                const checkbox = document.getElementById('log_' + logId);
                if (checkbox) {
                    checkbox.checked = true;
                }
            });
        } catch (e) {
            console.error('Erreur lors du parsing des IDs sélectionnés:', e);
        }
    }
    
    // Ajouter un écouteur sur tous les checkboxes pour mettre à jour les IDs
    const checkboxes = document.querySelectorAll('.weekly-log-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateSelectedLogIds);
    });
    
    // Initialiser les IDs sélectionnés
    updateSelectedLogIds();
});

// Fonction pour implémenter la fonctionnalité de mention "@" (copie de create.blade.php)
function implementMentionFeatureEdit(editor, mentionItems) {
    let mentionPopup = null;
    let currentQuery = '';
    let selectedIndex = 0;
    
    // Créer le popup d'autocomplétion
    function createMentionPopup() {
        if (mentionPopup) return mentionPopup;
        
        const popup = document.createElement('div');
        popup.id = 'mention-popup-edit-' + Math.random().toString(36).substr(2, 9);
        popup.className = 'mention-popup';
        popup.style.cssText = 'display: none; position: fixed; background: white; border: 1px solid #ddd; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); max-height: 300px; overflow-y: auto; z-index: 10000; min-width: 300px;';
        document.body.appendChild(popup);
        return popup;
    }
    
    // Afficher les suggestions
    function showSuggestions(query, position) {
        console.log('💡 showSuggestions appelé (EDIT) avec query:', query, 'position:', position);
        console.log('📦 mentionItems disponibles (EDIT):', mentionItems.length);
        console.log('📋 Liste complète des éléments assignés (EDIT):', mentionItems);
        mentionItems.forEach((item, index) => {
            console.log(`  ${index + 1}. [${item.type.toUpperCase()}] ${item.code} - ${item.libelle}${item.progression !== null ? ` (${item.progression}%)` : ''}`);
        });
        
        mentionPopup = createMentionPopup();
        currentQuery = query.toLowerCase();
        
        // Filtrer les éléments selon la requête
        // Si query est vide, afficher tous les éléments
        const filtered = mentionItems.filter(item => {
            if (!currentQuery || currentQuery.trim() === '') {
                return true; // Afficher tous les éléments si pas de query
            }
            const searchText = `${item.code} ${item.libelle}`.toLowerCase();
            return searchText.includes(currentQuery);
        });
        
        console.log('🔍 Éléments filtrés (EDIT):', filtered.length, filtered);
        
        if (filtered.length === 0) {
            mentionPopup.style.display = 'none';
            return;
        }
        
        selectedIndex = 0;
        
        // Créer le contenu HTML
        mentionPopup.innerHTML = filtered.map((item, index) => {
            const isSelected = index === selectedIndex ? 'selected' : '';
            return `
                <div class="mention-item ${isSelected}" 
                     data-index="${index}" 
                     data-code="${item.code}" 
                     data-type="${item.type}"
                     style="padding: 10px 15px; cursor: pointer; border-bottom: 1px solid #f0f0f0; ${isSelected ? 'background: #f0f7ff;' : ''}">
                    <div style="font-weight: bold; color: #333; margin-bottom: 4px;">${item.typeLabel} ${item.code}</div>
                    <div style="font-size: 0.9em; color: #666;">${item.libelle}</div>
                </div>
            `;
        }).join('');
        
        // Afficher le popup
        mentionPopup.style.display = 'block';
        mentionPopup.style.left = position.x + 'px';
        mentionPopup.style.top = (position.y - mentionPopup.offsetHeight - 10) + 'px';
        
        // Ajuster la position si le popup dépasse de l'écran
        const rect = mentionPopup.getBoundingClientRect();
        if (rect.right > window.innerWidth) {
            mentionPopup.style.left = (position.x - mentionPopup.offsetWidth) + 'px';
        }
        if (rect.top < 0) {
            mentionPopup.style.top = (position.y + 25) + 'px';
        }
        
        // Gestion du hover
        mentionPopup.querySelectorAll('.mention-item').forEach((item, index) => {
            item.addEventListener('mouseenter', () => {
                selectedIndex = index;
                updateSelection();
            });
            
            item.addEventListener('click', () => {
                insertMention(filtered[index], editor);
                hideSuggestions();
            });
        });
    }
    
    // Mettre à jour la sélection visuelle
    function updateSelection() {
        if (!mentionPopup) return;
        
        mentionPopup.querySelectorAll('.mention-item').forEach((item, index) => {
            if (index === selectedIndex) {
                item.classList.add('selected');
                item.style.background = '#f0f7ff';
                item.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
            } else {
                item.classList.remove('selected');
                item.style.background = '';
            }
        });
    }
    
    // Insérer la mention dans l'éditeur
    function insertMention(item, editor) {
        editor.model.change(writer => {
            const selection = editor.model.document.selection;
            const range = selection.getFirstRange();
            
            if (!range) return;
            
            const position = range.start;
            const mentionText = `${item.typeLabel} ${item.code} - ${item.libelle} `;
            
            // Méthode simplifiée : insérer le texte directement
            const textNode = position.textNode;
            if (textNode) {
                const text = textNode.data;
                const atIndex = text.lastIndexOf('@');
                if (atIndex !== -1) {
                    const insertPosition = writer.createPositionAt(textNode.parent, textNode.startOffset + atIndex);
                    const endPosition = writer.createPositionAt(textNode.parent, range.start.offset);
                    writer.remove(writer.createRange(insertPosition, endPosition));
                    writer.insertText(mentionText, insertPosition);
                    return;
                }
            }
            
            // Si pas trouvé, insérer simplement
            writer.insertText(mentionText, position);
        });
    }
    
    // Cacher les suggestions
    function hideSuggestions() {
        if (mentionPopup) {
            mentionPopup.style.display = 'none';
            selectedIndex = 0;
            currentQuery = '';
        }
    }
    
    // Détecter la frappe "@" et le texte suivant
    editor.editing.view.document.on('keydown', (evt, data) => {
        if (data.keyCode === 27) { // ESC
            hideSuggestions();
            return;
        }
        
        if (data.keyCode === 13 || data.keyCode === 9) { // Enter ou Tab
            if (mentionPopup && mentionPopup.style.display !== 'none') {
                const filtered = mentionItems.filter(item => {
                    const searchText = `${item.code} ${item.libelle}`.toLowerCase();
                    return searchText.includes(currentQuery);
                });
                
                if (filtered[selectedIndex]) {
                    evt.stop();
                    data.preventDefault();
                    insertMention(filtered[selectedIndex], editor);
                    hideSuggestions();
                }
                return;
            }
        }
        
        if (data.keyCode === 38) { // Flèche haut
            if (mentionPopup && mentionPopup.style.display !== 'none') {
                evt.stop();
                const filtered = mentionItems.filter(item => {
                    const searchText = `${item.code} ${item.libelle}`.toLowerCase();
                    return searchText.includes(currentQuery);
                });
                selectedIndex = Math.max(0, selectedIndex - 1);
                updateSelection();
            }
            return;
        }
        
        if (data.keyCode === 40) { // Flèche bas
            if (mentionPopup && mentionPopup.style.display !== 'none') {
                evt.stop();
                const filtered = mentionItems.filter(item => {
                    const searchText = `${item.code} ${item.libelle}`.toLowerCase();
                    return searchText.includes(currentQuery);
                });
                selectedIndex = Math.min(filtered.length - 1, selectedIndex + 1);
                updateSelection();
            }
            return;
        }
        
        // Détecter "@" ou lettres après "@"
        if (data.keyCode === 64 || (data.shiftKey && data.keyCode === 50) || data.domEvent?.key === '@') {
            console.log('✅ @ détecté via keydown (edit)');
            setTimeout(() => checkForMention(), 50);
        } else if ((data.keyCode >= 65 && data.keyCode <= 90) || 
                   (data.keyCode >= 48 && data.keyCode <= 57) ||
                   (data.domEvent?.key && data.domEvent.key.length === 1 && /[a-zA-Z0-9]/.test(data.domEvent.key))) {
            setTimeout(() => checkForMention(), 50);
        }
    }, { priority: 'high' });
    
    // Observer les changements de texte pour détecter "@"
    let checkMentionTimeout;
    editor.model.document.on('change:data', () => {
        clearTimeout(checkMentionTimeout);
        checkMentionTimeout = setTimeout(() => checkForMention(), 100);
    });
    
    // Écouter aussi les événements d'input sur l'élément DOM
    const editorDom = editor.ui.element;
    const editorContent = editorDom.querySelector('.ck-content');
    if (editorContent) {
        editorContent.addEventListener('input', () => {
            clearTimeout(checkMentionTimeout);
            checkMentionTimeout = setTimeout(() => checkForMention(), 100);
        });
        
        editorContent.addEventListener('keyup', (e) => {
            if (e.key === '@' || (e.shiftKey && e.key === '2')) {
                console.log('✅ @ détecté via keyup (edit)');
                setTimeout(() => checkForMention(), 50);
            } else if (e.key.length === 1 && /[a-zA-Z0-9]/.test(e.key)) {
                setTimeout(() => checkForMention(), 50);
            }
        });
    }
    
    function checkForMention() {
        try {
            console.log('🔍 checkForMention appelé (EDIT)');
            console.log('📋 Éléments assignés disponibles (EDIT):', mentionItems.length);
            console.log('📝 Détail complet des éléments assignés (EDIT):', mentionItems);
            mentionItems.forEach((item, index) => {
                console.log(`  ${index + 1}. [${item.type.toUpperCase()}] ${item.code} - ${item.libelle}${item.progression !== null && item.progression !== undefined ? ` (Progression: ${item.progression}%)` : ''}`);
            });
            
            // Obtenir l'élément DOM de l'éditeur
            const editorDom = editor.ui.element;
            const editorContent = editorDom.querySelector('.ck-content');
            
            if (!editorContent) {
                hideSuggestions();
                return;
            }
            
            // Utiliser Selection API pour obtenir le texte avant le curseur
            const sel = window.getSelection();
            if (!sel || !sel.rangeCount) {
                hideSuggestions();
                return;
            }
            
            const domRange = sel.getRangeAt(0);
            
            // Créer une range pour obtenir le texte avant le curseur
            const textRange = document.createRange();
            textRange.selectNodeContents(editorContent);
            textRange.setEnd(domRange.startContainer, domRange.startOffset);
            const textBeforeCursor = textRange.toString();
            
            // Chercher le dernier "@" dans le texte avant le curseur
            const lastAtIndex = textBeforeCursor.lastIndexOf('@');
            
            if (lastAtIndex !== -1) {
                const textAfterAt = textBeforeCursor.substring(lastAtIndex + 1);
                console.log('✅ @ trouvé (edit), texte après:', textAfterAt);
                
                // Vérifier si le premier caractère après "@" est un stopper (espace, ponctuation)
                const firstChar = textAfterAt.charAt(0);
                if (firstChar && /[\s\n.,;!?]/.test(firstChar)) {
                    // Le premier caractère est un stopper, cacher le popup
                    console.log('❌ Texte après @ commence par espace ou ponctuation (edit)');
                    hideSuggestions();
                    return;
                }
                
                // Extraire la query (tout jusqu'au premier stopper ou tout le texte)
                // Si textAfterAt est vide, query sera vide et on affichera toutes les suggestions
                const query = textAfterAt.split(/[\s\n.,;!?]/)[0].toLowerCase();
                console.log('🔎 Query pour recherche (edit):', query, 'textAfterAt:', textAfterAt);
                
                // Obtenir la position visuelle pour le popup
                const rect = domRange.getBoundingClientRect();
                
                if (rect && (rect.width > 0 || rect.height > 0)) {
                    // Calculer la position : au-dessus du curseur pour éviter que ce soit hors écran
                    const popupHeight = 300; // Hauteur max estimée
                    const spaceAbove = rect.top;
                    const spaceBelow = window.innerHeight - rect.bottom;
                    
                    let popupY;
                    if (spaceBelow < popupHeight && spaceAbove > spaceBelow) {
                        // Afficher au-dessus si pas assez de place en dessous
                        popupY = rect.top - popupHeight - 10;
                    } else {
                        // Afficher en dessous
                        popupY = rect.bottom + 5;
                    }
                    
                    showSuggestions(query, {
                        x: rect.left, // Pas besoin de window.scrollX avec fixed
                        y: popupY
                    });
                } else {
                    // Fallback: utiliser la position de l'éditeur
                    const editorRect = editorContent.getBoundingClientRect();
                    console.log('📍 Fallback - Affichage suggestions à:', editorRect.left, editorRect.top);
                    showSuggestions(query, {
                        x: editorRect.left + 20,
                        y: editorRect.top - 310
                    });
                }
            } else {
                hideSuggestions();
            }
        } catch (error) {
            console.error('Erreur détection mention:', error);
            hideSuggestions();
        }
    }
    
    // Cacher le popup si on clique ailleurs
    document.addEventListener('click', (e) => {
        if (mentionPopup && !mentionPopup.contains(e.target) && !e.target.closest('.ck-editor')) {
            hideSuggestions();
        }
    });
}

// Gestion du type de reporting (similaire à create.blade.php)
document.querySelectorAll('input[name="type"]').forEach(radio => {
    radio.addEventListener('change', function() {
        const elementSelection = document.getElementById('elementSelection');
        if (this.value === 'element') {
            elementSelection.style.display = 'block';
            document.getElementById('element_id').disabled = false;
        } else {
            elementSelection.style.display = 'none';
            document.getElementById('element_id').disabled = true;
        }
    });
});

// Gestion des fichiers (similaire à create.blade.php)
const assignments = @json($assignments);
const currentElementId = {{ $reporting->element_id ?? 'null' }};

document.getElementById('element_type').addEventListener('change', function() {
    const elementId = document.getElementById('element_id');
    elementId.innerHTML = '<option value="">Sélectionner un élément</option>';
    
    if (this.value) {
        const filtered = assignments.filter(a => a.type === this.value);
        filtered.forEach(assignment => {
            const option = document.createElement('option');
            option.value = assignment.id;
            option.textContent = assignment.code + ' - ' + assignment.libelle;
            if (assignment.id == currentElementId) {
                option.selected = true;
            }
            elementId.appendChild(option);
        });
    }
});

// Charger les éléments au chargement si type = element
if (document.querySelector('input[name="type"][value="element"]').checked) {
    document.getElementById('element_type').dispatchEvent(new Event('change'));
}

// Gestion upload fichiers (code identique à create.blade.php)
const fileInput = document.getElementById('attachments');
const filesList = document.getElementById('filesList');
const maxSize = 50 * 1024 * 1024;

fileInput.addEventListener('change', function(e) {
    filesList.innerHTML = '';
    Array.from(e.target.files).forEach((file, index) => {
        if (file.size > maxSize) {
            showToast('error', `Le fichier "${file.name}" dépasse 50 MB`, 'Fichier trop volumineux');
            return;
        }
        
        const fileDiv = document.createElement('div');
        fileDiv.className = 'd-flex align-items-center justify-content-between p-3 mb-2 rounded-3 bg-light';
        fileDiv.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="fas fa-file me-3 text-primary"></i>
                <div>
                    <div class="fw-bold small">${file.name}</div>
                    <div class="text-muted small">${(file.size / 1024 / 1024).toFixed(2)} MB</div>
                </div>
            </div>
            <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeFile(${index})">
                <i class="fas fa-times"></i>
            </button>
        `;
        filesList.appendChild(fileDiv);
    });
});

function removeFile(index) {
    const dt = new DataTransfer();
    const files = Array.from(fileInput.files);
    files.splice(index, 1);
    files.forEach(file => dt.items.add(file));
    fileInput.files = dt.files;
    fileInput.dispatchEvent(new Event('change'));
}

// Drag & Drop (code identique à create.blade.php)
const uploadArea = document.querySelector('.file-upload-area');

uploadArea.addEventListener('dragover', (e) => {
    e.preventDefault();
    uploadArea.style.borderColor = '#00AE9E';
    uploadArea.style.background = '#e0f7f4';
});

uploadArea.addEventListener('dragleave', () => {
    uploadArea.style.borderColor = '#dee2e6';
    uploadArea.style.background = '#f8fafc';
});

uploadArea.addEventListener('drop', (e) => {
    e.preventDefault();
    uploadArea.style.borderColor = '#dee2e6';
    uploadArea.style.background = '#f8fafc';
    
    const files = Array.from(e.dataTransfer.files);
    const dt = new DataTransfer();
    files.forEach(file => dt.items.add(file));
    
    const currentFiles = Array.from(fileInput.files);
    currentFiles.forEach(file => dt.items.add(file));
    
    fileInput.files = dt.files;
    fileInput.dispatchEvent(new Event('change'));
});
</script>
@endpush

@endsection
