@extends('layouts.app')

@section('title', 'Ma Feuille de Temps')

@section('content')
<div class="container-fluid p-0" style="background: linear-gradient(to bottom, #f0f9ff 0%, #f8fafc 100%); min-height: 100vh; padding-bottom: calc(60px + env(safe-area-inset-bottom)) !important;">
    <!-- Header Premium Moderne -->
    <div class="header-premium-modern shadow-lg mb-4 mb-md-5" style="background: linear-gradient(135deg, #00AE9E 0%, #33C2B5 100%); color: white; padding: 4rem 2rem; position: relative; overflow: hidden;">
        <div class="position-absolute top-0 end-0 d-none d-md-block" style="width: 500px; height: 500px; background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%); transform: translate(30%, -30%); border-radius: 50%;"></div>
        
        <div class="container-fluid position-relative" style="z-index: 2;">
            <div class="row align-items-center">
                <div class="col-12 col-lg-8">
                    <div class="d-flex align-items-center mb-2 mb-md-3">
                        <div class="icon-wrapper me-2 me-md-3 d-none d-sm-flex" style="width: 50px; height: 50px; background: rgba(255,255,255,0.2); border-radius: 20px; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(10px);">
                            <i class="fas fa-clock fs-2"></i>
                        </div>
                        <div>
                            <h1 class="display-4 fw-bold mb-1 mb-md-2" style="color: white; text-shadow: 0 2px 10px rgba(0,0,0,0.2);">
                                Ma Feuille de Temps
                            </h1>
                            <p class="lead mb-0 d-none d-md-block" style="color: rgba(255,255,255,0.95); font-weight: 300;">
                                Gérez vos activités quotidiennes
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-4 mt-3 mt-lg-0 text-lg-end">
                    <div class="d-flex gap-2 justify-content-lg-end flex-wrap">
                        <a href="{{ route('time-entries.calendar') }}" class="btn btn-light btn-lg rounded-pill px-2 px-md-4 py-2 py-md-3 fw-bold shadow-lg hover-lift transition-all flex-grow-1 flex-md-grow-0" style="font-size: 0.875rem;" aria-label="Voir le calendrier">
                            <i class="fas fa-calendar me-1 me-md-2" aria-hidden="true"></i><span class="d-none d-sm-inline">Vue Calendrier</span><span class="d-sm-none">Calendrier</span>
                        </a>
                        <a href="{{ route('time-entries.create', ['redirect_to' => route('time-entries.index')]) }}" class="btn btn-light btn-lg rounded-pill px-2 px-md-5 py-2 py-md-3 fw-bold shadow-lg hover-lift transition-all flex-grow-1 flex-md-grow-0" style="font-size: 0.875rem; text-decoration: none;" aria-label="Créer une nouvelle activité">
                            <i class="fas fa-plus-circle me-1 me-md-2" aria-hidden="true"></i><span class="d-none d-sm-inline">Nouvelle activité</span><span class="d-sm-none">Nouveau</span>
                        </a>
                        <div class="btn-group">
                            <button type="button" class="btn btn-light btn-lg rounded-pill px-2 px-md-4 py-2 py-md-3 fw-bold shadow-lg dropdown-toggle" data-bs-toggle="dropdown" style="font-size: 0.875rem;">
                                <i class="fas fa-download me-1 me-md-2"></i><span class="d-none d-sm-inline">Exporter</span>
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('time-entries.export.pdf', ['date_start' => request('date_start'), 'date_end' => request('date_end')]) }}"><i class="fas fa-file-pdf me-2"></i>PDF</a></li>
                                <li><a class="dropdown-item" href="{{ route('time-entries.export.excel', ['date_start' => request('date_start'), 'date_end' => request('date_end')]) }}"><i class="fas fa-file-excel me-2"></i>Excel</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid px-4 pb-5" style="padding-bottom: calc(2rem + 60px + env(safe-area-inset-bottom)) !important;">
        <!-- Cartes de statistiques -->
        <div class="row mb-4 g-2 g-md-3 stats-mobile-row">
            @php
                $todayHours = $totalsToday['total_hours'] ?? 0;
                $todayH = floor($todayHours);
                $todayM = round(($todayHours - $todayH) * 60);

                $weekHours = $totalsWeek['total_hours'] ?? 0;
                $weekH = floor($weekHours);
                $weekM = round(($weekHours - $weekH) * 60);

                $monthHours = $totalsMonth['total_hours'] ?? 0;
                $monthH = floor($monthHours);
                $monthM = round(($monthHours - $monthH) * 60);
            @endphp
            <div class="col-4">
                <div class="card border-0 shadow-sm rounded-4 h-100 stats-card-mobile" style="background: linear-gradient(135deg, #E3F2FD 0%, #BBDEFB 100%);">
                    <div class="card-body p-2 p-md-4">
                        <div class="d-flex align-items-center justify-content-between mb-2 mb-md-3">
                            <div class="bg-primary p-2 p-md-3 rounded-circle stats-icon-mobile">
                                <i class="fas fa-clock text-white fs-6 fs-md-4"></i>
                            </div>
                            <span class="badge bg-primary rounded-pill px-2 px-md-3 py-1 py-md-2 stats-badge-mobile">Aujourd'hui</span>
                        </div>
                        <h2 class="fw-bold text-dark mb-0 mb-md-1 stats-number-mobile">
                            {{ $todayH }}h
                            @if($todayM > 0)
                                {{ $todayM }}min
                            @endif
                        </h2>
                        <p class="text-secondary mb-0 fw-medium stats-label-mobile">Heures aujourd'hui</p>
                    </div>
                </div>
            </div>
            <div class="col-4">
                <div class="card border-0 shadow-sm rounded-4 h-100 stats-card-mobile" style="background: linear-gradient(135deg, #E8F5E9 0%, #C8E6C9 100%);">
                    <div class="card-body p-2 p-md-4">
                        <div class="d-flex align-items-center justify-content-between mb-2 mb-md-3">
                            <div class="bg-success p-2 p-md-3 rounded-circle stats-icon-mobile">
                                <i class="fas fa-calendar-week text-white fs-6 fs-md-4"></i>
                            </div>
                            <span class="badge bg-success rounded-pill px-2 px-md-3 py-1 py-md-2 stats-badge-mobile">Cette semaine</span>
                        </div>
                        <h2 class="fw-bold text-dark mb-0 mb-md-1 stats-number-mobile">
                            {{ $weekH }}h
                            @if($weekM > 0)
                                {{ $weekM }}min
                            @endif
                        </h2>
                        <p class="text-secondary mb-0 fw-medium stats-label-mobile">Heures cette semaine</p>
                    </div>
                </div>
            </div>
            <div class="col-4">
                <div class="card border-0 shadow-sm rounded-4 h-100 stats-card-mobile" style="background: linear-gradient(135deg, #FFF3E0 0%, #FFE0B2 100%);">
                    <div class="card-body p-2 p-md-4">
                        <div class="d-flex align-items-center justify-content-between mb-2 mb-md-3">
                            <div class="bg-warning p-2 p-md-3 rounded-circle stats-icon-mobile">
                                <i class="fas fa-calendar-alt text-white fs-6 fs-md-4"></i>
                            </div>
                            <span class="badge bg-warning rounded-pill px-2 px-md-3 py-1 py-md-2 stats-badge-mobile">Ce mois</span>
                        </div>
                        <h2 class="fw-bold text-dark mb-0 mb-md-1 stats-number-mobile">
                            {{ $monthH }}h
                            @if($monthM > 0)
                                {{ $monthM }}min
                            @endif
                        </h2>
                        <p class="text-secondary mb-0 fw-medium stats-label-mobile">Heures ce mois</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filtres -->
        <div class="card border-0 shadow-sm rounded-4 mb-4" style="background: white; overflow: hidden;">
            <div class="card-header p-4" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); border-bottom: 2px solid #e2e8f0;">
                <div class="d-flex align-items-center justify-content-between">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-filter me-2 text-primary"></i>Filtres de recherche
                    </h5>
                    <div class="d-flex gap-2 align-items-center">
                        <button type="button" class="btn btn-sm btn-link text-primary d-none d-md-inline" onclick="document.getElementById('filterForm').reset(); document.getElementById('filterForm').submit();">
                            <i class="fas fa-redo me-1"></i>Réinitialiser
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-primary d-md-none" id="toggleFiltersBtn" onclick="toggleFilters()" aria-label="Afficher/Masquer les filtres">
                            <i class="fas fa-chevron-down" id="toggleFiltersIcon"></i>
                            <span class="d-none d-sm-inline ms-1">Filtres</span>
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body p-4" id="filterFormContainer">
                <form method="GET" action="{{ route('time-entries.index') }}" id="filterForm" class="row g-3">
                    <div class="col-6 col-md-3 time-entry-date-col">
                        <label class="form-label fw-semibold text-secondary small text-uppercase mb-2 filter-label-mobile">
                            <i class="fas fa-calendar-alt me-1"></i>Date début
                        </label>
                        <input type="date" name="date_start" class="form-control form-control-lg border-0 shadow-sm filter-input-mobile" value="{{ request('date_start') }}" style="background: #f8fafc;">
                    </div>
                    <div class="col-6 col-md-3 time-entry-date-col">
                        <label class="form-label fw-semibold text-secondary small text-uppercase mb-2 filter-label-mobile">
                            <i class="fas fa-calendar-check me-1"></i>Date fin
                        </label>
                        <input type="date" name="date_end" class="form-control form-control-lg border-0 shadow-sm filter-input-mobile" value="{{ request('date_end') }}" style="background: #f8fafc;">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-secondary small text-uppercase mb-2">
                            <i class="fas fa-search me-1"></i>Recherche
                        </label>
                        <input type="text" name="search" class="form-control form-control-lg border-0 shadow-sm" value="{{ request('search') }}" placeholder="Rechercher dans les descriptions..." style="background: #f8fafc;">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold text-secondary small text-uppercase mb-2">
                            <i class="fas fa-layer-group me-1"></i>Élément
                        </label>
                        <select name="element_type" id="element_type" class="form-select form-select-lg border-0 shadow-sm" style="background: #f8fafc;">
                            <option value="">Tous</option>
                            <option value="pilier" {{ request('element_type') == 'pilier' ? 'selected' : '' }}>Pilier</option>
                            <option value="objectif_strategique" {{ request('element_type') == 'objectif_strategique' ? 'selected' : '' }}>OS</option>
                            <option value="objectif_specifique" {{ request('element_type') == 'objectif_specifique' ? 'selected' : '' }}>OSP</option>
                        </select>
                    </div>
                    <div class="col-12 d-flex gap-2 mt-2">
                        <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-sm">
                            <i class="fas fa-search me-2"></i>Rechercher
                        </button>
                        <a href="{{ route('time-entries.index') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2 d-none d-md-inline-flex">
                            <i class="fas fa-redo me-2"></i>Réinitialiser
                        </a>
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4 py-2 d-md-none" onclick="document.getElementById('filterForm').reset(); document.getElementById('filterForm').submit();">
                            <i class="fas fa-redo me-2"></i>Réinitialiser
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Liste des entrées -->
        @if($entries->count() > 0)
        <div class="card border-0 shadow-sm rounded-4" style="background: white; overflow: hidden;">
            <div class="card-header p-4" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); border-bottom: 2px solid #e2e8f0;">
                <h5 class="mb-0 fw-bold text-dark">
                    <i class="fas fa-list-check me-2 text-primary"></i>
                    Mes Activités <span class="badge bg-primary ms-2">{{ $entries->total() }}</span>
                </h5>
            </div>
            <div class="card-body p-0">
                <!-- Vue Desktop : Tableau -->
                <div class="table-responsive d-none d-md-block">
                    <table class="table table-hover mb-0 align-middle" role="table" aria-label="Liste des activités">
                        <thead style="background: #f8fafc;">
                            <tr role="row">
                                <th class="fw-bold text-secondary py-4 px-4 border-0" style="font-size: 0.85rem; text-transform: uppercase;" role="columnheader" scope="col">Date</th>
                                <th class="fw-bold text-secondary py-4 px-4 border-0" style="font-size: 0.85rem; text-transform: uppercase;" role="columnheader" scope="col">Temps</th>
                                <th class="fw-bold text-secondary py-4 px-4 border-0" style="font-size: 0.85rem; text-transform: uppercase;" role="columnheader" scope="col">Activité</th>
                                <th class="fw-bold text-secondary py-4 px-4 border-0 text-end" style="font-size: 0.85rem; text-transform: uppercase;" role="columnheader" scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody role="rowgroup">
                            @foreach($entries as $entry)
                            <tr class="border-bottom" style="transition: all 0.3s ease;">
                                <td class="py-4 px-4">
                                    <span class="fw-semibold">{{ $entry->date->format('d/m/Y') }}</span>
                                </td>
                                <td class="py-4 px-4">
                                    @php
                                        $duration = $entry->getDurationInHours();
                                        $hours = floor($duration);
                                        $minutes = round(($duration - $hours) * 60);
                                    @endphp
                                    <div class="fw-semibold mb-1">
                                        {{ $entry->heure_debut_formatted }} - {{ $entry->heure_fin_formatted }}
                                    </div>
                                    <div>
                                        @if($duration < 2)
                                            <span class="badge rounded-pill px-3 py-2" style="background: #E3F2FD; color: #1976D2;">{{ $hours }}h{{ $minutes > 0 ? ' ' . $minutes . 'min' : '' }}</span>
                                        @elseif($duration <= 4)
                                            <span class="badge rounded-pill px-3 py-2" style="background: #E8F5E9; color: #388E3C;">{{ $hours }}h{{ $minutes > 0 ? ' ' . $minutes . 'min' : '' }}</span>
                                        @else
                                            <span class="badge rounded-pill px-3 py-2" style="background: #FFF3E0; color: #F57C00;">{{ $hours }}h{{ $minutes > 0 ? ' ' . $minutes . 'min' : '' }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    <div class="mb-1">
                                        {{ Str::limit($entry->description, 80) }}
                                    </div>
                                    <div>
                                        @if($entry->element)
                                            <span class="badge rounded-pill px-3 py-2" style="background: #F3E5F5; color: #7B1FA2;">
                                                <i class="fas fa-{{ $entry->element_type == 'pilier' ? 'layer-group' : ($entry->element_type == 'objectif_strategique' ? 'bullseye' : 'crosshairs') }} me-1"></i>
                                                {{ $entry->element->code ?? '' }}
                                                @if(($entry->element->libelle ?? null))
                                                    - {{ $entry->element->libelle }}
                                                @endif
                                            </span>
                                        @elseif($entry->activity_kind === 'administrative')
                                            <span class="badge rounded-pill px-3 py-2" style="background:#E8F5E9; color:#388E3C;">
                                                <i class="fas fa-briefcase me-1"></i>Activité administrative
                                            </span>
                                        @elseif($entry->activity_kind === 'support_filiale')
                                            <span class="badge rounded-pill px-3 py-2" style="background:#FFF3E0; color:#F57C00;">
                                                <i class="fas fa-hands-helping me-1"></i>Support à une autre filiale
                                            </span>
                                        @else
                                            <span class="text-muted small">Aucun élément lié</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-4 px-4 text-end">
                                    <div class="d-flex gap-2 justify-content-end">
                                        <a href="{{ route('time-entries.show', $entry) }}" class="btn btn-sm btn-outline-secondary" title="Voir le détail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if($entry->canEdit())
                                        <a href="{{ route('time-entries.edit', ['time_entry' => $entry, 'redirect_to' => route('time-entries.index')]) }}" class="btn btn-sm btn-outline-primary" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('time-entries.destroy', $entry) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette activité ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Vue Mobile : Cartes -->
                <div class="entries-cards-mobile d-block d-md-none p-3">
                    @php
                        // Grouper les entrées par date pour l'affichage mobile
                        $entriesByDate = $entries->groupBy(function($entry) {
                            return $entry->date->format('Y-m-d');
                        })->sortKeysDesc(); // Plus récent en premier
                    @endphp
                    
                    @foreach($entriesByDate as $dateKey => $dayEntries)
                    @php
                        $entryDate = $dayEntries->first()->date;
                        $isToday = $entryDate->isSameDay(Carbon\Carbon::today());
                        $totalHours = $dayEntries->sum(function($entry) { return $entry->getDurationInHours(); });
                    @endphp
                    <div class="day-card mb-3 rounded-4 shadow-sm border-0" 
                         style="background: white; overflow: hidden; {{ $isToday ? 'border: 2px solid #00AE9E !important;' : '' }}"
                         data-date="{{ $dateKey }}">
                        <!-- Header du jour -->
                        <div class="day-card-header p-3 d-flex justify-content-between align-items-center"
                             style="background: {{ $isToday ? 'linear-gradient(135deg, #E8F5E9 0%, #C8E6C9 100%)' : 'linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%)' }}; border-bottom: 2px solid #e2e8f0;">
                            <div>
                                <div class="fw-bold" style="font-size: 1.1rem;">
                                    {{ $entryDate->translatedFormat('l d F Y') }}
                                </div>
                                <div class="small mt-1">
                                    <span class="badge bg-primary rounded-pill px-3 py-1">
                                        <i class="fas fa-clock me-1"></i>{{ number_format($totalHours, 1) }}h
                                    </span>
                                    <span class="badge bg-info rounded-pill px-3 py-1 ms-2">
                                        {{ $dayEntries->count() }} activité(s)
                                    </span>
                                </div>
                            </div>
                            <a href="{{ route('time-entries.create', ['date' => $dateKey, 'redirect_to' => route('time-entries.index')]) }}" class="btn btn-sm btn-primary rounded-pill" aria-label="Ajouter une activité">
                                <i class="fas fa-plus"></i>
                            </a>
                        </div>
                        
                        <!-- Activités du jour -->
                        <div class="day-card-body p-3">
                            @foreach($dayEntries as $entry)
                            <a href="{{ route('time-entries.show', $entry) }}" class="activity-card-item mb-2 p-3 rounded-3 d-block text-decoration-none"
                                 style="background: {{ $entry->is_recurring ? '#F3E5F5' : '#E3F2FD' }}; border-left: 4px solid {{ $entry->is_recurring ? '#9C27B0' : '#2196F3' }}; cursor: pointer; color: inherit;"
                                 data-entry-id="{{ $entry->id }}">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div class="fw-bold" style="font-size: 0.95rem;">
                                        <i class="fas fa-clock me-2 text-primary"></i>
                                        {{ $entry->heure_debut_formatted }} - {{ $entry->heure_fin_formatted }}
                                    </div>
                                    @php
                                        $duration = $entry->getDurationInHours();
                                        $hours = floor($duration);
                                        $minutes = round(($duration - $hours) * 60);
                                    @endphp
                                    <span class="badge rounded-pill px-2 py-1" 
                                          style="background: {{ $duration < 2 ? '#E3F2FD' : ($duration <= 4 ? '#E8F5E9' : '#FFF3E0') }}; color: {{ $duration < 2 ? '#1976D2' : ($duration <= 4 ? '#388E3C' : '#F57C00') }}; font-size: 0.75rem;">
                                        {{ $hours }}h{{ $minutes > 0 ? ' ' . $minutes . 'min' : '' }}
                                    </span>
                                </div>
                                <div class="description mb-2" style="font-size: 0.9rem; line-height: 1.4;">
                                    {{ $entry->description }}
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        @if($entry->element)
                                        <span class="badge rounded-pill px-2 py-1" style="background: #F3E5F5; color: #7B1FA2; font-size: 0.7rem;">
                                            <i class="fas fa-{{ $entry->element_type == 'pilier' ? 'layer-group' : ($entry->element_type == 'objectif_strategique' ? 'bullseye' : 'crosshairs') }} me-1"></i>
                                            {{ $entry->element->code ?? '' }}
                                            @if(($entry->element->libelle ?? null))
                                                - {{ $entry->element->libelle }}
                                            @endif
                                        </span>
                                        @endif
                                        @if($entry->is_recurring)
                                        <span class="badge bg-purple rounded-pill px-2 py-1 ms-2" style="font-size: 0.7rem; background: #9C27B0;">
                                            <i class="fas fa-sync-alt me-1"></i>Récurrent
                                        </span>
                                        @endif
                                    </div>
                                    <div class="activity-actions d-flex gap-1">
                                        <a href="{{ route('time-entries.show', $entry) }}" class="btn btn-sm btn-outline-secondary rounded-pill" onclick="event.stopPropagation();" aria-label="Voir le détail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if($entry->canEdit())
                                        <a href="{{ route('time-entries.edit', ['time_entry' => $entry, 'redirect_to' => route('time-entries.index')]) }}" class="btn btn-sm btn-outline-primary rounded-pill" onclick="event.stopPropagation();" aria-label="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @endif
                                    </div>
                                </div>
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                    
                    @if($entries->count() === 0)
                    <div class="text-center py-5">
                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Aucune activité</p>
                        <a href="{{ route('time-entries.create', ['redirect_to' => route('time-entries.index')]) }}" class="btn btn-primary rounded-pill">
                            <i class="fas fa-plus me-2"></i>Créer une activité
                        </a>
                    </div>
                    @endif
                </div>
            </div>
            <div class="card-footer p-4">
                {{ $entries->links() }}
            </div>
        </div>
        @else
        <div class="card border-0 shadow-sm rounded-4 text-center py-5" style="background: white;">
            <div class="card-body">
                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Aucune entrée pour cette période</h5>
                <p class="text-muted">Commencez par créer votre première activité.</p>
                <a href="{{ route('time-entries.create', ['redirect_to' => route('time-entries.index')]) }}" class="btn btn-primary rounded-pill px-4 py-2 mt-3">
                    <i class="fas fa-plus me-2"></i>Nouvelle activité
                </a>
            </div>
        </div>
        @endif
    </div>
</div>

@if(session('overlap_warning'))
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const count = {{ session('overlap_warning')['count'] ?? 0 }};
    if (typeof toastr !== 'undefined') {
        toastr.warning(
            'Cette activité chevauche avec ' + count + ' autre(s) activité(s). Vous pouvez continuer en soumettant à nouveau le formulaire.',
            'Chevauchement détecté',
            {
                timeOut: 10000,
                extendedTimeOut: 5000,
                closeButton: true,
                progressBar: true
            }
        );
    } else {
        alert('Attention : Cette activité chevauche avec ' + count + ' autre(s) activité(s).');
    }
});
</script>
@endpush
@endif

