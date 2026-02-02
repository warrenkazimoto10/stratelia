@extends('layouts.app')

@section('title', 'Piliers Stratégiques')

@section('content')
<div class="container-fluid p-0" style="background: #f8fafc; min-height: 100vh;">
    <!-- Header Premium avec Stats -->
    <div class="header-premium shadow-sm mb-4" style="background: linear-gradient(135deg, #00AE9E 0%, #33C2B5 100%); color: white; padding: 3.5rem 2rem; position: relative; overflow: hidden;">
        <div style="position: absolute; top: -20px; right: -20px; font-size: 15rem; color: rgba(255,255,255,0.03); transform: rotate(-15deg);" class="d-none d-md-block">
            <i class="fas fa-layer-group"></i>
        </div>
        
        <div class="container-fluid position-relative">
            <div class="row align-items-center">
                <div class="col-12 col-lg-8">
                    <h1 class="display-5 fw-bold mb-2" style="color: white; text-shadow: 0 2px 4px rgba(0,0,0,0.2);">Piliers Stratégiques</h1>
                    <p class="lead mb-4" style="color: rgba(255,255,255,0.9); text-shadow: 0 1px 2px rgba(0,0,0,0.1);">Gestions des fondations de votre stratégie organisationnelle.</p>
                    <div class="row g-2 g-md-3 header-stats-row" style="flex-wrap: nowrap;">
                        <div class="col-4" style="flex: 0 0 33.333333%; max-width: 33.333333%;">
                            <div class="stat-card p-3 p-md-4 rounded-4 shadow-sm header-stat-card d-flex flex-column justify-content-center" style="background: rgba(255,255,255,0.15); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.3); height: 120px;">
                                <small class="d-block mb-2 fw-bold text-uppercase header-stat-label" style="color: rgba(255,255,255,0.95); font-size: 0.75rem; line-height: 1.3; text-align: center;">
                                    Total piliers
                                </small>
                                <div class="d-flex align-items-center justify-content-center">
                                    <span class="fw-bold header-stat-number" style="color: white; text-shadow: 0 1px 2px rgba(0,0,0,0.2); font-size: 1.8rem;">
                                        {{ $stats['total'] }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-4" style="flex: 0 0 33.333333%; max-width: 33.333333%;">
                            <div class="stat-card p-3 p-md-4 rounded-4 shadow-sm header-stat-card d-flex flex-column justify-content-center" style="background: rgba(255,255,255,0.15); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.3); height: 120px;">
                                <small class="d-block mb-2 fw-bold text-uppercase header-stat-label" style="color: rgba(255,255,255,0.95); font-size: 0.75rem; line-height: 1.3; text-align: center;">
                                    Objectifs stratégiques
                                </small>
                                <div class="d-flex align-items-center justify-content-center">
                                    <span class="fw-bold header-stat-number" style="color: #0066ff; text-shadow: 0 1px 2px rgba(255,255,255,0.5); font-size: 1.8rem;">
                                        {{ $stats['total_os'] }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-4" style="flex: 0 0 33.333333%; max-width: 33.333333%;">
                            <div class="stat-card p-3 p-md-4 rounded-4 shadow-sm header-stat-card d-flex flex-column justify-content-center" style="background: rgba(255,255,255,0.15); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.3); height: 120px;">
                                <small class="d-block mb-2 fw-bold text-uppercase header-stat-label" style="color: rgba(255,255,255,0.95); font-size: 0.75rem; line-height: 1.3; text-align: center;">
                                    Progression moyenne
                                </small>
                                <div class="d-flex align-items-center justify-content-center">
                                    <span class="fw-bold header-stat-number" style="color: #28a745; text-shadow: 0 1px 2px rgba(255,255,255,0.5); font-size: 1.8rem;">
                                        {{ number_format($stats['moyenne_progression'], 1) }}%
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid px-4 py-3">
        <!-- Barre d'outils -->
        <div class="mb-4 mb-md-5">
            <!-- Première ligne : Recherche sur mobile, Recherche + Actions sur desktop -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 gap-md-3 mb-2 mb-md-0">
                <div class="search-box position-relative w-100 w-md-auto" style="flex: 1 1 auto;">
                    <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-secondary"></i>
                    <input type="text" id="searchPiliers" class="form-control rounded-pill border-0 shadow-sm ps-5 py-2 py-md-3" placeholder="Rechercher un pilier ou un code...">
                </div>
                
                <div class="d-flex gap-2 w-100 w-md-auto flex-wrap">
                    <button type="button" 
                            class="btn btn-white rounded-pill px-2 px-md-4 py-2 py-md-3 fw-bold shadow-sm transition-all hover-lift flex-grow-1 flex-md-grow-0" 
                            onclick="openVueGeneraleModal()"
                            title="Voir la vue générale hiérarchique">
                        <i class="fas fa-chart-line me-1 me-md-2 text-primary"></i><span class="d-none d-sm-inline">Vue Générale</span><span class="d-sm-none">Vue</span>
                    </button>
                    @if(Auth::user()->canCreatePilier())
                    <a href="{{ route('piliers.create') }}" class="btn btn-primary rounded-pill px-2 px-md-4 py-2 py-md-3 fw-bold shadow-sm transition-all hover-lift flex-grow-1 flex-md-grow-0 text-decoration-none">
                        <i class="fas fa-plus-circle me-1 me-md-2"></i><span class="d-none d-sm-inline">Nouveau Pilier</span><span class="d-sm-none">Nouveau</span>
                    </a>
                    @endif
                </div>
            </div>
            
            <!-- Desktop : Boutons toggle à droite -->
            <div class="d-none d-md-flex justify-content-end mt-2">
                <div class="btn-group shadow-sm" role="group" aria-label="Boutons de vue">
                    <button type="button" id="btnViewCardsDesktop" class="btn border-0 rounded-start-pill px-3 py-2 view-toggle active" data-view="cards" title="Vue en cartes" style="background-color: var(--primary-green); color: white;">
                        <i class="fas fa-th-large"></i>
                    </button>
                    <button type="button" id="btnViewListDesktop" class="btn btn-light border-0 rounded-end-pill px-3 py-2 view-toggle" data-view="list" title="Vue en liste">
                        <i class="fas fa-list"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Vue en Cartes -->
        <div class="row g-4" id="piliersGrid" data-view="cards">
            @forelse($piliers as $pilier)
            <div class="col-xl-4 col-lg-6 pilier-card-container" data-search="{{ strtolower($pilier->code . ' ' . $pilier->libelle) }}">
                <div class="card border-0 shadow-sm rounded-4 h-100 transition-all hover-lift position-relative">
                    <!-- Menu 3 points en haut à gauche -->
                    <div class="dropdown position-absolute pilier-dropdown" style="top: 0.75rem; left: 0.75rem; z-index: 10;">
                        <button class="btn btn-sm btn-light rounded-circle shadow-sm pilier-menu-btn" data-bs-toggle="dropdown" title="Options" style="width: 32px; height: 32px; padding: 0; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-ellipsis-h"></i>
                        </button>
                        <ul class="dropdown-menu border-0 shadow-lg rounded-3">
                            <li><a class="dropdown-item py-2" href="{{ route('piliers.show', $pilier) }}"><i class="fas fa-eye me-2 text-primary"></i>Détails</a></li>
                            @if(Auth::user()->canUpdatePilier($pilier))
                            <li><a class="dropdown-item py-2" href="{{ route('piliers.edit', [$pilier, 'redirect_to' => route('piliers.index')]) }}"><i class="fas fa-edit me-2 text-warning"></i>Modifier</a></li>
                            @endif
                            @if(Auth::user()->canDeletePilier($pilier))
                            <li><hr class="dropdown-divider"></li>
                            <li><button class="dropdown-item py-2 text-danger" onclick="confirmDelete({{ $pilier->id }}, '{{ addslashes($pilier->libelle) }}')"><i class="fas fa-trash me-2"></i>Supprimer</button></li>
                            @endif
                        </ul>
                    </div>
                    
                    <div class="card-header border-0 p-4" style="background: {{ $pilier->color }}10; border-bottom: 2px solid {{ $pilier->color }}30 !important;">
                        <div class="d-flex justify-content-center align-items-center" style="padding-top: 1.5rem;">
                            <span class="badge rounded-pill px-3 py-2 fw-bold text-uppercase" style="background: {{ $pilier->color }}; color: {{ $pilier->getTextColor($pilier->color) }};">
                                {{ $pilier->code }}
                            </span>
                        </div>
                        <h4 class="fw-bold text-dark mt-3 mb-1 line-clamp-1" title="{{ $pilier->libelle }}">{{ $pilier->libelle }}</h4>
                        <div class="d-flex align-items-center text-secondary small">
                            <i class="fas fa-bullseye me-2"></i>
                            {{ $pilier->objectifsStrategiques->count() }} Objectifs Stratégiques
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <p class="text-secondary small mb-4 line-clamp-3">{{ $pilier->description ?? 'Pas de description pour ce pilier.' }}</p>
                        
                        <div class="progression-box mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="small fw-bold text-dark">Avancement Global</span>
                                <span class="small fw-bold" style="color: {{ $pilier->color }}">{{ number_format($pilier->taux_avancement, 1) }}%</span>
                            </div>
                            <div class="progress rounded-pill" style="height: 8px; background: {{ $pilier->color }}15;">
                                <div class="progress-bar rounded-pill shadow-sm" role="progressbar" 
                                     style="width: {{ max(0, $pilier->taux_avancement) }}%; background: {{ $pilier->color }}; min-width: {{ $pilier->taux_avancement > 0 ? '2px' : '0' }};" 
                                     aria-valuenow="{{ $pilier->taux_avancement }}" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <div class="owner-box d-flex align-items-center">
                                <div class="avatar-sm bg-light rounded-circle d-flex align-items-center justify-content-center me-2 text-secondary" style="width: 32px; height: 32px; border: 1px solid #e2e8f0;">
                                    <i class="fas fa-user-circle"></i>
                                </div>
                                <span class="small text-dark fw-medium">Propriétaire</span>
                            </div>
                            <a href="{{ route('piliers.show', $pilier) }}" class="btn btn-sm rounded-pill px-3 py-2 fw-bold transition-all" 
                               style="background: {{ $pilier->color }}15; color: {{ $pilier->color }}; border: 1px solid {{ $pilier->color }}30;">
                                Explorer <i class="fas fa-chevron-right ms-1 small"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <div class="empty-state">
                    <img src="https://illustrations.popsy.co/gray/architecture-design.svg" style="width: 300px; opacity: 0.6;">
                    <h3 class="fw-bold text-dark mt-4">Aucun pilier trouvé</h3>
                    <p class="text-secondary">Commencez par créer le premier pilier de votre stratégie.</p>
                    <a href="{{ route('piliers.create') }}" class="btn btn-primary rounded-pill px-4 py-2 mt-2 text-decoration-none">
                        Créer le premier pilier
                    </a>
                </div>
            </div>
            @endforelse
        </div>

        <!-- Vue en Liste -->
        <div id="piliersList" data-view="list" style="display: none;">
            @forelse($piliers as $pilier)
            <div class="pilier-list-item mb-3" data-search="{{ strtolower($pilier->code . ' ' . $pilier->libelle) }}">
                <div class="card border-0 shadow-sm rounded-4 transition-all hover-lift">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-md-1">
                                <span class="badge rounded-pill px-3 py-2 fw-bold text-uppercase d-inline-block" style="background: {{ $pilier->color }}; color: {{ $pilier->getTextColor($pilier->color) }}; min-width: 60px; text-align: center;">
                                    {{ $pilier->code }}
                                </span>
                            </div>
                            <div class="col-md-4">
                                <h5 class="fw-bold text-dark mb-1">{{ $pilier->libelle }}</h5>
                                <p class="text-secondary small mb-0 line-clamp-2">{{ $pilier->description ?? 'Pas de description pour ce pilier.' }}</p>
                            </div>
                            <div class="col-md-2">
                                <div class="d-flex align-items-center text-secondary small">
                                    <i class="fas fa-bullseye me-2"></i>
                                    <span>{{ $pilier->objectifsStrategiques->count() }} Objectifs Stratégiques</span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="progression-box">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="small fw-bold text-dark">Avancement</span>
                                        <span class="small fw-bold" style="color: {{ $pilier->color }}">{{ number_format($pilier->taux_avancement, 1) }}%</span>
                                    </div>
                                    <div class="progress rounded-pill" style="height: 8px; background: {{ $pilier->color }}15;">
                                        <div class="progress-bar rounded-pill shadow-sm" role="progressbar" 
                                             style="width: {{ max(0, $pilier->taux_avancement) }}%; background: {{ $pilier->color }}; min-width: {{ $pilier->taux_avancement > 0 ? '2px' : '0' }};" 
                                             aria-valuenow="{{ $pilier->taux_avancement }}" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2 text-end">
                                <div class="d-flex align-items-center justify-content-end gap-2">
                                    <div class="dropdown">
                                        <button class="btn btn-link p-0 text-secondary" data-bs-toggle="dropdown">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-3">
                                            <li><a class="dropdown-item py-2" href="{{ route('piliers.show', $pilier) }}"><i class="fas fa-eye me-2 text-primary"></i>Détails</a></li>
                                            @if(Auth::user()->canUpdatePilier($pilier))
                                            <li><a class="dropdown-item py-2" href="{{ route('piliers.edit', [$pilier, 'redirect_to' => route('piliers.index')]) }}"><i class="fas fa-edit me-2 text-warning"></i>Modifier</a></li>
                                            @endif
                                            @if(Auth::user()->canDeletePilier($pilier))
                                            <li><hr class="dropdown-divider"></li>
                                            <li><button class="dropdown-item py-2 text-danger" onclick="confirmDelete({{ $pilier->id }}, '{{ addslashes($pilier->libelle) }}')"><i class="fas fa-trash me-2"></i>Supprimer</button></li>
                                            @endif
                                        </ul>
                                    </div>
                                    <a href="{{ route('piliers.show', $pilier) }}" class="btn btn-sm rounded-pill px-3 py-2 fw-bold transition-all" 
                                       style="background: {{ $pilier->color }}15; color: {{ $pilier->color }}; border: 1px solid {{ $pilier->color }}30;">
                                        Explorer <i class="fas fa-chevron-right ms-1 small"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center py-5">
                <div class="empty-state">
                    <img src="https://illustrations.popsy.co/gray/architecture-design.svg" style="width: 300px; opacity: 0.6;">
                    <h3 class="fw-bold text-dark mt-4">Aucun pilier trouvé</h3>
                    <p class="text-secondary">Commencez par créer le premier pilier de votre stratégie.</p>
                    <a href="{{ route('piliers.create') }}" class="btn btn-primary rounded-pill px-4 py-2 mt-2 text-decoration-none">
                        Créer le premier pilier
                    </a>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</div>

<style>
    .transition-all { transition: all 0.3s ease; }
    .hover-lift:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important; }
    .line-clamp-1 { display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; }
    .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .line-clamp-3 { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    .form-control:focus { box-shadow: none; border-color: #3b82f6; }
    .owner-box .avatar-sm i { font-size: 1.2rem; }
    .dropdown-item:hover { background-color: #f1f5f9; }
    .view-toggle.active { background-color: var(--primary-green) !important; color: white !important; }
    .view-toggle:hover { background-color: #e9ecef !important; }
    .view-toggle.active:hover { background-color: var(--light-green) !important; }
    
    /* Styles pour les cartes de statistiques du header */
    .header-stat-card {
        word-wrap: break-word;
    }
    .header-stat-label,
    .header-stat-number {
        white-space: normal;
    }
    
    /* Assurer que les stats restent sur la même ligne sur mobile */
    @media (max-width: 767px) {
        .header-stats-row {
            display: flex !important;
            flex-wrap: nowrap !important;
        }
        .header-stats-row .col-4 {
            flex: 0 0 33.333333% !important;
            max-width: 33.333333% !important;
            padding-left: 0.25rem;
            padding-right: 0.25rem;
        }
        .header-stat-card {
            padding: 0.75rem !important;
            overflow: hidden !important;
            height: 110px !important;
        }
        .header-stat-label {
            font-size: 0.65rem !important;
            line-height: 1.2 !important;
            white-space: normal !important;
        }
        .header-stat-number {
            font-size: 1rem !important;
            white-space: nowrap !important;
        }
        /* Masquer la vue liste sur mobile */
        #piliersList {
            display: none !important;
        }
        /* Forcer l'affichage de la vue cards sur mobile */
        #piliersGrid {
            display: block !important;
        }
    }
</style>

@push('scripts')
<script>
    // Fonction pour basculer la vue
    function switchView(view) {
        // Sur mobile, forcer la vue "cards"
        const isMobile = window.innerWidth <= 767;
        if (isMobile) {
            view = 'cards';
        }
        
        // Mettre à jour tous les boutons (mobile et desktop)
        document.querySelectorAll('.view-toggle').forEach(b => {
            b.classList.remove('active');
            b.classList.remove('btn-primary');
            b.classList.add('btn-light');
            b.style.backgroundColor = '';
            b.style.color = '';
        });
        
        // Activer les boutons correspondants
        document.querySelectorAll(`.view-toggle[data-view="${view}"]`).forEach(b => {
            b.classList.add('active');
            b.classList.remove('btn-light');
            b.style.backgroundColor = 'var(--primary-green)';
            b.style.color = 'white';
        });
        
        // Afficher/masquer les vues
        if(view === 'cards') {
            document.getElementById('piliersGrid').style.display = '';
            document.getElementById('piliersList').style.display = 'none';
        } else {
            document.getElementById('piliersGrid').style.display = 'none';
            document.getElementById('piliersList').style.display = 'block';
        }
        
        // Sauvegarder la préférence (uniquement sur desktop)
        if (!isMobile) {
            localStorage.setItem('piliersView', view);
        }
    }
    
    // Gestion du basculement de vue pour tous les boutons
    document.querySelectorAll('.view-toggle').forEach(btn => {
        btn.addEventListener('click', function() {
            const view = this.getAttribute('data-view');
            switchView(view);
        });
    });
    
    // Restaurer la vue sauvegardée au chargement
    // Sur mobile, toujours forcer "cards"
    const isMobile = window.innerWidth <= 767;
    const savedView = isMobile ? 'cards' : (localStorage.getItem('piliersView') || 'cards');
    switchView(savedView);
    
    // Réinitialiser la vue sur mobile lors du redimensionnement
    window.addEventListener('resize', function() {
        if (window.innerWidth <= 767) {
            switchView('cards');
        }
    });
    
    // Recherche de piliers (fonctionne pour les deux vues)
    document.getElementById('searchPiliers').addEventListener('input', function(e) {
        const term = e.target.value.toLowerCase();
        const cards = document.querySelectorAll('.pilier-card-container');
        const listItems = document.querySelectorAll('.pilier-list-item');
        
        cards.forEach(card => {
            const content = card.getAttribute('data-search');
            if(content.includes(term)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
        
        listItems.forEach(item => {
            const content = item.getAttribute('data-search');
            if(content.includes(term)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    });

    // Suppression AJAX du Pilier
    function confirmDelete(id, libelle) {
        if(confirm(`Êtes-vous sûr de vouloir supprimer le pilier "${libelle}" ?\n\nCette action est irréversible et ne peut être effectuée que si le pilier ne contient pas d'objectifs.`)) {
            fetch(`/piliers/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            })
            .then(r => r.json())
            .then(data => {
                if(data.success) {
                    showToast('success', 'Pilier supprimé avec succès !', 'Suppression réussie');
                    // Recharger après un court délai
                    setTimeout(() => window.location.reload(), 500);
                } else {
                    showToast('error', data.message || 'Erreur lors de la suppression', 'Erreur');
                }
            });
        }
    }
</script>
<script>
    // Fonction pour ouvrir la Vue Générale Modal
    function openVueGeneraleModal() {
        if (typeof Livewire !== 'undefined') {
            Livewire.dispatch('openVueGeneraleModal');
        } else {
            console.error('Livewire n\'est pas initialisé');
            if (typeof showToast !== 'undefined') {
                showToast('error', 'Erreur: Livewire n\'est pas initialisé. Veuillez recharger la page.');
            } else {
                alert('Erreur: Livewire n\'est pas initialisé. Veuillez recharger la page.');
            }
        }
    }
</script>
@endpush

<!-- Composant Livewire Vue Générale Modal -->
<livewire:vue-generale-modal wire:key="vue-generale-modal" />

@endsection