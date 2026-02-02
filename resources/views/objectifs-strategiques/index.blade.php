@extends('layouts.app')

@section('title', 'Objectifs Stratégiques')

@section('content')
<div class="container-fluid p-0" style="background: #f8fafc; min-height: 100vh;">
    <!-- Header Premium -->
    <div class="header-premium shadow-sm mb-4" style="background: linear-gradient(135deg, #00AE9E 0%, #33C2B5 100%); color: white; padding: 2rem 1rem 2.5rem;">
        <div class="container-fluid position-relative">
            <div class="row align-items-center">
                <div class="col-12">
                    <h1 class="h3 mb-2 fw-bold" style="color: white;">
                        <i class="fas fa-bullseye me-2"></i>
                        Objectifs Stratégiques
                    </h1>
                    <p class="mb-0" style="color: rgba(255,255,255,0.9);">Gestion des objectifs stratégiques</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid px-2 px-md-4 py-2 py-md-3">
        <!-- Barre d'outils -->
        <div class="row g-2 g-md-4">
            <div class="col-lg-9">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-0 py-3 py-md-4 px-3 px-md-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 mb-md-3 gap-2 gap-md-3">
                            <!-- Recherche -->
                            <div class="search-box position-relative flex-grow-1" style="min-width: 200px;">
                                <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-secondary"></i>
                                <input type="text" id="searchOS" class="form-control rounded-pill border-0 shadow-sm ps-5 py-2" placeholder="Rechercher un objectif stratégique...">
                            </div>
                            
                            <!-- Desktop : Boutons toggle à droite -->
                            <div class="d-none d-md-flex align-items-center gap-2">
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
                    </div>

                    <div class="card-body p-3 p-md-4">
                        <!-- Vue en Cartes -->
                        <div id="osGrid" data-view="cards">
                            <div class="row g-3 g-md-4">
                                @forelse($objectifsStrategiques as $objectifStrategique)
                                <div class="col-12 col-md-6 col-lg-4 os-card-container" data-search="{{ strtolower($objectifStrategique->code_complet . ' ' . $objectifStrategique->libelle) }}">
                                    <div class="card border-0 shadow-sm rounded-4 h-100 transition-all hover-lift">
                                        <div class="card-body p-3 p-md-4 position-relative">
                                            <!-- Menu dropdown en haut à gauche -->
                                            @if(Auth::user()->canCreateObjectifStrategique())
                                            <div class="position-absolute top-0 start-0 m-2 m-md-3">
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-light rounded-circle shadow-sm" data-bs-toggle="dropdown" title="Options" style="width: 32px; height: 32px; padding: 0; display: flex; align-items: center; justify-content: center;">
                                                        <i class="fas fa-ellipsis-v text-secondary"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-start border-0 shadow-lg rounded-3">
                                                        <li><a class="dropdown-item py-2" href="{{ route('objectifs-strategiques.show', $objectifStrategique) }}"><i class="fas fa-eye me-2 text-primary"></i>Voir</a></li>
                                                        <li><a class="dropdown-item py-2" href="{{ route('objectifs-strategiques.edit', $objectifStrategique) }}"><i class="fas fa-edit me-2 text-warning"></i>Modifier</a></li>
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li>
                                                            <form action="{{ route('objectifs-strategiques.destroy', $objectifStrategique) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet objectif stratégique ?')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="dropdown-item py-2 text-danger border-0 bg-transparent w-100 text-start"><i class="fas fa-trash me-2"></i>Supprimer</button>
                                                            </form>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                            @endif
                                            
                                            <!-- Code -->
                                            <div class="mb-2 mb-md-3">
                                                <span class="badge rounded-pill px-3 py-2 fw-bold text-uppercase" style="background: {{ $objectifStrategique->pilier->color ?? '#6c757d' }}; color: {{ $objectifStrategique->pilier ? $objectifStrategique->pilier->getTextColor($objectifStrategique->pilier->color) : 'white' }};">
                                                    {{ $objectifStrategique->code_complet }}
                                                </span>
                                            </div>
                                            
                                            <!-- Libellé -->
                                            <h5 class="fw-bold text-dark mb-2 mb-md-3">{{ $objectifStrategique->libelle }}</h5>
                                            
                                            <!-- Description -->
                                            @if($objectifStrategique->description)
                                            <p class="text-secondary small mb-2 mb-md-3 line-clamp-2">{{ Str::limit($objectifStrategique->description, 100) }}</p>
                                            @endif
                                            
                                            <!-- Pilier -->
                                            <div class="mb-2 mb-md-3">
                                                <small class="text-muted d-block mb-1">Pilier</small>
                                                <span class="badge bg-secondary">{{ $objectifStrategique->pilier->code ?? 'N/A' }}</span>
                                            </div>
                                            
                                            <!-- Progression -->
                                            <div class="mb-3">
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <small class="text-muted fw-bold">Avancement</small>
                                                    <span class="small fw-bold" style="color: {{ $objectifStrategique->pilier->color ?? '#6c757d' }};">{{ number_format($objectifStrategique->taux_avancement, 1) }}%</span>
                                                </div>
                                                <div class="progress rounded-pill" style="height: 8px; background: {{ ($objectifStrategique->pilier->color ?? '#6c757d') }}15;">
                                                    <div class="progress-bar rounded-pill shadow-sm" role="progressbar" 
                                                         style="width: {{ max(0, $objectifStrategique->taux_avancement) }}%; background: {{ $objectifStrategique->pilier->color ?? '#6c757d' }}; min-width: {{ $objectifStrategique->taux_avancement > 0 ? '2px' : '0' }};" 
                                                         aria-valuenow="{{ $objectifStrategique->taux_avancement }}" aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                            </div>
                                            
                                            <!-- Stats -->
                                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                                <div class="d-flex align-items-center text-secondary small">
                                                    <i class="fas fa-bullseye me-2"></i>
                                                    <span>{{ $objectifStrategique->objectifsSpecifiques->count() }} OSP</span>
                                                </div>
                                                <a href="{{ route('objectifs-strategiques.show', $objectifStrategique) }}" class="btn btn-sm rounded-pill px-3 py-1 fw-bold transition-all" 
                                                   style="background: {{ ($objectifStrategique->pilier->color ?? '#6c757d') }}15; color: {{ $objectifStrategique->pilier->color ?? '#6c757d' }}; border: 1px solid {{ ($objectifStrategique->pilier->color ?? '#6c757d') }}30;">
                                                    Voir <i class="fas fa-chevron-right ms-1 small"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <div class="col-12">
                                    <div class="text-center py-5">
                                        <i class="fas fa-bullseye fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">Aucun objectif stratégique trouvé</h5>
                                        <p class="text-muted">Commencez par créer votre premier objectif stratégique.</p>
                                        @if(Auth::user()->canCreateObjectifStrategique())
                                        <a href="{{ route('objectifs-strategiques.create') }}" class="btn btn-primary rounded-pill px-4 py-2 mt-2">
                                            <i class="fas fa-plus me-2"></i>
                                            Créer le premier objectif stratégique
                                        </a>
                                        @endif
                                    </div>
                                </div>
                                @endforelse
                            </div>
                        </div>

                        <!-- Vue en Liste (Desktop uniquement) -->
                        <div id="osList" data-view="list" style="display: none;">
                            @forelse($objectifsStrategiques as $objectifStrategique)
                            <div class="os-list-item mb-3" data-search="{{ strtolower($objectifStrategique->code_complet . ' ' . $objectifStrategique->libelle) }}">
                                <div class="card border-0 shadow-sm rounded-4 transition-all hover-lift">
                                    <div class="card-body p-4">
                                        <div class="row align-items-center">
                                            <div class="col-md-1">
                                                <span class="badge rounded-pill px-3 py-2 fw-bold text-uppercase d-inline-block" style="background: {{ $objectifStrategique->pilier->color ?? '#6c757d' }}; color: {{ $objectifStrategique->pilier ? $objectifStrategique->pilier->getTextColor($objectifStrategique->pilier->color) : 'white' }}; min-width: 60px; text-align: center;">
                                                    {{ $objectifStrategique->code_complet }}
                                                </span>
                                            </div>
                                            <div class="col-md-4">
                                                <h5 class="fw-bold text-dark mb-1">{{ $objectifStrategique->libelle }}</h5>
                                                <p class="text-secondary small mb-0 line-clamp-2">{{ $objectifStrategique->description ?? 'Pas de description pour cet objectif stratégique.' }}</p>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="d-flex align-items-center text-secondary small">
                                                    <i class="fas fa-layer-group me-2"></i>
                                                    <span>{{ $objectifStrategique->pilier->code ?? 'N/A' }}</span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="progression-box">
                                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                                        <span class="small fw-bold text-dark">Avancement</span>
                                                        <span class="small fw-bold" style="color: {{ $objectifStrategique->pilier->color ?? '#6c757d' }};">{{ number_format($objectifStrategique->taux_avancement, 1) }}%</span>
                                                    </div>
                                                    <div class="progress rounded-pill" style="height: 8px; background: {{ ($objectifStrategique->pilier->color ?? '#6c757d') }}15;">
                                                        <div class="progress-bar rounded-pill shadow-sm" role="progressbar" 
                                                             style="width: {{ max(0, $objectifStrategique->taux_avancement) }}%; background: {{ $objectifStrategique->pilier->color ?? '#6c757d' }}; min-width: {{ $objectifStrategique->taux_avancement > 0 ? '2px' : '0' }};" 
                                                             aria-valuenow="{{ $objectifStrategique->taux_avancement }}" aria-valuemin="0" aria-valuemax="100"></div>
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
                                                            <li><a class="dropdown-item py-2" href="{{ route('objectifs-strategiques.show', $objectifStrategique) }}"><i class="fas fa-eye me-2 text-primary"></i>Voir</a></li>
                                                            @if(Auth::user()->canCreateObjectifStrategique())
                                                            <li><a class="dropdown-item py-2" href="{{ route('objectifs-strategiques.edit', $objectifStrategique) }}"><i class="fas fa-edit me-2 text-warning"></i>Modifier</a></li>
                                                            <li><hr class="dropdown-divider"></li>
                                                            <li>
                                                                <form action="{{ route('objectifs-strategiques.destroy', $objectifStrategique) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet objectif stratégique ?')">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="dropdown-item py-2 text-danger border-0 bg-transparent w-100 text-start"><i class="fas fa-trash me-2"></i>Supprimer</button>
                                                                </form>
                                                            </li>
                                                            @endif
                                                        </ul>
                                                    </div>
                                                    <a href="{{ route('objectifs-strategiques.show', $objectifStrategique) }}" class="btn btn-sm rounded-pill px-3 py-2 fw-bold transition-all" 
                                                       style="background: {{ ($objectifStrategique->pilier->color ?? '#6c757d') }}15; color: {{ $objectifStrategique->pilier->color ?? '#6c757d' }}; border: 1px solid {{ ($objectifStrategique->pilier->color ?? '#6c757d') }}30;">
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
                                <i class="fas fa-bullseye fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">Aucun objectif stratégique trouvé</h5>
                                <p class="text-muted">Commencez par créer votre premier objectif stratégique.</p>
                                @if(Auth::user()->canCreateObjectifStrategique())
                                <a href="{{ route('objectifs-strategiques.create') }}" class="btn btn-primary rounded-pill px-4 py-2 mt-2">
                                    <i class="fas fa-plus me-2"></i>
                                    Créer le premier objectif stratégique
                                </a>
                                @endif
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Sidebar avec bouton créer -->
            <div class="col-lg-3">
                @if(Auth::user()->canCreateObjectifStrategique())
                <div class="card border-0 shadow-sm rounded-4 mb-3 mb-md-4">
                    <div class="card-body p-3 p-md-4 text-center">
                        <a href="{{ route('objectifs-strategiques.create') }}" class="btn btn-primary w-100 rounded-pill px-4 py-3 fw-bold shadow-sm hover-lift">
                            <i class="fas fa-plus-circle me-2"></i>
                            Nouvel Objectif S.
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .hover-lift { transition: transform 0.2s ease, box-shadow 0.2s ease; }
    .hover-lift:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.15) !important; }
    .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .view-toggle.active { background-color: var(--primary-green) !important; color: white !important; }
    .view-toggle:hover { background-color: #e9ecef !important; }
    .view-toggle.active:hover { background-color: var(--light-green) !important; }
    
    /* Masquer la vue liste sur mobile */
    @media (max-width: 767px) {
        #osList {
            display: none !important;
        }
        #osGrid {
            display: block !important;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    // Fonction pour basculer la vue
    function switchView(view) {
        // Sur mobile, forcer la vue "cards"
        const isMobile = window.innerWidth <= 767;
        if (isMobile) {
            view = 'cards';
        }
        
        // Mettre à jour tous les boutons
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
            document.getElementById('osGrid').style.display = '';
            document.getElementById('osList').style.display = 'none';
        } else {
            document.getElementById('osGrid').style.display = 'none';
            document.getElementById('osList').style.display = 'block';
        }
        
        // Sauvegarder la préférence (uniquement sur desktop)
        if (!isMobile) {
            localStorage.setItem('osView', view);
        }
    }
    
    // Gestion du basculement de vue
    document.querySelectorAll('.view-toggle').forEach(btn => {
        btn.addEventListener('click', function() {
            const view = this.getAttribute('data-view');
            switchView(view);
        });
    });
    
    // Restaurer la vue sauvegardée au chargement
    const isMobile = window.innerWidth <= 767;
    const savedView = isMobile ? 'cards' : (localStorage.getItem('osView') || 'cards');
    switchView(savedView);
    
    // Réinitialiser la vue sur mobile lors du redimensionnement
    window.addEventListener('resize', function() {
        if (window.innerWidth <= 767) {
            switchView('cards');
        }
    });
    
    // Recherche
    document.getElementById('searchOS')?.addEventListener('input', function(e) {
        const term = e.target.value.toLowerCase();
        const cards = document.querySelectorAll('.os-card-container');
        const listItems = document.querySelectorAll('.os-list-item');
        
        [...cards, ...listItems].forEach(item => {
            const searchText = item.getAttribute('data-search') || '';
            if (searchText.includes(term)) {
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }
        });
    });
</script>
@endpush
@endsection 