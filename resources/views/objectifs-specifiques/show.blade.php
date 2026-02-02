@extends('layouts.app')

@section('title', 'Détails OSP | ' . $objectifSpecifique->libelle)

@php
    $baseColor = $objectifSpecifique->getHierarchicalColor(2);
    $textColor = $objectifSpecifique->getTextColor($baseColor);
    $lightColor = $baseColor . '15';
    $os = $objectifSpecifique->objectifStrategique;
    $pilier = $os ? $os->pilier : null;
    $osColor = $os ? $os->getHierarchicalColor(1) : '#007bff';
@endphp

@section('content')
<div class="container-fluid p-0" style="background: #f8fafc; min-height: 100vh;">
    <!-- Header Premium -->
    <div class="header-premium shadow-sm mb-4" style="background: {{ $baseColor }}; color: {{ $textColor }}; padding: 3rem 2rem; position: relative; overflow: hidden;">
        <div style="position: absolute; top: -20px; right: -20px; font-size: 15rem; color: rgba(255,255,255,0.1); transform: rotate(-15deg);" class="d-none d-md-block">
            <i class="fas fa-list-check"></i>
        </div>
        
        <div class="container-fluid position-relative">
            <div class="d-flex align-items-center mb-3 mb-md-4">
                <a href="{{ $os ? route('objectifs-strategiques.show', $os) : route('objectifs-specifiques.index') }}" class="btn btn-link p-0 me-2 me-md-3 text-white transition-all hover-scale" title="Retour à l'Objectif Stratégique">
                    <i class="fas fa-arrow-left fs-5 fs-md-4"></i>
                </a>
                <nav aria-label="breadcrumb" class="d-none d-md-block" style="flex: 1; overflow-x: auto; -webkit-overflow-scrolling: touch;">
                    <ol class="breadcrumb mb-0 bg-transparent p-0" style="display: flex; flex-wrap: nowrap; align-items: center; white-space: nowrap; margin: 0;">
                        <li class="breadcrumb-item" style="display: flex; align-items: center; flex-shrink: 0;"><a href="{{ route('dashboard.personal') }}" class="text-white-50 text-decoration-none">Dashboard</a></li>
                        <li class="breadcrumb-item" style="display: flex; align-items: center; flex-shrink: 0; margin-left: 0.5rem;"><span class="text-white-50 mx-1">/</span><a href="{{ route('piliers.index') }}" class="text-white-50 text-decoration-none">Piliers</a></li>
                        @if($pilier)
                            <li class="breadcrumb-item" style="display: flex; align-items: center; flex-shrink: 0; margin-left: 0.5rem;"><span class="text-white-50 mx-1">/</span><a href="{{ route('piliers.show', $pilier) }}" class="text-white-50 text-decoration-none">{{ $pilier->code }}</a></li>
                        @endif
                        @if($os)
                            <li class="breadcrumb-item" style="display: flex; align-items: center; flex-shrink: 0; margin-left: 0.5rem;"><span class="text-white-50 mx-1">/</span><a href="{{ route('objectifs-strategiques.show', $os) }}" class="text-white-50 text-decoration-none">{{ $os->code }}</a></li>
                        @endif
                        <li class="breadcrumb-item active text-white" aria-current="page" style="display: flex; align-items: center; flex-shrink: 0; margin-left: 0.5rem;"><span class="text-white-50 mx-1">/</span>{{ $objectifSpecifique->code }}</li>
                    </ol>
                </nav>
            </div>

            <div class="row align-items-center">
                <div class="col-12 col-lg-8">
                    <div class="d-flex align-items-center mb-2 flex-wrap">
                        <span class="badge rounded-pill px-2 px-md-3 py-1 py-md-2 fw-bold me-2 me-md-3 mb-2 mb-md-0" style="background: rgba(255,255,255,0.2); border: 1px solid rgba(255,255,255,0.3); font-size: 0.75rem;">
                            {{ $objectifSpecifique->code_complet }}
                        </span>
                        <h1 class="display-5 fw-bold mb-0">{{ $objectifSpecifique->libelle }}</h1>
                    </div>
                    <p class="lead text-white-50 mb-3 mb-md-4">{{ $objectifSpecifique->description ?? 'Objectif spécifique opérationnel.' }}</p>
                    
                    <div class="d-flex gap-2 gap-md-3 flex-wrap">
                        <div class="info-card p-2 p-md-3 rounded-4 shadow-sm" style="background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2);">
                            <small class="d-block text-white-50 mb-1 fw-bold text-uppercase" style="font-size: 0.65rem;">Propriétaire</small>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-user-circle me-2 fs-5"></i>
                                <span class="fw-bold small">{{ $objectifSpecifique->owner ? $objectifSpecifique->owner->display_name : 'Non assigné' }}</span>
                            </div>
                        </div>
                        <div class="info-card p-2 p-md-3 rounded-4 shadow-sm position-relative" style="background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2);">
                            <small class="d-block text-white-50 mb-1 fw-bold text-uppercase" style="font-size: 0.65rem;">Taux d'avancement</small>
                            <div class="d-flex flex-column">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-chart-line me-2 fs-5"></i>
                                    <span class="fw-bold fs-4 progress-percentage" id="headerProgressionValue">{{ number_format($objectifSpecifique->taux_avancement, 1) }}%</span>
                                </div>
                                @if($os)
                                    <small class="d-block text-white-50 mt-1" id="headerOSProgressionValue">
                                        OS : {{ number_format($os->taux_avancement, 1) }}%
                                    </small>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-4 text-lg-end mt-3 mt-lg-0">
                    <div class="btn-group shadow-lg rounded-4 overflow-hidden w-100 w-lg-auto">
                        <a href="{{ route('objectifs-specifiques.history.page', $objectifSpecifique) }}" class="btn btn-white px-2 px-md-4 py-2 py-md-3 fw-bold text-info border-end text-decoration-none">
                            <i class="fas fa-history me-1 me-md-2"></i><span class="d-none d-sm-inline">Historique</span>
                        </a>
                        @php
                            $canModify = Auth::user()->canUpdateProgressionOSP($objectifSpecifique);
                            $isLocked = $objectifSpecifique->isLocked();
                            $canDecrease = $isLocked ? $objectifSpecifique->canDecreaseProgress(Auth::user()) : true;
                            $isDisabled = $isLocked && !$canDecrease;
                        @endphp
                        @if($canModify)
                        <button type="button" 
                                class="btn btn-white px-2 px-md-4 py-2 py-md-3 fw-bold {{ $isDisabled ? 'text-muted' : 'text-primary' }} border-end osp-progression-btn {{ $isDisabled ? 'disabled' : '' }}" 
                                @if(!$isDisabled)
                                data-bs-toggle="popover"
                                data-bs-placement="bottom"
                                data-bs-trigger="click"
                                data-bs-html="true"
                                @endif
                                data-osp-id="{{ $objectifSpecifique->id }}"
                                data-osp-color="{{ $baseColor }}"
                                data-osp-progression="{{ $objectifSpecifique->taux_avancement }}"
                                data-osp-locked="{{ $isLocked ? 'true' : 'false' }}"
                                data-is-admin="{{ Auth::user()->isAdminGeneral() ? 'true' : 'false' }}"
                                @if($isDisabled)
                                disabled
                                style="opacity: 0.5; cursor: not-allowed;"
                                title="Vous n'avez pas le droit de modifier la progression d'un objectif validé à 100%"
                                @else
                                title="Modifier la progression"
                                @endif>
                            <i class="fas fa-chart-line me-1 me-md-2"></i><span class="d-none d-sm-inline">Progression</span>
                        </button>
                        @endif
                        @if(Auth::user()->canEditObjectifSpecifique($objectifSpecifique))
                        <a href="{{ route('objectifs-specifiques.edit', [$objectifSpecifique, 'redirect_to' => route('objectifs-specifiques.show', $objectifSpecifique)]) }}" class="btn btn-white px-2 px-md-4 py-2 py-md-3 fw-bold text-dark border-end text-decoration-none">
                            <i class="fas fa-edit me-1 me-md-2"></i><span class="d-none d-sm-inline">Modifier</span>
                        </a>
                        @endif
                        @if(Auth::user()->canDeleteObjectifSpecifique($objectifSpecifique))
                        <button type="button" class="btn btn-white px-4 py-3 fw-bold text-danger" onclick="supprimerOSP({{ $objectifSpecifique->id }}, '{{ addslashes($objectifSpecifique->libelle) }}')">
                            <i class="fas fa-trash me-2"></i>Supprimer
                        </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid px-4 py-3">
        <div class="row g-4">
            <!-- Sidebar Statut -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold text-dark mb-4 border-bottom pb-3">Statut & Délais</h5>
                        
                        <div class="mb-4">
                            <label class="text-secondary small fw-bold text-uppercase mb-1">Date d'échéance</label>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-calendar-alt me-2 text-primary"></i>
                                <span class="fw-bold">{{ $objectifSpecifique->date_echeance ? $objectifSpecifique->date_echeance->format('d/m/Y') : 'Non définie' }}</span>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="text-secondary small fw-bold text-uppercase mb-1">Date de réalisation</label>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-calendar-check me-2 text-success"></i>
                                <span class="fw-bold">{{ $objectifSpecifique->date_realisation ? $objectifSpecifique->date_realisation->format('d/m/Y') : 'En cours' }}</span>
                            </div>
                        </div>

                        <div class="mb-0">
                            <label class="text-secondary small fw-bold text-uppercase mb-2 d-block">Progression Générale</label>
                            <div class="progress rounded-pill shadow-inner mb-2" style="height: 12px; background: #eaedf0;">
                                <div class="progress-bar rounded-pill" id="sidebarProgressBar" role="progressbar" style="width: {{ $objectifSpecifique->taux_avancement }}%; background: {{ $baseColor }};" aria-valuenow="{{ $objectifSpecifique->taux_avancement }}" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <small class="text-secondary fw-bold" id="sidebarProgressionText">{{ number_format($objectifSpecifique->taux_avancement, 1) }}% complété</small>
                        </div>
                    </div>
                </div>

                <!-- Parents Cards -->
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold text-dark mb-4 d-flex align-items-center">
                            <i class="fas fa-sitemap me-2 text-primary"></i>
                            Ancrage Stratégique
                        </h5>
                        
                        @if($os)
                        <div class="parent-card p-3 rounded-4 mb-3 shadow-sm border" style="border-left: 5px solid {{ $osColor }} !important;">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-primary-soft text-primary text-uppercase fw-bold px-2 py-1" style="font-size: 0.65rem;">
                                    <i class="fas fa-bullseye me-1"></i>Objectif Stratégique
                                </span>
                                <span class="badge bg-light text-primary fw-bold" style="font-size: 0.75rem;">
                                    {{ number_format($os->taux_avancement, 1) }}%
                                </span>
                            </div>
                            <h6 class="fw-bold mb-2 line-clamp-2 parent-card-title" title="{{ $os->libelle }}">{{ $os->libelle }}</h6>
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <small class="text-secondary text-uppercase fw-semibold" style="font-size: 0.65rem;">
                                    Progression
                                </small>
                            </div>
                            <div class="progress" style="height: 6px; background: #e5e7eb;">
                                <div class="progress-bar" style="width: {{ max(0, $os->taux_avancement) }}%; background: {{ $osColor }};"></div>
                            </div>
                        </div>
                        @endif

                        @if($pilier)
                        @php $pColor = $pilier->getHierarchicalColor(0); @endphp
                        <div class="parent-card p-3 rounded-4 shadow-sm border" style="border-left: 5px solid {{ $pColor }} !important;">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-light text-dark text-uppercase fw-bold px-2 py-1" style="font-size: 0.65rem;">
                                    <i class="fas fa-layer-group me-1"></i>Pilier
                                </span>
                                <span class="badge bg-light text-success fw-bold" style="font-size: 0.75rem;">
                                    {{ number_format($pilier->taux_avancement, 1) }}%
                                </span>
                            </div>
                            <h6 class="fw-bold mb-2 line-clamp-2 parent-card-title" title="{{ $pilier->libelle }}">{{ $pilier->libelle }}</h6>
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <small class="text-secondary text-uppercase fw-semibold" style="font-size: 0.65rem;">
                                    Progression
                                </small>
                            </div>
                            <div class="progress" style="height: 6px; background: #e5e7eb;">
                                <div class="progress-bar" style="width: {{ max(0, $pilier->taux_avancement) }}%; background: {{ $pColor }};"></div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Main Content: Description & Commentaires -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <h4 class="fw-bold text-dark mb-4">Description de l'Objectif</h4>
                        <div class="p-4 rounded-4 bg-light text-secondary mb-5" style="border-left: 4px solid {{ $baseColor }};">
                            {{ $objectifSpecifique->description ?? 'Aucune description détaillée n\'a été fournie pour cet objectif spécifique.' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Progression supprimée - remplacée par éditeur inline dans le header --}}

