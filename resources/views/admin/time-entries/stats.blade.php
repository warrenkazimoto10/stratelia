@extends('layouts.app')

@section('title', 'Statistiques - Feuilles de temps')

@section('content')
<div class="container-fluid p-0" style="background: linear-gradient(to bottom, #f0f9ff 0%, #f8fafc 100%); min-height: 100vh;">
    <!-- Header -->
    <div class="header-premium-modern shadow-lg mb-4 mb-md-5" style="background: linear-gradient(135deg, #00AE9E 0%, #33C2B5 100%); color: white; padding: 4rem 2rem; position: relative; overflow: hidden;">
        <div class="container-fluid position-relative" style="z-index: 2;">
            <div class="d-flex align-items-center mb-2 mb-md-3">
                <div class="icon-wrapper me-2 me-md-3 d-none d-sm-flex" style="width: 50px; height: 50px; background: rgba(255,255,255,0.2); border-radius: 20px; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(10px);">
                    <i class="fas fa-chart-bar fs-2"></i>
                </div>
                <div>
                    <h1 class="display-4 fw-bold mb-1 mb-md-2" style="color: white; text-shadow: 0 2px 10px rgba(0,0,0,0.2);">
                        Statistiques - Feuilles de temps
                    </h1>
                    <p class="lead mb-0 d-none d-md-block" style="color: rgba(255,255,255,0.95); font-weight: 300;">
                        Vue d'ensemble des heures travaillées
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid px-4 pb-5">
        <!-- Filtres -->
        <div class="card border-0 shadow-sm rounded-4 mb-4" style="background: white; overflow: hidden;">
            <div class="card-body p-4">
                <form method="GET" action="{{ route('admin.time-entries.stats') }}" class="row g-3">
                    <div class="col-md-5">
                        <label class="form-label fw-bold">Date début</label>
                        <input type="date" name="start" class="form-control form-control-lg" value="{{ $startDate->format('Y-m-d') }}">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label fw-bold">Date fin</label>
                        <input type="date" name="end" class="form-control form-control-lg" value="{{ $endDate->format('Y-m-d') }}">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100 rounded-pill px-4 py-2">
                            <i class="fas fa-search me-2"></i>Filtrer
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tableau des statistiques -->
        <div class="card border-0 shadow-sm rounded-4" style="background: white; overflow: hidden;">
            <div class="card-header p-4" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); border-bottom: 2px solid #e2e8f0;">
                <h5 class="mb-0 fw-bold text-dark">
                    <i class="fas fa-list-check me-2 text-primary"></i>
                    Statistiques par utilisateur
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead style="background: #f8fafc;">
                            <tr>
                                <th class="fw-bold text-secondary py-4 px-4 border-0">Utilisateur</th>
                                <th class="fw-bold text-secondary py-4 px-4 border-0">Total heures</th>
                                <th class="fw-bold text-secondary py-4 px-4 border-0">Nombre d'entrées</th>
                                <th class="fw-bold text-secondary py-4 px-4 border-0">Jours manquants</th>
                                <th class="fw-bold text-secondary py-4 px-4 border-0 text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($stats as $stat)
                            <tr class="border-bottom">
                                <td class="py-4 px-4">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle me-3" style="width: 40px; height: 40px; background: linear-gradient(135deg, #00AE9E 0%, #33C2B5 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                                            {{ substr($stat['user']->name, 0, 1) }}
                                        </div>
                                        <span class="fw-semibold">{{ $stat['user']->name }}</span>
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    <span class="badge rounded-pill px-3 py-2" style="background: #E3F2FD; color: #1976D2; font-size: 1rem;">
                                        {{ number_format($stat['total_hours'], 1) }}h
                                    </span>
                                </td>
                                <td class="py-4 px-4">
                                    <span class="fw-semibold">{{ $stat['entries_count'] }}</span>
                                </td>
                                <td class="py-4 px-4">
                                    @if($stat['missing_days'] > 0)
                                        <span class="badge bg-danger rounded-pill px-3 py-2">{{ $stat['missing_days'] }}</span>
                                    @else
                                        <span class="badge bg-success rounded-pill px-3 py-2">0</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-end">
                                    <a href="{{ route('admin.time-entries.user', $stat['user']) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye me-1"></i>Voir détails
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
