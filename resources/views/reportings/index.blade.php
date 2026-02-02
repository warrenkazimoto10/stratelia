@extends('layouts.app')

@section('title', 'Mes Reportings Hebdomadaires')

@section('content')
<div class="container-fluid p-0" style="background: linear-gradient(to bottom, #f0f9ff 0%, #f8fafc 100%); min-height: 100vh;">
    <!-- Header Premium Moderne -->
    <div class="header-premium-modern shadow-lg mb-4 mb-md-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 4rem 2rem; position: relative; overflow: hidden;">
        <!-- Effet décoratif -->
        <div class="position-absolute top-0 end-0 d-none d-md-block" style="width: 500px; height: 500px; background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%); transform: translate(30%, -30%); border-radius: 50%;"></div>
        <div class="position-absolute bottom-0 start-0 d-none d-md-block" style="width: 400px; height: 400px; background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%); transform: translate(-20%, 20%); border-radius: 50%;"></div>
        
        <div class="container-fluid position-relative" style="z-index: 2;">
            <div class="row align-items-center">
                <div class="col-12">
                    <div class="d-flex align-items-center mb-2 mb-md-3">
                        <div class="icon-wrapper me-2 me-md-3 d-none d-sm-flex" style="width: 50px; height: 50px; background: rgba(255,255,255,0.2); border-radius: 20px; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(10px);">
                            <i class="fas fa-file-alt fs-2"></i>
                        </div>
                        <div>
                            <h1 class="display-4 fw-bold mb-1 mb-md-2" style="color: white; text-shadow: 0 2px 10px rgba(0,0,0,0.2);">
                                Reportings Hebdomadaires
                            </h1>
                            <p class="lead mb-0 d-none d-md-block" style="color: rgba(255,255,255,0.95); font-weight: 300;">
                                Gérez vos rapports et suivez vos activités
                            </p>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-center gap-2 gap-md-3 mt-3 mt-md-4 flex-wrap">
                        <div class="badge-modern px-2 px-md-4 py-1 py-md-2 rounded-pill" style="background: rgba(255,255,255,0.25); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.3); font-size: 0.75rem;">
                            <i class="fas fa-calendar-week me-1 me-md-2"></i>
                            Semaine {{ $currentSemaine['numero_semaine'] }} - {{ $currentSemaine['annee'] }}
                        </div>
                        <div class="text-white-50 small">
                            Du {{ \Carbon\Carbon::parse($currentSemaine['semaine_start'])->format('d/m') }} au {{ \Carbon\Carbon::parse($currentSemaine['semaine_end'])->format('d/m/Y') }}
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2 mt-3 mt-md-4 justify-content-start justify-content-lg-end flex-wrap">
                        @if(Auth::user()->isAdminGeneral())
                        <a href="{{ route('reportings.stats.page') }}" class="btn btn-info rounded-pill px-3 px-md-3 py-2 py-md-2 fw-bold shadow-sm hover-lift transition-all flex-grow-1 flex-md-grow-0 text-decoration-none" style="font-size: 0.8rem; min-width: 130px;">
                            <i class="fas fa-chart-line me-1 me-md-2"></i><span class="d-none d-sm-inline">Statistiques</span><span class="d-sm-none">Stats</span>
                        </a>
                        @endif
                        <a href="{{ route('reportings.create') }}" class="btn btn-light rounded-pill px-3 px-md-4 py-2 py-md-2 fw-bold shadow-sm hover-lift transition-all flex-grow-1 flex-md-grow-0" style="font-size: 0.8rem; min-width: 150px;">
                            <i class="fas fa-plus-circle me-1 me-md-2"></i><span class="d-none d-sm-inline">Nouveau Reporting</span><span class="d-sm-none">Nouveau</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid px-4 pb-5">
        <!-- Filtres Modernes -->
        <div class="card-modern border-0 shadow-sm rounded-4 mb-4" style="background: white; overflow: hidden;">
            <div class="card-header-modern p-4" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); border-bottom: 2px solid #e2e8f0;">
                <div class="d-flex align-items-center justify-content-between">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-filter me-2 text-primary"></i>Filtres de recherche
                    </h5>
                    <div class="d-flex gap-2 align-items-center">
                        <button type="button" class="btn btn-sm btn-link text-primary d-none d-md-inline" onclick="document.getElementById('filterForm').reset(); document.getElementById('filterForm').submit();">
                            <i class="fas fa-redo me-1"></i>Réinitialiser
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-primary d-md-none" onclick="toggleFilterSection(this)" data-target="reportingFilterFormContainer" aria-label="Afficher/Masquer les filtres">
                            <i class="fas fa-chevron-down"></i>
                            <span class="d-none d-sm-inline ms-1">Filtres</span>
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body p-4" id="reportingFilterFormContainer">
                <form method="GET" action="{{ route('reportings.index') }}" id="filterForm" class="row g-3">
                    @if(Auth::user()->isAdminGeneral())
                    <div class="col-md-3">
                        <label class="form-label fw-semibold text-secondary small text-uppercase mb-2">
                            <i class="fas fa-user me-1"></i>Utilisateur
                        </label>
                        <select name="user_id" id="filter_user_id" class="form-select form-select-lg border-0 shadow-sm filter-input" style="background: #f8fafc;">
                            <option value="">Tous les utilisateurs</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    
                    <!-- Toggle Filtre par semaine vs Plage de dates -->
                    <div class="col-md-12 mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="filterByWeek" {{ request()->filled('semaine_start') && !request()->filled('date_start') ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold text-secondary small" for="filterByWeek">
                                Filtrer par semaine spécifique
                            </label>
                        </div>
                    </div>
                    
                    <!-- Plage de dates -->
                    <div class="col-6 reporting-date-col" id="dateRangeGroup" style="display: {{ request()->filled('semaine_start') && !request()->filled('date_start') ? 'none' : 'block' }};">
                        <label class="form-label fw-semibold text-secondary small text-uppercase mb-2 reporting-date-label">
                            <i class="fas fa-calendar-alt me-1"></i>Date début
                        </label>
                        <input type="date" name="date_start" id="filter_date_start" class="form-control form-control-lg border-0 shadow-sm filter-input reporting-date-input" value="{{ request('date_start') }}" style="background: #f8fafc;">
                    </div>
                    <div class="col-6 reporting-date-col" id="dateEndGroup" style="display: {{ request()->filled('semaine_start') && !request()->filled('date_start') ? 'none' : 'block' }};">
                        <label class="form-label fw-semibold text-secondary small text-uppercase mb-2 reporting-date-label">
                            <i class="fas fa-calendar-check me-1"></i>Date fin
                        </label>
                        <input type="date" name="date_end" id="filter_date_end" class="form-control form-control-lg border-0 shadow-sm filter-input reporting-date-input" value="{{ request('date_end') }}" style="background: #f8fafc;">
                    </div>
                    
                    <!-- Filtre par semaine -->
                    <div class="col-12 col-md-6" id="weekGroup" style="display: {{ request()->filled('semaine_start') && !request()->filled('date_start') ? 'block' : 'none' }};">
                        <label class="form-label fw-semibold text-secondary small text-uppercase mb-2">
                            <i class="fas fa-calendar-week me-1"></i>Semaine
                        </label>
                        <input type="date" name="semaine_start" id="filter_semaine_start" class="form-control form-control-lg border-0 shadow-sm filter-input" value="{{ request('semaine_start') }}" style="background: #f8fafc;">
                    </div>
                    
                    <div class="col-6 col-md-3">
                        <label class="form-label fw-semibold text-secondary small text-uppercase mb-2">
                            <i class="fas fa-info-circle me-1"></i>Statut
                        </label>
                        <select name="statut" id="filter_statut" class="form-select form-select-lg border-0 shadow-sm filter-input" style="background: #f8fafc;">
                            <option value="">Tous</option>
                            <option value="brouillon" {{ request('statut') == 'brouillon' ? 'selected' : '' }}>Brouillon</option>
                            <option value="soumis" {{ request('statut') == 'soumis' ? 'selected' : '' }}>Soumis</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="form-label fw-semibold text-secondary small text-uppercase mb-2">
                            <i class="fas fa-layer-group me-1"></i>Type
                        </label>
                        <select name="type" id="filter_type" class="form-select form-select-lg border-0 shadow-sm filter-input" style="background: #f8fafc;">
                            <option value="">Tous</option>
                            <option value="global" {{ request('type') == 'global' ? 'selected' : '' }}>Global</option>
                            <option value="element" {{ request('type') == 'element' ? 'selected' : '' }}>Par élément</option>
                        </select>
                    </div>
                    
                    <div class="col-12 d-flex gap-2 mt-2 flex-wrap">
                        <button type="submit" class="btn btn-primary rounded-pill px-2 px-md-4 py-2 fw-bold shadow-sm hover-lift flex-grow-1 flex-md-grow-0">
                            <i class="fas fa-search me-1 me-md-2"></i>Rechercher
                        </button>
                        <button type="button" onclick="resetFilters()" class="btn btn-outline-secondary rounded-pill px-2 px-md-4 py-2 flex-grow-1 flex-md-grow-0">
                            <i class="fas fa-redo me-1 me-md-2"></i>Réinitialiser
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Barre de recherche et toggle vue -->
        <div class="card-modern border-0 shadow-sm rounded-4 mb-3 mb-md-4" style="background: white; overflow: hidden;">
            <div class="card-body p-2 p-md-4">
                <div class="row align-items-center g-2 g-md-3">
                    <div class="col-12 col-md-8">
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-white border-0" style="background: #f8fafc !important;">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text" id="searchInput" class="form-control form-control-lg border-0" placeholder="Rechercher par période, type, statut..." style="background: #f8fafc;" onkeyup="filterReportings()">
                        </div>
                    </div>
                    <div class="col-12 col-md-4 text-md-end mt-2 mt-md-0">
                        <div class="btn-group w-100 w-md-auto d-flex justify-content-center justify-content-md-end reporting-view-toggle-mobile" role="group" aria-label="Toggle view">
                            <button type="button" id="listViewBtn" class="btn btn-outline-primary reporting-view-btn-mobile" onclick="switchView('list')" title="Vue liste">
                                <i class="fas fa-list"></i> <span class="d-none d-sm-inline">Liste</span>
                            </button>
                            <button type="button" id="cardViewBtn" class="btn btn-outline-primary active reporting-view-btn-mobile" onclick="switchView('card')" title="Vue carte">
                                <i class="fas fa-th-large"></i> <span class="d-none d-sm-inline">Cartes</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Liste des Reportings -->
        @if($reportings->count() > 0)
        <div class="card-modern border-0 shadow-sm rounded-4" style="background: white; overflow: hidden;">
            <div class="card-header-modern p-4" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); border-bottom: 2px solid #e2e8f0;">
                <h5 class="mb-0 fw-bold text-dark">
                    <i class="fas fa-list-check me-2 text-primary"></i>
                    Mes Reportings <span class="badge bg-primary ms-2" id="reportingCount">{{ $reportings->total() }}</span>
                </h5>
            </div>
            
            <!-- Vue Liste -->
            <div id="listView" class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle" id="reportingsTable">
                        <thead style="background: #f8fafc;">
                            <tr>
                                @if(Auth::user()->isAdminGeneral())
                                <th class="fw-bold text-secondary py-4 px-4 border-0" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                    Utilisateur
                                </th>
                                @endif
                                <th class="fw-bold text-secondary py-4 px-4 border-0" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                    Période
                                </th>
                                <th class="fw-bold text-secondary py-4 px-4 border-0" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                    Type
                                </th>
                                <th class="fw-bold text-secondary py-4 px-4 border-0" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                    Élément
                                </th>
                                <th class="fw-bold text-secondary py-4 px-4 border-0" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                    Statut
                                </th>
                                <th class="fw-bold text-secondary py-4 px-4 border-0" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                    Date
                                </th>
                                <th class="fw-bold text-secondary py-4 px-4 border-0 text-end" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reportings as $reporting)
                            <tr class="reporting-row border-bottom" style="transition: all 0.3s ease;">
                                @if(Auth::user()->isAdminGeneral())
                                <td class="py-4 px-4">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle me-3" style="width: 40px; height: 40px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                                            {{ substr($reporting->user->name, 0, 1) }}
                                        </div>
                                        <span class="fw-semibold">{{ $reporting->user->name }}</span>
                                    </div>
                                </td>
                                @endif
                                <td class="py-4 px-4">
                                    <div class="d-flex flex-column">
                                        <span class="fw-bold text-dark">{{ $reporting->semaine_label }}</span>
                                        <small class="text-muted">Semaine {{ $reporting->numero_semaine }}/{{ $reporting->annee }}</small>
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    @if($reporting->type === 'global')
                                        <span class="badge rounded-pill px-3 py-2" style="background: #e0f2fe; color: #0369a1;">
                                            <i class="fas fa-globe me-1"></i>Global
                                        </span>
                                    @else
                                        <span class="badge rounded-pill px-3 py-2" style="background: #ddd6fe; color: #6d28d9;">
                                            <i class="fas fa-layer-group me-1"></i>Élément
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-4">
                                    @if($reporting->type === 'element')
                                        <div class="d-flex flex-column">
                                            <span class="fw-semibold small">{{ $reporting->getElementCode() ?? 'N/A' }}</span>
                                            <small class="text-muted" style="font-size: 0.75rem;">{{ Str::limit($reporting->getElementName(), 30) }}</small>
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4">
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
                                <td class="py-4 px-4">
                                    @if($reporting->soumis_at)
                                        <div class="d-flex flex-column">
                                            <span class="small fw-semibold">{{ $reporting->soumis_at->format('d/m/Y') }}</span>
                                            <small class="text-muted">{{ $reporting->soumis_at->format('H:i') }}</small>
                                        </div>
                                    @else
                                        <span class="text-muted small">Non soumis</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-end">
                                    <div class="btn-group">
                                        <a href="{{ route('reportings.show', $reporting) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3" title="Voir les détails">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if($reporting->statut === 'brouillon' && ($reporting->user_id === auth()->id() || auth()->user()->isAdminGeneral()))
                                        <a href="{{ route('reportings.edit', $reporting) }}" class="btn btn-sm btn-outline-warning rounded-pill px-3" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Vue Cartes -->
            <div id="cardView" class="card-body p-4" style="display: none;">
                <div class="row g-4" id="reportingsCards">
                    @foreach($reportings as $reporting)
                    <div class="col-md-6 col-lg-4 reporting-card-item" 
                         data-period="{{ strtolower($reporting->semaine_label) }}"
                         data-type="{{ strtolower($reporting->type) }}"
                         data-statut="{{ strtolower($reporting->statut) }}"
                         data-user="{{ strtolower($reporting->user->name ?? '') }}">
                        <div class="card border-0 shadow-sm rounded-4 h-100 transition-all hover-lift" style="border-left: 4px solid {{ $reporting->statut === 'soumis' ? '#10b981' : '#64748b' }} !important;">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <span class="badge rounded-pill px-3 py-2 mb-2" style="background: {{ $reporting->statut === 'soumis' ? '#dcfce7' : '#f1f5f9' }}; color: {{ $reporting->statut === 'soumis' ? '#166534' : '#475569' }};">
                                            <i class="fas {{ $reporting->statut === 'soumis' ? 'fa-check-circle' : 'fa-edit' }} me-1"></i>
                                            {{ ucfirst($reporting->statut) }}
                                        </span>
                                        @if($reporting->type === 'global')
                                            <span class="badge bg-info-soft text-info rounded-pill px-3 ms-2">
                                                <i class="fas fa-globe me-1"></i>Global
                                            </span>
                                        @else
                                            <span class="badge bg-primary-soft text-primary rounded-pill px-3 ms-2">
                                                <i class="fas fa-cube me-1"></i>Élément
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                
                                @if(Auth::user()->isAdminGeneral())
                                <div class="d-flex align-items-center mb-3">
                                    <div class="avatar-circle me-2" style="width: 35px; height: 35px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 0.85rem;">
                                        {{ substr($reporting->user->name, 0, 1) }}
                                    </div>
                                    <span class="fw-semibold small text-dark">{{ $reporting->user->name }}</span>
                                </div>
                                @endif
                                
                                <h6 class="fw-bold text-dark mb-2" style="font-size: 1.1rem;">{{ $reporting->semaine_label }}</h6>
                                <p class="text-muted small mb-3">Semaine {{ $reporting->numero_semaine }}/{{ $reporting->annee }}</p>
                                
                                @if($reporting->type === 'element')
                                <div class="mb-3">
                                    <span class="badge bg-secondary px-3 py-2">{{ $reporting->getElementCode() ?? 'N/A' }}</span>
                                    <div class="small text-muted mt-1">{{ Str::limit($reporting->getElementName(), 40) }}</div>
                                </div>
                                @endif
                                
                                @if($reporting->soumis_at)
                                <div class="mb-3">
                                    <small class="text-muted d-block mb-1">Soumis le</small>
                                    <strong class="small">{{ $reporting->soumis_at->format('d/m/Y à H:i') }}</strong>
                                </div>
                                @else
                                <div class="mb-3">
                                    <small class="text-muted">Non soumis</small>
                                </div>
                                @endif
                                
                                <div class="d-flex gap-2 mt-3">
                                    <a href="{{ route('reportings.show', $reporting) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 flex-fill">
                                        <i class="fas fa-eye me-1"></i>Voir
                                    </a>
                                    @if($reporting->statut === 'brouillon' && ($reporting->user_id === auth()->id() || auth()->user()->isAdminGeneral()))
                                    <a href="{{ route('reportings.edit', $reporting) }}" class="btn btn-sm btn-outline-warning rounded-pill px-3">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            
            <!-- Pagination -->
            <div class="card-footer-modern p-4 border-top" style="background: #f8fafc;">
                {{ $reportings->links() }}
            </div>
        </div>
        @else
        <div class="card-modern border-0 shadow-sm rounded-4 text-center py-5" style="background: white;">
            <div class="empty-state">
                <div class="empty-icon mb-4" style="width: 150px; height: 150px; margin: 0 auto; background: linear-gradient(135deg, #e0f2fe 0%, #ddd6fe 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-file-alt text-primary" style="font-size: 4rem;"></i>
                </div>
                <h3 class="fw-bold text-dark mb-3">Aucun reporting trouvé</h3>
                <p class="text-muted mb-4">Commencez par créer votre premier reporting hebdomadaire</p>
                <a href="{{ route('reportings.create') }}" class="btn btn-primary btn-lg rounded-pill px-5 py-3 fw-bold shadow-sm hover-lift">
                    <i class="fas fa-plus-circle me-2"></i>Créer votre premier reporting
                </a>
            </div>
        </div>
        @endif
    </div>
