@extends('layouts.app')

@section('title', 'Détails OS | ' . $objectifStrategique->libelle)

@php
    $baseColor = $objectifStrategique->getHierarchicalColor(1);
    $textColor = $objectifStrategique->getTextColor($baseColor);
    $lightColor = $baseColor . '15';
    $pilier = $objectifStrategique->pilier;
    $pilierColor = $pilier ? $pilier->getHierarchicalColor(0) : '#007bff';
@endphp

@section('content')
<div class="container-fluid p-0" style="background: #f8fafc; min-height: 100vh;">
    <!-- Header Premium -->
    <div class="header-premium shadow-sm mb-4" style="background: {{ $baseColor }}; color: {{ $textColor }}; padding: 3rem 2rem; position: relative; overflow: hidden;">
        <div style="position: absolute; top: -20px; right: -20px; font-size: 15rem; color: rgba(255,255,255,0.1); transform: rotate(-15deg);" class="d-none d-md-block">
            <i class="fas fa-bullseye"></i>
        </div>
        
        <div class="container-fluid position-relative">
            <div class="d-flex align-items-center mb-4">
                <a href="{{ $pilier ? route('piliers.show', $pilier) : route('objectifs-strategiques.index') }}" class="btn btn-link p-0 me-3 text-white transition-all hover-scale" title="Retour au Pilier">
                    <i class="fas fa-arrow-left fs-4"></i>
                </a>
                <nav aria-label="breadcrumb" style="flex: 1; overflow-x: auto; -webkit-overflow-scrolling: touch;">
                    <ol class="breadcrumb mb-0 bg-transparent p-0" style="display: flex; flex-wrap: nowrap; align-items: center; white-space: nowrap; margin: 0;">
                        <li class="breadcrumb-item" style="display: flex; align-items: center; flex-shrink: 0;"><a href="{{ route('dashboard.personal') }}" class="text-white-50 text-decoration-none">Dashboard</a></li>
                        <li class="breadcrumb-item" style="display: flex; align-items: center; flex-shrink: 0; margin-left: 0.5rem;"><span class="text-white-50 mx-1">/</span><a href="{{ route('piliers.index') }}" class="text-white-50 text-decoration-none">Piliers</a></li>
                        @if($pilier)
                            <li class="breadcrumb-item" style="display: flex; align-items: center; flex-shrink: 0; margin-left: 0.5rem;"><span class="text-white-50 mx-1">/</span><a href="{{ route('piliers.show', $pilier) }}" class="text-white-50 text-decoration-none">{{ $pilier->code }}</a></li>
                        @endif
                        <li class="breadcrumb-item active text-white" aria-current="page" style="display: flex; align-items: center; flex-shrink: 0; margin-left: 0.5rem;"><span class="text-white-50 mx-1">/</span>{{ $objectifStrategique->code }}</li>
                    </ol>
                </nav>
            </div>

            <div class="row align-items-center g-3">
                <div class="col-12 col-lg-6" data-os-id="{{ $objectifStrategique->id }}">
                    <div class="d-flex align-items-center mb-2 flex-wrap">
                        <span class="badge rounded-pill px-2 px-md-3 py-1 py-md-2 fw-bold me-2 me-md-3 mb-2 mb-md-0" style="background: rgba(255,255,255,0.2); border: 1px solid rgba(255,255,255,0.3); font-size: 0.75rem;">
                            {{ $pilier ? $pilier->code : '' }}.{{ $objectifStrategique->code }}
                        </span>
                        <h1 class="display-5 fw-bold mb-0">{{ $objectifStrategique->libelle }}</h1>
                    </div>
                    <p class="lead text-white-50 mb-3 mb-md-4">{{ $objectifStrategique->description ?? 'Objectif stratégique clé du pilier.' }}</p>
                    
                    <div class="d-flex gap-2 gap-md-3 flex-column flex-sm-row">
                        <div class="info-card flex-fill p-2 p-md-3 rounded-4 shadow-sm h-100" style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2);">
                            <small class="d-block text-white-50 mb-1 fw-bold text-uppercase" style="font-size: 0.65rem;">Propriétaire</small>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-user-circle me-2 fs-5"></i>
                                <span class="fw-bold small">{{ $objectifStrategique->owner ? $objectifStrategique->owner->display_name : 'Non assigné' }}</span>
                            </div>
                        </div>
                        <div class="info-card flex-fill p-2 p-md-3 rounded-4 shadow-sm h-100" style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2);">
                            <small class="d-block text-white-50 mb-1 fw-bold text-uppercase" style="font-size: 0.65rem;">Progression</small>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-chart-line me-2 fs-5"></i>
                                <span class="fw-bold fs-4 progress-percentage">{{ number_format($objectifStrategique->taux_avancement, 1) }}%</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-6 text-lg-end mt-2 mt-lg-0">
                    <div class="btn-group shadow-lg rounded-4 overflow-hidden w-100 w-lg-auto justify-content-between flex-nowrap">
                        @if(Auth::user()->canEditObjectifStrategique($objectifStrategique))
                        <a href="{{ route('objectifs-strategiques.edit', [$objectifStrategique, 'redirect_to' => route('objectifs-strategiques.show', $objectifStrategique)]) }}" class="btn btn-white px-2 px-md-4 py-2 py-md-3 fw-bold text-dark border-end text-decoration-none">
                            <i class="fas fa-edit me-1 me-md-2"></i><span class="d-none d-sm-inline">Modifier</span>
                        </a>
                        @endif
                        @if(Auth::user()->canDeleteObjectifStrategique($objectifStrategique))
                        <button type="button" class="btn btn-white px-2 px-md-4 py-2 py-md-3 fw-bold text-danger" onclick="supprimerOS({{ $objectifStrategique->id }}, '{{ addslashes($objectifStrategique->libelle) }}')">
                            <i class="fas fa-trash me-1 me-md-2"></i><span class="d-none d-sm-inline">Supprimer</span>
                        </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid px-4 py-3">
        <div class="row g-4">
            <!-- Sidebar Hiérarchie -->
            <div class="col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 mb-4 sticky-top" style="top: 2rem;">
                    <div class="card-body p-4">
                        <h5 class="fw-bold text-dark mb-4 d-flex align-items-center">
                            <i class="fas fa-sitemap me-2" style="color: {{ $baseColor }};"></i>
                            Hiérarchie Parent
                        </h5>
                        
                        @if($pilier)
                        @php
                            $rgbColor = sscanf($pilierColor, "#%02x%02x%02x");
                            $pilierColorRgb = count($rgbColor) === 3 ? "rgba({$rgbColor[0]}, {$rgbColor[1]}, {$rgbColor[2]}, 0.5)" : "rgba(0, 174, 158, 0.5)";
                        @endphp
                        <div class="parent-pilier-card-modern" data-pilier-id="{{ $pilier->id }}" data-pilier-color="{{ $pilierColor }}" style="--pilier-color: {{ $pilierColor }}; --pilier-color-glow: {{ $pilierColorRgb }};">
                            <div class="parent-pilier-glow" style="background: radial-gradient(circle, {{ $pilierColor }}20 0%, transparent 70%);"></div>
                            <div class="parent-pilier-content">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <span class="badge-pilier-modern" style="background: {{ $pilierColor }}; color: {{ $pilier->getTextColor($pilierColor) }};">
                                        <i class="fas fa-layer-group me-1"></i>
                                        Pilier
                                    </span>
                                    <a href="{{ route('piliers.show', $pilier) }}" class="parent-link-icon" style="color: {{ $pilierColor }};" title="Voir le pilier">
                                        <i class="fas fa-external-link-alt"></i>
                                    </a>
                            </div>
                                <h6 class="parent-pilier-title mb-3">{{ $pilier->libelle }}</h6>
                                
                                <div class="parent-pilier-progress">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="parent-progress-label">
                                            <i class="fas fa-chart-line me-1"></i>
                                            Progression
                                        </span>
                                        <span class="parent-progress-value" style="color: {{ $pilierColor }};">{{ number_format($pilier->taux_avancement, 1) }}%</span>
                                    </div>
                                    <div class="parent-progress-bar-container">
                                        <div class="parent-progress-bar" style="width: {{ max(0, $pilier->taux_avancement) }}%; min-width: {{ $pilier->taux_avancement > 0 ? '2px' : '0' }}; background: linear-gradient(90deg, {{ $pilierColor }} 0%, {{ $pilierColor }}CC 100%);"></div>
                                    </div>
                                </div>
                                
                                <div class="parent-pilier-footer mt-3 pt-3">
                                    <div class="d-flex align-items-center">
                                        <div class="parent-code-badge">{{ $pilier->code }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        <h5 class="fw-bold text-dark mt-4 mb-4 border-bottom pb-3">Statistiques OS</h5>
                        
                        <div class="stat-row mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-secondary fw-medium">Objectifs Spécifiques assignés</span>
                                <span class="badge rounded-pill px-3 py-2" style="background: {{ $lightColor }}; color: {{ $baseColor }};">
                                    {{ $objectifsSpecifiques->count() }}
                                </span>
                            </div>
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar" style="width: 100%; background: {{ $baseColor }};"></div>
                            </div>
                        </div>

                        <div class="text-center mt-5">
                            @if(Auth::user()->isAdminGeneral() || Auth::user()->id === $objectifStrategique->owner_id)
                            <a href="{{ route('objectifs-specifiques.create', ['objectif_strategique_id' => $objectifStrategique->id, 'redirect_to' => route('objectifs-strategiques.show', $objectifStrategique)]) }}" 
                               class="btn w-100 py-3 rounded-4 fw-bold shadow-sm transition-all hover-lift text-decoration-none d-block text-center" 
                               style="background: {{ $baseColor }}; color: {{ $textColor }};">
                                <i class="fas fa-plus-circle me-2"></i>Nouvel Objectif Spéc.
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Liste des Objectifs Spécifiques -->
            <div class="col-lg-9">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-0 py-4 px-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-3">
                        <h4 class="mb-0 fw-bold text-dark">
                            <i class="fas fa-list-check me-2 shadow-sm p-2 rounded-3" style="background: {{ $lightColor }}; color: {{ $baseColor }};"></i>
                            Objectifs Spécifiques
                        </h4>
                            <div class="d-flex align-items-center gap-2 flex-nowrap" style="overflow-x: auto; -webkit-overflow-scrolling: touch;">
                                <div class="search-box position-relative flex-grow-1" style="min-width: 150px;">
                                    <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-secondary"></i>
                                    <input type="text" id="searchObjectifsSpecifiques" class="form-control rounded-pill border-0 shadow-sm ps-5 py-2" placeholder="Rechercher un objectif...">
                    </div>
                                <div class="btn-group shadow-sm flex-shrink-0" role="group" aria-label="Boutons de vue">
                                    <button type="button" id="btnViewOSPCards" class="btn border-0 rounded-start-pill px-3 py-2 view-osp-toggle active" data-view="cards" title="Vue en cartes" style="background-color: var(--primary-green); color: white;">
                                        <i class="fas fa-th-large"></i>
                                    </button>
                                    <button type="button" id="btnViewOSPList" class="btn btn-light border-0 rounded-end-pill px-3 py-2 view-osp-toggle" data-view="list" title="Vue en liste">
                                        <i class="fas fa-list"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <!-- Vue en Cartes -->
                        <div class="row g-4" id="ospGrid" data-view="cards">
                        @forelse($objectifsSpecifiques as $osp)
                        @php
                            $ospColor = $osp->getHierarchicalColor(2);
                            $ospLightColor = $ospColor . '15';
                        @endphp
                            <div class="col-xl-4 col-lg-6 osp-card-container" data-search="{{ strtolower($osp->code . ' ' . $osp->libelle . ' ' . ($osp->description ?? '')) }}" data-osp-id="{{ $osp->id }}" data-osp-locked="{{ $osp->isLocked() ? 'true' : 'false' }}">
                                <div class="card border-0 shadow-sm rounded-4 h-100 transition-all hover-lift">
                                    <div class="card-header border-0 p-3 p-md-4" style="background: {{ $ospLightColor }}; border-bottom: 2px solid {{ $ospColor }}30 !important;">
                                        <!-- Header: Code et Menu -->
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <div class="d-flex flex-column gap-2 flex-grow-1">
                                                <small class="text-secondary text-uppercase fw-semibold" style="font-size: 0.65rem; letter-spacing: 0.5px;">Code</small>
                                                <span class="badge rounded-pill px-2 px-md-3 py-1 py-md-2 fw-bold" style="background: {{ $ospColor }}; color: {{ $osp->getTextColor($ospColor) }}; font-family: 'Courier New', monospace; letter-spacing: 0.5px; width: fit-content; font-size: 0.75rem;">
                                            {{ $pilier ? $pilier->code : '' }}.{{ $objectifStrategique->code }}.{{ $osp->code }}
                                        </span>
                                        </div>
                                            <div class="dropdown ms-2">
                                                <button class="btn btn-link p-0 text-secondary" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="fas fa-ellipsis-v"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-3">
                                                    {{-- Bouton Progression masqué - La progression est gérée uniquement depuis la page objectifs-specifiques/show --}}
                                                    {{-- @if(Auth::user()->canUpdateProgressionOSP($osp))
                                                    <li><button class="dropdown-item py-2 text-primary osp-progression-btn" 
                                                                data-bs-toggle="popover"
                                                                data-bs-placement="left"
                                                                data-bs-trigger="click"
                                                                data-bs-html="true"
                                                                data-osp-id="{{ $osp->id }}"
                                                                data-osp-color="{{ $ospColor }}"
                                                                data-osp-progression="{{ $osp->taux_avancement }}"
                                                                data-osp-locked="{{ $osp->isLocked() ? 'true' : 'false' }}"><i class="fas fa-tasks me-2"></i>Progression</button></li>
                                                    @endif --}}
                                                    @if(Auth::user()->canEditObjectifSpecifique($osp))
                                                    <li><a class="dropdown-item py-2" href="{{ route('objectifs-specifiques.edit', [$osp, 'redirect_to' => route('objectifs-strategiques.show', $objectifStrategique)]) }}"><i class="fas fa-edit me-2 text-warning"></i>Modifier</a></li>
                                                    @endif
                                                </ul>
                                    </div>
                                        </div>
                                        
                                        <!-- Titre -->
                                        <div class="mb-3">
                                            <h4 class="fw-bold text-dark mb-0 line-clamp-2" style="font-size: 1rem;" title="{{ $osp->libelle }}">{{ $osp->libelle }}</h4>
                                        </div>
                                        
                                        <!-- Badge de validation en premier -->
                                        @if($osp->statut_validation === 'en_attente')
                                        <div class="mb-2">
                                            <span class="badge bg-warning text-dark px-2 py-1 small d-inline-flex align-items-center">
                                                <i class="fas fa-clock me-1"></i><span class="d-none d-sm-inline">En attente de validation</span><span class="d-sm-none">En attente</span>
                                            </span>
                                    </div>
                                        @elseif($osp->statut_validation === 'valide')
                                        <div class="mb-2">
                                            <span class="badge bg-success px-2 py-1 small d-inline-flex align-items-center">
                                                <i class="fas fa-check-circle me-1"></i>Validé
                                            </span>
                                </div>
                                        @elseif($osp->statut_validation === 'refuse')
                                        <div class="mb-2">
                                            <span class="badge bg-danger px-2 py-1 small d-inline-flex align-items-center">
                                                <i class="fas fa-times-circle me-1"></i>Refusé
                                            </span>
                                        </div>
                                        @endif
                                        
                                        <!-- Date d'échéance -->
                                        <div class="d-flex align-items-center text-secondary small">
                                            <i class="fas fa-calendar-alt me-2"></i>
                                            <span>{{ $osp->date_echeance ? $osp->date_echeance->format('d/m/Y') : 'Pas d\'échéance' }}</span>
                                        </div>
                                    </div>
                                    
                                    <div class="card-body p-3 p-md-4 d-flex flex-column">
                                        <!-- Description -->
                                        <p class="text-secondary small mb-3 mb-md-4 line-clamp-2" style="flex-grow: 0;">{{ $osp->description ?? 'Déclinaison spécifique de l\'objectif stratégique.' }}</p>
                                        
                                        <!-- Progression -->
                                        <div class="progression-box mb-3 mb-md-4" style="flex-grow: 0;">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="small fw-bold text-dark">Avancement Global</span>
                                                <span class="small fw-bold osp-progress-value" style="color: {{ $ospColor }}; font-size: 0.9rem;">{{ number_format($osp->taux_avancement, 1) }}%</span>
                                            </div>
                                            <div class="progress rounded-pill" style="height: 10px; background: {{ $ospLightColor }};">
                                                <div class="progress-bar rounded-pill shadow-sm osp-progress-badge" role="progressbar" 
                                                     style="width: {{ max(0, $osp->taux_avancement) }}%; background: {{ $ospColor }}; min-width: {{ $osp->taux_avancement > 0 ? '3px' : '0' }};" 
                                                     aria-valuenow="{{ $osp->taux_avancement }}" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>

                                        <!-- Owner et Actions -->
                                        <div class="mt-auto pt-2 border-top">
                                            <!-- Owner -->
                                            <div class="mb-3 mb-md-2">
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-sm bg-light rounded-circle d-flex align-items-center justify-content-center me-2 text-secondary" style="width: 28px; height: 28px; border: 1px solid #e2e8f0;">
                                                        <i class="fas fa-user-circle" style="font-size: 0.875rem;"></i>
                                                    </div>
                                                    <span class="small text-dark fw-medium text-truncate">{{ $osp->owner ? $osp->owner->display_name : 'N/A' }}</span>
                                                </div>
                                            </div>
                                            
                                            <!-- Boutons d'action -->
                                            <div class="d-flex gap-2 flex-nowrap" style="overflow-x: auto; -webkit-overflow-scrolling: touch;">
                                                @php
                                                    $validator = $osp->getValidator();
                                                    $canValidate = $osp->statut_validation === 'en_attente' 
                                                        && Auth::user() 
                                                        && ($validator && $validator->id === Auth::id() || Auth::user()->isAdminGeneral());
                                                @endphp
                                                @if($canValidate)
                                                    <button type="button" class="btn btn-success btn-sm px-2 px-md-3 py-2 fw-bold flex-shrink-0" 
                                                            onclick="validerOSPCompletion({{ $osp->id }})" 
                                                            title="Valider le passage à 100%">
                                                        <i class="fas fa-check me-1"></i><span class="d-none d-sm-inline">Valider</span>
                                                    </button>
                                                @endif
                                                <a href="{{ route('objectifs-specifiques.show', $osp) }}" class="btn btn-sm rounded-pill px-2 px-md-3 py-2 fw-bold transition-all flex-shrink-0" 
                                                   style="background: {{ $ospLightColor }}; color: {{ $ospColor }}; border: 1px solid {{ $ospColor }}30;"
                                                   title="Voir les détails">
                                                    <i class="fas fa-chevron-right me-1"></i><span class="d-none d-sm-inline">Explorer</span><span class="d-sm-none">Exp</span>
                                                </a>
                                                {{-- Bouton Progression masqué - La progression est gérée uniquement depuis la page objectifs-specifiques/show --}}
                                                {{-- @if(Auth::user()->canUpdateProgressionOSP($osp))
                                                <button type="button" 
                                                        class="btn btn-sm rounded-pill px-2 px-md-3 py-2 fw-bold transition-all flex-shrink-0 osp-progression-btn" 
                                                        style="background: {{ $ospLightColor }}; color: {{ $ospColor }}; border: 1px solid {{ $ospColor }}30;"
                                                        data-bs-toggle="popover"
                                                        data-bs-placement="bottom"
                                                        data-bs-trigger="click"
                                                        data-bs-html="true"
                                                        data-osp-id="{{ $osp->id }}"
                                                        data-osp-color="{{ $ospColor }}"
                                                        data-osp-progression="{{ $osp->taux_avancement }}"
                                                        data-osp-locked="{{ $osp->isLocked() ? 'true' : 'false' }}"
                                                        data-is-admin="{{ Auth::user()->isAdminGeneral() ? 'true' : 'false' }}"
                                                        title="Modifier la progression">
                                                    <i class="fas fa-chart-line me-1"></i><span class="d-none d-sm-inline">Progression</span><span class="d-sm-none">Prog</span>
                                                </button>
                                                @endif --}}
                                                @if(Auth::user()->canEditObjectifSpecifique($osp))
                                                <a href="{{ route('objectifs-specifiques.edit', [$osp, 'redirect_to' => route('objectifs-strategiques.show', $objectifStrategique)]) }}" 
                                                   class="btn btn-sm rounded-pill px-2 px-md-3 py-2 fw-bold transition-all flex-shrink-0 text-decoration-none" 
                                                        style="background: {{ $ospLightColor }}; color: {{ $ospColor }}; border: 1px solid {{ $ospColor }}30;"
                                                        title="Modifier">
                                                    <i class="fas fa-edit me-1"></i><span class="d-none d-sm-inline">Modifier</span><span class="d-sm-none">Mod</span>
                                                </a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <div class="col-12 text-center py-5">
                                <img src="https://illustrations.popsy.co/gray/checklist.svg" style="width: 200px; opacity: 0.5;">
                                <h5 class="text-muted mt-3">Aucun objectif spécifique</h5>
                                @if(Auth::user()->isAdminGeneral() || Auth::user()->id === $objectifStrategique->owner_id)
                                <a href="{{ route('objectifs-specifiques.create', ['objectif_strategique_id' => $objectifStrategique->id, 'redirect_to' => route('objectifs-strategiques.show', $objectifStrategique)]) }}" class="btn btn-primary mt-3 rounded-pill px-4 fw-bold text-decoration-none">
                                    Créer le premier
                                </a>
                                @endif
                            </div>
                            @endforelse
                        </div>

                        <!-- Vue en Liste -->
                        <div id="ospList" data-view="list" style="display: none;">
                            @forelse($objectifsSpecifiques as $osp)
                            @php
                                $ospColor = $osp->getHierarchicalColor(2);
                                $ospLightColor = $ospColor . '15';
                            @endphp
                            <div class="osp-list-item mb-3" data-osp-id="{{ $osp->id }}" data-search="{{ strtolower($osp->code . ' ' . $osp->libelle . ' ' . ($osp->description ?? '')) }}">
                                <div class="card border-0 shadow-sm rounded-4 transition-all hover-lift">
                                    <div class="card-body p-3 p-md-4">
                                        <div class="row align-items-center gy-3">
                                            <!-- Code -->
                                            <div class="col-12 col-md-2">
                                                <div class="d-flex flex-column align-items-start align-items-md-center">
                                                    <small class="text-secondary mb-1 text-uppercase fw-semibold d-none d-md-block" style="font-size: 0.65rem; letter-spacing: 0.5px;">Code</small>
                                                    <span class="badge px-2 px-md-3 py-1 py-md-2 rounded-3 fw-bold d-inline-block" style="background: {{ $ospColor }}; color: {{ $osp->getTextColor($ospColor) }}; min-width: 90px; text-align: center; font-family: 'Courier New', monospace; letter-spacing: 0.5px; font-size: 0.75rem;">
                                                        {{ $pilier ? $pilier->code : '' }}.{{ $objectifStrategique->code }}.{{ $osp->code }}
                                                    </span>
                                                </div>
                                            </div>

                                            <!-- Libellé + statut -->
                                            <div class="col-12 col-md-4">
                                                <div class="d-flex align-items-start gap-2 mb-2">
                                                    <i class="fas fa-file-alt text-secondary mt-1 small d-none d-md-block"></i>
                                                    <div class="flex-grow-1">
                                                        <h5 class="fw-bold text-dark mb-1" style="font-size: 0.95rem;">{{ $osp->libelle }}</h5>
                                                        @if($osp->statut_validation === 'en_attente')
                                                            <span class="badge bg-warning text-dark px-2 py-1 small d-inline-flex align-items-center mb-2">
                                                                <i class="fas fa-clock me-1"></i><span class="d-none d-sm-inline">En attente de validation</span><span class="d-sm-none">En attente</span>
                                                            </span>
                                                        @elseif($osp->statut_validation === 'valide')
                                                            <span class="badge bg-success px-2 py-1 small d-inline-flex align-items-center mb-2">
                                                                <i class="fas fa-check-circle me-1"></i>Validé
                                                            </span>
                                                        @elseif($osp->statut_validation === 'refuse')
                                                            <span class="badge bg-danger px-2 py-1 small d-inline-flex align-items-center mb-2">
                                                                <i class="fas fa-times-circle me-1"></i>Refusé
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <p class="text-secondary small mb-0 line-clamp-2 d-none d-md-block">{{ $osp->description ?? 'Déclinaison spécifique de l\'objectif stratégique.' }}</p>
                                            </div>

                                            <!-- Owner + date -->
                                            <div class="col-12 col-md-3">
                                                <div class="d-flex flex-column gap-1">
                                                    <div class="small text-secondary d-flex align-items-center">
                                                        <i class="fas fa-user-circle me-1" style="color: {{ $ospColor }}; width: 14px;"></i>
                                                        <span class="text-truncate">{{ $osp->owner ? $osp->owner->display_name : 'N/A' }}</span>
                                                    </div>
                                                    <div class="small text-secondary d-flex align-items-center">
                                                        <i class="fas fa-calendar-alt me-1" style="color: {{ $ospColor }}; width: 14px;"></i>
                                                        <span>{{ $osp->date_echeance ? $osp->date_echeance->format('d/m/Y') : 'Non définie' }}</span>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Progression -->
                                            <div class="col-12 col-md-2">
                                    <div class="d-flex flex-column">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                                        <span class="small fw-bold text-dark d-none d-md-inline">Progression</span>
                                                        <span class="small fw-bold osp-progress-value" style="color: {{ $ospColor }}; font-size: 0.875rem;">{{ number_format($osp->taux_avancement, 1) }}%</span>
                                        </div>
                                                    <div class="progress rounded-pill shadow-inner" style="height: 10px; background: #eaedf0;">
                                                        <div class="progress-bar rounded-pill" role="progressbar" style="width: {{ max(0, $osp->taux_avancement) }}%; background: {{ $ospColor }}; min-width: {{ $osp->taux_avancement > 0 ? '3px' : '0' }};" aria-valuenow="{{ $osp->taux_avancement }}" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                </div>

                                            <!-- Actions -->
                                            <div class="col-12 col-md-auto">
                                                <div class="d-flex align-items-center justify-content-end gap-2 flex-nowrap" style="overflow-x: auto; -webkit-overflow-scrolling: touch;">
                                                    @php
                                                        $validator = $osp->getValidator();
                                                        $canValidate = $osp->statut_validation === 'en_attente' 
                                                            && Auth::user() 
                                                            && ($validator && $validator->id === Auth::id() || Auth::user()->isAdminGeneral());
                                                    @endphp
                                                    @if($canValidate)
                                                        <button type="button" class="btn btn-success btn-sm px-2 px-md-3 py-2 fw-bold flex-shrink-0" 
                                                                onclick="validerOSPCompletion({{ $osp->id }})" 
                                                                title="Valider le passage à 100%">
                                                            <i class="fas fa-check me-1"></i><span class="d-none d-md-inline">Valider</span>
                                        </button>
                                                    @endif
                                                    <div class="btn-group shadow-sm rounded-3 flex-shrink-0">
                                                        <a href="{{ route('objectifs-specifiques.show', $osp) }}" class="btn btn-white btn-sm px-2 px-md-3 py-2" title="Voir les détails">
                                                            <i class="fas fa-chevron-right text-info"></i><span class="d-none d-md-inline ms-1">Explorer</span>
                                                        </a>
                                                        {{-- Bouton Progression masqué - La progression est gérée uniquement depuis la page objectifs-specifiques/show --}}
                                                        {{-- @if(Auth::user()->canUpdateProgressionOSP($osp))
                                                        <button type="button" 
                                                                class="btn btn-white btn-sm px-2 px-md-3 py-2 text-primary osp-progression-btn" 
                                                                data-bs-toggle="popover"
                                                                data-bs-placement="left"
                                                                data-bs-trigger="click"
                                                                data-bs-html="true"
                                                                data-osp-id="{{ $osp->id }}"
                                                                data-osp-color="{{ $ospColor }}"
                                                                data-osp-progression="{{ $osp->taux_avancement }}"
                                                                data-osp-locked="{{ $osp->isLocked() ? 'true' : 'false' }}"
                                                                data-is-admin="{{ Auth::user()->isAdminGeneral() ? 'true' : 'false' }}"
                                                                title="Progression">
                                                            <i class="fas fa-tasks"></i><span class="d-none d-md-inline ms-1">Progression</span>
                                                        </button>
                                                        @endif --}}
                                                        @if(Auth::user()->canEditObjectifSpecifique($osp))
                                                        <a href="{{ route('objectifs-specifiques.edit', [$osp, 'redirect_to' => route('objectifs-strategiques.show', $objectifStrategique)]) }}" class="btn btn-white btn-sm px-2 px-md-3 py-2 text-decoration-none" title="Modifier">
                                                            <i class="fas fa-edit text-warning"></i><span class="d-none d-md-inline ms-1">Modifier</span>
                                                        </a>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-5">
                            <img src="https://illustrations.popsy.co/gray/checklist.svg" style="width: 200px; opacity: 0.5;">
                            <h5 class="text-muted mt-3">Aucun objectif spécifique</h5>
                                @if(Auth::user()->isAdminGeneral() || Auth::user()->id === $objectifStrategique->owner_id)
                                <button class="btn btn-primary mt-3 rounded-pill px-4 fw-bold" data-bs-toggle="modal" data-bs-target="#createObjectifSpecifiqueModal" onclick="preparerCreationOSP({{ $objectifStrategique->id }})">
                                Créer le premier
                            </button>
                            @endif
                        </div>
                        @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Progression supprimée - remplacée par éditeur inline --}}

