<div>
    @if($showModal)
    <div class="modal fade show" style="display: block; z-index: 9999;" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content">
                <!-- Header du Modal -->
                <div class="modal-header bg-primary text-white">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <i class="fas fa-chart-line fs-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title mb-0">
                                <strong>Vue Générale Hiérarchique</strong>
                            </h5>
                            <small class="text-white-75">Vue d'ensemble interactive de tous les piliers et leurs éléments</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" wire:click="closeModal"></button>
                </div>

                <!-- Contenu du Modal -->
                <div class="modal-body p-0">
                    <!-- Barre d'outils interactive -->
                    <div class="p-3 bg-light border-bottom">
                        <div class="row align-items-center">
                            <!-- Recherche -->
                            <div class="col-md-4">
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-search"></i>
                                    </span>
                                    <input type="text" 
                                           class="form-control" 
                                           placeholder="Rechercher par pilier, objectif stratégique..."
                                           wire:model.live="searchTerm"
                                           id="searchInput">
                                </div>
                            </div>
                            
                            <!-- Contrôles de zoom -->
                            <div class="col-md-3">
                                <div class="d-flex align-items-center gap-2">
                                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="zoomOut()" title="Zoom arrière">
                                        <i class="fas fa-search-minus"></i>
                                    </button>
                                    <span class="badge bg-primary" id="zoomLevel">100%</span>
                                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="zoomIn()" title="Zoom avant">
                                        <i class="fas fa-search-plus"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="resetZoom()" title="Zoom par défaut">
                                        <i class="fas fa-expand-arrows-alt"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Filtres avancés -->
                            <div class="col-md-3">
                                <div class="dropdown">
                                    <button class="btn btn-outline-primary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-filter me-1"></i>Filtres
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="#" onclick="filterByProgress('all')">Tous les progrès</a></li>
                                        <li><a class="dropdown-item" href="#" onclick="filterByProgress('completed')">Terminés (100%)</a></li>
                                        <li><a class="dropdown-item" href="#" onclick="filterByProgress('in-progress')">En cours (25-75%)</a></li>
                                        <li><a class="dropdown-item" href="#" onclick="filterByProgress('not-started')">Non commencés (0%)</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item" href="#" onclick="filterByOwner()">Par propriétaire</a></li>
                                    </ul>
                                </div>
                            </div>
                            
                            <!-- Actions -->
                            <div class="col-md-3 text-end">
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-outline-success btn-sm" wire:click="exportToExcel" 
                                            wire:loading.attr="disabled" 
                                            wire:loading.class="disabled"
                                            title="Exporter Excel"
                                            {{ $isExporting ? 'disabled' : '' }}>
                                        <i class="fas fa-file-excel" wire:loading.remove></i>
                                        <span wire:loading>
                                            <i class="fas fa-spinner fa-spin"></i>
                                        </span>
                                        {{ $isExporting ? 'Export...' : 'Excel' }}
                                    </button>
                                    <button type="button" class="btn btn-outline-danger btn-sm" wire:click="exportToPdf" 
                                            wire:loading.attr="disabled" 
                                            wire:loading.class="disabled"
                                            title="Exporter PDF"
                                            {{ $isExportingPdf ? 'disabled' : '' }}>
                                        <i class="fas fa-file-pdf" wire:loading.remove></i>
                                        <span wire:loading>
                                            <i class="fas fa-spinner fa-spin"></i>
                                        </span>
                                        {{ $isExportingPdf ? 'Export...' : 'PDF' }}
                                    </button>
                                    <button type="button" class="btn btn-outline-info btn-sm" onclick="toggleFullscreen()" title="Plein écran">
                                        <i class="fas fa-expand"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm" wire:click="resetFilters" title="Effacer filtres">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Statistiques en temps réel -->
                        <div class="row mt-3">
                            <div class="col-md-12">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex gap-4">
                                        <div class="text-center">
                                            <div class="h5 mb-0 text-primary" id="totalPiliers">{{ $piliers->count() }}</div>
                                            <small class="text-muted">Piliers</small>
                                        </div>
                                        <div class="text-center">
                                            <div class="h5 mb-0 text-info" id="totalOS">{{ $piliers->sum(function($p) { return $p->objectifsStrategiques->count(); }) }}</div>
                                            <small class="text-muted">Objectifs Stratégiques</small>
                                        </div>
                                        <div class="text-center">
                                            <div class="h5 mb-0 text-warning" id="totalOSpec">{{ $piliers->sum(function($p) { return $p->objectifsStrategiques->sum(function($os) { return $os->objectifsSpecifiques->count(); }); }) }}</div>
                                            <small class="text-muted">Objectifs Spécifiques</small>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <div class="progress" style="width: 200px; height: 8px;">
                                            @php
                                                $globalProgress = $piliers->avg('taux_avancement');
                                            @endphp
                                            <div class="progress-bar bg-success" style="width: {{ $globalProgress }}%"></div>
                                        </div>
                                        <small class="text-muted">Progression globale: {{ number_format($globalProgress, 0) }}%</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Barre de progression d'export Excel -->
                        @if($isExporting)
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <div class="alert alert-info mb-0">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-file-excel me-2"></i>
                                            <div class="flex-grow-1">
                                                <strong>Export Excel en cours...</strong>
                                                <div class="progress mt-2" style="height: 8px;">
                                                    <div class="progress-bar progress-bar-striped progress-bar-animated bg-success" 
                                                         style="width: {{ $exportProgress }}%"></div>
                                                </div>
                                                <small class="text-muted">{{ $exportProgress }}% terminé</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        <!-- Barre de progression d'export PDF -->
                        @if($isExportingPdf)
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <div class="alert alert-danger mb-0">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-file-pdf me-2"></i>
                                            <div class="flex-grow-1">
                                                <strong>Export PDF en cours...</strong>
                                                <div class="progress mt-2" style="height: 8px;">
                                                    <div class="progress-bar progress-bar-striped progress-bar-animated bg-danger" 
                                                         style="width: {{ $exportPdfProgress }}%"></div>
                                                </div>
                                                <small class="text-muted">{{ $exportPdfProgress }}% terminé</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Tableau hiérarchique avec zoom -->
                    <div class="table-responsive vue-generale-table" style="max-height: 70vh; overflow-y: auto;" id="vueGeneraleTable">
                        @if($isLoading)
                            <div class="text-center py-5">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Chargement...</span>
                                </div>
                                <p class="mt-2">Chargement de la vue générale...</p>
                            </div>
                        @else
                            <table class="table table-bordered table-hover mb-0 vue-generale-hierarchical-table" id="hierarchicalTable">
                                <thead class="table-dark sticky-top">
                                    <tr>
                                        <th style="min-width: 140px; max-width: 160px;" class="text-center sortable" onclick="sortTable(0)">
                                            <i class="fas fa-layer-group me-1"></i>
                                            PILIER
                                            <i class="fas fa-sort ms-1"></i>
                                        </th>
                                        <th style="min-width: 160px; max-width: 180px;" class="text-center sortable" onclick="sortTable(1)">
                                            <i class="fas fa-bullseye me-1"></i>
                                            COMITÉ STRATÉGIQUE (OS)
                                            <i class="fas fa-sort ms-1"></i>
                                        </th>
                                        <th style="min-width: 160px; max-width: 180px;" class="text-center sortable" onclick="sortTable(2)">
                                            <i class="fas fa-compass me-1"></i>
                                            COMITÉ DE PILOTAGE (OSP)
                                            <i class="fas fa-sort ms-1"></i>
                                        </th>
                                        <th style="min-width: 110px; max-width: 130px;" class="text-center sortable" onclick="sortTable(3)">
                                            <i class="fas fa-calendar me-1"></i>
                                            ÉCHÉANCE
                                            <i class="fas fa-sort ms-1"></i>
                                        </th>
                                        <th style="min-width: 110px; max-width: 130px;" class="text-center sortable" onclick="sortTable(4)">
                                            <i class="fas fa-check-circle me-1"></i>
                                            RÉALISATION
                                            <i class="fas fa-sort ms-1"></i>
                                        </th>
                                        <th style="min-width: 110px; max-width: 130px;" class="text-center sortable" onclick="sortTable(5)">
                                            <i class="fas fa-clock me-1"></i>
                                            ÉCART
                                            <i class="fas fa-sort ms-1"></i>
                                        </th>
                                        <th style="min-width: 100px; max-width: 120px;" class="text-center sortable" onclick="sortTable(6)">
                                            <i class="fas fa-percentage me-1"></i>
                                            PROGRESSION
                                            <i class="fas fa-sort ms-1"></i>
                                        </th>
                                    </tr>
                                    <tr class="table-secondary">
                                        <th class="text-center">Code | Libellé | %</th>
                                        <th class="text-center">Code | Libellé | % | Owner</th>
                                        <th class="text-center">Code | Libellé | % | Owner</th>
                                        <th class="text-center">Date limite</th>
                                        <th class="text-center">Date réalisée</th>
                                        <th class="text-center">Délai</th>
                                        <th class="text-center">% Avancement</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($piliers as $pilier)
                                        @php
                                            $pilierRowspan = 0;
                                            foreach($pilier->objectifsStrategiques as $os) {
                                                $pilierRowspan += max($os->objectifsSpecifiques->count(), 1);
                                            }
                                            $pilierRowspan = max($pilierRowspan, 1);
                                        @endphp

                                        @if($pilier->objectifsStrategiques->count() > 0)
                                            @foreach($pilier->objectifsStrategiques as $objectifStrategique)
                                                @php
                                                    $osRowspan = max($objectifStrategique->objectifsSpecifiques->count(), 1);
                                                @endphp

                                                @if($objectifStrategique->objectifsSpecifiques->count() > 0)
                                                    @foreach($objectifStrategique->objectifsSpecifiques as $objectifSpecifique)
                                                        <tr class="hierarchical-row" data-pilier="{{ $pilier->code }}" data-os="{{ $objectifStrategique->code }}" data-osp="{{ $objectifSpecifique->code }}" data-progress="{{ $objectifSpecifique->taux_avancement }}">
                                                            @if($loop->first && $objectifStrategique === $pilier->objectifsStrategiques->first())
                                                                <td class="hierarchical-cell" rowspan="{{ $pilierRowspan }}" data-level="pilier" 
                                                                    style="background-color: {{ $pilier->color }}; color: white; border-left: 4px solid {{ $pilier->color }}; cursor: pointer;" 
                                                                    onclick="openPilierComments({{ $pilier->id }})"
                                                                    title="Cliquer pour ouvrir la discussion">
                                                                    <div class="fw-bold text-bold">{{ $pilier->code }}</div>
                                                                    <div class="text-bold">{{ $pilier->libelle }}</div>
                                                                    <div class="mt-1">
                                                                        <i class="fas fa-comments me-1"></i>
                                                                        <small>Discussion</small>
                                                                    </div>
                                                                    <div class="progress mt-1" style="height: 3px; background: rgba(255,255,255,0.3);">
                                                                        <div class="progress-bar bg-white" 
                                                                             style="width: {{ $pilier->taux_avancement }}%"></div>
                                                                    </div>
                                                                    <small class="text-white-75 text-bold">{{ number_format($pilier->taux_avancement, 0) }}%</small>
                                                                </td>
                                                            @endif

                                                            @if($loop->first)
                                                                <td class="hierarchical-cell" rowspan="{{ $osRowspan }}" data-level="os"
                                                                    style="background-color: {{ $pilier->getHierarchicalColor(1) }}; color: white; border-left: 4px solid {{ $pilier->color }}; cursor: pointer;" 
                                                                    onclick="openObjectifStrategiqueComments({{ $objectifStrategique->id }})"
                                                                    title="Cliquer pour ouvrir la discussion">
                                                                    <div class="fw-bold text-bold">{{ $pilier->code }}.{{ $objectifStrategique->code }}</div>
                                                                    <div class="text-bold">{{ $objectifStrategique->libelle }}</div>
                                                                    <div class="mt-1">
                                                                        <i class="fas fa-comments me-1"></i>
                                                                        <small>Discussion</small>
                                                                    </div>
                                                                    <div class="progress mt-1" style="height: 3px; background: rgba(255,255,255,0.3);">
                                                                        <div class="progress-bar bg-white" 
                                                                             style="width: {{ $objectifStrategique->taux_avancement }}%"></div>
                                                                    </div>
                                                                    <small class="text-white-75 text-bold">{{ number_format($objectifStrategique->taux_avancement, 0) }}%</small>
                                                                    <div class="mt-1">
                                                                        <span class="badge bg-white text-dark text-bold">{{ $objectifStrategique->owner->name ?? 'Non assigné' }}</span>
                                                                    </div>
                                                                </td>
                                                            @endif

                                                            <td class="hierarchical-cell" data-level="osp"
                                                                style="background-color: {{ $pilier->getHierarchicalColor(2) }}; color: white; border-left: 4px solid {{ $pilier->color }}; cursor: pointer;" 
                                                                onclick="openObjectifSpecifiqueComments({{ $objectifSpecifique->id }})"
                                                                title="Cliquer pour ouvrir la discussion">
                                                                <div class="fw-bold text-bold">{{ $pilier->code }}.{{ $objectifStrategique->code }}.{{ $objectifSpecifique->code }}</div>
                                                                <div class="text-bold">{{ $objectifSpecifique->libelle }}</div>
                                                                <div class="mt-1">
                                                                    <i class="fas fa-comments me-1"></i>
                                                                    <small>Discussion</small>
                                                                </div>
                                                                <div class="progress mt-1" style="height: 3px; background: rgba(255,255,255,0.3);">
                                                                    <div class="progress-bar bg-white" 
                                                                         style="width: {{ $objectifSpecifique->taux_avancement }}%"></div>
                                                                </div>
                                                                <small class="text-white-75 text-bold">{{ number_format($objectifSpecifique->taux_avancement, 0) }}%</small>
                                                                <div class="mt-1">
                                                                    <span class="badge bg-white text-dark text-bold">{{ $objectifSpecifique->owner->name ?? 'Non assigné' }}</span>
                                                                </div>
                                                            </td>

                                                            <td class="text-center text-bold">
                                                                <span class="execution-value">{{ $objectifSpecifique->date_echeance ? Carbon\Carbon::parse($objectifSpecifique->date_echeance)->format('d/m/Y') : 'Non définie' }}</span>
                                                            </td>
                                                            <td class="text-center text-bold">
                                                                <span class="execution-value">{{ $objectifSpecifique->date_realisation ? Carbon\Carbon::parse($objectifSpecifique->date_realisation)->format('d/m/Y') : '-' }}</span>
                                                            </td>
                                                            <td class="text-center text-bold">
                                                                @php
                                                                    $ecart = $this->calculateEcart($objectifSpecifique->date_echeance, $objectifSpecifique->date_realisation);
                                                                @endphp
                                                                @if($ecart)
                                                                    <span class="badge bg-{{ $objectifSpecifique->date_realisation ? 'success' : 'warning' }}">
                                                                        {{ $ecart }}
                                                                    </span>
                                                                @else
                                                                    <span class="badge bg-secondary">-</span>
                                                                @endif
                                                            </td>
                                                            <td class="text-center text-bold">
                                                                <span class="badge bg-primary">{{ number_format($objectifSpecifique->taux_avancement, 0) }}%</span>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @else
                                                    {{-- Objectif Stratégique sans Objectifs Spécifiques --}}
                                                    <tr class="hierarchical-row" data-pilier="{{ $pilier->code }}" data-os="{{ $objectifStrategique->code }}" data-progress="{{ $objectifStrategique->taux_avancement }}">
                                                        @if($objectifStrategique === $pilier->objectifsStrategiques->first())
                                                            <td class="hierarchical-cell" rowspan="{{ $pilierRowspan }}" data-level="pilier"
                                                                style="background-color: {{ $pilier->color }}; color: white; border-left: 4px solid {{ $pilier->color }};">
                                                                <div class="fw-bold text-bold">{{ $pilier->code }}</div>
                                                                <div class="text-bold">{{ $pilier->libelle }}</div>
                                                                <div class="progress mt-1" style="height: 3px; background: rgba(255,255,255,0.3);">
                                                                    <div class="progress-bar bg-white" style="width: {{ $pilier->taux_avancement }}%"></div>
                                                                </div>
                                                                <small class="text-white-75 text-bold">{{ number_format($pilier->taux_avancement, 0) }}%</small>
                                                            </td>
                                                        @endif
                                                        <td class="hierarchical-cell" data-level="os"
                                                            style="background-color: {{ $pilier->getHierarchicalColor(1) }}; color: white; border-left: 4px solid {{ $pilier->color }};">
                                                            <div class="fw-bold text-bold">{{ $pilier->code }}.{{ $objectifStrategique->code }}</div>
                                                            <div class="text-bold">{{ $objectifStrategique->libelle }}</div>
                                                            <div class="mt-1">
                                                                <span class="badge bg-white text-dark text-bold">{{ $objectifStrategique->owner->name ?? 'Non assigné' }}</span>
                                                            </div>
                                                        </td>
                                                        <td class="text-center text-muted text-bold" colspan="5">
                                                            Aucun Objectif Spécifique défini
                                                        </td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                        @else
                                            {{-- Pilier sans Objectifs Stratégiques --}}
                                            <tr class="hierarchical-row" data-pilier="{{ $pilier->code }}" data-progress="{{ $pilier->taux_avancement }}">
                                                <td class="hierarchical-cell" data-level="pilier" 
                                                    style="background-color: {{ $pilier->color }}; color: white; border-left: 4px solid {{ $pilier->color }};">
                                                    <div class="fw-bold text-bold">{{ $pilier->code }}</div>
                                                    <div class="text-bold">{{ $pilier->libelle }}</div>
                                                    <div class="progress mt-1" style="height: 3px; background: rgba(255,255,255,0.3);">
                                                        <div class="progress-bar bg-white" style="width: {{ $pilier->taux_avancement }}%"></div>
                                                    </div>
                                                    <small class="text-white-75 text-bold">{{ number_format($pilier->taux_avancement, 0) }}%</small>
                                                </td>
                                                <td class="text-center text-muted text-bold" colspan="6">
                                                    Aucun Objectif Stratégique défini
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>
                </div>

                <!-- Footer du Modal -->
                <div class="modal-footer">
                    <div class="d-flex justify-content-between w-100">
                        <div>
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Total: {{ $piliers->count() }} pilier(s) affiché(s) | 
                                <span id="visibleRows">0</span> lignes visibles
                            </small>
                        </div>
                        <div>
                            <button type="button" class="btn btn-secondary" wire:click="closeModal">
                                <i class="fas fa-times me-1"></i>
                                Fermer
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal-backdrop fade show" style="z-index: 9998;"></div>
    @endif

    <!-- Modal de commentaires des actions -->
    <livewire:action-comments-modal />
    <livewire:hierarchical-comments-modal wire:key="hierarchical-comments-modal" />

    <style>
        /* Import du CSS externe pour la responsivité */
        @import url('{{ asset("css/vue-generale-responsive.css") }}');
        
        /* Styles pour résoudre la superposition de texte et améliorer la responsivité */
        .vue-generale-hierarchical-table {
            min-width: 1200px;
            width: 100%;
            table-layout: fixed;
        }
        
        .vue-generale-hierarchical-table th,
        .vue-generale-hierarchical-table td {
            word-wrap: break-word;
            overflow-wrap: break-word;
            white-space: normal;
            vertical-align: top;
            padding: 8px 6px;
        }
        
        /* Prévenir la superposition de texte */
        .vue-generale-hierarchical-table .hierarchical-cell {
            min-width: 0;
            max-width: none;
            overflow: hidden;
        }
        
        .vue-generale-hierarchical-table .hierarchical-cell div {
            word-wrap: break-word;
            overflow-wrap: break-word;
            line-height: 1.3;
            margin-bottom: 4px;
        }
        
        /* Texte en gras pour tout le contenu du tableau */
        .vue-generale-hierarchical-table .text-bold,
        .vue-generale-hierarchical-table .fw-bold,
        .vue-generale-hierarchical-table td,
        .vue-generale-hierarchical-table th {
            font-weight: bold !important;
        }
        
        /* Responsivité améliorée */
        .vue-generale-table {
            overflow-x: auto !important;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
            width: 100%;
        }
        
        .vue-generale-table::-webkit-scrollbar {
            height: 16px !important;
            width: 16px;
        }
        
        .vue-generale-table::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 6px;
            border: 1px solid #ddd;
        }
        
        .vue-generale-table::-webkit-scrollbar-thumb {
            background: #007bff;
            border-radius: 6px;
            border: 2px solid #f1f1f1;
        }
        
        .vue-generale-table::-webkit-scrollbar-thumb:hover {
            background: #0056b3;
        }
        
        /* Forcer le scroll horizontal sur tous les écrans */
        .vue-generale-table {
            overflow-x: auto !important;
            overflow-y: auto;
        }
        
        /* Assurer que le tableau peut être scrollé horizontalement */
        .vue-generale-hierarchical-table {
            min-width: 1200px !important;
            width: max-content !important;
        }
        
        /* Forcer le scroll horizontal sur tous les écrans */
        .vue-generale-table {
            overflow-x: auto !important;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
        }
        
        /* Améliorer la visibilité du scroll horizontal */
        .vue-generale-table::-webkit-scrollbar {
            height: 16px !important;
            width: 16px;
        }
        
        .vue-generale-table::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 6px;
            border: 1px solid #ddd;
        }
        
        .vue-generale-table::-webkit-scrollbar-thumb {
            background: #007bff;
            border-radius: 6px;
            border: 2px solid #f1f1f1;
        }
        
        .vue-generale-table::-webkit-scrollbar-thumb:hover {
            background: #0056b3;
        }
        
        /* Styles spécifiques pour petits écrans */
        @media (max-width: 768px) {
            .vue-generale-table::-webkit-scrollbar {
                height: 24px !important;
                width: 24px;
            }
            
            .vue-generale-table::-webkit-scrollbar-track {
                background: #e9ecef;
                border: 2px solid #dee2e6;
            }
            
            .vue-generale-table::-webkit-scrollbar-thumb {
                background: #007bff;
                border: 3px solid #e9ecef;
                border-radius: 8px;
            }
        }
        
        .sticky-top {
            position: sticky;
            top: 0;
            z-index: 1020;
        }
        
        .table-responsive::-webkit-scrollbar {
            width: 8px;
        }
        
        .table-responsive::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        .table-responsive::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }
        
        .table-responsive::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
        
        /* Styles pour le zoom */
        .vue-generale-table {
            transition: transform 0.3s ease;
        }
        
        /* Styles pour les cellules hiérarchiques */
        .hierarchical-cell {
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .hierarchical-cell:hover {
            transform: scale(1.02);
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            z-index: 10;
        }
        
        /* Styles pour le tri */
        .sortable {
            cursor: pointer;
            user-select: none;
        }
        
        .sortable:hover {
            background-color: rgba(255,255,255,0.1);
        }
        
        /* Animation pour les lignes */
        .hierarchical-row {
            transition: all 0.3s ease;
        }
        
        .hierarchical-row:hover {
            background-color: rgba(0,123,255,0.05) !important;
            transform: translateX(2px);
        }
        
        /* Styles pour les filtres */
        .filtered-out {
            display: none !important;
        }
        
        /* Styles pour le plein écran */
        .fullscreen-table {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            z-index: 9999;
            background: white;
        }
        
        /* Animation de chargement */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .hierarchical-row {
            animation: fadeInUp 0.5s ease forwards;
        }
        
        /* Styles pour les barres de progression animées */
        .progress-bar {
            transition: width 0.8s ease;
        }
        
        /* Styles pour les badges interactifs */
        .badge {
            transition: all 0.3s ease;
        }
        
        .badge:hover {
            transform: scale(1.1);
        }

        /* Styles pour la section EXÉCUTION */
        .execution-section {
            padding: 8px;
            background-color: #f8f9fa;
            border-radius: 6px;
            border: 1px solid #e9ecef;
        }

        .execution-row {
            display: flex;
            flex-direction: row;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }

        .execution-item {
            display: flex;
            flex-direction: row;
            align-items: center;
            gap: 5px;
            white-space: nowrap;
        }

        .execution-label {
            font-size: 0.75em;
            color: #6c757d;
            font-weight: 600;
        }

        .execution-value {
            font-size: 0.85em;
            font-weight: 500;
            color: #343a40;
        }

        /* Styles pour l'en-tête de la section EXÉCUTION */
        .execution-header {
            display: flex;
            flex-direction: row;
            gap: 15px;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
        }

        .execution-header-item {
            font-size: 0.8em;
            font-weight: 600;
            color: #495057;
            padding: 3px 8px;
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 4px;
            white-space: nowrap;
        }

        /* Responsive adjustments for execution section */
        @media (max-width: 768px) {
            .execution-row {
                gap: 10px;
                flex-wrap: wrap;
            }
            
            .execution-item {
                gap: 3px;
            }
            
            .execution-label {
                font-size: 0.7em;
            }
            
            .execution-value {
                font-size: 0.8em;
            }
        }

        /* Desktop optimizations */
        @media (min-width: 1200px) {
            .execution-row {
                gap: 20px;
            }
            
            /* Optimiser l'affichage sur desktop */
            .hierarchical-cell {
                padding: 10px 8px;
            }
            
            .hierarchical-cell .fw-bold {
                font-size: 0.95em;
                line-height: 1.3;
            }
            
            .hierarchical-cell div:not(.fw-bold) {
                font-size: 0.9em;
                line-height: 1.4;
                margin-bottom: 3px;
            }
            
            .hierarchical-cell .progress {
                max-width: 90%;
                margin: 0 auto;
            }
            
            .hierarchical-cell small {
                font-size: 0.8em;
                margin-top: 3px;
            }
            
            .hierarchical-cell .badge {
                font-size: 0.8em;
                padding: 3px 8px;
                margin-top: 4px;
            }
            
            /* Maximiser l'espace pour la colonne EXÉCUTION */
            .execution-section {
                padding: 10px;
            }
            
            .execution-row {
                gap: 25px;
                justify-content: space-between;
            }
            
            .execution-item {
                gap: 6px;
                flex: 1;
                min-width: 0;
            }
            
            .execution-label {
                font-size: 0.8em;
                white-space: nowrap;
            }
            
            .execution-value {
                font-size: 0.9em;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
        }

        /* Medium screen optimizations */
        @media (min-width: 768px) and (max-width: 1199px) {
            .execution-row {
                gap: 15px;
            }
            
            /* Améliorer l'affichage sur écran moyen */
            .hierarchical-cell {
                padding: 6px 4px;
            }
            
            .hierarchical-cell .fw-bold {
                font-size: 0.85em;
                line-height: 1.2;
            }
            
            .hierarchical-cell div:not(.fw-bold) {
                font-size: 0.8em;
                line-height: 1.3;
                margin-bottom: 2px;
            }
            
            .hierarchical-cell .progress {
                max-width: 85%;
                margin: 0 auto;
            }
            
            .hierarchical-cell small {
                font-size: 0.7em;
                display: block;
                margin-top: 2px;
            }
            
            .hierarchical-cell .badge {
                font-size: 0.7em;
                padding: 2px 6px;
                margin-top: 3px;
            }
            
            /* Optimiser l'espacement dans la colonne EXÉCUTION */
            .execution-section {
                padding: 6px;
            }
            
            .execution-row {
                gap: 12px;
            }
            
            .execution-item {
                gap: 4px;
            }
            
            .execution-label {
                font-size: 0.7em;
            }
            
            .execution-value {
                font-size: 0.8em;
            }
        }

        /* Responsive table improvements */
        @media (max-width: 1200px) {
            .table-responsive {
                font-size: 0.9em;
            }
            
            .hierarchical-cell {
                padding: 8px 6px;
            }
            
            .hierarchical-cell .fw-bold {
                font-size: 0.9em;
            }
            
            .hierarchical-cell small {
                font-size: 0.75em;
            }
            
            /* Réduire la largeur des barres de progression sur écran moyen */
            .hierarchical-cell .progress {
                max-width: 80%;
                margin: 0 auto;
            }
            
            /* Améliorer la responsivité sur écrans moyens */
            .vue-generale-hierarchical-table {
                min-width: 1000px;
            }
            
            .vue-generale-table {
                overflow-x: auto !important;
            }
        }
        
        /* Optimisations pour écrans moyens (800px-1100px) */
        @media (min-width: 800px) and (max-width: 1100px) {
            .vue-generale-hierarchical-table {
                min-width: 900px !important;
            }
            
            .vue-generale-table {
                overflow-x: auto !important;
                overflow-y: auto;
            }
            
            .hierarchical-cell {
                padding: 6px 4px;
            }
            
            .hierarchical-cell div {
                font-size: 0.85em;
                line-height: 1.2;
            }
            
            .hierarchical-cell small {
                font-size: 0.7em;
            }
        }
        
        /* Styles pour le mode zoom out (largeur pleine) */
        .vue-generale-table.zoom-out {
            width: 100vw !important;
            min-width: 100vw !important;
            max-width: none !important;
        }
        
        .vue-generale-table.zoom-out #hierarchicalTable {
            width: 100% !important;
            table-layout: auto !important;
        }
        
        .vue-generale-table.zoom-out .table-responsive {
            width: 100% !important;
            max-width: none !important;
            overflow-x: visible !important;
        }
        
        /* Optimiser l'affichage des colonnes en mode zoom out */
        .vue-generale-table.zoom-out th,
        .vue-generale-table.zoom-out td {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        @media (max-width: 768px) {
            .table-responsive {
                font-size: 0.8em;
            }
            
            .hierarchical-cell {
                padding: 6px 4px;
            }
            
            .hierarchical-cell .fw-bold {
                font-size: 0.8em;
            }
            
            .hierarchical-cell small {
                font-size: 0.7em;
            }
            
            .badge {
                font-size: 0.7em;
                padding: 2px 4px;
            }
            
            .progress {
                height: 3px !important;
                max-width: 70% !important;
                margin: 0 auto !important;
            }
            
            .modal-dialog {
                margin: 0;
                max-width: 100%;
                height: 100%;
            }
            
            .modal-content {
                border-radius: 0;
                height: 100%;
            }
        }

        /* Horizontal scroll improvements */
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        
        /* Optimiser la largeur du tableau pour utiliser tout l'espace disponible */
        #hierarchicalTable {
            min-width: 1200px;
            width: 100%;
            table-layout: fixed;
        }
        
        /* S'assurer que la colonne EXÉCUTION utilise tout l'espace disponible */
        #hierarchicalTable th:last-child,
        #hierarchicalTable td:last-child {
            min-width: 400px;
        }
        
        /* Optimiser l'espacement des cellules */
        .hierarchical-cell {
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        
        /* Forcer le tableau à utiliser toute la largeur disponible */
        .vue-generale-table {
            width: 100% !important;
            max-width: none !important;
        }
        
        /* Ajuster la largeur du conteneur du tableau selon le zoom */
        .vue-generale-table-container {
            width: 100%;
            overflow-x: auto;
        }

        /* Better table cell spacing */
        .table th,
        .table td {
            vertical-align: top;
            white-space: nowrap;
        }

        /* Improved table header readability */
        .table-secondary th {
            background-color: #e9ecef !important;
            color: #495057 !important;
            font-weight: 600;
            border-bottom: 2px solid #dee2e6;
        }

        /* Better visual separation for execution section */
        .execution-section {
            background-color: #f8f9fa;
            border-radius: 6px;
            padding: 8px;
            border: 1px solid #e9ecef;
        }

        .execution-item:last-child {
            border-bottom: none;
        }

        /* Indicateur visuel pour les actions sans sous-actions */
        .hierarchical-row:has(.execution-empty) {
            background-color: rgba(248, 249, 250, 0.5) !important;
        }

        .hierarchical-row:has(.execution-empty):hover {
            background-color: rgba(248, 249, 250, 0.8) !important;
        }

        /* Styles simples pour la responsivité de la table */
        .table-responsive {
            overflow-x: auto;
            overflow-y: auto;
        }

        /* Optimisation pour écrans moyens */
        @media (min-width: 768px) and (max-width: 1199px) {
            .table {
                min-width: 1000px;
            }
            
            .execution-section {
                min-width: 180px;
            }
        }
        
        /* Optimisations supplémentaires pour la responsivité et la superposition */
        @media (max-width: 1200px) {
            .vue-generale-hierarchical-table {
                min-width: 1000px !important;
            }
            
            .vue-generale-table {
                overflow-x: auto !important;
            }
            
            .hierarchical-cell div {
                font-size: 0.9em;
                line-height: 1.3;
            }
        }
        
        @media (max-width: 900px) {
            .vue-generale-hierarchical-table {
                min-width: 800px !important;
            }
            
            .hierarchical-cell div {
                font-size: 0.85em;
                line-height: 1.2;
            }
            
            .hierarchical-cell small {
                font-size: 0.7em;
            }
        }
        
        @media (max-width: 768px) {
            .vue-generale-hierarchical-table {
                min-width: 700px !important;
            }
            
            .hierarchical-cell div {
                font-size: 0.8em;
                line-height: 1.1;
            }
            
            .hierarchical-cell small {
                font-size: 0.65em;
            }
        }
        
        /* Prévenir la superposition de texte sur tous les écrans */
        .vue-generale-hierarchical-table th,
        .vue-generale-hierarchical-table td {
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .vue-generale-hierarchical-table .hierarchical-cell {
            overflow: hidden;
        }
        
        .vue-generale-hierarchical-table .hierarchical-cell div {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        
        /* Supprimer le hover sur les barres de progression et owners */
        .vue-generale-hierarchical-table .hierarchical-cell div:hover {
            /* Pas de changement au hover */
        }
        
        /* Augmenter la hauteur des barres de progression à 10px */
        .vue-generale-hierarchical-table .progress {
            height: 10px !important;
        }
        
        /* Réduire la largeur de la colonne progression */
        .vue-generale-hierarchical-table th:last-child,
        .vue-generale-hierarchical-table td:last-child {
            min-width: 100px !important;
            max-width: 120px !important;
        }

        /* Optimisation pour petits écrans */
        @media (max-width: 767px) {
            .table {
                min-width: 800px;
            }
            
            .execution-section {
                min-width: 150px;
            }
        }
        
        /* Forcer le scroll horizontal sur petits écrans */
        .vue-generale-table {
            overflow-x: auto !important;
        }
        
        .vue-generale-hierarchical-table {
            min-width: 1200px !important;
            width: max-content !important;
        }
        
        /* Personnalisation des scrollbars */
        .vue-generale-table::-webkit-scrollbar {
            height: 12px;
        }
        
        .vue-generale-table::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 6px;
        }
        
        .vue-generale-table::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 6px;
        }
        
        .vue-generale-table::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
        
        /* Scrollbar pour Firefox */
        .vue-generale-table {
            scrollbar-width: thin;
            scrollbar-color: #888 #f1f1f1;
        }
        
        /* Adaptation de la hauteur des scrollbars sur petits écrans */
        @media (max-width: 768px) {
            .vue-generale-table::-webkit-scrollbar {
                height: 8px;
            }
        }
    </style>

    <script>
        let currentZoom = 100;
        let currentSortColumn = -1;
        let currentSortDirection = 'asc';
        let isFullscreen = false;
        
        // Fonction de zoom
        function zoomIn() {
            if (currentZoom < 200) {
                currentZoom += 25;
                updateZoom();
            }
        }
        
        function zoomOut() {
            if (currentZoom > 50) {
                currentZoom -= 25;
                updateZoom();
            }
        }
        
        function resetZoom() {
            currentZoom = 100;
            updateZoom();
        }
        
        function updateZoom() {
            const table = document.getElementById('vueGeneraleTable');
            const zoomLevel = document.getElementById('zoomLevel');
            
            table.style.transform = `scale(${currentZoom / 100})`;
            table.style.transformOrigin = 'top left';
            zoomLevel.textContent = currentZoom + '%';
            
            // Ajuster la largeur du tableau selon le zoom
            if (currentZoom <= 75) {
                // Zoom out : utiliser toute la largeur disponible
                table.style.width = '100vw';
                table.style.minWidth = '100vw';
                table.style.maxWidth = 'none';
                table.classList.add('zoom-out');
                
                // Ajuster les colonnes pour utiliser tout l'espace
                const headers = table.querySelectorAll('thead th');
                const totalColumns = headers.length;
                const baseWidth = 100 / totalColumns;
                
                headers.forEach((header, index) => {
                    if (index === totalColumns - 1) {
                        // Dernière colonne (EXÉCUTION) : plus large
                        header.style.width = `${baseWidth + 10}%`;
                    } else if (index === 0) {
                        // Première colonne (PILIER) : plus étroite
                        header.style.width = `${baseWidth - 2}%`;
                    } else {
                        // Colonnes intermédiaires : largeur équilibrée
                        header.style.width = `${baseWidth}%`;
                    }
                });
            } else {
                // Zoom normal ou zoom in : largeur standard
                table.style.width = '100%';
                table.style.minWidth = '1200px';
                table.style.maxWidth = 'none';
                table.classList.remove('zoom-out');
                
                // Restaurer les largeurs originales des colonnes
                const headers = table.querySelectorAll('thead th');
                headers[0].style.width = '10%';  // PILIER
                headers[1].style.width = '12%';  // OBJECTIF STRATÉGIQUE
                headers[2].style.width = '12%';  // COMITÉ DE PILOTAGE
                headers[3].style.width = '12%';  // ACTIONS
                headers[4].style.width = '13%';  // SOUS-ACTIONS
                headers[5].style.width = '10%';  // ÉCHÉANCE
                headers[6].style.width = '10%';  // RÉALISATION
                headers[7].style.width = '10%';  // ÉCART
                headers[8].style.width = '11%';  // PROGRESSION
            }
            
            // Ajuster la hauteur du conteneur
            const container = table.parentElement;
            container.style.height = `${70 * (currentZoom / 100)}vh`;
        }
        
        // Fonction de tri
        function sortTable(columnIndex) {
            const table = document.getElementById('hierarchicalTable');
            const tbody = table.querySelector('tbody');
            const rows = Array.from(tbody.querySelectorAll('tr'));
            
            // Changer la direction de tri
            if (currentSortColumn === columnIndex) {
                currentSortDirection = currentSortDirection === 'asc' ? 'desc' : 'asc';
            } else {
                currentSortColumn = columnIndex;
                currentSortDirection = 'asc';
            }
            
            // Mettre à jour les icônes de tri
            updateSortIcons(columnIndex);
            
            // Trier les lignes
            rows.sort((a, b) => {
                const aValue = getCellValue(a, columnIndex);
                const bValue = getCellValue(b, columnIndex);
                
                if (currentSortDirection === 'asc') {
                    return aValue.localeCompare(bValue);
                } else {
                    return bValue.localeCompare(aValue);
                }
            });
            
            // Réorganiser les lignes
            rows.forEach(row => tbody.appendChild(row));
        }
        
        function getCellValue(row, columnIndex) {
            const cell = row.cells[columnIndex];
            if (!cell) return '';
            
            // Extraire le texte de la cellule
            return cell.textContent.trim();
        }
        
        function updateSortIcons(activeColumn) {
            const headers = document.querySelectorAll('.sortable i.fa-sort');
            headers.forEach((icon, index) => {
                if (index === activeColumn) {
                    icon.className = currentSortDirection === 'asc' ? 'fas fa-sort-up' : 'fas fa-sort-down';
                } else {
                    icon.className = 'fas fa-sort';
                }
            });
        }
        
        // Fonctions de filtrage
        function filterByProgress(type) {
            const rows = document.querySelectorAll('.hierarchical-row');
            
            rows.forEach(row => {
                const progress = parseFloat(row.dataset.progress) || 0;
                let show = true;
                
                switch(type) {
                    case 'completed':
                        show = progress === 100;
                        break;
                    case 'in-progress':
                        show = progress >= 25 && progress <= 75;
                        break;
                    case 'not-started':
                        show = progress === 0;
                        break;
                    default:
                        show = true;
                }
                
                if (show) {
                    row.classList.remove('filtered-out');
                } else {
                    row.classList.add('filtered-out');
                }
            });
            
            updateVisibleRows();
        }
        
        function filterByOwner() {
            const owner = prompt('Entrez le nom du propriétaire à filtrer:');
            if (!owner) return;
            
            const rows = document.querySelectorAll('.hierarchical-row');
            
            rows.forEach(row => {
                const badges = row.querySelectorAll('.badge');
                let hasOwner = false;
                
                badges.forEach(badge => {
                    if (badge.textContent.toLowerCase().includes(owner.toLowerCase())) {
                        hasOwner = true;
                    }
                });
                
                if (hasOwner) {
                    row.classList.remove('filtered-out');
                } else {
                    row.classList.add('filtered-out');
                }
            });
            
            updateVisibleRows();
        }
        
        // Fonction d'export Excel
        function exportToExcel() {
            const table = document.getElementById('hierarchicalTable');
            const rows = Array.from(table.querySelectorAll('tr'));
            
            let csv = '';
            
            rows.forEach(row => {
                const cells = Array.from(row.querySelectorAll('th, td'));
                const rowData = cells.map(cell => {
                    // Nettoyer le contenu HTML et extraire le texte
                    const text = cell.textContent.replace(/\s+/g, ' ').trim();
                    return `"${text}"`;
                });
                csv += rowData.join(',') + '\n';
            });
            
            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement('a');
            const url = URL.createObjectURL(blob);
            link.setAttribute('href', url);
            link.setAttribute('download', 'vue_generale_hierarchique.csv');
            link.style.visibility = 'hidden';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }
        
        // Fonction plein écran
        function toggleFullscreen() {
            const table = document.getElementById('vueGeneraleTable');
            
            if (!isFullscreen) {
                table.classList.add('fullscreen-table');
                isFullscreen = true;
            } else {
                table.classList.remove('fullscreen-table');
                isFullscreen = false;
            }
        }
        
        // Fonction de mise à jour du nombre de lignes visibles
        function updateVisibleRows() {
            const visibleRows = document.querySelectorAll('.hierarchical-row:not(.filtered-out)').length;
            const visibleRowsElement = document.getElementById('visibleRows');
            if (visibleRowsElement) {
                visibleRowsElement.textContent = visibleRows;
            }
        }
        
        // Recherche en temps réel
        document.addEventListener('livewire:init', () => {
            const searchInput = document.getElementById('searchInput');
            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    const searchTerm = this.value.toLowerCase();
                    const rows = document.querySelectorAll('.hierarchical-row');
                    
                    rows.forEach(row => {
                        const text = row.textContent.toLowerCase();
                        if (text.includes(searchTerm)) {
                            row.classList.remove('filtered-out');
                        } else {
                            row.classList.add('filtered-out');
                        }
                    });
                    
                    updateVisibleRows();
                });
            }
        });
        
        // Initialisation
        document.addEventListener('DOMContentLoaded', function() {
            updateVisibleRows();
            
            // Ajouter des événements de clic pour les cellules hiérarchiques
            document.querySelectorAll('.hierarchical-cell').forEach(cell => {
                cell.addEventListener('click', function() {
                    const level = this.dataset.level;
                    console.log(`Cellule ${level} cliquée:`, this.textContent.trim());
                    
                    // Ajouter un effet visuel temporaire
                    this.style.transform = 'scale(1.05)';
                    setTimeout(() => {
                        this.style.transform = '';
                    }, 200);
                });
            });
        });
        
        // Raccourcis clavier
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey || e.metaKey) {
                switch(e.key) {
                    case '=':
                    case '+':
                        e.preventDefault();
                        zoomIn();
                        break;
                    case '-':
                        e.preventDefault();
                        zoomOut();
                        break;
                    case '0':
                        e.preventDefault();
                        resetZoom();
                        break;
                    case 'f':
                        e.preventDefault();
                        document.getElementById('searchInput').focus();
                        break;
                }
            }
        });

        // Fonction pour ouvrir le modal de commentaires (ancien système pour les actions)
        function openActionComments(actionId) {
            console.log('🔍 [DEBUG] Ouverture du modal de commentaires pour l\'action:', actionId);
            if (typeof Livewire !== 'undefined') {
                Livewire.dispatch('openActionCommentsModal', { actionId: actionId });
            } else {
                console.error('❌ [ERROR] Livewire not initialized');
                alert('Erreur: Livewire n\'est pas initialisé');
            }
        }

        // ========================================
        // FONCTIONS POUR LES COMMENTAIRES HIÉRARCHIQUES
        // ========================================
        
        /**
         * Fonction pour ouvrir le modal de commentaires hiérarchiques
         * @param {string} elementType - Type d'élément (pilier, objectif_strategique, objectif_specifique, action, sous_action)
         * @param {number} elementId - ID de l'élément
         */
        function openHierarchicalComments(elementType, elementId) {
            console.log('🔍 [DEBUG] Ouverture du modal de commentaires hiérarchiques:', elementType, elementId);
            if (typeof Livewire !== 'undefined') {
                Livewire.dispatch('openHierarchicalCommentsModal', { 
                    elementType: elementType, 
                    elementId: elementId 
                });
            } else {
                console.error('❌ [ERROR] Livewire not initialized');
                alert('Erreur: Livewire n\'est pas initialisé');
            }
        }

        // Fonctions spécifiques pour chaque type d'élément
        function openPilierComments(pilierId) {
            openHierarchicalComments('pilier', pilierId);
        }

        function openObjectifStrategiqueComments(osId) {
            openHierarchicalComments('objectif_strategique', osId);
        }

        function openObjectifSpecifiqueComments(ospId) {
            openHierarchicalComments('objectif_specifique', ospId);
        }

        function openActionCommentsHierarchical(actionId) {
            openHierarchicalComments('action', actionId);
        }

        function openSousActionComments(sousActionId) {
            openHierarchicalComments('sous_action', sousActionId);
        }

        // ========================================
        // FIN FONCTIONS COMMENTAIRES HIÉRARCHIQUES
        // ========================================
        
        // Gestion du téléchargement Excel et PDF
        document.addEventListener('livewire:init', () => {
            console.log('🚀 [LIVEWIRE] Initialisation des événements de téléchargement');
            
            // Gestion du téléchargement Excel
            Livewire.on('downloadExcelFile', (data) => {
                console.log('📥 [EXCEL] Événement reçu:', data);
                
                try {
                    const link = document.createElement('a');
                    link.href = '/download-excel/' + encodeURIComponent(data.filename);
                    link.download = data.filename;
                    link.style.display = 'none';
                    
                    console.log('🔗 [EXCEL] Création du lien:', link.href);
                    
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                    
                    console.log('✅ [EXCEL] Téléchargement déclenché');
                    
                    // Notification de succès
                    if (typeof showToast === 'function') {
                        showToast('success', 'Fichier Excel généré avec succès !');
                    } else {
                        alert('Fichier Excel généré avec succès !');
                    }
                    
                } catch (error) {
                    console.error('❌ [EXCEL] Erreur lors du téléchargement:', error);
                    alert('Erreur lors du téléchargement Excel: ' + error.message);
                }
            });
            
            // Gestion du téléchargement PDF
            Livewire.on('downloadPdfFile', (data) => {
                console.log('📥 [PDF] Événement reçu:', data);
                
                try {
                    const link = document.createElement('a');
                    link.href = '/download-pdf/' + encodeURIComponent(data.filename);
                    link.download = data.filename;
                    link.style.display = 'none';
                    
                    console.log('🔗 [PDF] Création du lien:', link.href);
                    
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                    
                    console.log('✅ [PDF] Téléchargement déclenché');
                    
                    // Notification de succès
                    if (typeof showToast === 'function') {
                        showToast('success', 'Fichier PDF généré avec succès !');
                    } else {
                        alert('Fichier PDF généré avec succès !');
                    }
                    
                } catch (error) {
                    console.error('❌ [PDF] Erreur lors du téléchargement:', error);
                    alert('Erreur lors du téléchargement PDF: ' + error.message);
                }
            });
            
            // Gestionnaire de téléchargement forcé
            Livewire.on('forceDownload', (data) => {
                console.log('🚀 [FORCE-DOWNLOAD] Téléchargement forcé:', data);
                
                try {
                    // Créer et déclencher le téléchargement immédiatement
                    window.open(data.url, '_blank');
                    
                    // Alternative avec création de lien
                    const link = document.createElement('a');
                    link.href = data.url;
                    link.download = data.filename;
                    link.style.display = 'none';
                    
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                    
                    console.log('✅ [FORCE-DOWNLOAD] Téléchargement forcé déclenché');
                    
                    // Notification de succès
                    if (typeof showToast === 'function') {
                        showToast('success', `Fichier ${data.type.toUpperCase()} généré avec succès !`);
                    } else {
                        alert(`Fichier ${data.type.toUpperCase()} généré avec succès !`);
                    }
                    
                } catch (error) {
                    console.error('❌ [FORCE-DOWNLOAD] Erreur:', error);
                    alert('Erreur lors du téléchargement: ' + error.message);
                }
            });
            
            console.log('✅ [LIVEWIRE] Événements de téléchargement configurés');
        });
                // Créer un lien de téléchargement temporaire
                const link = document.createElement('a');
                link.href = '/download-excel/' + encodeURIComponent(data.filename);
                link.download = data.filename;
                link.style.display = 'none';
                
                // Ajouter au DOM et cliquer
                document.body.appendChild(link);
                link.click();
                
                // Nettoyer
                document.body.removeChild(link);
                
                // Afficher un message de succès
                if (typeof showToast === 'function') {
                    showToast('success', 'Fichier Excel généré avec succès !');
                }
            });
        });
    </script>
</div> 