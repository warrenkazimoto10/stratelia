@extends('layouts.app')

@section('title', 'Créer un Reporting Hebdomadaire')

@section('content')
<div class="container-fluid p-0" style="background: linear-gradient(to bottom, #f0f9ff 0%, #f8fafc 100%); min-height: 100vh;">
    <!-- Header Premium -->
    <div class="header-premium-modern shadow-lg mb-4 mb-md-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 4rem 2rem; position: relative; overflow: hidden;">
        <div class="position-absolute top-0 end-0 d-none d-md-block" style="width: 500px; height: 500px; background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%); transform: translate(30%, -30%); border-radius: 50%;"></div>
        <div class="position-absolute bottom-0 start-0 d-none d-md-block" style="width: 400px; height: 400px; background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%); transform: translate(-20%, 20%); border-radius: 50%;"></div>
        
        <div class="container-fluid position-relative" style="z-index: 2;">
            <div class="d-flex align-items-center mb-2 mb-md-3">
                <div class="icon-wrapper me-2 me-md-3 d-none d-sm-flex" style="width: 50px; height: 50px; background: rgba(255,255,255,0.2); border-radius: 20px; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(10px);">
                    <i class="fas fa-plus-circle fs-2"></i>
                </div>
                <div>
                    <h1 class="display-4 fw-bold mb-1 mb-md-2" style="color: white; text-shadow: 0 2px 10px rgba(0,0,0,0.2);">
                        Créer un Reporting
                    </h1>
                    <p class="lead mb-0 d-none d-md-block" style="color: rgba(255,255,255,0.95); font-weight: 300;">
                        Période : Du {{ \Carbon\Carbon::parse($currentSemaine['semaine_start'])->format('d/m/Y') }} 
                        au {{ \Carbon\Carbon::parse($currentSemaine['semaine_end'])->format('d/m/Y') }}
                    </p>
                    <div class="mt-2 mt-md-3">
                        <span class="badge-modern px-2 px-md-3 py-1 py-md-2 rounded-pill" style="background: rgba(255,255,255,0.25); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.3); font-size: 0.75rem;">
                            Semaine {{ $currentSemaine['numero_semaine'] }} - {{ $currentSemaine['annee'] }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid px-2 px-md-4 pb-3 pb-md-5">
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
        
        <form action="{{ route('reportings.store') }}" method="POST" enctype="multipart/form-data" id="reportingForm">
            @csrf
            <input type="hidden" name="selected_log_ids" id="selected_log_ids" value="">
            
            <div class="row g-2 g-md-4">
                <div class="col-12 col-lg-8">
                    <!-- Type de Reporting -->
                    <div class="card-modern border-0 shadow-sm rounded-4 mb-3 mb-md-4" style="background: white; overflow: hidden;">
                        <div class="card-header-modern p-2 p-md-4" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); border-bottom: 2px solid #e2e8f0;">
                            <h5 class="mb-0 fw-bold text-dark small">
                                <i class="fas fa-list-check me-2 text-primary"></i>Type de Reporting
                            </h5>
                            <small class="text-muted d-none d-md-inline">Choisissez le type de reporting à créer</small>
                        </div>
                        <div class="card-body p-2 p-md-4">
                            <div class="row g-2 g-md-3">
                                <div class="col-6 col-md-6">
                                    <label class="form-check-label d-block cursor-pointer">
                                        <input type="radio" name="type" value="global" class="form-check-input" checked onchange="toggleElementSelection(false)">
                                        <div class="type-card p-2 p-md-4 border rounded-4 h-100 transition-all hover-lift" style="background: linear-gradient(135deg, #e0f2fe 0%, #dbeafe 100%); border-color: #93c5fd !important;">
                                            <div class="text-center">
                                                <i class="fas fa-globe mb-2 mb-md-3" style="font-size: 2rem; color: #0369a1;"></i>
                                                <h6 class="fw-bold mb-1 mb-md-2 small">Rapport Global</h6>
                                                <p class="small text-muted mb-0 d-none d-md-block">Tous vos éléments assignés dans un seul rapport</p>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                                <div class="col-6 col-md-6">
                                    <label class="form-check-label d-block cursor-pointer">
                                        <input type="radio" name="type" value="element" class="form-check-input" onchange="toggleElementSelection(true)">
                                        <div class="type-card p-2 p-md-4 border rounded-4 h-100 transition-all hover-lift" style="background: linear-gradient(135deg, #ddd6fe 0%, #e9d5ff 100%); border-color: #c4b5fd !important;">
                                            <div class="text-center">
                                                <i class="fas fa-layer-group mb-2 mb-md-3" style="font-size: 2rem; color: #6d28d9;"></i>
                                                <h6 class="fw-bold mb-1 mb-md-2 small">Rapport par Élément</h6>
                                                <p class="small text-muted mb-0 d-none d-md-block">Un rapport pour un élément spécifique</p>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <!-- Sélection d'élément -->
                            <div id="elementSelection" style="display: none;" class="mt-3 mt-md-4 p-2 p-md-4 rounded-4" style="background: #f8fafc;">
                                <label class="form-label fw-bold mb-3">
                                    <i class="fas fa-tag me-2 text-primary"></i>Sélectionner l'élément
                                </label>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <select name="element_type" id="element_type" class="form-select form-select-lg border-0 shadow-sm" style="background: white;" onchange="loadElements()">
                                            <option value="">Type d'élément</option>
                                            @if(isset($hasPiliers) && $hasPiliers)
                                            <option value="pilier">Pilier</option>
                                            @endif
                                            @if(isset($hasObjectifsStrategiques) && $hasObjectifsStrategiques)
                                            <option value="objectif_strategique">Objectif Stratégique</option>
                                            @endif
                                            @if(isset($hasObjectifsSpecifiques) && $hasObjectifsSpecifiques)
                                            <option value="objectif_specifique">Objectif Spécifique</option>
                                            @endif
                                        </select>
                                    </div>
                                    <div class="col-md-8">
                                        <select name="element_id" id="element_id" class="form-select form-select-lg border-0 shadow-sm" style="background: white;" disabled>
                                            <option value="">Sélectionner un élément</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contenu du Reporting -->
                    <div class="card-modern border-0 shadow-sm rounded-4 mb-4" style="background: white; overflow: hidden;">
                        <div class="card-header-modern p-4" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); border-bottom: 2px solid #e2e8f0;">
                            <h5 class="mb-0 fw-bold text-dark">
                                <i class="fas fa-edit me-2 text-primary"></i>Contenu du Reporting
                            </h5>
                            <small class="text-muted">Remplissez les sections pertinentes (toutes les sections sont optionnelles)</small>
                        </div>
                        <div class="card-body p-4">
                            <!-- Activités Réalisées -->
                            <div class="mb-5">
                                <label class="form-label fw-bold mb-3 d-flex align-items-center">
                                    <i class="fas fa-tasks me-2 text-success fs-5"></i>
                                    Activités Réalisées
                                    <span class="badge bg-light text-muted ms-2">Optionnel</span>
                                </label>
                                <textarea name="activites_realisees" id="activites_realisees" class="form-control" placeholder="Décrivez les activités réalisées cette semaine..." style="min-height: 300px;"></textarea>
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
                            <div class="mb-5">
                                <label class="form-label fw-bold mb-3 d-flex align-items-center">
                                    <i class="fas fa-exclamation-triangle me-2 text-warning fs-5"></i>
                                    Difficultés Rencontrées
                                    <span class="badge bg-light text-muted ms-2">Optionnel</span>
                                </label>
                                <textarea name="difficultes" id="difficultes" class="form-control" placeholder="Indiquez les difficultés ou risques rencontrés..." style="min-height: 300px;"></textarea>
                            </div>

                            <!-- Commentaires -->
                            <div class="mb-4">
                                <label class="form-label fw-bold mb-3 d-flex align-items-center">
                                    <i class="fas fa-comment me-2 text-info fs-5"></i>
                                    Commentaires Libres
                                    <span class="badge bg-light text-muted ms-2">Optionnel</span>
                                </label>
                                <textarea name="commentaires" id="commentaires" class="form-control" placeholder="Ajoutez vos commentaires, observations ou remarques..." style="min-height: 300px;"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Pièces Jointes -->
                    <div class="card-modern border-0 shadow-sm rounded-4 mb-4" style="background: white; overflow: hidden;">
                        <div class="card-header-modern p-4" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); border-bottom: 2px solid #e2e8f0;">
                            <h5 class="mb-0 fw-bold text-dark">
                                <i class="fas fa-paperclip me-2 text-primary"></i>Pièces Jointes
                            </h5>
                            <small class="text-muted">Tous types de fichiers acceptés • 50 MB max par fichier</small>
                        </div>
                        <div class="card-body p-4">
                            <div class="file-upload-area border-2 border-dashed rounded-4 p-5 text-center transition-all cursor-pointer" 
                                 style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); border-color: #cbd5e1 !important; min-height: 200px; display: flex; flex-direction: column; align-items: center; justify-content: center;"
                                 ondrop="handleDrop(event)" ondragover="handleDragOver(event)" ondragleave="handleDragLeave(event)">
                                <i class="fas fa-cloud-upload-alt mb-3" style="font-size: 4rem; color: #94a3b8;"></i>
                                <p class="mb-2 fw-bold text-dark">Glissez-déposez vos fichiers ici</p>
                                <p class="text-muted small mb-3">ou</p>
                                <input type="file" name="attachments[]" id="attachments" multiple class="d-none" accept="*/*" onchange="handleFileSelect(event)">
                                <label for="attachments" class="btn btn-primary rounded-pill px-5 py-3 fw-bold cursor-pointer hover-lift">
                                    <i class="fas fa-folder-open me-2"></i>Parcourir les fichiers
                                </label>
                                <p class="text-muted small mt-4 mb-0">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Formats acceptés : Tous types • 50 MB max par fichier
                                </p>
                            </div>
                            <div id="filesList" class="mt-4"></div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <!-- Actions -->
                    <div class="card-modern border-0 shadow-lg rounded-4 sticky-top" style="top: 2rem; background: white; overflow: hidden;">
                        <div class="card-header-modern p-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                            <h5 class="mb-0 fw-bold">
                                <i class="fas fa-save me-2"></i>Actions
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <button type="submit" name="statut" value="brouillon" class="btn btn-secondary w-100 rounded-pill py-3 mb-3 fw-bold hover-lift">
                                <i class="fas fa-save me-2"></i>Enregistrer en Brouillon
                            </button>
                            <button type="submit" name="statut" value="soumis" class="btn btn-primary w-100 rounded-pill py-3 fw-bold shadow-sm hover-lift">
                                <i class="fas fa-check-circle me-2"></i>Soumettre le Reporting
                            </button>
                            <a href="{{ route('reportings.index') }}" class="btn btn-outline-secondary w-100 rounded-pill py-2 mt-3">
                                <i class="fas fa-times me-2"></i>Annuler
                            </a>
                        </div>
                    </div>

                    <!-- Informations -->
                    <div class="card-modern border-0 shadow-sm rounded-4 mt-4" style="background: white; overflow: hidden;">
                        <div class="card-header-modern p-4" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); border-bottom: 2px solid #e2e8f0;">
                            <h5 class="mb-0 fw-bold text-dark">
                                <i class="fas fa-info-circle me-2 text-info"></i>Informations
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="info-item mb-4">
                                <div class="d-flex align-items-start">
                                    <i class="fas fa-clock me-3 mt-1 text-primary"></i>
                                    <div>
                                        <strong class="d-block mb-1">Date limite</strong>
                                        <p class="small text-muted mb-0">
                                            Dimanche {{ \Carbon\Carbon::parse($currentSemaine['semaine_end'])->format('d/m/Y') }} à 23h59
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="d-flex align-items-start">
                                    <i class="fas fa-user-check me-3 mt-1 text-success"></i>
                                    <div>
                                        <strong class="d-block mb-1">Éléments assignés</strong>
                                        <p class="small text-muted mb-0">
                                            Vous avez <strong class="text-dark">{{ count($assignments) }} élément(s)</strong> assigné(s)
                                        </p>
                                    </div>
                                </div>
                            </div>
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
const userAssignments = @json($assignments);

