@extends('layouts.app')

@section('title', 'Historique | ' . $objectifSpecifique->code)

@section('content')
<div class="container-fluid py-4">
    <!-- En-tête avec contexte OSP -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-1">
                            <li class="breadcrumb-item">
                                <a href="{{ route('objectifs-specifiques.show', $objectifSpecifique) }}">
                                    {{ $objectifSpecifique->code_complet ?? $objectifSpecifique->code }}
                                </a>
                            </li>
                            <li class="breadcrumb-item active">Historique</li>
                        </ol>
                    </nav>
                    <h1 class="h4 mb-1 fw-bold d-flex align-items-center">
                        <i class="fas fa-history me-2 text-primary"></i>
                        Historique des modifications
                    </h1>
                    <p class="text-muted small mb-0">
                        {{ $objectifSpecifique->libelle }}
                    </p>
                </div>
                <a href="{{ route('objectifs-specifiques.show', $objectifSpecifique) }}" class="btn btn-outline-secondary rounded-pill">
                    <i class="fas fa-arrow-left me-2"></i>Retour à l'objectif
                </a>
            </div>
        </div>
    </div>

    <!-- Carte Timeline -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div id="historyLoading" class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Chargement…</span>
                </div>
                <p class="mt-2 text-muted mb-0">Chargement de l'historique…</p>
            </div>

            <div id="historyContent" style="display: none;">
                <!-- Timeline verticale -->
                <ul id="historyList" class="timeline list-unstyled mb-0"></ul>
                <nav id="historyPagination" class="mt-4 d-flex justify-content-center"></nav>
            </div>

            <div id="historyEmpty" class="text-center py-5" style="display: none;">
                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                <h6 class="text-muted mb-1">Aucune activité enregistrée</h6>
                <p class="text-muted small mb-0">Les modifications apportées à cet objectif apparaîtront ici.</p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
(function() {
    const ospId = {{ $objectifSpecifique->id }};
    const historyUrl = '{{ route('objectifs-specifiques.history', $objectifSpecifique) }}';
    const listEl = document.getElementById('historyList');
    const loadingEl = document.getElementById('historyLoading');
    const contentEl = document.getElementById('historyContent');
    const emptyEl = document.getElementById('historyEmpty');
    const paginationEl = document.getElementById('historyPagination');

    function loadHistory(page) {
        loadingEl.style.display = 'block';
        contentEl.style.display = 'none';
        emptyEl.style.display = 'none';
        fetch(historyUrl + '?page=' + (page || 1), {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.json())
        .then(data => {
            loadingEl.style.display = 'none';
            if (!data.success || !data.logs || data.logs.length === 0) {
                if (data.pagination && data.pagination.total === 0) {
                    emptyEl.style.display = 'block';
                } else {
                    emptyEl.style.display = 'block';
                }
                return;
            }
            contentEl.style.display = 'block';

            // Construire la timeline
            listEl.innerHTML = data.logs.map(function(log, index) {
                const description = (log.description || log.action || '').replace(/</g, '&lt;').replace(/>/g, '&gt;');
                const user = (log.user_name || 'Système');
                const date = (log.created_at || '');

                // Déterminer un type simple pour l'icône / couleur
                let itemType = 'default';
                if (description.toLowerCase().includes('progression')) {
                    itemType = 'progress';
                } else if (description.toLowerCase().includes('valid')) {
                    itemType = 'validation';
                } else if (log.action === 'create') {
                    itemType = 'create';
                } else if (log.action === 'delete') {
                    itemType = 'delete';
                }

                return '' +
                    '<li class="timeline-item timeline-item-' + itemType + '">' +
                        '<div class="timeline-dot"></div>' +
                        '<div class="timeline-line"></div>' +
                        '<div class="timeline-content">' +
                            '<div class="d-flex justify-content-between align-items-start mb-1 gap-2">' +
                                '<div class="fw-bold small">' + description + '</div>' +
                                '<span class="text-muted timeline-date small text-nowrap">' + date + '</span>' +
                            '</div>' +
                            '<div class="d-flex align-items-center gap-2 small text-muted">' +
                                '<i class="fas fa-user-circle"></i>' +
                                '<span>' + user + '</span>' +
                            '</div>' +
                        '</div>' +
                    '</li>';
            }).join('');
            if (data.pagination && data.pagination.last_page > 1) {
                let nav = '<div class="btn-group" role="group">';
                if (data.pagination.current_page > 1) {
                    nav += '<button type="button" class="btn btn-sm btn-outline-primary" data-page="' + (data.pagination.current_page - 1) + '"><i class="fas fa-chevron-left me-1"></i>Précédent</button>';
                }
                nav += '<button type="button" class="btn btn-sm btn-light disabled">' +
                       'Page ' + data.pagination.current_page + ' / ' + data.pagination.last_page +
                       '</button>';
                if (data.pagination.current_page < data.pagination.last_page) {
                    nav += '<button type="button" class="btn btn-sm btn-outline-primary" data-page="' + (data.pagination.current_page + 1) + '">Suivant<i class="fas fa-chevron-right ms-1"></i></button>';
                }
                nav += '</div>';
                paginationEl.innerHTML = nav;
                paginationEl.querySelectorAll('[data-page]').forEach(function(btn) {
                    btn.addEventListener('click', function(e) {
                        e.preventDefault();
                        loadHistory(parseInt(btn.getAttribute('data-page'), 10));
                    });
                });
            } else {
                paginationEl.innerHTML = '';
            }
        })
        .catch(function() {
            loadingEl.style.display = 'none';
            emptyEl.innerHTML = '<i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i><p class="text-muted mb-0">Erreur lors du chargement.</p>';
            emptyEl.style.display = 'block';
        });
    }

    loadHistory(1);
})();
</script>
<style>
    /* Timeline verticale pour l'historique OSP */
    .timeline {
        position: relative;
        margin: 0;
        padding-left: 1.25rem;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 10px;
        top: 0.5rem;
        bottom: 0.5rem;
        width: 2px;
        background: #e5e7eb;
    }

    .timeline-item {
        position: relative;
        padding: 0.75rem 0 0.75rem 1.25rem;
    }

    .timeline-dot {
        position: absolute;
        left: -1px;
        top: 0.95rem;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: #0ea5e9;
        box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.25);
    }

    .timeline-line {
        position: absolute;
        left: 10px;
        top: 1.5rem;
        bottom: -0.75rem;
        width: 2px;
        background: #e5e7eb;
    }

    .timeline-item:last-child .timeline-line {
        display: none;
    }

    .timeline-content {
        background: #f9fafb;
        border-radius: 0.75rem;
        padding: 0.75rem 1rem;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
    }

    .timeline-item-progress .timeline-dot {
        background: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.25);
    }

    .timeline-item-validation .timeline-dot {
        background: #22c55e;
        box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.25);
    }

    .timeline-item-delete .timeline-dot {
        background: #ef4444;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.25);
    }

    .timeline-date {
        font-size: 0.75rem;
    }

    @media (max-width: 576px) {
        .timeline-content {
            padding: 0.6rem 0.75rem;
        }

        .timeline {
            padding-left: 1rem;
        }

        .timeline-dot {
            left: -2px;
        }

        .timeline::before,
        .timeline-line {
            left: 8px;
        }
    }
</style>
@endpush
@endsection