@push('scripts')
<script>
// Fonction pour rediriger vers la page de création avec paramètres
window.openCreateModal = function(date, time = null) {
    // Construire l'URL avec les paramètres
    let url = '{{ route("time-entries.create") }}';
    const params = new URLSearchParams();
    
    if (date) {
        params.append('date', date);
    }
    
    if (time) {
        // Si time est au format "HH:00", l'utiliser comme heure_debut
        params.append('heure_debut', time);
        // Optionnel : calculer heure_fin (ajouter 1h par défaut)
        const [hours, minutes] = time.split(':');
        const endHour = parseInt(hours) + 1;
        params.append('heure_fin', String(endHour).padStart(2, '0') + ':' + (minutes || '00'));
    }
    
    params.append('redirect_to', '{{ route("time-entries.index") }}');
    
    if (params.toString()) {
        url += '?' + params.toString();
    }
    
    // Redirection immédiate
    window.location.href = url;
};


// Fonction pour masquer/démasquer les filtres sur mobile
window.toggleFilters = function() {
    const container = document.getElementById('filterFormContainer');
    const icon = document.getElementById('toggleFiltersIcon');
    
    if (container && icon) {
        // Utiliser une classe CSS au lieu de style.display pour contourner !important
        if (container.classList.contains('filters-visible')) {
            container.classList.remove('filters-visible');
            icon.classList.remove('fa-chevron-up');
            icon.classList.add('fa-chevron-down');
        } else {
            container.classList.add('filters-visible');
            icon.classList.remove('fa-chevron-down');
            icon.classList.add('fa-chevron-up');
        }
    }
}