<style>
    .header-premium { min-height: 350px; }
    .btn-white { background: white; color: #1e293b; border: 1px solid #e2e8f0; }
    .btn-white:hover { background: #f8fafc; transform: translateY(-2px); }
    .transition-all { transition: all 0.3s ease; }
    .hover-scale:hover { transform: scale(1.1); }
    .hover-lift:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
    .hover-bg-light:hover { background-color: #f8fafc; }
    .shadow-inner { box-shadow: inset 0 2px 4px 0 rgba(0,0,0,0.06); }
    .line-clamp-1 { display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; }
    .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .line-clamp-3 { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    .view-osp-toggle.active { background-color: var(--primary-green) !important; color: white !important; }
    .view-osp-toggle:hover { background-color: #e9ecef !important; }
    .view-osp-toggle.active:hover { background-color: var(--light-green) !important; }
    /* Hiérarchie Parent - Design Glassmorphism avec Glow */
    .parent-pilier-card-modern {
        position: relative;
        padding: 1.5rem;
        border-radius: 1rem;
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.9) 0%, rgba(255, 255, 255, 0.7) 100%);
        backdrop-filter: blur(20px) saturate(180%);
        -webkit-backdrop-filter: blur(20px) saturate(180%);
        border: 1px solid rgba(255, 255, 255, 0.5);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
        cursor: pointer;
        animation: fadeInUp 0.6s ease-out;
    }
    
    .parent-pilier-card-modern::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: var(--pilier-color, #00AE9E);
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .parent-pilier-glow {
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, var(--pilier-color)15 0%, transparent 70%);
        opacity: 0;
        transition: opacity 0.4s ease;
        pointer-events: none;
    }
    
    .parent-pilier-card-modern:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
    }
    
    .parent-pilier-card-modern:hover::before {
        transform: scaleX(1);
    }
    
    .parent-pilier-card-modern:hover .parent-pilier-glow {
        opacity: 0.3;
        animation: glowPulse 2s ease-in-out infinite;
    }
    
    .parent-pilier-content {
        position: relative;
        z-index: 1;
    }
    
    .badge-pilier-modern {
        display: inline-flex;
        align-items: center;
        padding: 0.4rem 0.8rem;
        border-radius: 0.5rem;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        transition: all 0.3s ease;
    }
    
    .parent-pilier-card-modern:hover .badge-pilier-modern {
        transform: scale(1.05);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
    }
    
    .parent-link-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }
    
    .parent-link-icon:hover {
        transform: rotate(45deg) scale(1.1);
        background: var(--pilier-color, #00AE9E);
        color: white !important;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
    }
    
    .parent-pilier-title {
        font-size: 1rem;
        font-weight: 700;
        color: #1e293b;
        line-height: 1.4;
        margin: 0;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        transition: color 0.3s ease;
    }
    
    .parent-pilier-card-modern:hover .parent-pilier-title {
        color: var(--pilier-color, #00AE9E);
    }
    
    .parent-pilier-progress {
        margin: 1rem 0;
    }
    
    .parent-progress-label {
        font-size: 0.75rem;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .parent-progress-value {
        font-size: 1rem;
        font-weight: 700;
        transition: all 0.3s ease;
    }
    
    .parent-pilier-card-modern:hover .parent-progress-value {
        transform: scale(1.1);
    }
    
    .parent-progress-bar-container {
        position: relative;
        height: 8px;
        border-radius: 999px;
        background: rgba(0, 0, 0, 0.05);
        overflow: hidden;
        box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    
    .parent-progress-bar {
        position: absolute;
        top: 0;
        left: 0;
        height: 100%;
        border-radius: 999px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        transition: width 0.6s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.3s ease;
    }
    
    .parent-pilier-card-modern:hover .parent-progress-bar {
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.3), 0 0 20px var(--pilier-color-glow, rgba(0, 174, 158, 0.5));
    }
    
    .parent-pilier-footer {
        border-top: 1px solid rgba(0, 0, 0, 0.08);
    }
    
    .parent-code-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.35rem 0.7rem;
        border-radius: 0.375rem;
        font-size: 0.75rem;
        font-weight: 700;
        background: rgba(0, 0, 0, 0.05);
        color: #475569;
        transition: all 0.3s ease;
    }
    
    .parent-pilier-card-modern:hover .parent-code-badge {
        background: var(--pilier-color, #00AE9E);
        color: white;
        transform: scale(1.05);
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes glowPulse {
        0%, 100% {
            opacity: 0.3;
        }
        50% {
            opacity: 0.5;
        }
    }
    /* Responsive Mobile - Hiérarchie Parent & Cartes OSP */
    @media (max-width: 768px) {
        /* Carte Hiérarchie Parent plus compacte et lisible */
        .parent-pilier-card-modern {
            padding: 1rem !important;
            border-radius: 0.9rem !important;
        }

        .parent-pilier-title {
            font-size: 0.9rem !important;
            -webkit-line-clamp: 3 !important;
        }

        .parent-progress-label {
            font-size: 0.65rem !important;
        }

        .parent-progress-value {
            font-size: 0.9rem !important;
        }

        .parent-progress-bar-container {
            height: 6px !important;
        }

        .parent-code-badge {
            font-size: 0.7rem !important;
            padding: 0.25rem 0.6rem !important;
        }

        /* Limiter la largeur de la carte pour éviter qu'elle touche les bords */
        .col-lg-3 .card.border-0.shadow-sm.rounded-4.mb-4.sticky-top > .card-body {
            padding: 1.25rem !important;
        }

        /* Header premium plus compact sur mobile */
        .header-premium {
            padding: 2rem 1rem !important;
            min-height: auto !important;
        }
        
        /* Cartes OSP plus compactes */
        .osp-card-container .card {
            margin-bottom: 1rem;
        }
        
        .osp-card-container .card-header {
            padding: 1rem !important;
        }
        
        .osp-card-container .card-body {
            padding: 1rem !important;
        }
        
        /* Badge code plus petit */
        .osp-card-container .badge {
            font-size: 0.7rem !important;
            padding: 0.35rem 0.7rem !important;
        }
        
        /* Titre plus petit */
        .osp-card-container h4 {
            font-size: 0.95rem !important;
            line-height: 1.3 !important;
        }
        
        /* Owner box plus compacte */
        .osp-card-container .owner-box {
            margin-bottom: 0.75rem;
        }
        
        .osp-card-container .owner-box .avatar-sm {
            width: 24px !important;
            height: 24px !important;
        }
        
        .osp-card-container .owner-box .avatar-sm i {
            font-size: 0.75rem !important;
        }
        
        /* Boutons d'action en pleine largeur sur mobile */
        .osp-card-container .btn {
            font-size: 0.875rem !important;
            padding: 0.5rem 1rem !important;
        }
        
        /* Vue liste responsive */
        .osp-list-item .card-body {
            padding: 1rem !important;
        }
        
        .osp-list-item .row {
            margin: 0;
        }
        
        .osp-list-item .col-12 {
            padding: 0.5rem 0;
        }
        
        /* Badge validation plus compact */
        .badge {
            font-size: 0.7rem !important;
            padding: 0.25rem 0.5rem !important;
        }
        
        /* Progression plus compacte */
        .progression-box {
            margin-bottom: 1rem !important;
        }
        
        .progression-box .progress {
            height: 8px !important;
        }
        
        /* Boutons groupe en colonne sur mobile */
        .btn-group {
            flex-direction: column;
            width: 100%;
        }
        
        .btn-group .btn {
            border-radius: 0.5rem !important;
            margin-bottom: 0.5rem;
        }
        
        .btn-group .btn:last-child {
            margin-bottom: 0;
        }
    }
    
    /* Responsive Desktop - Améliorations */
    @media (min-width: 769px) {
        .osp-card-container .card:hover {
            transform: translateY(-4px);
        }
        
        .osp-list-item:hover {
            transform: translateX(4px);
        }
    }
    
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
// Gestion du basculement de vue pour Objectifs Spécifiques
document.querySelectorAll('.view-osp-toggle').forEach(btn => {
    btn.addEventListener('click', function() {
        const view = this.getAttribute('data-view');
        
        // Mettre à jour les boutons
        document.querySelectorAll('.view-osp-toggle').forEach(b => {
            b.classList.remove('active', 'btn-primary');
            b.classList.add('btn-light');
            b.style.backgroundColor = '';
            b.style.color = '';
        });
        this.classList.add('active');
        this.classList.remove('btn-light');
        this.style.backgroundColor = 'var(--primary-green)';
        this.style.color = 'white';
        
        // Afficher/masquer les vues
        if(view === 'cards') {
            document.getElementById('ospGrid').style.display = 'flex';
            document.getElementById('ospList').style.display = 'none';
        } else {
            document.getElementById('ospGrid').style.display = 'none';
            document.getElementById('ospList').style.display = 'block';
        }
        
        // Sauvegarder la préférence
        localStorage.setItem('objectifsSpecifiquesView', view);
    });
});

// Restaurer la vue sauvegardée au chargement pour OSP
const savedOSPView = localStorage.getItem('objectifsSpecifiquesView') || 'cards';
if(savedOSPView === 'list') {
    document.getElementById('btnViewOSPList').click();
} else {
    // S'assurer que le bouton cartes est actif par défaut
    const btnOSPCards = document.getElementById('btnViewOSPCards');
    btnOSPCards.classList.add('active');
    btnOSPCards.classList.remove('btn-light');
    btnOSPCards.style.backgroundColor = 'var(--primary-green)';
    btnOSPCards.style.color = 'white';
}

// Recherche de Objectifs Spécifiques (fonctionne pour les deux vues)
document.getElementById('searchObjectifsSpecifiques').addEventListener('input', function(e) {
    const term = e.target.value.toLowerCase();
    const cards = document.querySelectorAll('.osp-card-container');
    const listItems = document.querySelectorAll('.osp-list-item');
    
    cards.forEach(card => {
        const content = card.getAttribute('data-search');
        if(content.includes(term)) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
    
    listItems.forEach(item => {
        const content = item.getAttribute('data-search');
        if(content.includes(term)) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
});

// Initialiser les variables CSS pour le glow effect
document.querySelectorAll('.parent-pilier-card-modern').forEach(card => {
    const pilierColor = card.getAttribute('data-pilier-color');
    const rgbColor = hexToRgb(pilierColor);
    if (rgbColor) {
        card.style.setProperty('--pilier-color', pilierColor);
        card.style.setProperty('--pilier-color-light', lightenColor(pilierColor, 20));
        card.style.setProperty('--pilier-color-glow', `rgba(${rgbColor.r}, ${rgbColor.g}, ${rgbColor.b}, 0.5)`);
    }
});

function hexToRgb(hex) {
    const result = /^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i.exec(hex);
    return result ? {
        r: parseInt(result[1], 16),
        g: parseInt(result[2], 16),
        b: parseInt(result[3], 16)
    } : null;
}

function lightenColor(hex, percent) {
    const rgb = hexToRgb(hex);
    if (!rgb) return hex;
    const r = Math.min(255, Math.floor(rgb.r + (255 - rgb.r) * percent / 100));
    const g = Math.min(255, Math.floor(rgb.g + (255 - rgb.g) * percent / 100));
    const b = Math.min(255, Math.floor(rgb.b + (255 - rgb.b) * percent / 100));
    return `rgb(${r}, ${g}, ${b})`;
}

// Variables globales pour stocker les valeurs initiales
const ospInitialValues = {};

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
    
    // Vérifier si l'utilisateur est admin général
    const isAdmin = input.getAttribute('data-is-admin') === 'true';
    // Limiter entre 0 et 100 (le serveur gérera le blocage à 99% si nécessaire)
    if (value < 0) value = 0;
    if (value > 100) {
        value = 100;
        input.value = 100;
    }
    
    const progressValue = document.querySelector(`[data-osp-id="${ospId}"] .osp-progress-value`);
    const initialValue = ospInitialValues[ospId] || parseFloat(progressValue?.textContent.replace('%', '').trim() || value);
    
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
            
            console.log('📊 Mise à jour progression OSP - Données reçues:', {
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
            
            // Mettre à jour l'affichage de progression de l'OSP (dans toutes les vues : cartes et liste)
            const ospCards = document.querySelectorAll(`[data-osp-id="${ospId}"]`);
            ospCards.forEach(ospCard => {
                // Mettre à jour la valeur de progression (texte)
                const ospProgressValues = ospCard.querySelectorAll('.osp-progress-value');
                ospProgressValues.forEach(progressValue => {
                    progressValue.textContent = parseFloat(actualProgress).toFixed(1) + '%';
                });
                
                // Mettre à jour toutes les barres de progression
                const progressBars = ospCard.querySelectorAll('.progress-bar, .osp-progress-badge');
                progressBars.forEach(bar => {
                    // Mettre à jour la largeur avec animation
                    const newWidth = Math.max(0, actualProgress) + '%';
                    bar.style.width = newWidth;
                    bar.style.transition = 'width 0.5s ease-in-out';
                    bar.setAttribute('aria-valuenow', actualProgress);
                    
                    // Mettre à jour le style inline pour préserver la couleur
                    const currentStyle = bar.getAttribute('style') || '';
                    const updatedStyle = currentStyle.replace(/width:\s*[\d.]+%/, 'width: ' + newWidth);
                    bar.setAttribute('style', updatedStyle);
                });
                
                // Gérer le badge de validation en attente (à l'intérieur de la boucle)
            if (d.statut_validation === 'en_attente') {
                    let validationBadgeHeader = ospCard.querySelector('.card-header .badge.bg-warning');
                    if (!validationBadgeHeader) {
                    const dateContainer = ospCard.querySelector('.card-header .d-flex.align-items-center.text-secondary.small');
                    if (dateContainer) {
                        let badgeContainer = dateContainer.parentElement.querySelector('.mb-2:has(.badge.bg-warning)');
                        if (!badgeContainer) {
                            badgeContainer = document.createElement('div');
                            badgeContainer.className = 'mb-2';
                            dateContainer.parentElement.insertBefore(badgeContainer, dateContainer);
                        }
                        validationBadgeHeader = document.createElement('span');
                        validationBadgeHeader.className = 'badge bg-warning text-dark px-2 py-1 small d-inline-flex align-items-center';
                        validationBadgeHeader.innerHTML = '<i class="fas fa-clock me-1"></i><span class="d-none d-sm-inline">En attente de validation</span><span class="d-sm-none">En attente</span>';
                        badgeContainer.appendChild(validationBadgeHeader);
                    }
                }
            } else {
                    const validationBadges = ospCard.querySelectorAll('.badge.bg-warning, .badge.bg-success, .badge.bg-danger');
                    validationBadges.forEach(badge => {
                    if (badge.textContent.includes('validation') || badge.textContent.includes('Validé') || badge.textContent.includes('Refusé')) {
                        const badgeContainer = badge.closest('.mb-2');
                        if (badgeContainer) {
                            badgeContainer.remove();
                        } else {
                            badge.remove();
                        }
                    }
                });
            }
            });
            
            // Mettre à jour la progression dans le header OS (tous les sélecteurs possibles)
            const headerOSProgressSelectors = [
                '.header-premium .progress-percentage',
                '.header-premium .info-card .fw-bold.fs-4',
                '.header-premium [data-os-id] .info-card .fw-bold.fs-4'
            ];
            headerOSProgressSelectors.forEach(selector => {
                const headerOSProgress = document.querySelector(selector);
                if (headerOSProgress && actualProgressOS !== undefined && actualProgressOS !== null) {
                    const newValue = parseFloat(actualProgressOS).toFixed(1) + '%';
                    console.log('🔄 Mise à jour header OS:', selector, '→', newValue);
                    headerOSProgress.textContent = newValue;
                    // Ajouter une animation de mise à jour
                    headerOSProgress.style.transition = 'all 0.3s ease';
                    headerOSProgress.style.transform = 'scale(1.1)';
                    setTimeout(() => {
            if (headerOSProgress) {
                            headerOSProgress.style.transform = 'scale(1)';
            }
                    }, 300);
                }
            });
            
            // Mettre à jour la progression Pilier dans la sidebar
            const pilierProgressValue = document.querySelector('.parent-progress-value');
            const pilierProgressBar = document.querySelector('.parent-progress-bar');
            if (pilierProgressValue) {
                pilierProgressValue.textContent = parseFloat(actualProgressPilier).toFixed(1) + '%';
                // Animation de mise à jour
                pilierProgressValue.style.transition = 'all 0.3s ease';
                pilierProgressValue.style.transform = 'scale(1.1)';
                setTimeout(() => {
                    if (pilierProgressValue) {
                        pilierProgressValue.style.transform = 'scale(1)';
                    }
                }, 300);
            }
            if (pilierProgressBar) {
                const newPilierWidth = Math.max(0, actualProgressPilier) + '%';
                pilierProgressBar.style.width = newPilierWidth;
                pilierProgressBar.style.transition = 'width 0.5s ease-in-out';
                // Mettre à jour le style inline
                const currentStyle = pilierProgressBar.getAttribute('style') || '';
                const updatedStyle = currentStyle.replace(/width:\s*[\d.]+%/, 'width: ' + newPilierWidth);
                pilierProgressBar.setAttribute('style', updatedStyle);
            }
            
            // Mettre à jour aussi la valeur initiale stockée pour les futurs popovers
            ospInitialValues[ospId] = actualProgress;
            
            // Forcer un reflow pour s'assurer que les changements sont visibles
            if (ospCards.length > 0) {
                ospCards[0].offsetHeight; // Force reflow
            }
            
            // Déclencher un événement pour notifier les autres composants
            window.dispatchEvent(new CustomEvent('progress-updated', {
                detail: {
                    ospId: ospId,
                    ospProgress: actualProgress,
                    osProgress: actualProgressOS,
                    pilierProgress: actualProgressPilier,
                    statut_validation: d.statut_validation
                }
            }));
            
            // Fermer le popover
            window.closeOSPProgressionPopover(ospId);
            
            // Réinitialiser le bouton après un court délai (au cas où le popover ne se ferme pas immédiatement)
                setTimeout(() => {
                if (saveBtn) {
                    saveBtn.disabled = false;
                    saveBtn.innerHTML = '<i class="fas fa-check me-1"></i>Enregistrer';
                    }
                }, 300);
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

// Initialiser les popovers Bootstrap
document.addEventListener('DOMContentLoaded', function() {
    // Les boutons de progression sont masqués sur cette page - La progression est gérée uniquement depuis objectifs-specifiques/show
    // Initialiser tous les popovers de progression (désactivé car les boutons sont masqués)
    /* document.querySelectorAll('.osp-progression-btn').forEach(btn => {
        const ospId = btn.getAttribute('data-osp-id');
        const ospColor = btn.getAttribute('data-osp-color');
        const isLocked = btn.getAttribute('data-osp-locked') === 'true';
        // S'assurer que isAdmin est bien récupéré et défini
        const isAdminAttr = btn.getAttribute('data-is-admin');
        const isAdmin = (isAdminAttr === 'true');
        const progression = btn.getAttribute('data-osp-progression') || '0';
        const progressValue = document.querySelector(`[data-osp-id="${ospId}"] .osp-progress-value`);
        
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
            placement: btn.classList.contains('dropdown-item') ? 'left' : 'bottom',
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
        
        // Fermer les autres popovers quand on en ouvre un nouveau (dans un listener séparé)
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
    }); */
});

// Valider le passage à 100% d'un OSP
function validerOSPCompletion(ospId) {
    if (!confirm('Valider le passage de cet objectif spécifique à 100% ?')) {
        return;
    }
    
    fetch(`/objectifs-specifiques/${ospId}/valider-completion`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            showToast('success', 'Objectif spécifique validé et passé à 100% !', 'Validation réussie');
            // Mettre à jour la progression de l'OSP à 100%
            const ospProgressBadge = document.querySelector(`[data-osp-id="${ospId}"] .osp-progress-value`);
            const ospProgressBar = document.querySelector(`[data-osp-id="${ospId}"] .progress-bar`);
            if (ospProgressBadge) ospProgressBadge.textContent = '100%';
            if (ospProgressBar) {
                ospProgressBar.style.width = '100%';
                ospProgressBar.setAttribute('aria-valuenow', '100');
            }
            // Supprimer le badge de validation en attente
            const ospCard = document.querySelector(`[data-osp-id="${ospId}"]`);
            const validationBadge = ospCard?.querySelector('.badge.bg-warning');
            if (validationBadge) {
                const badgeContainer = validationBadge.closest('.mb-2');
                if (badgeContainer) {
                    badgeContainer.remove();
                } else {
                    validationBadge.remove();
                }
            }
            // Déclencher un événement pour rafraîchir les progressions parents
            window.dispatchEvent(new CustomEvent('progress-updated', {
                detail: { ospId: ospId, ospProgress: 100 }
            }));
        } else {
            showToast('error', data.message || 'Erreur lors de la validation', 'Erreur');
        }
    })
    .catch(err => {
        console.error(err);
        showToast('error', 'Erreur réseau lors de la validation', 'Erreur réseau');
    });
}

function supprimerOS(id, libelle) {
    if (confirm(`Confirmer la suppression de l'objectif: ${libelle} ?`)) {
        fetch(`/objectifs-strategiques/${id}`, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
        })
        .then(r => r.json())
        .then(d => {
            if (d.success) {
                showToast('success', 'Objectif stratégique supprimé avec succès !', 'Suppression réussie');
                setTimeout(() => {
                    window.location.href = '{{ $pilier ? route("piliers.show", $pilier) : route("objectifs-strategiques.index") }}';
                }, 500);
            } else {
                showToast('error', d.message || 'Erreur lors de la suppression', 'Erreur');
            }
        })
        .catch(err => {
            console.error(err);
            showToast('error', 'Erreur réseau lors de la suppression', 'Erreur réseau');
        });
    }
}
</script>
@endpush
@endsection
 