// Fonction pour créer des éléments de mention
function createMentionItems() {
    console.log('📋 Création des éléments de mention à partir des assignations:', userAssignments);
    const items = [];
    
    userAssignments.forEach((assignment, index) => {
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
        console.log(`  ✅ Élément ${index + 1}:`, item);
    });
    
    console.log(`📊 Total des éléments assignés: ${items.length}`, items);
    return items;
}

// Initialiser CKEditor 5 pour tous les éditeurs
document.addEventListener('DOMContentLoaded', function() {
    const editorConfigs = [
        { textareaId: 'activites_realisees' },
        { textareaId: 'difficultes' },
        { textareaId: 'commentaires' }
    ];
    
    const mentionItems = createMentionItems();
    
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
                placeholder: textarea.placeholder || 'Commencez à écrire...',
                removePlugins: ['Title']
            })
            .then(editor => {
                ckEditors[config.textareaId] = editor;
                
                // Implémenter la fonctionnalité de mention "@"
                implementMentionFeature(editor, mentionItems);
                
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
    document.getElementById('reportingForm').addEventListener('submit', function(e) {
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
});

// Fonction pour implémenter la fonctionnalité de mention "@"
function implementMentionFeature(editor, mentionItems) {
    let mentionPopup = null;
    let currentQuery = '';
    let selectedIndex = 0;
    
    // Créer le popup d'autocomplétion
    function createMentionPopup() {
        if (mentionPopup && document.body.contains(mentionPopup)) {
            return mentionPopup;
        }
        
        // Supprimer l'ancien popup s'il existe
        if (mentionPopup && !document.body.contains(mentionPopup)) {
            mentionPopup = null;
        }
        
        const popup = document.createElement('div');
        popup.id = 'mention-popup-' + Date.now();
        popup.className = 'mention-popup';
        popup.style.cssText = 'display: none; position: fixed; background: white !important; border: 2px solid #667eea !important; border-radius: 8px; box-shadow: 0 8px 24px rgba(0,0,0,0.2) !important; max-height: 300px; overflow-y: auto; z-index: 999999 !important; min-width: 300px; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;';
        document.body.appendChild(popup);
        
        console.log('🎨 Popup créé avec z-index:', window.getComputedStyle(popup).zIndex);
        return popup;
    }
    
    // Afficher les suggestions
    function showSuggestions(query, position) {
        console.log('💡 showSuggestions appelé avec query:', query, 'position:', position);
        console.log('📦 mentionItems disponibles:', mentionItems.length);
        console.log('📋 Liste complète des éléments assignés:', mentionItems);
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
        
        console.log('🔍 Éléments filtrés:', filtered.length, filtered);
        
        if (filtered.length === 0) {
            console.log('❌ Aucun élément trouvé, masquage popup');
            mentionPopup.style.display = 'none';
            return;
        }
        
        selectedIndex = 0; // Réinitialiser l'index
        
        // Créer le contenu HTML
        mentionPopup.innerHTML = filtered.map((item, index) => {
            const isSelected = index === selectedIndex ? 'selected' : '';
            // Générer le texte de progression si disponible
            const progressionText = item.progression !== null && item.progression !== undefined 
                ? `<div style="font-size: 0.8em; color: #00AE9E; margin-top: 4px;">
                    <i class="fas fa-chart-line me-1"></i>Progression: ${item.progression}%
                   </div>`
                : '';
            
            return `
                <div class="mention-item ${isSelected}" 
                     data-index="${index}" 
                     data-code="${item.code}" 
                     data-type="${item.type}"
                     style="padding: 10px 15px; cursor: pointer; border-bottom: 1px solid #f0f0f0; ${isSelected ? 'background: #f0f7ff;' : ''}">
                    <div style="font-weight: bold; color: #333; margin-bottom: 4px;">${item.code}</div>
                    <div style="font-size: 0.9em; color: #666;">${item.libelle}</div>
                    ${progressionText}
                </div>
            `;
        }).join('');
        
        // Afficher le popup
        mentionPopup.style.display = 'block';
        mentionPopup.style.visibility = 'visible';
        mentionPopup.style.opacity = '1';
        mentionPopup.style.left = position.x + 'px';
        mentionPopup.style.top = (position.y - 10) + 'px';
        mentionPopup.style.zIndex = '999999';
        
        // Vérifier que le popup est bien dans le DOM
        if (!document.body.contains(mentionPopup)) {
            document.body.appendChild(mentionPopup);
        }
        
        console.log('✅ Popup affiché à:', mentionPopup.style.left, mentionPopup.style.top);
        console.log('✅ Popup visible:', mentionPopup.style.display);
        console.log('✅ Popup z-index calculé:', window.getComputedStyle(mentionPopup).zIndex);
        console.log('✅ Popup dans DOM:', document.body.contains(mentionPopup));
        
        // Ajuster la position si le popup dépasse de l'écran
        setTimeout(() => {
            const rect = mentionPopup.getBoundingClientRect();
            console.log('📍 Popup rect après timeout:', rect);
            if (rect.right > window.innerWidth) {
                mentionPopup.style.left = (position.x - mentionPopup.offsetWidth) + 'px';
            }
            if (rect.top < 0) {
                mentionPopup.style.top = (position.y + 25) + 'px';
            }
            if (rect.width === 0 || rect.height === 0) {
                console.warn('⚠️ Popup a une taille nulle!', rect);
            }
        }, 10);
        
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
        mentionPopup.querySelectorAll('.mention-item').forEach((item, index) => {
            if (index === selectedIndex) {
                item.classList.add('selected');
                item.style.background = '#f0f7ff';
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
            
            // Obtenir l'élément DOM pour trouver le texte
            const editorDom = editor.ui.element;
            const editorContent = editorDom.querySelector('.ck-content');
            
            if (!editorContent) return;
            
            // Utiliser Selection API pour trouver "@"
            const sel = window.getSelection();
            if (!sel || !sel.rangeCount) return;
            
            const domRange = sel.getRangeAt(0);
            
            // Créer une range pour obtenir le texte avant le curseur
            const textRange = document.createRange();
            try {
                textRange.selectNodeContents(editorContent);
                textRange.setEnd(domRange.startContainer, domRange.startOffset);
                const textBeforeCursor = textRange.toString();
                
                // Trouver le dernier "@"
                const lastAtIndex = textBeforeCursor.lastIndexOf('@');
                
                if (lastAtIndex !== -1) {
                    // Créer le texte complet avec code et libellé
                    const mentionText = `${item.code} - ${item.libelle} `;
                    
                    // Obtenir le contenu HTML actuel
                    const currentData = editor.getData();
                    
                    // Remplacer "@" et le texte après par la mention
                    const htmlDoc = new DOMParser().parseFromString(currentData || '<p></p>', 'text/html');
                    const fullText = htmlDoc.body.textContent || '';
                    const textAfterAt = fullText.substring(fullText.lastIndexOf('@') + 1).split(/\s/)[0];
                    
                    // Remplacer dans le HTML
                    const newData = currentData.replace(
                        new RegExp('@' + textAfterAt.replace(/[.*+?^${}()|[\]\\]/g, '\\$&'), 'g'),
                        mentionText
                    );
                    
                    // Mettre à jour l'éditeur
                    editor.setData(newData);
                    
                    // Positionner le curseur après la mention
                    setTimeout(() => {
                        const newText = editor.getData();
                        const mentionIndex = newText.indexOf(mentionText.trim());
                        if (mentionIndex !== -1) {
                            // Trouver la position dans le modèle
                            const modelRoot = editor.model.document.getRoot();
                            const walker = writer.createRangeIn(modelRoot).getWalker();
                            
                            let charCount = 0;
                            for (const value of walker) {
                                if (value.item.is('$textProxy')) {
                                    const text = value.item.data;
                                    if (charCount + text.length >= mentionIndex + mentionText.trim().length) {
                                        const pos = writer.createPositionAt(value.item.parent, value.offset + (mentionIndex + mentionText.trim().length - charCount));
                                        writer.setSelection(pos);
                                        break;
                                    }
                                    charCount += text.length;
                                }
                            }
                        }
                    }, 10);
                } else {
                    // Si pas de "@" trouvé, insérer simplement à la position actuelle
                    const position = range.start;
                    writer.insertText(`${item.code} - ${item.libelle} `, position);
                }
            } catch (error) {
                console.error('Erreur insertion mention:', error);
                // Fallback: insérer simplement
                const position = range.start;
                writer.insertText(`${item.typeLabel} ${item.code} - ${item.libelle} `, position);
            }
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
                    insertMention(filtered[selectedIndex], editor);
                    hideSuggestions();
                }
                return;
            }
        }
        
        if (data.keyCode === 38) { // Flèche haut
            if (mentionPopup && mentionPopup.style.display !== 'none') {
                evt.stop();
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
    }, { priority: 'high' });
    
    // Observer les changements de texte pour détecter "@"
    let checkMentionTimeout;
    
    // Détecter la frappe de "@" directement
    editor.editing.view.document.on('keydown', (evt, data) => {
        // Détecter "@" (keyCode 64) ou Shift+2 sur certains claviers
        if (data.keyCode === 64 || (data.shiftKey && data.keyCode === 50) || data.domEvent.key === '@') {
            console.log('✅ @ détecté via keydown');
            setTimeout(() => checkForMention(editor), 50);
        }
        // Détecter les lettres après "@"
        else if ((data.keyCode >= 65 && data.keyCode <= 90) || 
                 (data.keyCode >= 48 && data.keyCode <= 57) ||
                 (data.domEvent && data.domEvent.key && data.domEvent.key.length === 1 && /[a-zA-Z0-9]/.test(data.domEvent.key))) {
            setTimeout(() => checkForMention(editor), 50);
        }
    }, { priority: 'normal' });
    
    // Observer les changements de données
    editor.model.document.on('change:data', () => {
        clearTimeout(checkMentionTimeout);
        checkMentionTimeout = setTimeout(() => checkForMention(editor), 100);
    });
    
    // Écouter aussi les événements d'input sur l'élément DOM
    const editorDom = editor.ui.element;
    const editorContent = editorDom.querySelector('.ck-content');
    if (editorContent) {
        editorContent.addEventListener('input', () => {
            clearTimeout(checkMentionTimeout);
            checkMentionTimeout = setTimeout(() => checkForMention(editor), 100);
        });
        
        editorContent.addEventListener('keyup', (e) => {
            if (e.key === '@' || (e.shiftKey && e.key === '2')) {
                console.log('✅ @ détecté via keyup');
                setTimeout(() => checkForMention(editor), 50);
            } else if (e.key.length === 1 && /[a-zA-Z0-9]/.test(e.key)) {
                setTimeout(() => checkForMention(editor), 50);
            }
        });
    }
    
    function checkForMention(editor) {
        try {
            console.log('🔍 checkForMention appelé');
            console.log('📋 Éléments assignés disponibles:', mentionItems.length);
            console.log('📝 Détail complet des éléments assignés:', mentionItems);
            mentionItems.forEach((item, index) => {
                console.log(`  ${index + 1}. [${item.type.toUpperCase()}] ${item.code} - ${item.libelle}${item.progression !== null && item.progression !== undefined ? ` (Progression: ${item.progression}%)` : ''}`);
            });
            
            // Obtenir l'élément DOM de l'éditeur
            const editorDom = editor.ui.element;
            const editorContent = editorDom.querySelector('.ck-content');
            
            if (!editorContent) {
                console.log('❌ editorContent non trouvé');
                hideSuggestions();
                return;
            }
            
            // Utiliser Selection API pour obtenir le texte avant le curseur
            const sel = window.getSelection();
            if (!sel || !sel.rangeCount) {
                console.log('❌ Pas de sélection');
                hideSuggestions();
                return;
            }
            
            const domRange = sel.getRangeAt(0);
            
            // Vérifier que la sélection est dans l'éditeur
            if (!editorContent.contains(domRange.commonAncestorContainer) && 
                !editorContent.contains(domRange.startContainer)) {
                console.log('❌ Sélection hors éditeur');
                hideSuggestions();
                return;
            }
            
            // Créer une range pour obtenir le texte avant le curseur
            const textRange = document.createRange();
            try {
                textRange.selectNodeContents(editorContent);
                textRange.setEnd(domRange.startContainer, domRange.startOffset);
                const textBeforeCursor = textRange.toString();
                
                console.log('📝 Texte avant curseur:', textBeforeCursor);
                
                // Chercher le dernier "@" dans le texte avant le curseur
                const lastAtIndex = textBeforeCursor.lastIndexOf('@');
                
                if (lastAtIndex !== -1) {
                    const textAfterAt = textBeforeCursor.substring(lastAtIndex + 1);
                    console.log('✅ @ trouvé, texte après:', textAfterAt);
                    
                    // Vérifier si le premier caractère après "@" est un stopper (espace, ponctuation)
                    const firstChar = textAfterAt.charAt(0);
                    if (firstChar && /[\s\n.,;!?]/.test(firstChar)) {
                        // Le premier caractère est un stopper, cacher le popup
                        console.log('❌ Texte après @ commence par espace ou ponctuation');
                        hideSuggestions();
                        return;
                    }
                    
                    // Extraire la query (tout jusqu'au premier stopper ou tout le texte)
                    // Si textAfterAt est vide, query sera vide et on affichera toutes les suggestions
                    const query = textAfterAt.split(/[\s\n.,;!?]/)[0].toLowerCase();
                    console.log('🔎 Query pour recherche:', query, 'textAfterAt:', textAfterAt);
                    
                    // Obtenir la position visuelle pour le popup
                    const rect = domRange.getBoundingClientRect();
                    
                    if (rect && (rect.width > 0 || rect.height > 0)) {
                        console.log('📍 Affichage suggestions à:', rect.left, rect.top);
                        // Calculer la position : au-dessus du curseur pour éviter que ce soit hors écran
                        const popupHeight = 300; // Hauteur max estimée
                        const spaceAbove = rect.top;
                        const spaceBelow = window.innerHeight - rect.bottom;
                        
                        let popupY;
                        if (spaceBelow < popupHeight && spaceAbove > spaceBelow) {
                            // Afficher au-dessus si pas assez de place en dessous
                            // Avec position: fixed, on utilise rect.top directement (pas window.scrollY)
                            popupY = rect.top - popupHeight - 10;
                        } else {
                            // Afficher en dessous
                            // Avec position: fixed, on utilise rect.bottom directement (pas window.scrollY)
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
                            x: editorRect.left + 20, // Pas besoin de window.scrollX avec fixed
                            y: editorRect.top - 310 // Au-dessus (pas besoin de window.scrollY avec fixed)
                        });
                    }
                } else {
                    console.log('❌ Pas de @ trouvé');
                    hideSuggestions();
                }
            } catch (rangeError) {
                console.log('⚠️ Erreur range, méthode alternative:', rangeError);
                // Si erreur avec la range, essayer une méthode alternative
                const editorData = editor.getData();
                const htmlDoc = new DOMParser().parseFromString(editorData || '<p></p>', 'text/html');
                const fullText = htmlDoc.body.textContent || '';
                const lastAt = fullText.lastIndexOf('@');
                
                if (lastAt !== -1) {
                    const textAfter = fullText.substring(lastAt + 1).split(/\s/)[0];
                    if (textAfter && !textAfter.match(/[\s\n.,;!?]/)) {
                        const editorRect = editorContent.getBoundingClientRect();
                        showSuggestions(textAfter.toLowerCase(), {
                            x: editorRect.left + window.scrollX + 20,
                            y: editorRect.top + window.scrollY + 50
                        });
                    } else {
                        hideSuggestions();
                    }
                } else {
                    hideSuggestions();
                }
            }
        } catch (error) {
            console.error('❌ Erreur détection mention:', error);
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

// Gestion du type de reporting
function toggleElementSelection(show) {
    const elementSelection = document.getElementById('elementSelection');
    if (show) {
        elementSelection.style.display = 'block';
        document.getElementById('element_type').required = true;
        document.getElementById('element_id').required = true;
    } else {
        elementSelection.style.display = 'none';
        document.getElementById('element_type').required = false;
        document.getElementById('element_id').required = false;
        document.getElementById('element_type').value = '';
        document.getElementById('element_id').value = '';
        document.getElementById('element_id').disabled = true;
    }
}

// Gestion de la sélection d'élément
const assignments = @json($assignments);

function loadElements() {
    const elementType = document.getElementById('element_type').value;
    const elementId = document.getElementById('element_id');
    elementId.innerHTML = '<option value="">Sélectionner un élément</option>';
    elementId.disabled = true;
    
    if (elementType) {
        elementId.disabled = false;
        const filtered = assignments.filter(a => a.type === elementType);
        filtered.forEach(assignment => {
            const option = document.createElement('option');
            option.value = assignment.id;
            option.textContent = assignment.code + ' - ' + assignment.libelle;
            elementId.appendChild(option);
        });
    }
}

// Gestion des fichiers uploadés
const fileInput = document.getElementById('attachments');
const filesList = document.getElementById('filesList');
const maxSize = 50 * 1024 * 1024; // 50 MB

function handleFileSelect(e) {
    displayFiles(Array.from(e.target.files));
}

function handleDrop(e) {
    e.preventDefault();
    const uploadArea = e.currentTarget;
    uploadArea.style.borderColor = '#cbd5e1';
    uploadArea.style.background = 'linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%)';
    
    const files = Array.from(e.dataTransfer.files);
    const dt = new DataTransfer();
    files.forEach(file => dt.items.add(file));
    
    if (fileInput.files.length > 0) {
        Array.from(fileInput.files).forEach(file => dt.items.add(file));
    }
    
    fileInput.files = dt.files;
    displayFiles(Array.from(dt.files));
}

function handleDragOver(e) {
    e.preventDefault();
    const uploadArea = e.currentTarget;
    uploadArea.style.borderColor = '#667eea';
    uploadArea.style.background = 'linear-gradient(135deg, #e0f2fe 0%, #ddd6fe 100%)';
}

function handleDragLeave(e) {
    e.preventDefault();
    const uploadArea = e.currentTarget;
    uploadArea.style.borderColor = '#cbd5e1';
    uploadArea.style.background = 'linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%)';
}

function displayFiles(files) {
    filesList.innerHTML = '';
    files.forEach((file, index) => {
        if (file.size > maxSize) {
            showToast('error', `Le fichier "${file.name}" dépasse 50 MB`, 'Fichier trop volumineux');
            return;
        }
        
        const fileDiv = document.createElement('div');
        fileDiv.className = 'd-flex align-items-center justify-content-between p-3 mb-2 rounded-4 bg-light border';
        fileDiv.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="fas fa-file me-3 text-primary fs-4"></i>
                <div>
                    <div class="fw-bold small">${file.name}</div>
                    <div class="text-muted small">${(file.size / 1024 / 1024).toFixed(2)} MB</div>
                </div>
            </div>
            <button type="button" class="btn btn-sm btn-outline-danger rounded-pill" onclick="removeFile(${index})">
                <i class="fas fa-times"></i>
            </button>
        `;
        filesList.appendChild(fileDiv);
    });
}

function removeFile(index) {
    const dt = new DataTransfer();
    const files = Array.from(fileInput.files);
    files.splice(index, 1);
    files.forEach(file => dt.items.add(file));
    fileInput.files = dt.files;
    displayFiles(Array.from(dt.files));
}

// Style pour les cards de type
document.querySelectorAll('.type-card').forEach(card => {
    card.addEventListener('click', function() {
        const input = this.parentElement.querySelector('input[type="radio"]');
        input.checked = true;
        toggleElementSelection(input.value === 'element');
    });
});

// Ajouter un écouteur sur tous les checkboxes pour mettre à jour les IDs
document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('.weekly-log-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateSelectedLogIds);
    });
    
    // Initialiser les IDs sélectionnés au chargement
    updateSelectedLogIds();
});

function addSelectedLogsToActivities() {
    const checkboxes = document.querySelectorAll('.weekly-log-checkbox:checked');
    if (checkboxes.length === 0) {
        showToast('warning', 'Veuillez sélectionner au moins une activité', 'Aucune sélection');
        return;
    }
    
    const activitiesTextarea = document.getElementById('activites_realisees');
    let currentContent = activitiesTextarea.value.trim();
    
    let logsContent = '\n\n=== ACTIVITÉS AUTOMATIQUES DE LA SEMAINE ===\n\n';
    
    checkboxes.forEach((checkbox, index) => {
        const description = checkbox.getAttribute('data-description');
        const elementType = checkbox.getAttribute('data-element-type');
        const elementCode = checkbox.getAttribute('data-element-code');
        const date = checkbox.getAttribute('data-date');
        
        logsContent += `${index + 1}. [${date}] ${description}`;
        if (elementCode) {
            logsContent += ` (${elementType}: ${elementCode})`;
        }
        logsContent += '\n';
    });
    
    // Ajouter au contenu existant ou créer nouveau contenu
    if (currentContent) {
        activitiesTextarea.value = currentContent + logsContent;
    } else {
        activitiesTextarea.value = logsContent.trim();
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
</script>

<style>
.cursor-pointer {
    cursor: pointer;
}

.hover-lift {
    transition: all 0.3s ease;
}

.hover-lift:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important;
}

.transition-all {
    transition: all 0.3s ease;
}

.card-modern {
    transition: all 0.3s ease;
}

.type-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.1) !important;
}

input[type="radio"]:checked + .type-card {
    border-width: 3px !important;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1) !important;
}
</style>
@endpush

@endsection
