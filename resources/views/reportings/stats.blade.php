@extends('layouts.app')

@section('title', 'Statistiques des Reportings')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="{{ route('reportings.index') }}">Reportings</a></li>
                    <li class="breadcrumb-item active">Statistiques</li>
                </ol>
            </nav>
            <h1 class="h4 mb-0 fw-bold"><i class="fas fa-chart-line me-2 text-info"></i>Statistiques des Reportings</h1>
        </div>
        <a href="{{ route('reportings.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Retour
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header border-0 p-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h5 class="modal-title fw-bold mb-1" id="currentWeekLabel">Semaine en cours</h5>
                    <p class="mb-0 small opacity-90" id="weekLabel">Chargement...</p>
                </div>
                <div class="d-flex gap-2 mt-2 mt-md-0">
                    <button class="btn btn-light btn-sm rounded-pill" onclick="changeWeek(-1)" id="prevWeekBtn">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button class="btn btn-light btn-sm rounded-pill" onclick="changeWeek(0)" id="todayWeekBtn">
                        Aujourd'hui
                    </button>
                    <button class="btn btn-light btn-sm rounded-pill" onclick="changeWeek(1)" id="nextWeekBtn">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body p-4">
            <!-- Statistiques globales -->
            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-3" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
                        <div class="card-body p-4 text-center">
                            <i class="fas fa-check-circle fa-2x mb-3 opacity-75"></i>
                            <h3 class="fw-bold mb-0" id="statsSubmitted">0</h3>
                            <p class="mb-0 mt-2 small opacity-90">Soumis</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-3" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white;">
                        <div class="card-body p-4 text-center">
                            <i class="fas fa-clock fa-2x mb-3 opacity-75"></i>
                            <h3 class="fw-bold mb-0" id="statsPending">0</h3>
                            <p class="mb-0 mt-2 small opacity-90">En attente</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-3" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white;">
                        <div class="card-body p-4 text-center">
                            <i class="fas fa-percentage fa-2x mb-3 opacity-75"></i>
                            <h3 class="fw-bold mb-0" id="statsCompletion">0%</h3>
                            <p class="mb-0 mt-2 small opacity-90">Taux de complétion</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tableau des utilisateurs -->
            <div id="statsLoading" class="text-center py-5">
                <div class="spinner-border text-primary" role="status"><span class="visually-hidden">Chargement…</span></div>
                <p class="mt-2 text-muted mb-0">Chargement des statistiques…</p>
            </div>
            <div id="statsContent" style="display: none;">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 60px;">Rang</th>
                                <th>Utilisateur</th>
                                <th class="text-center">Statut</th>
                                <th class="text-center">Date de soumission</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="statsTableBody"></tbody>
                    </table>
                </div>
            </div>
            <div id="statsEmpty" class="text-center py-5" style="display: none;">
                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                <p class="text-muted mb-0">Aucune donnée disponible.</p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
(function() {
    let currentWeekOffset = 0;
    const loadingEl = document.getElementById('statsLoading');
    const contentEl = document.getElementById('statsContent');
    const emptyEl = document.getElementById('statsEmpty');
    const weekLabelEl = document.getElementById('weekLabel');
    const currentWeekLabelEl = document.getElementById('currentWeekLabel');

    function loadStats(weekOffset) {
        currentWeekOffset = weekOffset;
        loadingEl.style.display = 'block';
        contentEl.style.display = 'none';
        emptyEl.style.display = 'none';
        
        fetch(`{{ route('reportings.stats') }}?week_offset=${weekOffset}`, {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.json())
        .then(data => {
            loadingEl.style.display = 'none';
            
            if (!data || !data.users || data.users.length === 0) {
                emptyEl.style.display = 'block';
                return;
            }
            
            contentEl.style.display = 'block';
            weekLabelEl.textContent = data.week_label || 'Semaine en cours';
            document.getElementById('statsSubmitted').textContent = data.submitted || 0;
            document.getElementById('statsPending').textContent = data.pending || 0;
            document.getElementById('statsCompletion').textContent = (data.completion_rate || 0) + '%';
            
            const tbody = document.getElementById('statsTableBody');
            tbody.innerHTML = data.users.map(function(user) {
                let statusBadge = '';
                let submittedInfo = '';
                
                if (user.has_reporting) {
                    if (user.is_late) {
                        statusBadge = '<span class="badge bg-danger rounded-pill">En retard</span>';
                    } else {
                        statusBadge = '<span class="badge bg-success rounded-pill">Soumis</span>';
                    }
                    submittedInfo = user.submitted_at || '-';
                } else {
                    if (user.is_late) {
                        statusBadge = '<span class="badge bg-danger rounded-pill">En retard</span>';
                    } else {
                        statusBadge = '<span class="badge bg-warning rounded-pill">En attente</span>';
                    }
                    submittedInfo = '-';
                }
                
                const rankDisplay = user.rank !== null ? '<span class="badge bg-primary rounded-circle">' + user.rank + '</span>' : '-';
                
                return '<tr>' +
                    '<td class="text-center">' + rankDisplay + '</td>' +
                    '<td><strong>' + (user.name || user.email) + '</strong></td>' +
                    '<td class="text-center">' + statusBadge + '</td>' +
                    '<td class="text-center">' + submittedInfo + '</td>' +
                    '<td class="text-center">' +
                        (user.has_reporting ? 
                            '<a href="{{ route("reportings.index") }}/' + user.reporting_id + '" class="btn btn-sm btn-outline-primary">Voir</a>' :
                            '<button class="btn btn-sm btn-outline-warning" onclick="sendReminder(' + user.id + ')">Rappel</button>'
                        ) +
                    '</td>' +
                    '</tr>';
            }).join('');
        })
        .catch(function() {
            loadingEl.style.display = 'none';
            emptyEl.innerHTML = '<i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i><p class="text-muted mb-0">Erreur lors du chargement.</p>';
            emptyEl.style.display = 'block';
        });
    }

    window.changeWeek = function(offset) {
        loadStats(offset === 0 ? 0 : (currentWeekOffset + offset));
    };

    function sendReminder(userId) {
        if (!confirm('Envoyer un rappel de reporting à cet utilisateur ?')) return;
        fetch('{{ route("reportings.send-reminder") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ user_id: userId, week_offset: currentWeekOffset })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                if (typeof toastr !== 'undefined') {
                    toastr.success('Rappel envoyé avec succès !');
                } else {
                    alert('Rappel envoyé avec succès !');
                }
            } else {
                if (typeof toastr !== 'undefined') {
                    toastr.error(data.message || 'Erreur lors de l\'envoi du rappel');
                } else {
                    alert(data.message || 'Erreur lors de l\'envoi du rappel');
                }
            }
        })
        .catch(function() {
            if (typeof toastr !== 'undefined') {
                toastr.error('Erreur réseau');
            } else {
                alert('Erreur réseau');
            }
        });
    }
    window.sendReminder = sendReminder;

    loadStats(0);
})();
</script>
@endpush
@endsection