<style>
    .header-premium { min-height: 350px; }
    .btn-white { background: white; color: #1e293b; border: 1px solid #e2e8f0; }
    .btn-white:hover { background: #f8fafc; transform: translateY(-2px); }
    .transition-all { transition: all 0.3s ease; }
    .hover-scale:hover { transform: scale(1.1); }
    .hover-lift:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
    .shadow-inner { box-shadow: inset 0 2px 4px 0 rgba(0,0,0,0.06); }
    .line-clamp-1 { display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; }
    .parent-card { transition: all 0.3s ease; }
    .parent-card:hover { transform: translateX(5px); background: #f8fafc; }
    
    .custom-range::-webkit-slider-thumb { background: {{ $baseColor }}; }
    .custom-range::-moz-range-thumb { background: {{ $baseColor }}; }
    .custom-range::-ms-thumb { background: {{ $baseColor }}; }
    
    /* Styles pour les popovers de progression OSP */
    .popover {
        max-width: 350px;
    }
    
    .popover-body {
        padding: 0;
    }
    
    /* Styles pour le champ de saisie de progression */
    .popover-body input[type="number"] {
        margin: 0;
        padding: 10px;
        font-size: 1.1rem;
        font-weight: 600;
        text-align: center;
        border-radius: 8px;
        border: 2px solid;
        transition: all 0.2s ease;
    }
    
    .popover-body input[type="number"]:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.25);
        transform: scale(1.02);
    }
    
    .popover-body input[type="number"]::-webkit-inner-spin-button,
    .popover-body input[type="number"]::-webkit-outer-spin-button {
        opacity: 1;
        height: 20px;
    }
    
    .popover-body .btn-sm {
        padding: 8px 16px;
        font-size: 0.875rem;
    }
</style>

@push('scripts')
<script>
// Variables globales pour stocker les valeurs initiales
const ospInitialValues = {};

// Fonction helper pour initialiser le champ de saisie (définie globalement)
function initializeOSPProgressionInput(input, ospId, raisonContainer, raisonField, isLocked, btn, isAdmin = false) {
    // Définir la couleur d'accent
    const ospColor = btn.getAttribute('data-osp-color');
    if (ospColor && input) {
        input.style.borderColor = ospColor;
        input.style.color = ospColor;
    }
    
    // Initialiser avec la valeur actuelle
    const currentValue = ospInitialValues[ospId] || parseFloat(input.value) || 0;
    input.value = Math.round(currentValue);
    
    // S'assurer que le champ est visible
    if (input) {
        input.style.display = 'block';
        input.style.visibility = 'visible';
        input.style.opacity = '1';
    }
    
    // Permettre jusqu'à 100% pour tous (le serveur gérera le blocage à 99% si nécessaire)
    const maxValue = 100;
    
    // Validation en temps réel : limiter selon le rôle
    input.addEventListener('input', function() {
        let value = parseInt(this.value);
        
        // Si la valeur est vide ou invalide, ne rien faire
        if (isNaN(value)) {
            return;
        }
        
        // Limiter entre 0 et 100
        if (value < 0) {
            value = 0;
            this.value = 0;
        } else if (value > 100) {
            value = 100;
            this.value = 100;
        }
        
        // Afficher le champ raison si nécessaire (diminution d'un OSP verrouillé)
        if (isLocked && value < currentValue) {
            if (raisonContainer) raisonContainer.style.display = 'block';
            if (raisonField) raisonField.setAttribute('required', 'required');
        } else {
            if (raisonContainer) raisonContainer.style.display = 'none';
            if (raisonField) {
                raisonField.value = '';
                raisonField.removeAttribute('required');
            }
        }
    });
    
    // Validation à la perte de focus
    input.addEventListener('blur', function() {
        let value = parseInt(this.value);
        if (isNaN(value) || value < 0) {
            this.value = 0;
        } else if (value > 100) {
            this.value = 100;
        } else {
            this.value = Math.round(value);
        }
    });
    
    // Focus automatique sur le champ à l'ouverture
    setTimeout(() => {
        input.focus();
        input.select();
    }, 100);
}

// Fonction pour créer le contenu HTML du popover
function createOSPProgressionPopoverContent(ospId, ospColor, progression, isLocked, isAdmin = false) {
    const progressionInt = Math.round(parseFloat(progression));
    // Échapper les caractères spéciaux pour éviter les problèmes dans le HTML
    const escapedColor = ospColor.replace(/'/g, "\\'").replace(/"/g, '&quot;');
    const isLockedStr = isLocked ? 'true' : 'false';
    const isAdminStr = isAdmin ? 'true' : 'false';
    
    // Limiter à 99% maximum si l'utilisateur n'est pas admin général
    const maxValue = isAdmin ? 100 : 99;
    const maxValueText = isAdmin ? '100' : '99';
    const helpText = isAdmin 
        ? 'Saisissez la nouvelle valeur de progression (0-100)' 
        : 'Saisissez la nouvelle valeur de progression (0-99). Pour atteindre 100%, une validation est requise.';
    
    // Créer le HTML du popover
    const html = '<div id="popover-progression-' + ospId + '" style="min-width: 300px; padding: 12px;">' +
        '<small class="text-secondary d-block mb-3" style="font-size: 0.85rem;">' + helpText + '</small>' +
        '<div class="d-flex align-items-center gap-3 mb-3" style="padding: 8px 0;">' +
        '<input type="number" class="form-control" id="popoverInput_' + ospId + '" min="0" max="' + maxValue + '" step="1" value="' + progressionInt + '" ' +
        'data-is-admin="' + isAdminStr + '" ' +
        'style="font-size: 1.1rem; font-weight: 600; text-align: center; color: ' + ospColor + '; border: 2px solid ' + ospColor + '; border-radius: 8px; padding: 10px; width: 120px; flex-shrink: 0;" ' +
        'placeholder="0-' + maxValueText + '">' +
        '<span class="fw-bold" style="color: ' + ospColor + '; font-size: 1.3rem; flex-shrink: 0;">%</span>' +
        '</div>' +
        '<div id="popoverRaisonContainer_' + ospId + '" style="display: none; margin-bottom: 12px;">' +
        '<label class="form-label fw-bold text-dark small mb-2">Raison de la diminution <span class="text-danger">*</span></label>' +
        '<textarea class="form-control form-control-sm" id="popoverRaison_' + ospId + '" rows="2" placeholder="Minimum 10 caractères..."></textarea>' +
        '<small class="text-muted">Obligatoire pour diminuer la progression d\'un objectif validé à 100%</small>' +
        '</div>' +
        '<div class="d-flex gap-2">' +
        '<button type="button" class="btn btn-sm btn-outline-secondary flex-grow-1" onclick="window.closeOSPProgressionPopover(' + ospId + ')">' +
        '<i class="fas fa-times me-1"></i>Annuler' +
        '</button>' +
        '<button type="button" class="btn btn-sm flex-grow-1 text-white" style="background: ' + ospColor + ';" onclick="window.saveOSPProgressionFromPopover(' + ospId + ', \'' + escapedColor + '\', ' + isLockedStr + ')">' +
        '<i class="fas fa-check me-1"></i>Enregistrer' +
        '</button>' +
        '</div>' +
        '</div>';
    
    return html;
}

// Fonction pour fermer le popover de progression
window.closeOSPProgressionPopover = function(ospId) {
    // Chercher le bouton qui a déclenché le popover
    const btn = document.querySelector(`[data-osp-id="${ospId}"].osp-progression-btn`);
    if (btn) {
        const popover = bootstrap.Popover.getInstance(btn);
        if (popover) {
            popover.hide();
        } else {
            // Si l'instance n'existe pas, chercher le popover directement et le masquer
            const activePopover = document.querySelector('.popover.show');
            if (activePopover) {
                activePopover.classList.remove('show');
                activePopover.style.display = 'none';
            }
        }
    } else {
        // Méthode de secours : fermer tous les popovers actifs
        const activePopover = document.querySelector('.popover.show');
        if (activePopover) {
            const popoverInstance = bootstrap.Popover.getInstance(activePopover._element || activePopover);
            if (popoverInstance) {
                popoverInstance.hide();
            } else {
                activePopover.classList.remove('show');
                activePopover.style.display = 'none';
            }
        }
    }
    
    // Réinitialiser les boutons dans le popover s'il existe encore
    const popoverElement = document.querySelector(`#popover-progression-${ospId}`);
    if (popoverElement) {
        const saveBtn = popoverElement.querySelector('button[onclick*="saveOSPProgressionFromPopover"]');
        if (saveBtn) {
            saveBtn.disabled = false;
            saveBtn.innerHTML = '<i class="fas fa-check me-1"></i>Enregistrer';
        }
    }
}

// Fonction pour sauvegarder la progression depuis le popover
window.saveOSPProgressionFromPopover = function(ospId, color, isLocked = false) {
    // Chercher le champ input
    let input = document.getElementById(`popoverInput_${ospId}`);
    if (!input) {
        const activePopover = document.querySelector('.popover.show');
        if (activePopover) {
            input = activePopover.querySelector(`#popoverInput_${ospId}`) || activePopover.querySelector('input[type="number"]');
        }
    }
    if (!input) {
        const popoverElement = document.querySelector(`#popover-progression-${ospId}`);
        if (popoverElement) {
            input = popoverElement.querySelector('input[type="number"]');
        }
    }
    
    if (!input) {
        console.error('Champ de saisie non trouvé pour OSP ID:', ospId);
        showToast('error', 'Erreur: champ de saisie non trouvé', 'Erreur');
        return;
    }
    
    // Récupérer et valider la valeur
    let value = parseInt(input.value);
    if (isNaN(value)) {
        showToast('error', 'Veuillez saisir un nombre valide entre 0 et 100', 'Valeur invalide');
        input.focus();
        return;
    }
    
    // Vérifier si l'utilisateur est admin général (récupérer depuis l'input ou le bouton)
    let isAdmin = false;
    if (input) {
        isAdmin = input.getAttribute('data-is-admin') === 'true';
    }
    // Si pas trouvé dans l'input, chercher dans le bouton
    if (!isAdmin) {
        const btn = document.querySelector(`[data-osp-id="${ospId}"].osp-progression-btn`);
        if (btn) {
            isAdmin = btn.getAttribute('data-is-admin') === 'true';
        }
    }
    // Limiter entre 0 et 100 (le serveur gérera le blocage à 99% si nécessaire)
    if (value < 0) value = 0;
    if (value > 100) {
        value = 100;
        input.value = 100;
    }
    
    // Récupérer la valeur initiale depuis headerProgressionValue (cette page n'a pas de cartes OSP)
    const headerProgressionValue = document.getElementById('headerProgressionValue');
    const initialValue = ospInitialValues[ospId] || (headerProgressionValue ? parseFloat(headerProgressionValue.textContent.replace('%', '').trim()) : value);
    
    const raisonField = document.getElementById(`popoverRaison_${ospId}`);
    const raisonContainer = document.getElementById(`popoverRaisonContainer_${ospId}`);
    
    // Vérifier si la raison est requise
    if (isLocked && value < initialValue) {
        const raison = raisonField?.value.trim() || '';
        if (!raison || raison.length < 10) {
            showToast('error', 'La raison est obligatoire et doit contenir au moins 10 caractères', 'Champ requis');
            if (raisonContainer) raisonContainer.style.display = 'block';
            if (raisonField) {
                raisonField.setAttribute('required', 'required');
                raisonField.focus();
            }
            return;
        }
    }
    
    const bodyData = { taux_avancement: value };
    if (isLocked && value < initialValue && raisonField?.value.trim()) {
        bodyData.raison = raisonField.value.trim();
    }
    
    // Désactiver le bouton pendant la sauvegarde
    let saveBtn = document.querySelector(`#popover-progression-${ospId} button[onclick*="saveOSPProgressionFromPopover"]`);
    if (!saveBtn) {
        // Chercher dans le popover actif
        const activePopover = document.querySelector('.popover.show');
        if (activePopover) {
            saveBtn = activePopover.querySelector('button[onclick*="saveOSPProgressionFromPopover"]');
        }
    }
    const originalSaveBtnContent = saveBtn ? saveBtn.innerHTML : '';
    if (saveBtn) {
        saveBtn.disabled = true;
        saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Enregistrement...';
    }
    
    fetch(`/objectifs-specifiques/${ospId}/taux-avancement`, {
        method: 'PATCH',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify(bodyData)
    })
    .then(async r => {
        // Vérifier si la réponse est OK
        if (!r.ok) {
            const errorText = await r.text();
            let errorData;
            try {
                errorData = JSON.parse(errorText);
            } catch (e) {
                // Si ce n'est pas du JSON, c'est probablement une page HTML d'erreur
                let errorMessage = `Erreur HTTP ${r.status}: ${r.statusText}`;
                if (r.status === 403) {
                    errorMessage = 'Accès non autorisé. Vous n\'avez pas le droit de modifier cette progression.';
                } else if (r.status === 422) {
                    errorMessage = 'Erreur de validation. Vérifiez les données saisies.';
                } else if (r.status === 500) {
                    errorMessage = 'Erreur serveur. Veuillez réessayer plus tard.';
                }
                errorData = { message: errorMessage, success: false };
            }
            // Si c'est une erreur JSON, la traiter comme une réponse normale mais avec success: false
            if (errorData.success === false || r.status >= 400) {
                return Promise.reject(new Error(errorData.message || `Erreur HTTP ${r.status}`));
            }
            return errorData;
        }
        return r.json();
    })
    .then(d => {
        if (d.success) {
            // Récupérer la progression depuis la réponse du serveur (priorité) ou utiliser la valeur saisie
            // Le serveur retourne updated_taux.objectif_specifique qui contient la valeur réelle enregistrée
            let actualProgress = value; // Valeur par défaut
            if (d.updated_taux && d.updated_taux.objectif_specifique !== undefined) {
                actualProgress = d.updated_taux.objectif_specifique;
            } else if (d.taux_avancement !== undefined) {
                actualProgress = d.taux_avancement;
            }
            
            const actualProgressOS = (d.updated_taux && d.updated_taux.objectif_strategique !== undefined) ? d.updated_taux.objectif_strategique : 0;
            const actualProgressPilier = (d.updated_taux && d.updated_taux.pilier !== undefined) ? d.updated_taux.pilier : 0;
            
            console.log('📊 Mise à jour progression - Données reçues:', {
                'd': d,
                'updated_taux': d.updated_taux,
                'actualProgress': actualProgress,
                'actualProgressOS': actualProgressOS,
                'actualProgressPilier': actualProgressPilier,
                'value (saisie)': value
            });
            
            if (d.statut_validation === 'en_attente') {
                showToast('warning', 'Progression figée à 99% en attente de validation', 'Validation requise');
            } else {
                showToast('success', `Progression mise à jour à ${actualProgress}% avec succès`, 'Progression mise à jour');
            }
            
            // Émettre un événement pour la mise à jour en temps réel (si le système d'événements est disponible)
            try {
                if (typeof window !== 'undefined' && window.dispatchEvent) {
                    const progressData = {
                        element_type: 'objectif_specifique',
                        element_id: ospId,
                        taux_avancement: actualProgress,
                        objectif_strategique_id: d.updated_taux?.objectif_strategique_id || null,
                        objectif_strategique_taux: actualProgressOS,
                        pilier_id: d.updated_taux?.pilier_id || null,
                        pilier_taux: actualProgressPilier,
                        timestamp: Date.now()
                    };
                    window.dispatchEvent(new CustomEvent('progress-updated', { detail: progressData }));
                }
            } catch (e) {
                console.warn('Impossible d\'émettre l\'événement progress-updated:', e);
            }
            
            // Mettre à jour l'affichage dans le header (avec animation pour indiquer le changement)
            const headerProgression = document.getElementById('headerProgressionValue');
            if (headerProgression) {
                const newValue = parseFloat(actualProgress).toFixed(1) + '%';
                console.log('🔄 Mise à jour header OSP progression:', headerProgression.textContent, '→', newValue);
                headerProgression.textContent = newValue;
                // Animation pour indiquer le changement
                headerProgression.style.transition = 'all 0.3s ease';
                headerProgression.style.transform = 'scale(1.1)';
                setTimeout(() => {
                    if (headerProgression) {
                        headerProgression.style.transform = 'scale(1)';
                    }
                }, 300);
            } else {
                console.warn('⚠️ headerProgressionValue non trouvé pour mise à jour');
            }
            
            // Mettre à jour la barre de progression dans la sidebar
            const sidebarProgressBar = document.getElementById('sidebarProgressBar');
            if (sidebarProgressBar) {
                sidebarProgressBar.style.width = Math.max(0, actualProgress) + '%';
                sidebarProgressBar.setAttribute('aria-valuenow', actualProgress);
            }
            
            // Mettre à jour le texte de progression dans la sidebar
            const sidebarProgressionText = document.getElementById('sidebarProgressionText');
            if (sidebarProgressionText) {
                sidebarProgressionText.textContent = parseFloat(actualProgress).toFixed(1) + '% complété';
            }
            
            // Mettre à jour la progression de l'Objectif Stratégique (OS) dans le header si un bloc dédié existe
            const headerOSProgress = document.getElementById('headerOSProgressionValue');
            if (headerOSProgress && actualProgressOS >= 0) {
                headerOSProgress.textContent = 'OS : ' + parseFloat(actualProgressOS).toFixed(1) + '%';
            }
            
            // Mettre à jour la progression Pilier dans la sidebar si visible
            const pilierProgressValue = document.querySelector('.parent-card .progress-bar');
            if (pilierProgressValue && actualProgressPilier > 0) {
                pilierProgressValue.style.width = Math.max(0, actualProgressPilier) + '%';
            }
            
            // Mettre à jour la valeur initiale stockée pour les prochains popovers
            try {
                ospInitialValues[ospId] = parseFloat(actualProgress);
                const triggerBtn = document.querySelector(`[data-osp-id="${ospId}"].osp-progression-btn`);
                if (triggerBtn) {
                    triggerBtn.setAttribute('data-osp-progression', actualProgress);
                }
            } catch (e) {
                console.warn('Impossible de mettre à jour ospInitialValues après sauvegarde:', e);
            }
            
            // Fermer le popover
            window.closeOSPProgressionPopover(ospId);
            
            // Réinitialiser le bouton
            if (saveBtn) {
                saveBtn.disabled = false;
                saveBtn.innerHTML = originalSaveBtnContent || '<i class="fas fa-check me-1"></i>Enregistrer';
            }
        } else {
            showToast('error', d.message || 'Erreur lors de la mise à jour de la progression', 'Erreur');
            // Réinitialiser le bouton en cas d'erreur
            if (saveBtn) {
                saveBtn.disabled = false;
                saveBtn.innerHTML = originalSaveBtnContent || '<i class="fas fa-check me-1"></i>Enregistrer';
            }
        }
    })
    .catch(e => {
        console.error('Erreur lors de la mise à jour de la progression:', e);
        // Afficher un message d'erreur plus détaillé
        const errorMessage = e.message || 'Erreur réseau lors de la mise à jour';
        showToast('error', errorMessage, 'Erreur réseau');
        // Réinitialiser le bouton en cas d'erreur réseau
        if (saveBtn) {
            saveBtn.disabled = false;
            saveBtn.innerHTML = originalSaveBtnContent || '<i class="fas fa-check me-1"></i>Enregistrer';
        }
    });
}

// Initialiser les popovers Bootstrap
document.addEventListener('DOMContentLoaded', function() {
    // Initialiser tous les popovers de progression (uniquement ceux qui ne sont pas désactivés)
    document.querySelectorAll('.osp-progression-btn:not(.disabled)').forEach(btn => {
        const ospId = btn.getAttribute('data-osp-id');
        const ospColor = btn.getAttribute('data-osp-color');
        const isLocked = btn.getAttribute('data-osp-locked') === 'true';
        // S'assurer que isAdmin est bien récupéré et défini
        const isAdminAttr = btn.getAttribute('data-is-admin');
        const isAdmin = (isAdminAttr === 'true');
        const progression = btn.getAttribute('data-osp-progression') || '0';
        const progressValue = document.getElementById('headerProgressionValue');
        
        // Sauvegarder la valeur initiale
        if (progressValue) {
            ospInitialValues[ospId] = parseFloat(progressValue.textContent.replace('%', '').trim());
        } else {
            ospInitialValues[ospId] = parseFloat(progression);
        }
        
        // Créer le contenu du popover
        const popoverContent = createOSPProgressionPopoverContent(ospId, ospColor, progression, isLocked, isAdmin);
        
        // Initialiser le popover avec le contenu
        const popover = new bootstrap.Popover(btn, {
            html: true,
            trigger: 'click',
            placement: 'bottom',
            container: 'body',
            content: popoverContent,
            sanitize: false // Désactiver la sanitization pour permettre le HTML
        });
        
        // S'assurer que le contenu est injecté correctement dans le popover-body
        btn.addEventListener('show.bs.popover', function() {
            // Attendre que le popover soit complètement affiché
            setTimeout(() => {
                const popoverTip = document.querySelector('.popover.show');
                if (popoverTip) {
                    const popoverBody = popoverTip.querySelector('.popover-body');
                    if (popoverBody) {
                        // Vérifier si le contenu est vide ou si le champ input n'existe pas
                        const existingInput = popoverBody.querySelector('#popoverInput_' + ospId);
                        if (!existingInput || !popoverBody.innerHTML || popoverBody.innerHTML.trim() === '') {
                            // Injecter le contenu directement dans le body du popover
                            popoverBody.innerHTML = popoverContent;
                        }
                    } else {
                        // Si le popover-body n'existe pas, le créer et injecter le contenu
                        const popoverContentDiv = popoverTip.querySelector('.popover-content') || popoverTip;
                        if (popoverContentDiv) {
                            const bodyDiv = document.createElement('div');
                            bodyDiv.className = 'popover-body';
                            bodyDiv.innerHTML = popoverContent;
                            popoverContentDiv.appendChild(bodyDiv);
                        }
                    }
                }
            }, 10);
        });
        
        // Quand le popover est affiché, initialiser le champ de saisie
        btn.addEventListener('shown.bs.popover', function() {
            // Capturer les variables dans la closure pour éviter les erreurs de référence
            // S'assurer que toutes les variables sont bien définies
            const capturedOspId = ospId;
            const capturedIsLocked = isLocked;
            // Récupérer isAdmin depuis le bouton pour être sûr qu'il est défini
            const capturedIsAdmin = btn.getAttribute('data-is-admin') === 'true';
            const capturedBtn = btn;
            
            // Utiliser plusieurs tentatives pour trouver le champ
            function findAndInitializeInput(attempt = 0) {
                const maxAttempts = 10;
                if (attempt >= maxAttempts) {
                    console.error('Champ de saisie non trouvé pour OSP ID:', capturedOspId, 'après', maxAttempts, 'tentatives');
                    return;
                }
                
                // Chercher le champ input dans le popover
                let input = null;
                let raisonContainer = null;
                let raisonField = null;
                
                // Méthode 1: Chercher par ID direct
                input = document.getElementById(`popoverInput_${capturedOspId}`);
                raisonContainer = document.getElementById(`popoverRaisonContainer_${capturedOspId}`);
                raisonField = document.getElementById(`popoverRaison_${capturedOspId}`);
                
                // Méthode 2: Chercher dans le popover actif
                if (!input) {
                    const activePopover = document.querySelector('.popover.show, .popover[data-bs-popper]');
                    if (activePopover) {
                        input = activePopover.querySelector(`#popoverInput_${capturedOspId}`) || activePopover.querySelector('input[type="number"]');
                        if (!raisonContainer) raisonContainer = activePopover.querySelector(`#popoverRaisonContainer_${capturedOspId}`);
                        if (!raisonField) raisonField = activePopover.querySelector(`#popoverRaison_${capturedOspId}`);
                    }
                }
                
                // Méthode 3: Chercher dans le conteneur du popover
                if (!input) {
                    const popoverElement = document.querySelector(`#popover-progression-${capturedOspId}`);
                    if (popoverElement) {
                        input = popoverElement.querySelector('input[type="number"]');
                        if (!raisonContainer) raisonContainer = popoverElement.querySelector(`#popoverRaisonContainer_${capturedOspId}`);
                        if (!raisonField) raisonField = popoverElement.querySelector(`#popoverRaison_${capturedOspId}`);
                    }
                }
                
                // Méthode 4: Chercher dans le body (le popover est dans body)
                if (!input) {
                    input = document.querySelector(`#popoverInput_${capturedOspId}`);
                    if (!raisonContainer) raisonContainer = document.querySelector(`#popoverRaisonContainer_${capturedOspId}`);
                    if (!raisonField) raisonField = document.querySelector(`#popoverRaison_${capturedOspId}`);
                }
                
                if (input) {
                    console.log('Champ de saisie trouvé pour OSP ID:', capturedOspId, 'à la tentative', attempt + 1);
                    initializeOSPProgressionInput(input, capturedOspId, raisonContainer, raisonField, capturedIsLocked, capturedBtn, capturedIsAdmin);
                } else {
                    // Réessayer après un court délai
                    setTimeout(() => findAndInitializeInput(attempt + 1), 50);
                }
            }
            
            // Commencer la recherche
            requestAnimationFrame(() => {
                findAndInitializeInput();
            });
        });
        
        // Fermer les autres popovers quand on en ouvre un nouveau
        btn.addEventListener('show.bs.popover', function(e) {
            // Fermer les autres popovers
            document.querySelectorAll('.osp-progression-btn').forEach(otherBtn => {
                if (otherBtn !== btn) {
                    const otherPopover = bootstrap.Popover.getInstance(otherBtn);
                    if (otherPopover) {
                        otherPopover.hide();
                    }
                }
            });
        });
    });
});

function supprimerOSP(id, libelle) {
    if (confirm(`Confirmer la suppression de l'objectif: ${libelle} ?`)) {
        fetch(`/objectifs-specifiques/${id}`, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
        }).then(r => r.json()).then(d => {
            if (d.success) window.location.href = '{{ $os ? route("objectifs-strategiques.show", $os) : route("objectifs-specifiques.index") }}';
            else alert(d.message);
        });
    }
}

</script>
@endpush
@endsection