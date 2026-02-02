@extends('layouts.app')

@section('title', 'Tableau de Bord Personnel')

@section('content')
<div class="container-fluid py-4" style="background: #f8fafc; min-height: 100vh;">
    <!-- Header avec Gradient Premium -->
    <div class="row mb-3 mb-md-5">
        <div class="col-12 text-white p-3 p-md-5 rounded-4 shadow-lg" style="background: linear-gradient(135deg, #1e293b 0%, #334155 100%); position: relative; overflow: hidden;">
            <div style="position: absolute; top: -20px; right: -20px; font-size: 15rem; color: rgba(255,255,255,0.03); transform: rotate(-15deg);" class="d-none d-md-block">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="d-flex align-items-center position-relative">
                <div class="bg-white p-2 p-md-3 rounded-circle me-3 me-md-4 shadow-sm">
                    <i class="fas fa-user-circle text-primary fs-1"></i>
                </div>
                <div>
                    <h1 class="h2 h3-md mb-1 fw-bold">Bonjour, {{ $user->name }} !</h1>
                    <p class="mb-0 text-white-50 fs-6 fs-md-5"><i class="fas fa-calendar-alt me-2"></i>{{ now()->translatedFormat('l d F Y') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards avec Design Épuré -->
    <div class="row mb-3 mb-md-5 g-2 g-md-3 dashboard-stats-row">
        <!-- Piliers assignés -->
        <div class="col-4 col-md-3 dashboard-stats-card">
            <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden transition-hover">
                <div class="card-body p-2 p-md-3 border-start border-4 border-primary">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="bg-primary-soft p-2 rounded-3 text-primary dashboard-stats-icon">
                            <i class="fas fa-layer-group fs-6 fs-md-5"></i>
                        </div>
                        <span class="badge bg-primary-soft text-primary rounded-pill px-2 small dashboard-stats-badge">Total</span>
                    </div>
                    <h4 class="h4 fw-bold text-dark mb-0 dashboard-stats-number">{{ $stats['piliers_count'] }}</h4>
                    <p class="text-secondary mb-0 fw-medium small dashboard-stats-label">Piliers assignés</p>
                </div>
            </div>
        </div>
        <!-- Objectifs Stratégiques -->
        <div class="col-4 col-md-3 dashboard-stats-card">
            <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden transition-hover">
                <div class="card-body p-2 p-md-3 border-start border-4 border-success">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="bg-success-soft p-2 rounded-3 text-success dashboard-stats-icon">
                            <i class="fas fa-bullseye fs-6 fs-md-5"></i>
                        </div>
                        <span class="badge bg-success-soft text-success rounded-pill px-2 small d-none d-md-inline dashboard-stats-badge">Total</span>
                    </div>
                    <h4 class="h4 fw-bold text-dark mb-0 dashboard-stats-number">{{ $stats['os_count'] }}</h4>
                    <p class="text-secondary mb-0 fw-medium small dashboard-stats-label">Objectifs Stratégiques</p>
                </div>
            </div>
        </div>
        <!-- Objectifs Spécifiques -->
        <div class="col-4 col-md-3 dashboard-stats-card">
            <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden transition-hover">
                <div class="card-body p-2 p-md-3 border-start border-4 border-info">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="bg-info-soft p-2 rounded-3 text-info">
                            <i class="fas fa-tasks fs-6 fs-md-5"></i>
                        </div>
                        <span class="badge bg-info-soft text-info rounded-pill px-2 small d-none d-md-inline">Total</span>
                    </div>
                    <h4 class="h4 fw-bold text-dark mb-0">{{ $stats['osp_count'] }}</h4>
                    <p class="text-secondary mb-0 fw-medium small">Objectifs Spécifiques</p>
                </div>
            </div>
        </div>
        <!-- Reportings soumis -->
        <div class="col-12 col-md-3 dashboard-progression-card">
            <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden transition-hover border-start border-4 border-warning">
                <div class="card-body p-2 p-md-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="bg-warning-soft p-2 rounded-3 text-warning">
                            <i class="fas fa-file-alt fs-6 fs-md-5"></i>
                        </div>
                        @if(isset($reportingStats) && $reportingStats['late'] > 0)
                        <span class="badge bg-danger rounded-pill small">{{ $reportingStats['late'] }}</span>
                        @endif
                    </div>
                    <h4 class="h4 fw-bold text-dark mb-0">{{ $reportingStats['total'] ?? 0 }}</h4>
                    <p class="text-secondary mb-0 fw-medium small">Reportings Soumis</p>
                    @if(isset($reportingStats) && $reportingStats['late'] > 0)
                    <small class="text-danger mt-1 d-block small">
                        <i class="fas fa-exclamation-triangle me-1"></i>{{ $reportingStats['late'] }} en retard
                    </small>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Progression Moyenne : Design amélioré avec couleurs dynamiques -->
    <div class="row mb-2 mb-md-3 g-2 g-md-3">
        <div class="col-12 col-md-3">
            @php
                $progressStatus = $stats['progress_status'] ?? 'low';
                $avgProgress = $stats['avg_progress'] ?? 0;
                
                // Couleurs dynamiques selon le statut
                $cardColors = [
                    'high' => ['bg' => 'bg-success', 'text' => 'text-white', 'icon' => 'bg-white-soft', 'bar' => 'bg-white', 'icon_color' => '#fff'],
                    'medium' => ['bg' => 'bg-info', 'text' => 'text-white', 'icon' => 'bg-white-soft', 'bar' => 'bg-white', 'icon_color' => '#fff'],
                    'low-medium' => ['bg' => 'bg-warning', 'text' => 'text-dark', 'icon' => 'bg-light', 'bar' => 'bg-dark', 'icon_color' => '#000'],
                    'low' => ['bg' => 'bg-danger', 'text' => 'text-white', 'icon' => 'bg-white-soft', 'bar' => 'bg-white', 'icon_color' => '#fff'],
                ];
                
                $colors = $cardColors[$progressStatus] ?? $cardColors['low'];
                
                // Icône selon le statut
                $progressIcon = match($progressStatus) {
                    'high' => 'fa-check-circle',
                    'medium' => 'fa-chart-line',
                    'low-medium' => 'fa-clock',
                    'low' => 'fa-exclamation-triangle',
                    default => 'fa-chart-pie'
                };
                
                // Message selon le statut
                $progressMessage = match($progressStatus) {
                    'high' => 'Excellent progrès',
                    'medium' => 'Bon progrès',
                    'low-medium' => 'Progrès modéré',
                    'low' => 'À améliorer',
                    default => 'En cours'
                };
            @endphp
            <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden transition-hover {{ $colors['bg'] }} {{ $colors['text'] }}" style="position: relative;">
                <!-- Dégradé de fond subtil -->
                <div style="position: absolute; top: 0; right: 0; width: 100px; height: 100px; background: rgba(255,255,255,0.1); border-radius: 0 0 0 100%;"></div>
                
                <div class="card-body p-3 p-md-4 position-relative">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="p-2 rounded-3" style="background: {{ $progressStatus === 'low-medium' ? 'rgba(0,0,0,0.1)' : 'rgba(255,255,255,0.2)' }} !important;">
                            <i class="fas {{ $progressIcon }} fs-5" style="color: {{ $colors['icon_color'] }};"></i>
                        </div>
                        @if(isset($stats['completed_count']) && isset($stats['osp_count']) && $stats['osp_count'] > 0)
                        <span class="badge rounded-pill px-2 py-1 small" style="background: {{ $progressStatus === 'low-medium' ? 'rgba(0,0,0,0.1)' : 'rgba(255,255,255,0.2)' }}; color: {{ $colors['icon_color'] }};">
                            {{ $stats['completed_count'] }}/{{ $stats['osp_count'] }}
                        </span>
                        @endif
                    </div>
                    
                    <div class="mb-2">
                        <h2 class="h2 fw-bold mb-0" style="font-size: 2.5rem;">{{ number_format($avgProgress, 1) }}%</h2>
                        <p class="mb-1 fw-semibold small opacity-90">{{ $progressMessage }}</p>
                        <p class="mb-0 small opacity-75">Progression Moyenne</p>
                    </div>
                    
                    <!-- Barre de progression améliorée -->
                    <div class="progress mt-3 bg-white-soft rounded-pill" style="height: 8px; background: rgba(255,255,255,0.3) !important;">
                        @php
                            $clampedAvg = min(100, max(0, $avgProgress));
                        @endphp
                        @if($clampedAvg > 0)
                            <div class="progress-bar {{ $colors['bar'] }} rounded-pill transition-all" 
                                 role="progressbar" 
                                 style="width: {{ $clampedAvg }}%; min-width: 0; background: {{ $progressStatus === 'low-medium' ? '#000' : '#fff' }} !important;"
                                 aria-valuenow="{{ $avgProgress }}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100">
                            </div>
                        @endif
                    </div>
                    
                    <!-- Statistiques supplémentaires -->
                    @if(isset($stats['in_progress_count']) || isset($stats['not_started_count']))
                    <div class="mt-3 pt-3 border-top border-white border-opacity-25">
                        <div class="d-flex justify-content-between align-items-center small">
                            @if(isset($stats['in_progress_count']) && $stats['in_progress_count'] > 0)
                            <span class="opacity-75">
                                <i class="fas fa-spinner me-1"></i>{{ $stats['in_progress_count'] }} en cours
                            </span>
                            @endif
                            @if(isset($stats['not_started_count']) && $stats['not_started_count'] > 0)
                            <span class="opacity-75">
                                <i class="fas fa-circle me-1"></i>{{ $stats['not_started_count'] }} non démarrés
                            </span>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Section Navigation Directe avec système d'onglets -->
        <div class="col-lg-8">
            <!-- Onglets -->
            <div class="card border-0 shadow-sm rounded-4 mb-3">
                <div class="card-header bg-white border-0 py-3 px-3 px-md-4">
                    <div class="dashboard-tabs-wrapper d-flex flex-nowrap gap-2">
                        <button type="button" class="btn btn-sm dashboard-tab-btn" data-dashboard-tab="piliers">
                            <i class="fas fa-layer-group me-1"></i><span class="d-none d-sm-inline">Vos Piliers</span><span class="d-sm-none">Piliers</span>
                        </button>
                        <button type="button" class="btn btn-sm dashboard-tab-btn" data-dashboard-tab="os">
                            <i class="fas fa-bullseye me-1"></i><span class="d-none d-sm-inline">Vos Objectifs Stratégiques</span><span class="d-sm-none">OS</span>
                        </button>
                        <button type="button" class="btn btn-sm dashboard-tab-btn active" data-dashboard-tab="osp">
                            <i class="fas fa-tasks me-1"></i><span class="d-none d-sm-inline">Vos Objectifs Spécifiques</span><span class="d-sm-none">OSP</span>
                        </button>
                        <button type="button" class="btn btn-sm dashboard-tab-btn" data-dashboard-tab="reportings">
                            <i class="fas fa-file-alt me-1"></i><span class="d-none d-sm-inline">Vos Reportings Hebdomadaires</span><span class="d-sm-none">Reports</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Contenu des onglets -->
            <div class="card border-0 shadow-sm rounded-4 mb-4 dashboard-tab-content d-none" data-dashboard-tab-content="piliers">
                <div class="card-header bg-white border-0 py-4 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-compass me-2 text-primary"></i>Vos Piliers Stratégiques</h5>
                    <a href="{{ route('piliers.index') }}" class="btn btn-link text-primary p-0 fw-semibold text-decoration-none">Voir tout <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
                <div class="card-body px-4 pb-4 pt-0">
                    <div class="row g-4">
                        @forelse($piliers as $p)
                        <div class="col-md-6">
                            <div class="p-4 rounded-4 border border-light-subtle h-100 transition-all hover-shadow" style="background: white; border-left: 5px solid {{ $p->color }} !important;">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <span class="badge rounded-pill px-3 py-2" style="background: {{ $p->color }}20; color: {{ $p->color }};">{{ $p->code }}</span>
                                    <span class="fw-bold fs-5" style="color: {{ $p->color }}">{{ number_format($p->taux_avancement, 1) }}%</span>
                                </div>
                                <h6 class="fw-bold text-dark mb-2 fs-5">{{ $p->libelle }}</h6>
                                <p class="text-secondary small mb-3 line-clamp-2">{{ $p->description ?? 'Aucune description' }}</p>
                                <div class="progress mb-4 bg-light" style="height: 6px;">
                                    <div class="progress-bar" role="progressbar" style="width: {{ $p->taux_avancement }}%; background-color: {{ $p->color }};"></div>
                                </div>
                                <a href="{{ route('piliers.show', $p) }}" class="btn btn-sm w-100 rounded-3 py-2 fw-bold transition-all" style="background: {{ $p->color }}; color: {{ $p->getTextColor($p->color) == 'white' ? '#fff' : '#000' }};">
                                    <i class="fas fa-external-link-alt me-2"></i>Détails du Pilier
                                </a>
                            </div>
                        </div>
                        @empty
                        <div class="col-12 text-center py-5">
                            {{-- Illustration animée SVG pour l'état vide --}}
                            <svg width="200" height="160" viewBox="0 0 200 160" xmlns="http://www.w3.org/2000/svg" style="opacity: 0.9;">
                                <!-- Fond doux -->
                                <defs>
                                    <linearGradient id="dashGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                        <stop offset="0%" stop-color="#e0f2fe" />
                                        <stop offset="100%" stop-color="#eef2ff" />
                                    </linearGradient>
                                    <linearGradient id="dashAccent" x1="0%" y1="0%" x2="100%" y2="0%">
                                        <stop offset="0%" stop-color="#38bdf8" />
                                        <stop offset="100%" stop-color="#6366f1" />
                                    </linearGradient>
                                </defs>

                                <!-- Carte principale -->
                                <rect x="20" y="25" rx="16" ry="16" width="160" height="110" fill="url(#dashGradient)" />
                                <rect x="32" y="38" rx="8" ry="8" width="70" height="10" fill="#cbd5f5" opacity="0.9" />
                                <rect x="32" y="54" rx="6" ry="6" width="45" height="8" fill="#dbeafe" />
                                <rect x="32" y="68" rx="6" ry="6" width="55" height="8" fill="#e5e7eb" />

                                <!-- Barre de progression de fond -->
                                <rect x="32" y="96" rx="6" ry="6" width="120" height="8" fill="#e5e7eb" />
                                <!-- Barre de progression animée -->
                                <rect x="32" y="96" rx="6" ry="6" width="120" height="8" fill="url(#dashAccent)">
                                    <animate attributeName="width"
                                             values="30; 110; 30"
                                             dur="2.4s"
                                             repeatCount="indefinite" />
                                </rect>

                                <!-- Points flottants animés (objectifs) -->
                                <circle cx="140" cy="58" r="6" fill="#38bdf8" opacity="0.9">
                                    <animate attributeName="cy"
                                             values="58; 54; 58"
                                             dur="2s"
                                             repeatCount="indefinite" />
                                </circle>
                                <circle cx="160" cy="76" r="5" fill="#6366f1" opacity="0.85">
                                    <animate attributeName="cy"
                                             values="76; 80; 76"
                                             dur="2.2s"
                                             repeatCount="indefinite" />
                                </circle>

                                <!-- Ombre douce -->
                                <ellipse cx="100" cy="135" rx="60" ry="10" fill="#94a3b8" opacity="0.25">
                                    <animate attributeName="rx"
                                             values="50; 60; 50"
                                             dur="2.4s"
                                             repeatCount="indefinite" />
                                </ellipse>
                            </svg>

                            <p class="text-muted mt-3">Aucun pilier ne vous est assigné pour le moment.</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Mes Objectifs Stratégiques -->
            <div class="card border-0 shadow-sm rounded-4 mb-4 dashboard-tab-content d-none" data-dashboard-tab-content="os">
                <div class="card-header bg-white border-0 py-4 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-bullseye me-2 text-success"></i>Vos Objectifs Stratégiques</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 px-4 py-3">Code</th>
                                    <th class="border-0 py-3">Objectif</th>
                                    <th class="border-0 py-3">Pilier</th>
                                    <th class="border-0 py-3">Progression</th>
                                    <th class="border-0 text-end px-4 py-3">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($objectifsStrategiques as $os)
                                <tr>
                                    <td class="px-4"><span class="badge bg-success-soft text-success rounded-pill px-3">{{ $os->code }}</span></td>
                                    <td><span class="fw-semibold text-dark">{{ Str::limit($os->libelle, 40) }}</span></td>
                                    <td><span class="badge px-2 py-1 rounded" style="background: {{ $os->pilier->color }}20; color: {{ $os->pilier->color }};">{{ $os->pilier->code }}</span></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span class="me-2 small fw-bold">{{ number_format($os->taux_avancement, 1) }}%</span>
                                            <div class="progress w-100" style="height: 4px;">
                                                <div class="progress-bar bg-success" role="progressbar" style="width: {{ $os->taux_avancement }}%"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-end px-4">
                                        <a href="{{ route('objectifs-strategiques.show', $os) }}" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-bold transition-all">
                                            <i class="fas fa-eye me-1"></i>Détails
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        {{-- Illustration animée pour état vide (OS) --}}
                                        <svg width="200" height="160" viewBox="0 0 200 160" xmlns="http://www.w3.org/2000/svg" style="opacity: 0.9;">
                                            <defs>
                                                <linearGradient id="dashGradientOs" x1="0%" y1="0%" x2="100%" y2="100%">
                                                    <stop offset="0%" stop-color="#e0f2fe" />
                                                    <stop offset="100%" stop-color="#eef2ff" />
                                                </linearGradient>
                                                <linearGradient id="dashAccentOs" x1="0%" y1="0%" x2="100%" y2="0%">
                                                    <stop offset="0%" stop-color="#22c55e" />
                                                    <stop offset="100%" stop-color="#0ea5e9" />
                                                </linearGradient>
                                            </defs>
                                            <rect x="20" y="25" rx="16" ry="16" width="160" height="110" fill="url(#dashGradientOs)" />
                                            <rect x="32" y="38" rx="8" ry="8" width="90" height="10" fill="#bfdbfe" opacity="0.9" />
                                            <rect x="32" y="56" rx="6" ry="6" width="65" height="8" fill="#dbeafe" />
                                            <rect x="32" y="70" rx="6" ry="6" width="80" height="8" fill="#e5e7eb" />
                                            <rect x="32" y="98" rx="6" ry="6" width="120" height="8" fill="#e5e7eb" />
                                            <rect x="32" y="98" rx="6" ry="6" width="120" height="8" fill="url(#dashAccentOs)">
                                                <animate attributeName="width" values="35; 110; 35" dur="2.4s" repeatCount="indefinite" />
                                            </rect>
                                            <circle cx="145" cy="60" r="6" fill="#22c55e" opacity="0.9">
                                                <animate attributeName="cy" values="60; 56; 60" dur="2.1s" repeatCount="indefinite" />
                                            </circle>
                                            <circle cx="160" cy="80" r="5" fill="#0ea5e9" opacity="0.85">
                                                <animate attributeName="cy" values="80; 84; 80" dur="2.3s" repeatCount="indefinite" />
                                            </circle>
                                            <ellipse cx="100" cy="135" rx="55" ry="9" fill="#94a3b8" opacity="0.25">
                                                <animate attributeName="rx" values="45; 55; 45" dur="2.4s" repeatCount="indefinite" />
                                            </ellipse>
                                        </svg>
                                        <p class="text-muted mt-3 mb-0">Aucun objectif stratégique personnel.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Vos Objectifs Spécifiques (onglet dédié) -->
            <div class="card border-0 shadow-sm rounded-4 mb-4 dashboard-tab-content" data-dashboard-tab-content="osp">
                <div class="card-header bg-white border-0 py-4 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-tasks me-2 text-info"></i>Vos Objectifs Spécifiques</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 px-4 py-3">Code</th>
                                    <th class="border-0 py-3">Objectif</th>
                                    <th class="border-0 py-3">OS</th>
                                    <th class="border-0 py-3">Progression</th>
                                    <th class="border-0 text-end px-4 py-3">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($objectifsSpecifiques as $osp)
                                <tr>
                                    <td class="px-4">
                                        <span class="badge bg-info-soft text-info rounded-pill px-3">
                                            {{ $osp->code_complet ?? $osp->code }}
                                        </span>
                                    </td>
                                    <td style="white-space: normal; word-wrap: break-word; max-width: 300px;">
                                        <span class="fw-semibold text-dark" style="display: block; line-height: 1.4;">{{ $osp->libelle }}</span>
                                    </td>
                                    <td>
                                        @if($osp->objectifStrategique)
                                            <span class="badge px-2 py-1 rounded" style="background: {{ $osp->objectifStrategique->pilier->color ?? '#e5e7eb' }}20; color: {{ $osp->objectifStrategique->pilier->color ?? '#6b7280' }};">
                                                {{ $osp->objectifStrategique->code_complet ?? $osp->objectifStrategique->code }}
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span class="me-2 small fw-bold">{{ number_format($osp->taux_avancement, 1) }}%</span>
                                            <div class="progress w-100" style="height: 4px; background-color: #e9ecef;">
                                                @if($osp->taux_avancement > 0)
                                                <div class="progress-bar bg-info" role="progressbar" style="width: {{ max(0, min(100, $osp->taux_avancement)) }}%; min-width: 2px;"></div>
                                                @else
                                                <div class="progress-bar" style="width: 0%; min-width: 0 !important; display: none;"></div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-end px-4">
                                        <a href="{{ route('objectifs-specifiques.show', $osp) }}" class="btn btn-sm btn-outline-info rounded-pill px-3 fw-bold transition-all">
                                            <i class="fas fa-eye me-1"></i>Détails
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        {{-- Illustration animée pour état vide (OSP) --}}
                                        <svg width="200" height="160" viewBox="0 0 200 160" xmlns="http://www.w3.org/2000/svg" style="opacity: 0.9;">
                                            <defs>
                                                <linearGradient id="dashGradientOsp" x1="0%" y1="0%" x2="100%" y2="100%">
                                                    <stop offset="0%" stop-color="#ecfeff" />
                                                    <stop offset="100%" stop-color="#e0f2fe" />
                                                </linearGradient>
                                                <linearGradient id="dashAccentOsp" x1="0%" y1="0%" x2="100%" y2="0%">
                                                    <stop offset="0%" stop-color="#0ea5e9" />
                                                    <stop offset="100%" stop-color="#6366f1" />
                                                </linearGradient>
                                            </defs>
                                            <rect x="20" y="25" rx="16" ry="16" width="160" height="110" fill="url(#dashGradientOsp)" />
                                            <rect x="32" y="40" rx="8" ry="8" width="100" height="10" fill="#bae6fd" opacity="0.9" />
                                            <rect x="32" y="58" rx="6" ry="6" width="70" height="8" fill="#dbeafe" />
                                            <rect x="32" y="72" rx="6" ry="6" width="90" height="8" fill="#e5e7eb" />
                                            <rect x="32" y="100" rx="6" ry="6" width="120" height="8" fill="#e5e7eb" />
                                            <rect x="32" y="100" rx="6" ry="6" width="120" height="8" fill="url(#dashAccentOsp)">
                                                <animate attributeName="width" values="25; 105; 25" dur="2.4s" repeatCount="indefinite" />
                                            </rect>
                                            <circle cx="140" cy="60" r="6" fill="#0ea5e9" opacity="0.9">
                                                <animate attributeName="cy" values="60; 56; 60" dur="2s" repeatCount="indefinite" />
                                            </circle>
                                            <circle cx="160" cy="80" r="5" fill="#6366f1" opacity="0.85">
                                                <animate attributeName="cy" values="80; 84; 80" dur="2.2s" repeatCount="indefinite" />
                                            </circle>
                                            <ellipse cx="100" cy="135" rx="55" ry="9" fill="#94a3b8" opacity="0.25">
                                                <animate attributeName="rx" values="45; 55; 45" dur="2.4s" repeatCount="indefinite" />
                                            </ellipse>
                                        </svg>
                                        <p class="text-muted mt-3 mb-0">Aucun objectif spécifique personnel.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Vos Reportings Hebdomadaires -->
            <div class="card border-0 shadow-sm rounded-4 mb-4 dashboard-tab-content d-none" data-dashboard-tab-content="reportings">
                <div class="card-header bg-white border-0 py-4 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-file-alt me-2 text-primary"></i>Vos Reportings Hebdomadaires</h5>
                    <a href="{{ route('reportings.index') }}" class="btn btn-link text-primary p-0 fw-semibold text-decoration-none">Voir tout <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
                <div class="card-body p-0">
                    @if(isset($recentReportings) && $recentReportings->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 px-4 py-3">Période</th>
                                    <th class="border-0 py-3">Type</th>
                                    <th class="border-0 py-3">Statut</th>
                                    <th class="border-0 text-end px-4 py-3">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentReportings as $reporting)
                                <tr>
                                    <td class="px-4">
                                        <div class="d-flex flex-column">
                                            <span class="fw-semibold text-dark small">{{ $reporting->semaine_label }}</span>
                                            <small class="text-muted">Semaine {{ $reporting->numero_semaine }}/{{ $reporting->annee }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @if($reporting->type === 'global')
                                            <span class="badge bg-info-soft text-info rounded-pill px-3"><i class="fas fa-globe me-1"></i>Global</span>
                                        @else
                                            <span class="badge bg-primary-soft text-primary rounded-pill px-3"><i class="fas fa-cube me-1"></i>Élément</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($reporting->statut === 'soumis')
                                            <span class="badge rounded-pill px-3 py-2" style="background: #dcfce7; color: #166534;">
                                                <i class="fas fa-check-circle me-1"></i>Soumis
                                            </span>
                                        @else
                                            <span class="badge rounded-pill px-3 py-2" style="background: #f1f5f9; color: #475569;">
                                                <i class="fas fa-edit me-1"></i>Brouillon
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-end px-4">
                                        <a href="{{ route('reportings.show', $reporting) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold transition-all">
                                            <i class="fas fa-eye me-1"></i>Voir
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-4 px-4">
                        {{-- Illustration animée pour état vide (Reportings) --}}
                        <svg width="200" height="160" viewBox="0 0 200 160" xmlns="http://www.w3.org/2000/svg" style="opacity: 0.9;">
                            <defs>
                                <linearGradient id="dashGradientRep" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="#eef2ff" />
                                    <stop offset="100%" stop-color="#e0f2fe" />
                                </linearGradient>
                                <linearGradient id="dashAccentRep" x1="0%" y1="0%" x2="100%" y2="0%">
                                    <stop offset="0%" stop-color="#22c55e" />
                                    <stop offset="100%" stop-color="#0ea5e9" />
                                </linearGradient>
                            </defs>
                            <rect x="20" y="25" rx="16" ry="16" width="160" height="110" fill="url(#dashGradientRep)" />
                            <rect x="40" y="38" rx="6" ry="6" width="80" height="10" fill="#c7d2fe" opacity="0.9" />
                            <rect x="40" y="56" rx="4" ry="4" width="60" height="8" fill="#e5e7eb" />
                            <rect x="40" y="70" rx="4" ry="4" width="70" height="8" fill="#e5e7eb" />
                            <rect x="40" y="98" rx="6" ry="6" width="120" height="8" fill="#e5e7eb" />
                            <rect x="40" y="98" rx="6" ry="6" width="120" height="8" fill="url(#dashAccentRep)">
                                <animate attributeName="width" values="20; 110; 20" dur="2.4s" repeatCount="indefinite" />
                            </rect>
                            <circle cx="150" cy="60" r="6" fill="#22c55e" opacity="0.9">
                                <animate attributeName="cy" values="60; 56; 60" dur="2s" repeatCount="indefinite" />
                            </circle>
                            <ellipse cx="100" cy="135" rx="55" ry="9" fill="#94a3b8" opacity="0.25">
                                <animate attributeName="rx" values="45; 55; 45" dur="2.4s" repeatCount="indefinite" />
                            </ellipse>
                        </svg>
                        <p class="text-muted mb-3 mt-3">Aucun reporting pour le moment</p>
                        @if(isset($reportingStats) && $reportingStats['this_week'] == 0)
                        <a href="{{ route('reportings.create') }}" class="btn btn-primary btn-sm rounded-pill px-4 py-2 fw-bold">
                            <i class="fas fa-plus-circle me-2"></i>Créer un reporting
                        </a>
                        @endif
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar avec Alertes et Commentaires -->
        <div class="col-lg-4">
            <!-- Alertes & Deadlines -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-0 py-4 px-4">
                    <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-bell me-2 text-warning"></i>Échéances Proches</h5>
                </div>
                <div class="card-body px-4 pt-0">
                    @forelse($upcomingDeadlines as $osp)
                    <div class="d-flex align-items-center p-3 rounded-4 bg-light mb-3 transition-hover border-start border-4 border-warning">
                        <div class="bg-white p-2 rounded-3 me-3 shadow-sm text-warning">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="flex-grow-1 overflow-hidden">
                            <h6 class="mb-0 fw-bold text-dark text-truncate">{{ $osp->libelle }}</h6>
                            <p class="mb-0 small text-secondary">Échéance : {{ \Carbon\Carbon::parse($osp->date_echeance)->format('d/m/Y') }}</p>
                        </div>
                        <span class="badge bg-warning-soft text-warning rounded-pill px-2 py-1 small ms-2">
                            {{ round(\Carbon\Carbon::parse($osp->date_echeance)->diffInDays(now())) }}j
                        </span>
                    </div>
                    @empty
                    <p class="text-muted text-center py-3 mb-0">Aucune échéance proche.</p>
                    @endforelse
                </div>
            </div>

           
        </div>
    </div>
</div>

<style>
    .transition-hover:hover { transform: translateY(-5px); transition: transform 0.3s ease; }
    .transition-all { transition: all 0.3s ease; }
    .bg-primary-soft { background: #e0f2fe; }
    .bg-success-soft { background: #dcfce7; }
    .bg-info-soft { background: #e0f2fe; }
    .bg-warning-soft { background: #fef3c7; }
    .bg-white-soft { background: rgba(255,255,255,0.15); }
    .hover-shadow:hover { box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); }
    .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .line-clamp-3 { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    .smaller { font-size: 0.75rem; }
    .z-index-1 { z-index: 1; }

    /* Lien "Voir tout" dans les en-têtes des cartes de tableau de bord */
    .dashboard-tab-content .card-header .btn-link.text-primary {
        color: rgba(255, 255, 240, 1) !important;
    }
</style>

<livewire:vue-generale-modal />
<livewire:hierarchical-comments-modal />
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tabButtons = document.querySelectorAll('.dashboard-tab-btn');
    const tabContents = document.querySelectorAll('.dashboard-tab-content');

    function activateTab(tab) {
        tabButtons.forEach(btn => {
            btn.classList.toggle('active', btn.getAttribute('data-dashboard-tab') === tab);
        });
        tabContents.forEach(content => {
            const isActive = content.getAttribute('data-dashboard-tab-content') === tab;
            content.classList.toggle('d-none', !isActive);
        });
    }

    tabButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            const tab = btn.getAttribute('data-dashboard-tab');
            activateTab(tab);
        });
    });

    // Activer l'onglet par défaut (Objectifs Spécifiques)
    activateTab('osp');
});
</script>

<style>
.dashboard-tabs-wrapper {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.dashboard-tab-btn {
    white-space: nowrap;
    border-radius: 999px;
    background: #f3f4f6;
    border: none;
    padding: 0.4rem 0.9rem;
    font-size: 0.8rem;
    color: #4b5563;
}

.dashboard-tab-btn.active {
    background: linear-gradient(135deg, #0ea5e9 0%, #22c55e 100%);
    color: #fff;
    box-shadow: 0 4px 12px rgba(0,0,0,0.12);
}

.dashboard-tab-btn i {
    font-size: 0.85rem;
}

/* Masquer la barre de scroll visible sur mobile tout en gardant le slide */
@media (max-width: 768px) {
    .dashboard-tabs-wrapper {
        scrollbar-width: none; /* Firefox */
    }
    .dashboard-tabs-wrapper::-webkit-scrollbar {
        display: none; /* Chrome, Safari */
    }
}
</style>
@endpush
