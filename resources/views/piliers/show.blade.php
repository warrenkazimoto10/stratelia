@extends('layouts.app')

@section('title', 'Détails du Pilier | ' . $pilier->libelle)

@php
    $baseColor = $pilier->getHierarchicalColor(0);
    $textColor = $pilier->getTextColor($baseColor);
    $lightColor = $baseColor . '15';
@endphp

@section('content')
<div class="container-fluid p-0" style="background: #f8fafc; min-height: 100vh;">
    <!-- Header Premium -->
    <div class="header-premium shadow-sm mb-4" style="background: {{ $baseColor }}; color: {{ $textColor }}; padding: 3rem 2rem; position: relative; overflow: hidden;">
        <div style="position: absolute; top: -20px; right: -20px; font-size: 15rem; color: rgba(255,255,255,0.1); transform: rotate(-15deg);" class="d-none d-md-block">
            <i class="fas fa-layer-group"></i>
        </div>
        
        <div class="container-fluid position-relative">
            <div class="d-flex align-items-center mb-4">
                <a href="{{ route('piliers.index') }}" class="btn btn-link p-0 me-3 text-white transition-all hover-scale" title="Retour aux piliers">
                    <i class="fas fa-arrow-left fs-4"></i>
                </a>
                <nav aria-label="breadcrumb" style="flex: 1; overflow-x: auto; -webkit-overflow-scrolling: touch;">
                    <ol class="breadcrumb mb-0 bg-transparent p-0" style="display: flex; flex-wrap: nowrap; align-items: center; white-space: nowrap; margin: 0;">
                        <li class="breadcrumb-item" style="display: flex; align-items: center; flex-shrink: 0;"><a href="{{ route('dashboard.personal') }}" class="text-white-50 text-decoration-none">Dashboard</a></li>
                        <li class="breadcrumb-item" style="display: flex; align-items: center; flex-shrink: 0; margin-left: 0.5rem;"><span class="text-white-50 mx-1">/</span><a href="{{ route('piliers.index') }}" class="text-white-50 text-decoration-none">Piliers</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page" style="display: flex; align-items: center; flex-shrink: 0; margin-left: 0.5rem;"><span class="text-white-50 mx-1">/</span>{{ $pilier->code }}</li>
                    </ol>
                </nav>
            </div>

            <div class="row align-items-center">
                <div class="col-12 col-lg-8">
                    <div class="d-flex align-items-center mb-2 flex-wrap">
                        <span class="badge rounded-pill px-2 px-md-3 py-1 py-md-2 fw-bold me-2 me-md-3 mb-2 mb-md-0" style="background: rgba(255,255,255,0.2); border: 1px solid rgba(255,255,255,0.3); font-size: 0.75rem;">
                            {{ $pilier->code }}
                        </span>
                        <h1 class="display-5 fw-bold mb-0 mb-md-0">{{ $pilier->libelle }}</h1>
                    </div>
                    <p class="lead text-white-50 mb-3 mb-md-4">{{ $pilier->description ?? 'Pilier stratégique du projet.' }}</p>
                    
                    <div class="d-flex gap-2 gap-md-3 flex-wrap">
                        <div class="info-card p-2 p-md-3 rounded-4 shadow-sm" style="background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2);">
                            <small class="d-block text-white-50 mb-1 fw-bold text-uppercase" style="font-size: 0.65rem;">Propriétaire</small>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-user-circle me-2 fs-5"></i>
                                <span class="fw-bold small">{{ $pilier->owner ? $pilier->owner->display_name : 'Non assigné' }}</span>
                            </div>
                        </div>
                        <div class="info-card p-2 p-md-3 rounded-4 shadow-sm" style="background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2);">
                            <small class="d-block text-white-50 mb-1 fw-bold text-uppercase" style="font-size: 0.65rem;">Progression</small>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-chart-line me-2 fs-5"></i>
                                <span class="fw-bold fs-4">{{ number_format($pilier->taux_avancement, 1) }}%</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-4 text-lg-end mt-3 mt-lg-0">
                    <div class="btn-group shadow-lg rounded-4 overflow-hidden w-100 w-lg-auto">
                        @if(Auth::user()->canUpdatePilier($pilier))
                        <a href="{{ route('piliers.edit', [$pilier, 'redirect_to' => route('piliers.show', $pilier)]) }}" class="btn btn-white px-2 px-md-4 py-2 py-md-3 fw-bold text-dark border-end text-decoration-none">
                            <i class="fas fa-edit me-1 me-md-2"></i><span class="d-none d-sm-inline">Modifier</span>
                        </a>
                        @endif
                        @if(Auth::user()->canDeletePilier($pilier))
                        <button type="button" class="btn btn-white px-2 px-md-4 py-2 py-md-3 fw-bold text-danger" onclick="supprimerPilier({{ $pilier->id }}, '{{ addslashes($pilier->libelle) }}')">
                            <i class="fas fa-trash me-1 me-md-2"></i><span class="d-none d-sm-inline">Supprimer</span>
                        </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid px-2 px-md-4 py-2 py-md-3">
        <div class="row g-2 g-md-4">
            <!-- Sidebar Statistiques -->
            <div class="col-12 col-lg-3">
                <div class="sticky-top" style="top: 2rem;">
                    <!-- Carte Statistiques Améliorée -->
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                            <h5 class="fw-bold text-dark mb-4 d-flex align-items-center">
                                <i class="fas fa-chart-pie me-2" style="color: {{ $baseColor }};"></i>
                                Vue d'ensemble
                            </h5>
                            
                            @php
                                $totalOSP = $pilier->objectifsStrategiques->sum(function($os) { return $os->objectifsSpecifiques->count(); });
                                $terminés = $pilier->objectifsStrategiques->filter(function($os) { return $os->taux_avancement >= 100; })->count();
                                $totalOS = $pilier->objectifsStrategiques->count();
                                $pourcentageTerminés = $totalOS > 0 ? round(($terminés / $totalOS) * 100, 1) : 0;
                            @endphp
                            
                            <div class="row g-2 g-md-3">
                                <!-- Objectifs Stratégiques -->
                                <div class="col-6 col-md-12">
                                    <div class="stat-card-modern p-2 p-md-3 rounded-3 h-100 d-flex flex-column" style="background: linear-gradient(135deg, {{ $lightColor }} 0%, {{ $baseColor }}15 100%); border-left: 4px solid {{ $baseColor }}; min-height: 90px;">
                                        <div class="d-flex justify-content-between align-items-start mb-2 flex-grow-1">
                                            <div class="d-flex align-items-center flex-grow-1" style="min-width: 0;">
                                                <i class="fas fa-bullseye me-1 me-md-2 stat-icon" style="color: {{ $baseColor }}; font-size: 0.875rem;"></i>
                                                <span class="text-secondary fw-medium stat-label" style="font-size: 0.7rem; line-height: 1.2; word-wrap: break-word;">Objectifs Stratégiques</span>
                                            </div>
                                            <span class="badge rounded-pill px-2 px-md-3 py-1 py-md-2 fw-bold stat-badge" style="background: {{ $baseColor }}; color: {{ $textColor }}; font-size: 0.75rem; flex-shrink: 0; margin-left: 0.5rem;">
                                                {{ $pilier->objectifsStrategiques->count() }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Objectifs Spécifiques -->
                                <div class="col-6 col-md-12">
                                    <div class="stat-card-modern p-2 p-md-3 rounded-3 h-100 d-flex flex-column" style="background: linear-gradient(135deg, #e0f2fe 0%, #0ea5e915 100%); border-left: 4px solid #0ea5e9; min-height: 90px;">
                                        <div class="d-flex justify-content-between align-items-start mb-2 flex-grow-1">
                                            <div class="d-flex align-items-center flex-grow-1" style="min-width: 0;">
                                                <i class="fas fa-tasks me-1 me-md-2 stat-icon text-info" style="font-size: 0.875rem;"></i>
                                                <span class="text-secondary fw-medium stat-label" style="font-size: 0.7rem; line-height: 1.2; word-wrap: break-word;">Objectifs Spécifiques</span>
                                            </div>
                                            <span class="badge rounded-pill px-2 px-md-3 py-1 py-md-2 fw-bold stat-badge bg-info text-white" style="font-size: 0.75rem; flex-shrink: 0; margin-left: 0.5rem;">
                                                {{ $totalOSP }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Progression Globale -->
                                <div class="col-6 col-md-12">
                                    <div class="stat-card-modern p-2 p-md-3 rounded-3 h-100 d-flex flex-column" style="background: linear-gradient(135deg, #dcfce7 0%, #22c55e15 100%); border-left: 4px solid #22c55e; min-height: 90px;">
                                        <div class="d-flex justify-content-between align-items-start mb-2 flex-grow-1">
                                            <div class="d-flex align-items-center flex-grow-1" style="min-width: 0;">
                                                <i class="fas fa-chart-line me-1 me-md-2 stat-icon text-success" style="font-size: 0.875rem;"></i>
                                                <span class="text-secondary fw-medium stat-label" style="font-size: 0.7rem; line-height: 1.2; word-wrap: break-word;">Progression Globale</span>
                                            </div>
                                            <span class="fw-bold stat-value" style="color: {{ $baseColor }}; font-size: 0.875rem; flex-shrink: 0; margin-left: 0.5rem;">
                                                {{ number_format($pilier->taux_avancement, 1) }}%
                                            </span>
                                        </div>
                                        <div class="progress rounded-pill mt-2" style="height: 6px; background: rgba(34, 197, 94, 0.1); overflow: visible;">
                                            <div class="progress-bar rounded-pill" role="progressbar" 
                                                 style="width: {{ max(0, $pilier->taux_avancement) }}%; background: linear-gradient(90deg, #22c55e 0%, #16a34a 100%); min-width: {{ $pilier->taux_avancement > 0 ? '2px' : '0' }};" 
                                                 aria-valuenow="{{ $pilier->taux_avancement }}" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Terminés -->
                                <div class="col-6 col-md-12">
                                    <div class="stat-card-modern p-2 p-md-3 rounded-3 h-100 d-flex flex-column" style="background: linear-gradient(135deg, #fef3c7 0%, #f59e0b15 100%); border-left: 4px solid #f59e0b; min-height: 90px;">
                                        <div class="d-flex justify-content-between align-items-start flex-grow-1">
                                            <div class="d-flex align-items-center flex-grow-1" style="min-width: 0;">
                                                <i class="fas fa-check-circle me-1 me-md-2 stat-icon text-warning" style="font-size: 0.875rem;"></i>
                                                <span class="text-secondary fw-medium stat-label" style="font-size: 0.7rem; line-height: 1.2; word-wrap: break-word;">Terminés</span>
                                            </div>
                                            <span class="badge rounded-pill px-2 px-md-3 py-1 py-md-2 fw-bold stat-badge" style="background: #f59e0b; color: white; font-size: 0.75rem; flex-shrink: 0; margin-left: 0.5rem;">
                                                {{ $terminés }}/{{ $totalOS }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </div>
                        </div>

                    <!-- Bouton Action -->
                    @if(Auth::user()->canCreateObjectifStrategique())
                            <a href="{{ route('objectifs-strategiques.create', ['pilier_id' => $pilier->id, 'redirect_to' => route('piliers.show', $pilier)]) }}" 
                               class="btn w-100 py-3 rounded-4 fw-bold shadow-sm transition-all hover-lift text-decoration-none d-block text-center" 
                               style="background: linear-gradient(135deg, {{ $baseColor }} 0%, {{ $lightColor }} 100%); color: {{ $textColor }};">
                                <i class="fas fa-plus-circle me-2"></i>Nouvel Objectif S.
                            </a>
                    @endif
                </div>
            </div>

            <!-- Liste des Objectifs Stratégiques -->
            <div class="col-lg-9">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-0 py-3 py-md-4 px-3 px-md-4">
                        <!-- Titre et Actions -->
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-3 mb-md-0">
                            <h4 class="mb-0 fw-bold text-dark d-flex align-items-center">
                                <i class="fas fa-bullseye me-2 shadow-sm p-2 rounded-3 d-none d-sm-inline-flex" style="background: {{ $lightColor }}; color: {{ $baseColor }}; font-size: 0.875rem;"></i>
                                <i class="fas fa-bullseye me-2 d-sm-none" style="color: {{ $baseColor }};"></i>
                                <span class="d-none d-sm-inline">Objectifs Stratégiques</span>
                                <span class="d-sm-none">Objectifs S.</span>
                            </h4>
                            <div class="d-flex align-items-center gap-2 w-100 w-md-auto justify-content-end" style="flex-wrap: nowrap !important;">
                                <div class="btn-group shadow-sm flex-shrink-0" role="group" aria-label="Boutons de vue" style="display: flex !important; flex-wrap: nowrap !important; flex-direction: row !important;">
                                    <button type="button" id="btnViewOSCards" class="btn border-0 rounded-start-pill px-2 px-md-3 py-2 view-os-toggle active" data-view="cards" title="Vue en cartes" style="background-color: var(--primary-green); color: white; white-space: nowrap; flex-shrink: 0;">
                                        <i class="fas fa-th-large"></i>
                                    </button>
                                    <button type="button" id="btnViewOSList" class="btn btn-light border-0 rounded-end-pill px-2 px-md-3 py-2 view-os-toggle" data-view="list" title="Vue en liste" style="white-space: nowrap; flex-shrink: 0;">
                                        <i class="fas fa-list"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Barre de recherche -->
                        <div class="search-box position-relative">
                            <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-secondary"></i>
                            <input type="text" id="searchObjectifsStrategiques" class="form-control rounded-pill border-0 shadow-sm ps-5 py-2" placeholder="Rechercher un objectif...">
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <!-- Vue en Cartes -->
                        <div class="row g-4" id="osGrid" data-view="cards">
                        @forelse($pilier->objectifsStrategiques as $os)
                        @php
                            $osColor = $os->getHierarchicalColor(1);
                            $osLightColor = $osColor . '15';
                        @endphp
                            <div class="col-xl-4 col-lg-6 os-card-container" data-search="{{ strtolower($os->code . ' ' . $os->libelle . ' ' . ($os->description ?? '')) }}">
                                <div class="card border-0 shadow-sm rounded-4 h-100 transition-all hover-lift">
                                    <div class="card-header border-0 p-3 p-md-4" style="background: {{ $osLightColor }}; border-bottom: 2px solid {{ $osColor }}30 !important;">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <div class="d-flex flex-column gap-2 flex-grow-1">
                                                <small class="text-secondary text-uppercase fw-semibold d-none d-md-block" style="font-size: 0.65rem; letter-spacing: 0.5px;">Code</small>
                                                <span class="badge rounded-pill px-2 px-md-3 py-1 py-md-2 fw-bold text-uppercase" style="background: {{ $osColor }}; color: {{ $os->getTextColor($osColor) }}; width: fit-content; font-size: 0.75rem;">
                                            {{ $pilier->code }}.{{ $os->code }}
                                        </span>
                                            </div>
                                            <div class="dropdown ms-2">
                                                <button class="btn btn-link p-0 text-secondary" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="fas fa-ellipsis-v"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-3">
                                                    <li><a class="dropdown-item py-2" href="{{ route('objectifs-strategiques.show', ['objectif_strategique' => $os]) }}"><i class="fas fa-eye me-2 text-primary"></i>Détails</a></li>
                                                    @if(Auth::user()->canEditObjectifStrategique($os))
                                                    <li><a class="dropdown-item py-2" href="{{ route('objectifs-strategiques.edit', [$os, 'redirect_to' => route('piliers.show', $pilier)]) }}"><i class="fas fa-edit me-2 text-warning"></i>Modifier</a></li>
                                                    @endif
                                                    @if(Auth::user()->canDeleteObjectifStrategique($os))
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li><button class="dropdown-item py-2 text-danger" onclick="supprimerObjectifStrategique({{ $os->id }}, '{{ addslashes($os->libelle) }}')"><i class="fas fa-trash me-2"></i>Supprimer</button></li>
                                                    @endif
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <h4 class="fw-bold text-dark mb-0 line-clamp-2" style="font-size: 1rem;" title="{{ $os->libelle }}">{{ $os->libelle }}</h4>
                                        </div>
                                        <div class="d-flex align-items-center text-secondary small">
                                            <i class="fas fa-tasks me-2"></i>
                                            <span>{{ $os->objectifsSpecifiques->count() }} Objectifs Spécifiques</span>
                                        </div>
                                    </div>
                                    <div class="card-body p-3 p-md-4 d-flex flex-column">
                                        <p class="text-secondary small mb-3 mb-md-4 line-clamp-2" style="flex-grow: 0;">{{ $os->description ?? 'Aucune description détaillée.' }}</p>
                                        
                                        <div class="progression-box mb-3 mb-md-4" style="flex-grow: 0;">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="small fw-bold text-dark">Avancement Global</span>
                                                <span class="small fw-bold" style="color: {{ $osColor }}; font-size: 0.9rem;">{{ number_format($os->taux_avancement, 1) }}%</span>
                                            </div>
                                            <div class="progress rounded-pill" style="height: 10px; background: {{ $osLightColor }};">
                                                <div class="progress-bar rounded-pill shadow-sm" role="progressbar" 
                                                     style="width: {{ max(0, $os->taux_avancement) }}%; background: {{ $osColor }}; min-width: {{ $os->taux_avancement > 0 ? '3px' : '0' }};" 
                                                     aria-valuenow="{{ $os->taux_avancement }}" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                        </div>

                                        <div class="mt-auto pt-2 border-top">
                                            <div class="mb-3 mb-md-2">
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-sm bg-light rounded-circle d-flex align-items-center justify-content-center me-2 text-secondary" style="width: 28px; height: 28px; border: 1px solid #e2e8f0;">
                                                        <i class="fas fa-user-circle" style="font-size: 0.875rem;"></i>
                                                    </div>
                                                    <span class="small text-dark fw-medium text-truncate">{{ $os->owner ? $os->owner->display_name : 'N/A' }}</span>
                                                </div>
                                            </div>
                                            <a href="{{ route('objectifs-strategiques.show', ['objectif_strategique' => $os]) }}" class="btn btn-sm rounded-pill px-3 py-2 fw-bold transition-all w-100 w-sm-auto" 
                                               style="background: {{ $osLightColor }}; color: {{ $osColor }}; border: 1px solid {{ $osColor }}30;">
                                                <i class="fas fa-chevron-right me-1"></i><span class="d-none d-sm-inline">Explorer</span><span class="d-sm-none">Détails</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <div class="col-12 text-center py-5">
                                <img src="https://illustrations.popsy.co/gray/target.svg" style="width: 200px; opacity: 0.5;">
                                <h5 class="text-muted mt-3">Aucun objectif stratégique</h5>
                                <a href="{{ route('objectifs-strategiques.create', ['pilier_id' => $pilier->id, 'redirect_to' => route('piliers.show', $pilier)]) }}" class="btn btn-primary mt-3 rounded-pill px-4 fw-bold text-decoration-none">
                                    Créer le premier
                                </a>
                            </div>
                            @endforelse
                        </div>

                        <!-- Vue en Liste -->
                        <div id="osList" data-view="list" style="display: none;">
                            @forelse($pilier->objectifsStrategiques as $os)
                            @php
                                $osColor = $os->getHierarchicalColor(1);
                                $osLightColor = $osColor . '15';
                            @endphp
                            <div class="os-list-item mb-3" data-search="{{ strtolower($os->code . ' ' . $os->libelle . ' ' . ($os->description ?? '')) }}">
                                <div class="card border-0 shadow-sm rounded-4 transition-all hover-lift">
                                    <div class="card-body p-3 p-md-4">
                                        <div class="row align-items-center gy-3">
                                            <div class="col-12 col-md-2">
                                                <div class="d-flex flex-column align-items-start align-items-md-center">
                                                    <small class="text-secondary mb-1 text-uppercase fw-semibold d-none d-md-block" style="font-size: 0.65rem; letter-spacing: 0.5px;">Code</small>
                                                    <span class="badge px-2 px-md-3 py-1 py-md-2 rounded-3 fw-bold d-inline-block" style="background: {{ $osColor }}; color: {{ $os->getTextColor($osColor) }}; min-width: 70px; text-align: center; font-size: 0.75rem;">
                                                        {{ $pilier->code }}.{{ $os->code }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <div class="mb-2">
                                                    <h5 class="fw-bold text-dark mb-1" style="font-size: 0.95rem;">{{ $os->libelle }}</h5>
                                                </div>
                                                <p class="text-secondary small mb-0 line-clamp-2 d-none d-md-block">{{ $os->description ?? 'Aucune description détaillée.' }}</p>
                                            </div>
                                            <div class="col-12 col-md-3">
                                                <div class="d-flex flex-column gap-1">
                                                    <div class="small text-secondary d-flex align-items-center">
                                                        <i class="fas fa-user-circle me-1" style="color: {{ $osColor }}; width: 14px;"></i>
                                                        <span class="text-truncate">{{ $os->owner ? $os->owner->display_name : 'N/A' }}</span>
                                                    </div>
                                                    <div class="small text-secondary d-flex align-items-center">
                                                        <i class="fas fa-tasks me-1" style="color: {{ $osColor }}; width: 14px;"></i>
                                                        <span>{{ $os->objectifsSpecifiques->count() }} OSP</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-2">
                                                <div class="d-flex flex-column">
                                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                                        <span class="small fw-bold text-dark d-none d-md-inline">Progression</span>
                                                        <span class="small fw-bold" style="color: {{ $osColor }}; font-size: 0.875rem;">{{ number_format($os->taux_avancement, 1) }}%</span>
                                                    </div>
                                                    <div class="progress rounded-pill shadow-inner" style="height: 10px; background: #eaedf0;">
                                                        <div class="progress-bar rounded-pill" role="progressbar" style="width: {{ max(0, $os->taux_avancement) }}%; background: {{ $osColor }}; min-width: {{ $os->taux_avancement > 0 ? '3px' : '0' }};" aria-valuenow="{{ $os->taux_avancement }}" aria-valuemin="0" aria-valuemax="100"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-auto text-nowrap">
                                                <div class="d-flex align-items-center justify-content-end gap-2" style="flex-wrap: nowrap; overflow-x: auto; -webkit-overflow-scrolling: touch;">
                                                    <div class="btn-group shadow-sm rounded-3 flex-shrink-0" style="overflow: hidden;">
                                                        <a href="{{ route('objectifs-strategiques.show', ['objectif_strategique' => $os]) }}" class="btn btn-white btn-sm px-2 px-md-3 py-2" title="Détails">
                                                            <i class="fas fa-eye text-primary"></i><span class="d-none d-lg-inline ms-1">Détails</span>
                                                        </a>
                                                        @if(Auth::user()->canEditObjectifStrategique($os))
                                                        <a href="{{ route('objectifs-strategiques.edit', [$os, 'redirect_to' => route('piliers.show', $pilier)]) }}" class="btn btn-white btn-sm px-2 px-md-3 py-2 text-decoration-none" title="Modifier">
                                                            <i class="fas fa-edit text-warning"></i><span class="d-none d-lg-inline ms-1">Modifier</span>
                                                        </a>
                                                        @endif
                                                        @if(Auth::user()->canDeleteObjectifStrategique($os))
                                                        <button type="button" class="btn btn-white btn-sm px-2 px-md-3 py-2" onclick="supprimerObjectifStrategique({{ $os->id }}, '{{ addslashes($os->libelle) }}')" title="Supprimer">
                                                            <i class="fas fa-trash text-danger"></i><span class="d-none d-lg-inline ms-1">Supprimer</span>
                                        </button>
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
                            <img src="https://illustrations.popsy.co/gray/target.svg" style="width: 200px; opacity: 0.5;">
                            <h5 class="text-muted mt-3">Aucun objectif stratégique</h5>
                            <button class="btn btn-primary mt-3 rounded-pill px-4 fw-bold" data-bs-toggle="modal" data-bs-target="#createObjectifStrategiqueModal" onclick="preparerCreationOS({{ $pilier->id }})">
                                Créer le premier
                            </button>
                        </div>
                        @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .header-premium { min-height: 350px; }
    .btn-white { background: white; color: #1e293b; border: 1px solid #e2e8f0; }
    .btn-white:hover { background: #f8fafc; transform: translateY(-2px); }
    .transition-all { transition: all 0.3s ease; }
    .hover-scale:hover { transform: scale(1.1); }
    .hover-lift:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
    .hover-bg-light:hover { background-color: #f8fafc; }
    .bg-info-soft { background-color: #e0f2fe; }
    .bg-success-soft { background-color: #dcfce7; }
    .shadow-inner { box-shadow: inset 0 2px 4px 0 rgba(0,0,0,0.06); }
    .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .hover-scale { transition: transform 0.2s; }
    .stat-card-modern { 
        transition: all 0.3s ease; 
        cursor: pointer;
    }
    .stat-card-modern:hover { 
        transform: translateX(5px); 
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .view-os-toggle.active { background-color: var(--primary-green) !important; color: white !important; }
    .view-os-toggle:hover { background-color: #e9ecef !important; }
    .view-os-toggle.active:hover { background-color: var(--light-green) !important;     }
    
    /* Styles pour le header des Objectifs Stratégiques */
    .card-header .search-box {
        max-width: 100%;
    }
    
    .card-header .search-box input {
        font-size: 0.875rem;
    }
    
    /* Responsive Mobile - Cartes de Statistiques */
    @media (max-width: 768px) {
        .stat-card-modern {
            padding: 0.75rem !important;
            min-height: 85px !important;
        }
        
        .stat-label {
            font-size: 0.65rem !important;
            line-height: 1.1 !important;
        }
        
        .stat-icon {
            font-size: 0.75rem !important;
            margin-right: 0.4rem !important;
        }
        
        .stat-badge {
            font-size: 0.7rem !important;
            padding: 0.25rem 0.5rem !important;
            margin-left: 0.25rem !important;
        }
        
        .stat-value {
            font-size: 0.8rem !important;
            margin-left: 0.25rem !important;
        }
        
        .stat-card-modern .progress {
            height: 5px !important;
            margin-top: 0.5rem !important;
        }
        
        /* S'assurer que le contenu ne déborde pas */
        .stat-card-modern .d-flex {
            flex-wrap: nowrap !important;
            overflow: hidden !important;
        }
        
        .stat-card-modern .d-flex > div {
            overflow: hidden !important;
        }
    }
    
    /* Responsive Mobile - Header Objectifs Stratégiques */
    @media (max-width: 768px) {
        .card-header {
            padding: 1rem !important;
        }
        
        .card-header h4 {
            font-size: 1.1rem !important;
            margin-bottom: 0.75rem !important;
        }
        
        .card-header .search-box {
            width: 100%;
            margin-top: 0.5rem;
        }
        
        .card-header .search-box input {
            font-size: 0.8rem !important;
            padding: 0.5rem 0.5rem 0.5rem 2.5rem !important;
        }
        
        .card-header .btn-group {
            width: auto !important;
            display: flex !important;
            flex-wrap: nowrap !important;
            flex-shrink: 0 !important;
            flex-direction: row !important;
        }
        
        .card-header .btn-group .btn {
            padding: 0.5rem 0.75rem !important;
            font-size: 0.875rem;
            white-space: nowrap !important;
            flex-shrink: 0 !important;
            display: inline-flex !important;
        }
        
        .card-header .d-flex.align-items-center.gap-2 {
            justify-content: flex-end !important;
            flex-wrap: nowrap !important;
            flex-direction: row !important;
        }
        
        /* Forcer les boutons à rester côte à côte */
        .card-header .btn-group::before,
        .card-header .btn-group::after {
            display: none !important;
        }
    }
    
    /* Responsive Mobile - Cartes OS */
    @media (max-width: 768px) {
        /* Cartes OS plus compactes */
        .os-card-container .card {
            margin-bottom: 1rem;
        }
        
        .os-card-container .card-header {
            padding: 1rem !important;
        }
        
        .os-card-container .card-body {
            padding: 1rem !important;
        }
        
        /* Badge code plus petit */
        .os-card-container .badge {
            font-size: 0.7rem !important;
            padding: 0.35rem 0.7rem !important;
        }
        
        /* Titre plus petit */
        .os-card-container h4 {
            font-size: 0.95rem !important;
            line-height: 1.3 !important;
        }
        
        /* Owner box plus compacte */
        .os-card-container .owner-box {
            margin-bottom: 0.75rem;
        }
        
        .os-card-container .owner-box .avatar-sm {
            width: 24px !important;
            height: 24px !important;
        }
        
        .os-card-container .owner-box .avatar-sm i {
            font-size: 0.75rem !important;
        }
        
        /* Boutons d'action en pleine largeur sur mobile */
        .os-card-container .btn {
            font-size: 0.875rem !important;
            padding: 0.5rem 1rem !important;
        }
        
        /* Vue liste responsive */
        .os-list-item .card-body {
            padding: 1rem !important;
        }
        
        .os-list-item .row {
            margin: 0;
        }
        
        .os-list-item .col-12 {
            padding: 0.5rem 0;
        }
        
        /* Progression plus compacte */
        .os-card-container .progression-box {
            margin-bottom: 1rem !important;
        }
        
        .os-card-container .progression-box .progress {
            height: 8px !important;
        }
        
        /* Boutons groupe en colonne sur mobile */
        .os-list-item .btn-group {
            flex-direction: column;
            width: 100%;
        }
        
        .os-list-item .btn-group .btn {
            border-radius: 0.5rem !important;
            margin-bottom: 0.5rem;
        }
        
        .os-list-item .btn-group .btn:last-child {
            margin-bottom: 0;
        }
    }
    
    /* Responsive Desktop - Améliorations */
    @media (min-width: 769px) {
        .os-card-container .card:hover {
            transform: translateY(-4px);
        }
        
        .os-list-item:hover {
            transform: translateX(4px);
        }
    }
</style>

@push('scripts')
<script>
// Gestion du basculement de vue pour Objectifs Stratégiques
document.querySelectorAll('.view-os-toggle').forEach(btn => {
    btn.addEventListener('click', function() {
        const view = this.getAttribute('data-view');
        
        // Mettre à jour les boutons
        document.querySelectorAll('.view-os-toggle').forEach(b => {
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
            document.getElementById('osGrid').style.display = 'flex';
            document.getElementById('osList').style.display = 'none';
        } else {
            document.getElementById('osGrid').style.display = 'none';
            document.getElementById('osList').style.display = 'block';
        }
        
        // Sauvegarder la préférence
        localStorage.setItem('objectifsStrategiquesView', view);
    });
});

// Restaurer la vue sauvegardée au chargement pour OS
const savedOSView = localStorage.getItem('objectifsStrategiquesView') || 'cards';
if(savedOSView === 'list') {
    document.getElementById('btnViewOSList').click();
} else {
    // S'assurer que le bouton cartes est actif par défaut
    const btnOSCards = document.getElementById('btnViewOSCards');
    btnOSCards.classList.add('active');
    btnOSCards.classList.remove('btn-light');
    btnOSCards.style.backgroundColor = 'var(--primary-green)';
    btnOSCards.style.color = 'white';
}

// Recherche de Objectifs Stratégiques (fonctionne pour les deux vues)
document.getElementById('searchObjectifsStrategiques').addEventListener('input', function(e) {
    const term = e.target.value.toLowerCase();
    const cards = document.querySelectorAll('.os-card-container');
    const listItems = document.querySelectorAll('.os-list-item');
    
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

function supprimerObjectifStrategique(id, libelle) {
    if (confirm(`Confirmer la suppression de l'objectif: ${libelle} ?`)) {
        fetch(`/objectifs-strategiques/${id}/supprimer`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
        }).then(r => r.json()).then(d => {
            if (d.success) {
                showToast('success', 'Objectif stratégique supprimé avec succès !', 'Suppression réussie');
                setTimeout(() => window.location.reload(), 500);
            } else {
                showToast('error', d.message || 'Erreur lors de la suppression', 'Erreur');
            }
        });
    }
}

function supprimerPilier(id, libelle) {
    if (confirm(`Confirmer la suppression du pilier: ${libelle} ?`)) {
        fetch(`/piliers/${id}`, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
        }).then(r => r.json()).then(d => d.success ? window.location.href = '{{ route("piliers.index") }}' : alert(d.message));
    }
}
</script>
@endpush
@endsection
 