<!-- Composant de recherche réutilisable pour les tableaux -->
<div class="search-container mb-3">
    <div class="row align-items-center g-2">
        <div class="col-12 col-md-6">
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0">
                    <i class="fas fa-search text-muted"></i>
                </span>
                <input type="text" 
                       class="form-control border-start-0 ps-0" 
                       id="{{ $searchId ?? 'tableSearch' }}"
                       placeholder="{{ $placeholder ?? 'Rechercher dans ce tableau...' }}"
                       wire:model.live.debounce.300ms="searchTerm"
                       style="border-left: none;">
                <button class="btn btn-outline-secondary" 
                        type="button" 
                        onclick="clearSearch('{{ $searchId ?? 'tableSearch' }}')"
                        title="Effacer la recherche">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        <div class="col-12 col-md-6 text-md-end">
            <div class="d-flex align-items-center justify-content-end gap-2">
                <span class="text-muted small">
                    <i class="fas fa-info-circle me-1"></i>
                    <span id="{{ $searchId ?? 'tableSearch' }}_count">{{ $totalCount ?? 0 }}</span> éléments
                </span>
                @if(isset($showFilters) && $showFilters)
                <button class="btn btn-outline-primary btn-sm" 
                        type="button" 
                        onclick="toggleFilters('{{ $searchId ?? 'tableSearch' }}_filters')"
                        title="Afficher/Masquer les filtres">
                    <i class="fas fa-filter me-1"></i>
                    Filtres
                </button>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Zone des filtres (optionnelle) -->
    @if(isset($showFilters) && $showFilters)
    <div class="filters-container mt-2" id="{{ $searchId ?? 'tableSearch' }}_filters" style="display: none;">
        <div class="row g-2">
            <div class="col-12 col-md-3">
                <select class="form-select form-select-sm" wire:model.live="filterStatus">
                    <option value="">Tous les statuts</option>
                    <option value="completed">Terminé</option>
                    <option value="in_progress">En cours</option>
                    <option value="not_started">Non démarré</option>
                    <option value="overdue">En retard</option>
                </select>
            </div>
            <div class="col-12 col-md-3">
                <select class="form-select form-select-sm" wire:model.live="filterOwner">
                    <option value="">Tous les owners</option>
                    @foreach($owners ?? [] as $owner)
                        <option value="{{ $owner->id }}">{{ $owner->display_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-3">
                <select class="form-select form-select-sm" wire:model.live="filterProgress">
                    <option value="">Toute progression</option>
                    <option value="0-25">0-25%</option>
                    <option value="26-50">26-50%</option>
                    <option value="51-75">51-75%</option>
                    <option value="76-100">76-100%</option>
                </select>
            </div>
            <div class="col-12 col-md-3">
                <button class="btn btn-outline-secondary btn-sm w-100" 
                        type="button" 
                        onclick="resetFilters()"
                        title="Réinitialiser tous les filtres">
                    <i class="fas fa-undo me-1"></i>
                    Reset
                </button>
            </div>
        </div>
    </div>
    @endif
    
    <!-- Indicateur de recherche active -->
    @if(isset($searchTerm) && !empty($searchTerm))
    <div class="search-active-indicator mt-2">
        <div class="alert alert-info alert-sm py-2 mb-0">
            <i class="fas fa-search me-2"></i>
            <strong>Recherche active :</strong> "{{ $searchTerm }}"
            <span class="ms-2">
                <span class="badge bg-primary">{{ $filteredCount ?? 0 }}</span> résultats trouvés
            </span>
            <button type="button" 
                    class="btn-close ms-2" 
                    onclick="clearSearch('{{ $searchId ?? 'tableSearch' }}')"
                    title="Effacer la recherche">
            </button>
        </div>
    </div>
    @endif
</div>

<style>
.search-container {
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    padding: 1rem;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.search-container .input-group {
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    border-radius: 6px;
    overflow: hidden;
}

.search-container .input-group-text {
    background: #f8f9fa;
    border-color: #ced4da;
    color: #6c757d;
}

.search-container .form-control {
    border-color: #ced4da;
    transition: all 0.3s ease;
}

.search-container .form-control:focus {
    border-color: #80bdff;
    box-shadow: 0 0 0 0.2rem rgba(0,123,255,0.25);
    z-index: 3;
}

.search-container .btn-outline-secondary {
    border-color: #ced4da;
    color: #6c757d;
    transition: all 0.3s ease;
}

.search-container .btn-outline-secondary:hover {
    background-color: #6c757d;
    border-color: #6c757d;
    color: white;
}

.filters-container {
    background: white;
    border: 1px solid #dee2e6;
    border-radius: 6px;
    padding: 1rem;
    margin-top: 0.5rem;
}

.search-active-indicator .alert-sm {
    padding: 0.5rem 0.75rem;
    font-size: 0.875rem;
}

.search-active-indicator .badge {
    font-size: 0.75rem;
}

/* Responsive */
@media (max-width: 768px) {
    .search-container .row {
        gap: 1rem;
    }
    
    .search-container .col-md-6 {
        flex: 0 0 100%;
        max-width: 100%;
    }
    
    .filters-container .row {
        gap: 0.5rem;
    }
    
    .filters-container .col-md-3 {
        flex: 0 0 100%;
        max-width: 100%;
    }
}
</style>

<script>
function clearSearch(searchId) {
    const searchInput = document.getElementById(searchId);
    if (searchInput) {
        searchInput.value = '';
        // Déclencher l'événement input pour Livewire
        searchInput.dispatchEvent(new Event('input', { bubbles: true }));
    }
}

function toggleFilters(filtersId) {
    const filtersContainer = document.getElementById(filtersId);
    if (filtersContainer) {
        const isVisible = filtersContainer.style.display !== 'none';
        filtersContainer.style.display = isVisible ? 'none' : 'block';
    }
}

function resetFilters() {
    // Réinitialiser tous les filtres
    const selects = document.querySelectorAll('.filters-container select');
    selects.forEach(select => {
        select.value = '';
        select.dispatchEvent(new Event('change', { bubbles: true }));
    });
}

// Initialisation des composants de recherche
document.addEventListener('DOMContentLoaded', function() {
    // Ajouter des événements de recherche en temps réel
    const searchInputs = document.querySelectorAll('.search-container input[type="text"]');
    searchInputs.forEach(input => {
        input.addEventListener('input', function() {
            const searchId = this.id;
            const countElement = document.getElementById(searchId + '_count');
            if (countElement) {
                // Mettre à jour le compteur en temps réel
                countElement.textContent = this.value.length > 0 ? 'Recherche...' : '0';
            }
        });
    });
});
</script>