</div>

<style>
.hover-lift {
    transition: all 0.3s ease;
}

.hover-lift:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important;
}

.reporting-row:hover {
    background: #f8fafc !important;
    transform: translateX(5px);
}

.transition-all {
    transition: all 0.3s ease;
}

.card-modern {
    transition: all 0.3s ease;
}

.card-modern:hover {
    box-shadow: 0 10px 30px rgba(0,0,0,0.1) !important;
}
</style>

@push('scripts')
<script>
let filterTimeout;
let isFiltering = false;
let currentView = localStorage.getItem('reportingView') || 'card';

// Initialiser la vue au chargement
document.addEventListener('DOMContentLoaded', function() {
    switchView(currentView);
});

// Toggle entre semaine et plage de dates
document.getElementById('filterByWeek')?.addEventListener('change', function() {
    const isWeekMode = this.checked;
    document.getElementById('dateRangeGroup').style.display = isWeekMode ? 'none' : 'block';
    document.getElementById('dateEndGroup').style.display = isWeekMode ? 'none' : 'block';
    document.getElementById('weekGroup').style.display = isWeekMode ? 'block' : 'none';
    
    // Vider les champs non utilisés
    if (isWeekMode) {
        document.getElementById('filter_date_start').value = '';
        document.getElementById('filter_date_end').value = '';
    } else {
        document.getElementById('filter_semaine_start').value = '';
    }
});