// Masquer les filtres par défaut sur mobile
document.addEventListener('DOMContentLoaded', function() {
    if (window.innerWidth <= 767) {
        const container = document.getElementById('filterFormContainer');
        if (container) {
            // Ne pas ajouter la classe filters-visible = masqué par défaut
            container.classList.remove('filters-visible');
        }
    }
    
    // Gérer le redimensionnement
    window.addEventListener('resize', function() {
        const container = document.getElementById('filterFormContainer');
        const icon = document.getElementById('toggleFiltersIcon');
        
        if (window.innerWidth > 767) {
            // Desktop : toujours afficher
            if (container) {
                container.classList.add('filters-visible');
            }
        } else {
            // Mobile : masquer par défaut
            if (container) {
                container.classList.remove('filters-visible');
            }
            if (icon) {
                icon.classList.remove('fa-chevron-up');
                icon.classList.add('fa-chevron-down');
            }
        }
    });
});
</script>
@endpush


<style>
    /* Ajustement pour le menu mobile du bas */
    @media (max-width: 767px) {
        .container-fluid.p-0 {
            padding-bottom: calc(60px + env(safe-area-inset-bottom)) !important;
        }
        
        .container-fluid.px-4.pb-5 {
            padding-bottom: calc(2rem + 60px + env(safe-area-inset-bottom)) !important;
        }
        
        /* S'assurer que le dernier élément n'a pas de marge excessive */
        .container-fluid.px-4.pb-5 > .card:last-child {
            margin-bottom: 1rem !important;
        }
    }
    
    @media (min-width: 768px) {
        .container-fluid.p-0 {
            padding-bottom: 0 !important;
        }
        
        .container-fluid.px-4.pb-5 {
            padding-bottom: 3rem !important;
        }
    }
</style>

@endsection
