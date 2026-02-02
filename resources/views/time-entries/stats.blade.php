@extends('layouts.app')

@section('title', 'Statistiques - Feuille de temps')

@section('content')
<div class="container-fluid p-0" style="background: linear-gradient(to bottom, #f0f9ff 0%, #f8fafc 100%); min-height: 100vh;">
    <!-- Header -->
    <div class="header-premium-modern shadow-lg mb-4 mb-md-5" style="background: linear-gradient(135deg, #00AE9E 0%, #33C2B5 100%); color: white; padding: 4rem 2rem; position: relative; overflow: hidden;">
        <div class="container-fluid position-relative" style="z-index: 2;">
            <div class="row align-items-center">
                <div class="col-12 col-lg-8">
                    <div class="d-flex align-items-center mb-2 mb-md-3">
                        <div class="icon-wrapper me-2 me-md-3 d-none d-sm-flex" style="width: 50px; height: 50px; background: rgba(255,255,255,0.2); border-radius: 20px; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(10px);">
                            <i class="fas fa-chart-line fs-2"></i>
                        </div>
                        <div>
                            <h1 class="display-4 fw-bold mb-1 mb-md-2" style="color: white; text-shadow: 0 2px 10px rgba(0,0,0,0.2);">
                                Statistiques
                            </h1>
                            <p class="lead mb-0 d-none d-md-block" style="color: rgba(255,255,255,0.95); font-weight: 300;">
                                Analysez vos données de temps de travail
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-4 mt-3 mt-lg-0 text-lg-end">
                    <div class="d-flex gap-2 justify-content-lg-end flex-wrap">
                        <a href="{{ route('time-entries.index') }}" class="btn btn-light btn-lg rounded-pill px-2 px-md-4 py-2 py-md-3 fw-bold shadow-lg flex-grow-1 flex-md-grow-0" style="font-size: 0.875rem;">
                            <i class="fas fa-arrow-left me-1 me-md-2"></i><span class="d-none d-sm-inline">Retour</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid px-4 pb-5">
        <!-- Filtres -->
        <div class="card border-0 shadow-sm rounded-4 mb-4" style="background: white; overflow: hidden;">
            <div class="card-body p-4">
                <form method="GET" action="{{ route('time-entries.stats') }}" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Période</label>
                        <select name="period" class="form-select form-select-lg" onchange="this.form.submit()">
                            <option value="day" {{ $period == 'day' ? 'selected' : '' }}>30 derniers jours</option>
                            <option value="week" {{ $period == 'week' ? 'selected' : '' }}>12 dernières semaines</option>
                            <option value="month" {{ $period == 'month' ? 'selected' : '' }}>12 derniers mois</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Date début</label>
                        <input type="date" name="start" class="form-control form-control-lg" value="{{ $startDate->format('Y-m-d') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Date fin</label>
                        <input type="date" name="end" class="form-control form-control-lg" value="{{ $endDate->format('Y-m-d') }}">
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary rounded-pill px-4 py-2">
                            <i class="fas fa-filter me-2"></i>Appliquer les filtres
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Résumé -->
        <div class="row g-3 mb-4">
            <div class="col-12 col-md-3">
                <div class="card border-0 shadow-sm rounded-4 h-100" style="background: linear-gradient(135deg, #E3F2FD 0%, #BBDEFB 100%);">
                    <div class="card-body p-4 text-center">
                        @php
                            $sumHours = $summary['total_hours'] ?? 0;
                            $sumH = floor($sumHours);
                            $sumM = round(($sumHours - $sumH) * 60);
                        @endphp
                        <i class="fas fa-clock fa-2x text-primary mb-3"></i>
                        <h2 class="fw-bold mb-1">
                            {{ $sumH }}h
                            @if($sumM > 0)
                                {{ $sumM }}min
                            @endif
                        </h2>
                        <p class="text-muted mb-0">Total heures</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-3">
                <div class="card border-0 shadow-sm rounded-4 h-100" style="background: linear-gradient(135deg, #E8F5E9 0%, #C8E6C9 100%);">
                    <div class="card-body p-4 text-center">
                        <i class="fas fa-list-check fa-2x text-success mb-3"></i>
                        <h2 class="fw-bold mb-1">{{ $summary['total_entries'] }}</h2>
                        <p class="text-muted mb-0">Activités</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-3">
                <div class="card border-0 shadow-sm rounded-4 h-100" style="background: linear-gradient(135deg, #FFF3E0 0%, #FFE0B2 100%);">
                    <div class="card-body p-4 text-center">
                        @php
                            $avgHours = $summary['avg_hours_per_day'] ?? 0;
                            $avgH = floor($avgHours);
                            $avgM = round(($avgHours - $avgH) * 60);
                        @endphp
                        <i class="fas fa-calendar-check fa-2x text-warning mb-3"></i>
                        <h2 class="fw-bold mb-1">
                            {{ $avgH }}h
                            @if($avgM > 0)
                                {{ $avgM }}min
                            @endif
                        </h2>
                        <p class="text-muted mb-0">Moyenne/jour</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-3">
                <div class="card border-0 shadow-sm rounded-4 h-100" style="background: linear-gradient(135deg, #F3E5F5 0%, #E1BEE7 100%);">
                    <div class="card-body p-4 text-center">
                        <i class="fas fa-percentage fa-2x text-purple mb-3"></i>
                        <h2 class="fw-bold mb-1">{{ $summary['completion_rate'] }}%</h2>
                        <p class="text-muted mb-0">Taux de complétion</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Graphiques -->
        <div class="row g-4">
            <!-- Graphique évolution -->
            <div class="col-12 col-lg-8">
                <div class="card border-0 shadow-sm rounded-4" style="background: white; overflow: hidden;">
                    <div class="card-header p-4" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); border-bottom: 2px solid #e2e8f0;">
                        <h5 class="mb-0 fw-bold text-dark">
                            <i class="fas fa-chart-line me-2 text-primary"></i>Évolution des heures
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <canvas id="evolutionChart" height="100"></canvas>
                    </div>
                </div>
            </div>

            <!-- Graphique répartition par élément -->
            <div class="col-12 col-lg-4">
                <div class="card border-0 shadow-sm rounded-4" style="background: white; overflow: hidden;">
                    <div class="card-header p-4" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); border-bottom: 2px solid #e2e8f0;">
                        <h5 class="mb-0 fw-bold text-dark">
                            <i class="fas fa-chart-pie me-2 text-primary"></i>Répartition par élément
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <canvas id="elementChart" height="200"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Données pour les graphiques
    const dailyData = @json($dailyStats);
    const elementData = @json($elementStats);
    
    // Graphique évolution (ligne)
    const evolutionCtx = document.getElementById('evolutionChart');
    if (evolutionCtx) {
        const labels = dailyData.map(d => d.date_formatted);
        const hours = dailyData.map(d => d.total_hours);
        
        new Chart(evolutionCtx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Heures par jour',
                    data: hours,
                    borderColor: '#00AE9E',
                    backgroundColor: 'rgba(0, 174, 158, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.parsed.y + ' heures';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Heures'
                        }
                    }
                }
            }
        });
    }
    
    // Graphique répartition par élément (camembert)
    const elementCtx = document.getElementById('elementChart');
    if (elementCtx && elementData.length > 0) {
        const labels = elementData.map(e => e.element_name);
        const hours = elementData.map(e => e.total_hours);
        const colors = [
            '#00AE9E', '#2196F3', '#9C27B0', '#FF9800', '#4CAF50',
            '#F44336', '#00BCD4', '#FFC107', '#795548', '#607D8B'
        ];
        
        new Chart(elementCtx, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: hours,
                    backgroundColor: colors.slice(0, labels.length),
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: true,
                        position: 'bottom',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.parsed || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((value / total) * 100).toFixed(1);
                                return label + ': ' + value + 'h (' + percentage + '%)';
                            }
                        }
                    }
                }
            }
        });
    } else if (elementCtx) {
        // Aucune donnée
        elementCtx.getContext('2d').fillText('Aucune donnée disponible', 10, 50);
    }
});
</script>
@endpush
@endsection
