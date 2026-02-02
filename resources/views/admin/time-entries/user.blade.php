@extends('layouts.app')

@section('title', 'Feuille de temps - ' . $user->name)

@section('content')
<div class="container-fluid p-0" style="background: linear-gradient(to bottom, #f0f9ff 0%, #f8fafc 100%); min-height: 100vh;">
    <!-- Header -->
    <div class="header-premium-modern shadow-lg mb-4 mb-md-5" style="background: linear-gradient(135deg, #00AE9E 0%, #33C2B5 100%); color: white; padding: 4rem 2rem; position: relative; overflow: hidden;">
        <div class="container-fluid position-relative" style="z-index: 2;">
            <div class="d-flex align-items-center mb-2 mb-md-3">
                <div class="icon-wrapper me-2 me-md-3 d-none d-sm-flex" style="width: 50px; height: 50px; background: rgba(255,255,255,0.2); border-radius: 20px; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(10px);">
                    <i class="fas fa-user-clock fs-2"></i>
                </div>
                <div>
                    <h1 class="display-4 fw-bold mb-1 mb-md-2" style="color: white; text-shadow: 0 2px 10px rgba(0,0,0,0.2);">
                        Feuille de temps - {{ $user->name }}
                    </h1>
                    <p class="lead mb-0 d-none d-md-block" style="color: rgba(255,255,255,0.95); font-weight: 300;">
                        Consultation en lecture seule
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid px-4 pb-5">
        <!-- Statistiques -->
        <div class="row mb-4 g-3">
            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100" style="background: linear-gradient(135deg, #E3F2FD 0%, #BBDEFB 100%);">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="bg-primary p-3 rounded-circle">
                                <i class="fas fa-clock text-white fs-4"></i>
                            </div>
                            <span class="badge bg-primary rounded-pill px-3 py-2">Aujourd'hui</span>
                        </div>
                        <h2 class="fw-bold text-dark mb-1">{{ number_format($totalsToday['total_hours'], 1) }}h</h2>
                        <p class="text-secondary mb-0 fw-medium">Heures aujourd'hui</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100" style="background: linear-gradient(135deg, #E8F5E9 0%, #C8E6C9 100%);">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="bg-success p-3 rounded-circle">
                                <i class="fas fa-calendar-week text-white fs-4"></i>
                            </div>
                            <span class="badge bg-success rounded-pill px-3 py-2">Cette semaine</span>
                        </div>
                        <h2 class="fw-bold text-dark mb-1">{{ number_format($totalsWeek['total_hours'], 1) }}h</h2>
                        <p class="text-secondary mb-0 fw-medium">Heures cette semaine</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100" style="background: linear-gradient(135deg, #FFF3E0 0%, #FFE0B2 100%);">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="bg-warning p-3 rounded-circle">
                                <i class="fas fa-calendar-alt text-white fs-4"></i>
                            </div>
                            <span class="badge bg-warning rounded-pill px-3 py-2">Ce mois</span>
                        </div>
                        <h2 class="fw-bold text-dark mb-1">{{ number_format($totalsMonth['total_hours'], 1) }}h</h2>
                        <p class="text-secondary mb-0 fw-medium">Heures ce mois</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Liste des entrées -->
        @if($entries->count() > 0)
        <div class="card border-0 shadow-sm rounded-4" style="background: white; overflow: hidden;">
            <div class="card-header p-4" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); border-bottom: 2px solid #e2e8f0;">
                <h5 class="mb-0 fw-bold text-dark">
                    <i class="fas fa-list-check me-2 text-primary"></i>
                    Activités de {{ $user->name }} <span class="badge bg-primary ms-2">{{ $entries->total() }}</span>
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead style="background: #f8fafc;">
                            <tr>
                                <th class="fw-bold text-secondary py-4 px-4 border-0">Date</th>
                                <th class="fw-bold text-secondary py-4 px-4 border-0">Heure début</th>
                                <th class="fw-bold text-secondary py-4 px-4 border-0">Heure fin</th>
                                <th class="fw-bold text-secondary py-4 px-4 border-0">Durée</th>
                                <th class="fw-bold text-secondary py-4 px-4 border-0">Description</th>
                                <th class="fw-bold text-secondary py-4 px-4 border-0">Élément</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($entries as $entry)
                            <tr class="border-bottom">
                                <td class="py-4 px-4">
                                    <span class="fw-semibold">{{ $entry->date->format('d/m/Y') }}</span>
                                </td>
                                <td class="py-4 px-4">{{ $entry->heure_debut_formatted }}</td>
                                <td class="py-4 px-4">{{ $entry->heure_fin_formatted }}</td>
                                <td class="py-4 px-4">
                                    @php
                                        $duration = $entry->getDurationInHours();
                                        $hours = floor($duration);
                                        $minutes = round(($duration - $hours) * 60);
                                    @endphp
                                    <span class="badge rounded-pill px-3 py-2" style="background: #E3F2FD; color: #1976D2;">
                                        {{ $hours }}h{{ $minutes > 0 ? ' ' . $minutes . 'min' : '' }}
                                    </span>
                                </td>
                                <td class="py-4 px-4">
                                    <span>{{ Str::limit($entry->description, 50) }}</span>
                                </td>
                                <td class="py-4 px-4">
                                    @if($entry->element)
                                        <span class="badge rounded-pill px-3 py-2" style="background: #F3E5F5; color: #7B1FA2;">
                                            {{ $entry->element->code ?? '' }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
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
                <h5 class="text-muted">Aucune entrée pour cet utilisateur</h5>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
