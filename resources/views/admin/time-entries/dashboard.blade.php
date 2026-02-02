@extends('layouts.app')

@section('title', 'Dashboard Admin - Feuilles de temps')

@section('content')
<div class="container-fluid p-0" style="background: linear-gradient(to bottom, #f0f9ff 0%, #f8fafc 100%); min-height: 100vh; padding-bottom: calc(60px + env(safe-area-inset-bottom)) !important;">
    <!-- Header -->
    <div class="header-premium-modern shadow-lg mb-4 mb-md-5" style="background: linear-gradient(135deg, #00AE9E 0%, #33C2B5 100%); color: white; padding: 4rem 2rem; position: relative; overflow: hidden;">
        <div class="container-fluid position-relative" style="z-index: 2;">
            <div class="row align-items-center">
                <div class="col-12 col-lg-8">
                    <div class="d-flex align-items-center mb-2 mb-md-3">
                        <div class="icon-wrapper me-2 me-md-3 d-none d-sm-flex" style="width: 50px; height: 50px; background: rgba(255,255,255,0.2); border-radius: 20px; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(10px);">
                            <i class="fas fa-tachometer-alt fs-2"></i>
                        </div>
                        <div>
                            <h1 class="display-4 fw-bold mb-1 mb-md-2" style="color: white; text-shadow: 0 2px 10px rgba(0,0,0,0.2);">
                                Dashboard - Feuilles de temps
                            </h1>
                            <p class="lead mb-0 d-none d-md-block" style="color: rgba(255,255,255,0.95); font-weight: 300;">
                                Vue d'ensemble et métriques en temps réel
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-4 mt-3 mt-lg-0 text-lg-end">
                    <div class="d-flex gap-2 justify-content-lg-end flex-wrap">
                        <a href="{{ route('admin.time-entries.index') }}" class="btn btn-light btn-lg rounded-pill px-2 px-md-4 py-2 py-md-3 fw-bold shadow-lg flex-grow-1 flex-md-grow-0" style="font-size: 0.875rem;">
                            <i class="fas fa-list me-1 me-md-2"></i><span class="d-none d-sm-inline">Toutes les entrées</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid px-4 pb-5" style="padding-bottom: calc(3rem + 60px + env(safe-area-inset-bottom)) !important;">
        <!-- Filtres -->
        <div class="card border-0 shadow-sm rounded-4 mb-4" style="background: white; overflow: hidden;">
            <div class="card-body p-4">
                <form method="GET" action="{{ route('admin.time-entries.dashboard') }}" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Date début</label>
                        <input type="date" name="start" class="form-control form-control-lg" value="{{ $startDate->format('Y-m-d') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Date fin</label>
                        <input type="date" name="end" class="form-control form-control-lg" value="{{ $endDate->format('Y-m-d') }}">
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 w-100">
                            <i class="fas fa-filter me-2"></i>Appliquer
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- KPIs -->
        <div class="row g-2 mb-4 d-flex flex-nowrap flex-md-wrap">
            <div class="col-auto col-md-3" style="min-width: 90px;">
                <div class="card border-0 shadow-sm rounded-4 h-100" style="background: linear-gradient(135deg, #E8F5E9 0%, #C8E6C9 100%);">
                    <div class="card-body p-2 p-md-4 text-center">
                        <i class="fas fa-clock text-success mb-2 mb-md-3" style="font-size: 1.5rem;"></i>
                        <h2 class="fw-bold mb-1" style="font-size: 1.1rem;">{{ number_format($globalStats['total_hours'], 1) }}h</h2>
                        <p class="text-muted mb-0" style="font-size: 0.7rem;">Total heures</p>
                    </div>
                </div>
            </div>
            <div class="col-auto col-md-3" style="min-width: 90px;">
                <div class="card border-0 shadow-sm rounded-4 h-100" style="background: linear-gradient(135deg, #FFF3E0 0%, #FFE0B2 100%);">
                    <div class="card-body p-2 p-md-4 text-center">
                        <i class="fas fa-list-check text-warning mb-2 mb-md-3" style="font-size: 1.5rem;"></i>
                        <h2 class="fw-bold mb-1" style="font-size: 1.1rem;">{{ $globalStats['total_entries'] }}</h2>
                        <p class="text-muted mb-0" style="font-size: 0.7rem;">Total activités</p>
                    </div>
                </div>
            </div>
            <div class="col-auto col-md-3" style="min-width: 90px;">
                <div class="card border-0 shadow-sm rounded-4 h-100" style="background: linear-gradient(135deg, #F3E5F5 0%, #E1BEE7 100%);">
                    <div class="card-body p-2 p-md-4 text-center">
                        <i class="fas fa-calendar-day text-purple mb-2 mb-md-3" style="font-size: 1.5rem;"></i>
                        <h2 class="fw-bold mb-1" style="font-size: 1.1rem;">{{ $globalStats['today_entries'] }}</h2>
                        <p class="text-muted mb-0" style="font-size: 0.7rem;">Activités aujourd'hui</p>
                    </div>
                </div>
            </div>
        </div>
        <style>
            @media (min-width: 768px) {
                .row.g-2.mb-4.d-flex {
                    flex-wrap: wrap !important;
                }
                .row.g-2.mb-4 > div {
                    min-width: auto !important;
                }
                .row.g-2.mb-4 .card-body {
                    padding: 1.5rem !important;
                }
                .row.g-2.mb-4 i {
                    font-size: 2rem !important;
                }
                .row.g-2.mb-4 h2 {
                    font-size: 2rem !important;
                }
                .row.g-2.mb-4 p {
                    font-size: 1rem !important;
                }
            }
            @media (max-width: 767px) {
                .row.g-2.mb-4.d-flex {
                    overflow-x: auto;
                    -webkit-overflow-scrolling: touch;
                }
                .row.g-2.mb-4.d-flex::-webkit-scrollbar {
                    display: none;
                }
                .row.g-2.mb-4.d-flex {
                    -ms-overflow-style: none;
                    scrollbar-width: none;
                }
            }
        </style>

        <!-- Tableau utilisateurs avec stats -->
        <div class="card border-0 shadow-sm rounded-4 mb-4" style="background: white; overflow: hidden;">
            <div class="card-header p-4" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); border-bottom: 2px solid #e2e8f0;">
                <h5 class="mb-0 fw-bold text-dark">
                    <i class="fas fa-table me-2 text-primary"></i>Statistiques par utilisateur
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead style="background: #f8fafc;">
                            <tr>
                                <th class="fw-bold py-4 px-4">Utilisateur</th>
                                <th class="fw-bold py-4 px-4 text-center">Heures totales</th>
                                <th class="fw-bold py-4 px-4 text-center">Activités</th>
                                <th class="fw-bold py-4 px-4 text-center">Jours manquants</th>
                                <th class="fw-bold py-4 px-4 text-center">
                                    Taux complétion
                                    <i class="fas fa-info-circle text-muted ms-1" 
                                       data-bs-toggle="tooltip" 
                                       data-bs-placement="top" 
                                       title="Pourcentage de jours où l'utilisateur a enregistré des entrées sur la période sélectionnée. Calcul: (jours avec entrées / total jours) × 100"></i>
                                </th>
                                <th class="fw-bold py-4 px-4 text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $inactiveUserIds = collect($inactiveUsers)->pluck('user.id')->toArray();
                            @endphp
                            @foreach($userStats as $stat)
                            <tr class="{{ in_array($stat['user']->id, $inactiveUserIds) ? 'd-none d-md-table-row' : '' }}">
                                <td class="py-4 px-4">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; color: white; font-weight: bold;">
                                            {{ strtoupper(substr($stat['user']->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-bold">{{ $stat['user']->name }}</div>
                                            <small class="text-muted">{{ $stat['user']->email }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-4 text-center">
                                    <span class="badge bg-primary rounded-pill px-3 py-2">{{ number_format($stat['total_hours'], 1) }}h</span>
                                </td>
                                <td class="py-4 px-4 text-center">
                                    <span class="badge bg-info rounded-pill px-3 py-2">{{ $stat['entries_count'] }}</span>
                                </td>
                                <td class="py-4 px-4 text-center">
                                    @if($stat['missing_days'] > 0)
                                    <span class="badge bg-warning rounded-pill px-3 py-2">{{ $stat['missing_days'] }}</span>
                                    @else
                                    <span class="badge bg-success rounded-pill px-3 py-2">0</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-center">
                                    <div class="progress" style="height: 25px;">
                                        <div class="progress-bar {{ $stat['completion_rate'] >= 80 ? 'bg-success' : ($stat['completion_rate'] >= 50 ? 'bg-warning' : 'bg-danger') }}" 
                                             role="progressbar" 
                                             style="width: {{ $stat['completion_rate'] }}%"
                                             aria-valuenow="{{ $stat['completion_rate'] }}" 
                                             aria-valuemin="0" 
                                             aria-valuemax="100">
                                            {{ $stat['completion_rate'] }}%
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-4 text-end">
                                    <a href="{{ route('admin.time-entries.user', $stat['user']) }}" class="btn btn-sm btn-outline-primary rounded-pill">
                                        <i class="fas fa-eye me-1"></i>Voir
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Alertes -->
        @if(count($inactiveUsers) > 0)
        <div class="card border-0 shadow-sm rounded-4 mb-4 d-none d-md-block" style="background: white; overflow: hidden; border-left: 4px solid #FF9800 !important;">
            <div class="card-header p-4" style="background: linear-gradient(135deg, #FFF3E0 0%, #FFE0B2 100%); border-bottom: 2px solid #e2e8f0;">
                <h5 class="mb-0 fw-bold text-dark">
                    <i class="fas fa-exclamation-triangle me-2 text-warning"></i>Utilisateurs inactifs (7+ jours)
                </h5>
            </div>
            <div class="card-body p-4">
                <div class="row g-2">
                    @foreach($inactiveUsers as $inactive)
                    <div class="col-12 col-md-6">
                        <div class="d-flex align-items-center justify-content-between p-3 rounded" style="background: #FFF3E0;">
                            <div>
                                <strong>{{ $inactive['user']->name }}</strong>
                                <br>
                                <small class="text-muted">
                                    Dernière activité : {{ $inactive['last_entry_date'] ? \Carbon\Carbon::parse($inactive['last_entry_date'])->format('d/m/Y') : 'Jamais' }}
                                    @if($inactive['days_inactive'])
                                    ({{ $inactive['days_inactive'] }} jours)
                                    @endif
                                </small>
                            </div>
                            <a href="{{ route('admin.time-entries.user', $inactive['user']) }}" class="btn btn-sm btn-outline-warning">
                                <i class="fas fa-eye"></i>
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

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

@push('scripts')
<script>
    // Initialiser les tooltips Bootstrap
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endpush
@endsection
