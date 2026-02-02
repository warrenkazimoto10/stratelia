@extends('layouts.app')

@section('title', 'Dashboard Administrateur Global')

@section('content')
<div class="container-fluid py-4" style="background: #f8fafc; min-height: 100vh;">
    <!-- Header avec Gradient Premium -->
    <div class="row mb-3 mb-md-5">
        <div class="col-12 text-white p-3 p-md-5 rounded-4 shadow-lg" style="background: linear-gradient(135deg, #1e293b 0%, #334155 100%); position: relative; overflow: hidden;">
            <div style="position: absolute; top: -20px; right: -20px; font-size: 15rem; color: rgba(255,255,255,0.03); transform: rotate(-15deg);" class="d-none d-md-block">
                <i class="fas fa-globe"></i>
            </div>
            <div class="d-flex align-items-center position-relative">
                <div class="bg-white p-2 p-md-3 rounded-circle me-3 me-md-4 shadow-sm">
                    <i class="fas fa-chart-line text-primary fs-1"></i>
                </div>
                <div>
                    <h1 class="h2 h3-md mb-1 fw-bold">Dashboard Administrateur Global</h1>
                    <p class="mb-0 text-white-50 fs-6 fs-md-5"><i class="fas fa-calendar-alt me-2"></i>{{ now()->translatedFormat('l d F Y') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Section 1 : Cartes de statistiques globales -->
    <div class="row mb-3 mb-md-5 g-2 g-md-3 dashboard-stats-row">
        <!-- Total Piliers -->
        <div class="col-4 col-md-3 dashboard-stats-card">
            <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden transition-hover">
                <div class="card-body p-2 p-md-3 border-start border-4 border-primary">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="bg-primary-soft p-2 rounded-3 text-primary dashboard-stats-icon">
                            <i class="fas fa-layer-group fs-6 fs-md-5"></i>
                        </div>
                        <span class="badge bg-primary-soft text-primary rounded-pill px-2 small dashboard-stats-badge">Total</span>
                    </div>
                    <h4 class="h4 fw-bold text-dark mb-0 dashboard-stats-number">{{ $stats['total_piliers'] }}</h4>
                    <p class="text-secondary mb-0 fw-medium small dashboard-stats-label">Piliers</p>
                </div>
            </div>
        </div>
        <!-- Total OS -->
        <div class="col-4 col-md-3 dashboard-stats-card">
            <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden transition-hover">
                <div class="card-body p-2 p-md-3 border-start border-4 border-success">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="bg-success-soft p-2 rounded-3 text-success dashboard-stats-icon">
                            <i class="fas fa-bullseye fs-6 fs-md-5"></i>
                        </div>
                        <span class="badge bg-success-soft text-success rounded-pill px-2 small d-none d-md-inline dashboard-stats-badge">Total</span>
                    </div>
                    <h4 class="h4 fw-bold text-dark mb-0 dashboard-stats-number">{{ $stats['total_os'] }}</h4>
                    <p class="text-secondary mb-0 fw-medium small dashboard-stats-label">Objectifs Stratégiques</p>
                </div>
            </div>
        </div>
        <!-- Total OSP -->
        <div class="col-4 col-md-3 dashboard-stats-card">
            <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden transition-hover">
                <div class="card-body p-2 p-md-3 border-start border-4 border-info">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="bg-info-soft p-2 rounded-3 text-info dashboard-stats-icon">
                            <i class="fas fa-tasks fs-6 fs-md-5"></i>
                        </div>
                        <span class="badge bg-info-soft text-info rounded-pill px-2 small d-none d-md-inline dashboard-stats-badge">Total</span>
                    </div>
                    <h4 class="h4 fw-bold text-dark mb-0 dashboard-stats-number">{{ $stats['total_osp'] }}</h4>
                    <p class="text-secondary mb-0 fw-medium small dashboard-stats-label">Objectifs Spécifiques</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Progression Moyenne Globale -->
    <div class="row mb-3 mb-md-5 g-2 g-md-3">
        <div class="col-12 col-md-4 col-lg-3 dashboard-progression-card">
            @php
                $progressStatus = $stats['progress_status'] ?? 'low';
                $avgProgress = $stats['avg_progress'] ?? 0;
                
                // Couleurs dynamiques selon le statut
                $cardColors = [
                    'high' => ['bg' => 'bg-success', 'text' => 'text-white', 'icon_color' => '#fff'],
                    'medium' => ['bg' => 'bg-info', 'text' => 'text-white', 'icon_color' => '#fff'],
                    'low-medium' => ['bg' => 'bg-warning', 'text' => 'text-dark', 'icon_color' => '#000'],
                    'low' => ['bg' => 'bg-danger', 'text' => 'text-white', 'icon_color' => '#fff'],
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
                        @if(isset($stats['completed_osp']) && isset($stats['total_osp']) && $stats['total_osp'] > 0)
                        <span class="badge rounded-pill px-2 py-1 small" style="background: {{ $progressStatus === 'low-medium' ? 'rgba(0,0,0,0.1)' : 'rgba(255,255,255,0.2)' }}; color: {{ $colors['icon_color'] }};">
                            {{ $stats['completed_osp'] }}/{{ $stats['total_osp'] }}
                        </span>
                        @endif
                    </div>
                    
                    <div class="mb-2">
                        <h2 class="h2 fw-bold mb-0" style="font-size: 2.5rem;">{{ number_format($avgProgress, 1) }}%</h2>
                        <p class="mb-1 fw-semibold small opacity-90">{{ $progressMessage }}</p>
                        <p class="mb-0 small opacity-75">Progression Moyenne Globale</p>
                    </div>
                    
                    <!-- Barre de progression améliorée -->
                    <div class="progress mt-3 bg-white-soft rounded-pill" style="height: 8px; background: rgba(255,255,255,0.3) !important;">
                        <div class="progress-bar rounded-pill transition-all" 
                             role="progressbar" 
                             style="width: {{ min(100, max(0, $avgProgress)) }}%; background: {{ $progressStatus === 'low-medium' ? '#000' : '#fff' }} !important;"
                             aria-valuenow="{{ $avgProgress }}" 
                             aria-valuemin="0" 
                             aria-valuemax="100">
                        </div>
                    </div>
                    
                    <!-- Statistiques supplémentaires -->
                    @if(isset($stats['in_progress_osp']) || isset($stats['not_started_osp']))
                    <div class="mt-3 pt-3 border-top border-white border-opacity-25">
                        <div class="d-flex justify-content-between align-items-center small">
                            @if(isset($stats['in_progress_osp']) && $stats['in_progress_osp'] > 0)
                            <span class="opacity-75">
                                <i class="fas fa-spinner me-1"></i>{{ $stats['in_progress_osp'] }} en cours
                            </span>
                            @endif
                            @if(isset($stats['not_started_osp']) && $stats['not_started_osp'] > 0)
                            <span class="opacity-75">
                                <i class="fas fa-circle me-1"></i>{{ $stats['not_started_osp'] }} non démarrés
                            </span>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Section 2 : Statistiques de progression -->
    <div class="row mb-3 mb-md-4 g-3">
        <!-- OSP complétés / en cours / non démarrés -->
        <div class="col-12 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 py-3 px-4">
                    <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-chart-bar me-2 text-primary"></i>État des Objectifs Spécifiques</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-4">
                            <div class="text-center p-3 rounded-3" style="background: #d4edda;">
                                <h3 class="h3 fw-bold text-success mb-1">{{ $stats['completed_osp'] ?? 0 }}</h3>
                                <p class="mb-0 small text-success fw-semibold">Complétés</p>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="text-center p-3 rounded-3" style="background: #d1ecf1;">
                                <h3 class="h3 fw-bold text-info mb-1">{{ $stats['in_progress_osp'] ?? 0 }}</h3>
                                <p class="mb-0 small text-info fw-semibold">En cours</p>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="text-center p-3 rounded-3" style="background: #fff3cd;">
                                <h3 class="h3 fw-bold text-warning mb-1">{{ $stats['not_started_osp'] ?? 0 }}</h3>
                                <p class="mb-0 small text-warning fw-semibold">Non démarrés</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- OSP en retard / à risque -->
        <div class="col-12 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 py-3 px-4">
                    <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-exclamation-triangle me-2 text-danger"></i>Alertes</h5>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-semibold"><i class="fas fa-clock text-danger me-2"></i>En retard</span>
                            <span class="badge bg-danger rounded-pill">{{ count($stats['overdue_osp'] ?? []) }}</span>
                        </div>
                        @if(count($stats['overdue_osp'] ?? []) > 0)
                        <div class="small text-secondary">
                            @foreach($stats['overdue_osp']->take(3) as $osp)
                            <div class="mb-1">
                                <strong>{{ $osp->libelle }}</strong> - {{ $osp->owner?->display_name ?? 'N/A' }}
                            </div>
                            @endforeach
                            @if(count($stats['overdue_osp']) > 3)
                            <div class="text-muted">... et {{ count($stats['overdue_osp']) - 3 }} autres</div>
                            @endif
                        </div>
                        @else
                        <p class="text-muted small mb-0">Aucun OSP en retard</p>
                        @endif
                    </div>
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-semibold"><i class="fas fa-exclamation-circle text-warning me-2"></i>À risque</span>
                            <span class="badge bg-warning text-dark rounded-pill">{{ count($stats['at_risk_osp'] ?? []) }}</span>
                        </div>
                        @if(count($stats['at_risk_osp'] ?? []) > 0)
                        <div class="small text-secondary">
                            @foreach($stats['at_risk_osp']->take(3) as $osp)
                            <div class="mb-1">
                                <strong>{{ $osp->libelle }}</strong> - {{ $osp->owner?->display_name ?? 'N/A' }}
                            </div>
                            @endforeach
                            @if(count($stats['at_risk_osp']) > 3)
                            <div class="text-muted">... et {{ count($stats['at_risk_osp']) - 3 }} autres</div>
                            @endif
                        </div>
                        @else
                        <p class="text-muted small mb-0">Aucun OSP à risque</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section 3 : Statistiques de reporting -->
    <div class="row mb-3 mb-md-4 g-3">
        <!-- Taux de complétion des reportings -->
        <div class="col-12 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 py-3 px-4">
                    <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-file-alt me-2 text-info"></i>Reportings Hebdomadaires</h5>
                </div>
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <div class="mb-3">
                            <h2 class="h1 fw-bold text-primary">{{ $stats['reporting_completion_rate'] ?? 0 }}%</h2>
                            <p class="text-muted mb-0">Taux de complétion cette semaine</p>
                        </div>
                        <div class="progress rounded-pill" style="height: 20px;">
                            <div class="progress-bar bg-info rounded-pill" role="progressbar" style="width: {{ $stats['reporting_completion_rate'] ?? 0 }}%">
                                {{ $stats['reportings_this_week'] ?? 0 }} / {{ $stats['active_users'] ?? 0 }}
                            </div>
                        </div>
                        <p class="small text-muted mt-2 mb-0">
                            {{ $stats['reportings_this_week'] ?? 0 }} reportings soumis sur {{ $stats['active_users'] ?? 0 }} utilisateurs actifs
                        </p>
                    </div>
                    @if(count($stats['top_reporting_users'] ?? []) > 0)
                    <div>
                        <h6 class="fw-semibold mb-3">Top utilisateurs</h6>
                        @foreach($stats['top_reporting_users'] as $user)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small">{{ $user->display_name }}</span>
                            <span class="badge bg-info">{{ $user->reportings_count }} reportings</span>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Reportings en retard -->
        <div class="col-12 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 py-3 px-4">
                    <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-clock me-2 text-danger"></i>Reportings en Retard</h5>
                </div>
                <div class="card-body p-4">
                    @if(count($stats['late_reportings'] ?? []) > 0)
                    <div class="mb-3">
                        <span class="badge bg-danger rounded-pill mb-3">{{ count($stats['late_reportings']) }} reportings</span>
                    </div>
                    <div class="small">
                        @foreach($stats['late_reportings']->take(5) as $reporting)
                        <div class="mb-2 p-2 rounded-3" style="background: #f8f9fa;">
                            <div class="fw-semibold">{{ $reporting->user?->display_name ?? 'N/A' }}</div>
                            <div class="text-muted">Semaine du {{ $reporting->semaine_start?->format('d/m/Y') ?? 'N/A' }}</div>
                        </div>
                        @endforeach
                        @if(count($stats['late_reportings']) > 5)
                        <div class="text-muted">... et {{ count($stats['late_reportings']) - 5 }} autres</div>
                        @endif
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                        <p class="text-muted mb-0">Aucun reporting en retard</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Section 4 : Validations en attente -->
    <div class="row mb-3 mb-md-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-check-double me-2 text-warning"></i>Validations en Attente</h5>
                    <span class="badge bg-warning text-dark rounded-pill">{{ $stats['pending_validation_count'] ?? 0 }} OSP</span>
                </div>
                <div class="card-body p-4">
                    @if($stats['pending_validation_count'] > 0)
                    <div class="row g-3">
                        @foreach($stats['validation_by_pilier'] as $pilierId => $data)
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="p-3 rounded-3 border" style="background: #fffbf0;">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="mb-0 fw-semibold">{{ $data['pilier_name'] }}</h6>
                                    <span class="badge bg-warning text-dark">{{ $data['count'] }}</span>
                                </div>
                                <small class="text-muted">Accessible via le centre de validation dans le header</small>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-4">
                        <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                        <p class="text-muted mb-0">Aucune validation en attente</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Section 5 : Actions rapides admin -->
    <div class="row mb-3 mb-md-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 py-3 px-4">
                    <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-bolt me-2 text-primary"></i>Actions Rapides</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-6 col-md-3">
                            <a href="{{ route('piliers.index') }}" class="btn btn-primary w-100 rounded-pill py-2 fw-bold">
                                <i class="fas fa-layer-group me-2"></i>Voir les Piliers
                            </a>
                        </div>
                        <div class="col-6 col-md-3">
                            <a href="{{ route('piliers.index') }}" class="btn btn-success w-100 rounded-pill py-2 fw-bold">
                                <i class="fas fa-bullseye me-2"></i>Voir les OS
                            </a>
                        </div>
                        <div class="col-6 col-md-3">
                            <a href="{{ route('admin.users') }}" class="btn btn-info w-100 rounded-pill py-2 fw-bold">
                                <i class="fas fa-users-cog me-2"></i>Gestion Utilisateurs
                            </a>
                        </div>
                        <div class="col-6 col-md-3">
                            <a href="{{ route('reportings.index') }}" class="btn btn-warning w-100 rounded-pill py-2 fw-bold">
                                <i class="fas fa-file-alt me-2"></i>Voir les Reportings
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