// Filtrage en temps réel avec debounce
document.querySelectorAll('.filter-input').forEach(input => {
    input.addEventListener('change', function() {
        clearTimeout(filterTimeout);
        filterTimeout = setTimeout(() => {
            if (!isFiltering) {
                isFiltering = true;
                document.getElementById('filterForm').submit();
            }
        }, 500); // 500ms de délai
    });
});

// Réinitialiser les filtres
function resetFilters() {
    document.getElementById('filterForm').reset();
    document.getElementById('filterByWeek').checked = false;
    document.getElementById('dateRangeGroup').style.display = 'block';
    document.getElementById('dateEndGroup').style.display = 'block';
    document.getElementById('weekGroup').style.display = 'none';
    document.getElementById('filterForm').submit();
}

// Basculer entre vue liste et vue carte
function switchView(view) {
    currentView = view;
    localStorage.setItem('reportingView', view);
    
    const listView = document.getElementById('listView');
    const cardView = document.getElementById('cardView');
    const listBtn = document.getElementById('listViewBtn');
    const cardBtn = document.getElementById('cardViewBtn');
    
    if (view === 'list') {
        listView.style.display = 'block';
        cardView.style.display = 'none';
        listBtn.classList.add('active');
        cardBtn.classList.remove('active');
    } else {
        listView.style.display = 'none';
        cardView.style.display = 'block';
        cardBtn.classList.add('active');
        listBtn.classList.remove('active');
    }
    
    // Réappliquer le filtre de recherche après changement de vue
    filterReportings();
}

// Filtrer les reportings par recherche
function filterReportings() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const countElement = document.getElementById('reportingCount');
    let visibleCount = 0;
    
    if (currentView === 'list') {
        // Filtrer le tableau
        const rows = document.querySelectorAll('#reportingsTable tbody tr.reporting-row');
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            if (text.includes(searchTerm)) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });
    } else {
        // Filtrer les cartes
        const cards = document.querySelectorAll('.reporting-card-item');
        cards.forEach(card => {
            const period = card.getAttribute('data-period') || '';
            const type = card.getAttribute('data-type') || '';
            const statut = card.getAttribute('data-statut') || '';
            const user = card.getAttribute('data-user') || '';
            
            const searchableText = `${period} ${type} ${statut} ${user}`.toLowerCase();
            
            if (searchableText.includes(searchTerm)) {
                card.style.display = '';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });
    }
    
    // Mettre à jour le compteur
    if (countElement) {
        countElement.textContent = visibleCount;
    }
}
</script>
@endpush

@if(Auth::user()->isAdminGeneral())
<!-- Modale supprimée - remplacée par page dédiée reportings.stats.page -->
@endif

@endsection
