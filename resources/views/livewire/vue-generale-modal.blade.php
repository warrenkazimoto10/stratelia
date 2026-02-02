<div>
    @if($showModal)
    <div class="modal fade show" style="display: block; z-index: 9999;" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content border-0">
                <!-- Header du Modal Premium -->
                <div class="modal-header shadow-sm border-0 py-2 py-md-3" style="background: linear-gradient(135deg, #1e293b 0%, #334155 100%); color: white;">
                    <div class="d-flex align-items-center flex-wrap">
                        <div class="bg-white bg-opacity-10 p-2 p-md-3 rounded-4 me-2 me-md-3">
                            <i class="fas fa-chart-line fs-4 fs-md-3"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="modal-title fw-bold mb-0 small">Vue Générale Hiérarchique</h5>
                            <small class="text-white text-opacity-75 d-none d-md-inline">Vue d'ensemble interactive de la stratégie et de son avancement</small>
                        </div>
                        <button type="button" class="btn-close btn-close-white ms-auto" wire:click="closeModal" aria-label="Fermer"></button>
                    </div>
                </div>

                <!-- Corps du Modal -->
                <div class="modal-body p-0" style="background: #f8fafc;">
                    <!-- Barre d'outils et Stats -->
                    <div class="p-3 p-md-4 bg-white border-bottom shadow-sm">
                        <div class="row g-3 g-md-4 align-items-center">
                            <!-- Recherche -->
                            <div class="col-12 col-xl-4">
                                <div class="search-box position-relative">
                                    <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-secondary"></i>
                                    <input type="text" 
                                           class="form-control rounded-pill border-0 bg-light ps-5 py-2 py-md-3 shadow-none" 
                                           placeholder="Rechercher un pilier, un objectif..."
                                           wire:model.live.debounce.300ms="searchTerm">
                                </div>
                            </div>
                            
                            <!-- Statistiques Express -->
                            <div class="col-12 col-xl-5">
                                <div class="d-flex justify-content-center gap-3 gap-md-4 text-center flex-wrap">
                                    <div class="stat-item border-end pe-3 pe-md-4">
                                        <div class="h4 h5-md fw-bold mb-0 text-primary">{{ $filteredPiliers->count() }}</div>
                                        <small class="text-secondary text-uppercase fw-bold" style="font-size: 0.65rem;">Piliers</small>
                                    </div>
                                    <div class="stat-item border-end pe-3 pe-md-4">
                                        <div class="h4 h5-md fw-bold mb-0 text-info">{{ $filteredPiliers->sum(function($p) { return $p->objectifsStrategiques->count(); }) }}</div>
                                        <small class="text-secondary text-uppercase fw-bold" style="font-size: 0.65rem;">OS</small>
                                    </div>
                                    <div class="stat-item">
                                        <div class="h4 h5-md fw-bold mb-0 text-success">{{ $filteredPiliers->sum(function($p) { return $p->objectifsStrategiques->sum(function($os) { return $os->objectifsSpecifiques->count(); }); }) }}</div>
                                        <small class="text-secondary text-uppercase fw-bold" style="font-size: 0.65rem;">OSP</small>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Actions d'export -->
                            <div class="col-12 col-xl-3 text-center text-xl-end">
                                <div class="btn-group shadow-sm rounded-pill overflow-hidden w-100 w-xl-auto">
                                    <button type="button" 
                                            class="btn btn-white border-end px-3 px-md-4 py-2 py-md-3" 
                                            wire:click="exportToExcel" 
                                            wire:loading.attr="disabled"
                                            wire:target="exportToExcel">
                                        <i class="fas fa-file-excel text-success me-2"></i>
                                        <span class="d-none d-sm-inline">Excel</span>
                                        <span wire:loading wire:target="exportToExcel" class="spinner-border spinner-border-sm ms-2"></span>
                                    </button>
                                    <button type="button" 
                                            class="btn btn-white px-3 px-md-4 py-2 py-md-3" 
                                            wire:click="exportToPdf" 
                                            wire:loading.attr="disabled"
                                            wire:target="exportToPdf">
                                        <i class="fas fa-file-pdf text-danger me-2"></i>
                                        <span class="d-none d-sm-inline">PDF</span>
                                        <span wire:loading wire:target="exportToPdf" class="spinner-border spinner-border-sm ms-2"></span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tableau Hiérarchique -->
                    <div class="table-responsive p-2 p-md-4" style="max-height: calc(100vh - 200px); overflow-y: auto;">
                        @if($isLoading)
                            <div class="d-flex flex-column align-items-center justify-content-center py-5">
                                <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;"></div>
                                <p class="mt-3 fs-5 fw-bold text-secondary">Préparation des données stratégiques...</p>
                            </div>
                        @elseif($filteredPiliers->isEmpty())
                            <div class="text-center py-5">
                                <i class="fas fa-inbox text-muted mb-3" style="font-size: 4rem; opacity: 0.3;"></i>
                                <p class="text-muted fs-5 fw-semibold">Aucun résultat trouvé</p>
                                <p class="text-muted small">Essayez de modifier vos critères de recherche</p>
                            </div>
                        @else
                            <table class="table table-bordered align-middle bg-white rounded-4 shadow-sm overflow-hidden mb-0" id="hierarchicalTable">
                                <thead class="table-dark">
                                    <tr style="background: #1e293b;">
                                        <th class="py-3 py-md-4 px-2 px-md-4 text-center border-0" style="width: 18%; font-size: 0.7rem;">PILIER</th>
                                        <th class="py-3 py-md-4 px-2 px-md-4 text-center border-0" style="width: 24%; font-size: 0.7rem;">OBJECTIF STRATÉGIQUE (OS)</th>
                                        <th class="py-3 py-md-4 px-2 px-md-4 text-center border-0" style="width: 33%; font-size: 0.7rem;">OBJECTIF SPÉCIFIQUE (OSP) &amp; AVANCEMENT</th>
                                        <th class="py-3 py-md-4 px-2 text-center border-0" style="width: 25%; font-size: 0.7rem;">ÉCHÉANCE / DATE DE RÉALISATION</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($filteredPiliers as $pilier)
                                        @php
                                            $pilierRowspan = max($pilier->objectifsStrategiques->sum(function($os) { 
                                                return max($os->objectifsSpecifiques->count(), 1); 
                                            }), 1);
                                            $baseColor = $pilier->color;
                                        @endphp

                                        @if($pilier->objectifsStrategiques->count() > 0)
                                            @foreach($pilier->objectifsStrategiques as $os)
                                                @php
                                                    $osRowspan = max($os->objectifsSpecifiques->count(), 1);
                                                    $osColor = $pilier->getHierarchicalColor(1);
                                                @endphp

                                                @if($os->objectifsSpecifiques->count() > 0)
                                                    @foreach($os->objectifsSpecifiques as $osp)
                                                        @php
                                                            $ospColor = $pilier->getHierarchicalColor(2);
                                                            $pilierBg = $pilier->getHierarchicalBackground('pilier');
                                                            $osBg = $pilier->getHierarchicalBackground('os');
                                                            $ospBg = $pilier->getHierarchicalBackground('osp');
                                                            $echeanceBg = $pilier->getHierarchicalBackground('echeance');
                                                        @endphp
                                                        <tr class="transition-all hover-bg-light hierarchical-row" style="background: linear-gradient(to right, {{ $pilierBg }} 0%, {{ $pilierBg }} 18%, {{ $osBg }} 18%, {{ $osBg }} 42%, {{ $ospBg }} 42%, {{ $ospBg }} 75%, {{ $echeanceBg }} 75%, {{ $echeanceBg }} 100%); position: relative;">
                                                            @if($loop->parent->first && $loop->first)
                                                                <td class="p-2 p-md-4 border-0 align-top" rowspan="{{ $pilierRowspan }}" style="border-left: 6px solid {{ $baseColor }} !important; background: {{ $pilierBg }};">
                                                                    <div class="p-2 p-md-4" style="height: 100%;">
                                                                    <span class="badge mb-2 d-inline-block px-2 px-md-3 py-1 py-md-2 rounded-3 fw-bold shadow-sm" style="background: {{ $baseColor }}; color: {{ $pilier->getTextColor($baseColor) }}; font-size: 0.75rem;">
                                                                            {{ $pilier->code }}
                                                                        </span>
                                                                        <h6 class="fw-bold text-dark lh-base mb-2 mb-md-3" style="font-size: 0.85rem; white-space: normal; word-break: break-word;">{{ $pilier->libelle }}</h6>
                                                                        <div class="progress rounded-pill shadow-inner mb-2" style="height: 5px; background: rgba(255,255,255,0.7);">
                                                                            <div class="progress-bar rounded-pill" style="width: {{ max(0, $pilier->taux_avancement) }}%; background: {{ $baseColor }}; min-width: {{ $pilier->taux_avancement > 0 ? '2px' : '0' }};"></div>
                                                                        </div>
                                                                        <small class="fw-bold" style="color: {{ $baseColor }}; font-size: 0.7rem;">{{ number_format($pilier->taux_avancement, 1) }}%</small>
                                                                    </div>
                                                                </td>
                                                            @endif

                                                            @if($loop->first)
                                                                <td class="p-2 p-md-4 border-0 align-top" rowspan="{{ $osRowspan }}" style="background: {{ $osBg }}; border-left: 2px solid {{ $osColor }}40;">
                                                                    <div class="p-2 p-md-4" style="height: 100%;">
                                                                        <span class="badge mb-2 px-2 py-1 rounded-2 fw-bold" style="background: {{ $osColor }}15; color: {{ $osColor }}; border: 1px solid {{ $osColor }}30; font-size: 0.7rem;">
                                                                            {{ $pilier->code }}.{{ $os->code }}
                                                                        </span>
                                                                        <h6 class="fw-bold text-dark lh-base mb-2 small" style="font-size: 0.8rem; white-space: normal; word-break: break-word;">{{ $os->libelle }}</h6>
                                                                        <div class="d-flex align-items-center gap-2 mb-2 mb-md-3">
                                                                            <i class="fas fa-user-circle text-secondary" style="font-size: 0.7rem;"></i>
                                                                            <small class="text-secondary fw-medium" style="font-size: 0.7rem;">{{ $os->owner->display_name ?? 'N/A' }}</small>
                                                                        </div>
                                                                        <div class="progress rounded-pill mb-1" style="height: 4px; background: rgba(255,255,255,0.7);">
                                                                            <div class="progress-bar" style="width: {{ max(0, $os->taux_avancement) }}%; background: {{ $osColor }}; min-width: {{ $os->taux_avancement > 0 ? '2px' : '0' }};"></div>
                                                                        </div>
                                                                        <small class="fw-bold" style="font-size: 0.7rem; color: {{ $osColor }};">{{ number_format($os->taux_avancement, 1) }}%</small>
                                                                    </div>
                                                                </td>
                                                            @endif

                                                            <td class="p-2 p-md-4 border-0 border-start border-light align-top" style="background: {{ $ospBg }};">
                                                                <div class="d-flex align-items-start gap-2 flex-wrap">
                                                                    <span class="badge fw-bold" style="background: {{ $ospColor }}10; color: {{ $ospColor }}; font-size: 0.65rem;">
                                                                        {{ $pilier->code }}.{{ $os->code }}.{{ $osp->code }}
                                                                    </span>
                                                                    <div class="fw-medium text-dark small" style="font-size: 0.75rem; white-space: normal; word-break: break-word;">{{ $osp->libelle }}</div>
                                                                </div>
                                                                <div class="mt-2 mt-md-3 pt-2 border-top border-light d-flex align-items-center gap-2">
                                                                    <div class="avatar-circle-sm d-flex align-items-center justify-content-center text-secondary bg-light border" style="width: 20px; height: 20px; border-radius: 50%;">
                                                                        <i class="fas fa-user-circle" style="font-size: 0.6rem;"></i>
                                                                    </div>
                                                                    <small class="text-secondary fw-semibold" style="font-size: 0.65rem;">{{ $osp->owner->display_name ?? 'Non assigné' }}</small>
                                                                </div>
                                                                {{-- Progression déplacée dans la colonne OSP --}}
                                                                <div class="mt-2 mt-md-3 pt-2 border-top border-light">
                                                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                                                        <span class="fw-bold" style="font-size: 0.7rem; color: #1e293b;">{{ number_format($osp->taux_avancement, 0) }}%</span>
                                                                        <i class="fas {{ $osp->taux_avancement >= 100 ? 'fa-check-circle text-success' : ($osp->taux_avancement >= 99 ? 'fa-hourglass-half text-warning' : 'fa-clock text-warning') }}" style="font-size: 0.75rem;"></i>
                                                                    </div>
                                                                    <div class="progress rounded-pill shadow-inner" style="height: 5px; background: rgba(255,255,255,0.5);">
                                                                        <div class="progress-bar rounded-pill shadow-sm" style="width: {{ max(0, $osp->taux_avancement) }}%; background: {{ $baseColor }}; min-width: {{ $osp->taux_avancement > 0 ? '2px' : '0' }};"></div>
                                                                    </div>
                                                                </div>
                                                            </td>

                                                            <td class="p-2 p-md-4 border-0 border-start border-light text-center" style="background: {{ $echeanceBg }};">
                                                                @php
                                                                    $etatDelai = null;
                                                                    if ($osp->date_echeance) {
                                                                        $echeance = \Carbon\Carbon::parse($osp->date_echeance);
                                                                        if ($osp->taux_avancement >= 100 && $osp->date_realisation) {
                                                                            $realisation = \Carbon\Carbon::parse($osp->date_realisation);
                                                                            // OSP terminé : comparer la date de réalisation à l'échéance
                                                                            if ($realisation->lte($echeance)) {
                                                                                $joursAvance = $echeance->diffInDays($realisation);
                                                                                if ($joursAvance === 0) {
                                                                                    $etatDelai = ['label' => 'Dans les délais', 'class' => 'text-success'];
                                                                                } else {
                                                                                    $etatDelai = ['label' => $joursAvance . ' j d\'avance', 'class' => 'text-success'];
                                                                                }
                                                                            } else {
                                                                                $joursRetard = $realisation->diffInDays($echeance);
                                                                                $etatDelai = ['label' => $joursRetard . ' j de retard', 'class' => 'text-danger'];
                                                                            }
                                                                        } else {
                                                                            $maintenant = now();
                                                                            $diffJours = $maintenant->diffInDays($echeance, false);
                                                                            if ($diffJours < 0) {
                                                                                $etatDelai = ['label' => abs($diffJours) . ' j de retard', 'class' => 'text-danger'];
                                                                            } elseif ($diffJours === 0) {
                                                                                $etatDelai = ['label' => 'Échéance aujourd\'hui', 'class' => 'text-warning'];
                                                                            } else {
                                                                                $etatDelai = ['label' => $diffJours . ' j restants', 'class' => 'text-secondary'];
                                                                            }
                                                                        }
                                                                    }
                                                                @endphp
                                                                <div class="d-flex flex-column gap-2">
                                                                    {{-- Date d'échéance --}}
                                                                    @if($osp->date_echeance)
                                                                        <div class="rounded-3 p-2" style="background: rgba(255,255,255,0.5);">
                                                                            <div class="fw-bold text-dark" style="font-size: 0.75rem;">{{ \Carbon\Carbon::parse($osp->date_echeance)->format('d/m/Y') }}</div>
                                                                            <small class="text-secondary d-none d-lg-block" style="font-size: 0.6rem;">Échéance</small>
                                                                        </div>
                                                                    @else
                                                                        <div class="rounded-3 p-2" style="background: rgba(255,255,255,0.5);">
                                                                            <span class="text-muted small" style="font-size: 0.7rem;">Non définie</span>
                                                                            <small class="text-secondary d-none d-lg-block d-block" style="font-size: 0.6rem;">Échéance</small>
                                                                        </div>
                                                                    @endif
                                                                    
                                                                    {{-- Date de réalisation --}}
                                                                    @if($osp->date_realisation)
                                                                        <div class="rounded-3 p-2" style="background: rgba(34, 197, 94, 0.1); border: 1px solid rgba(34, 197, 94, 0.3);">
                                                                            <div class="fw-bold text-success" style="font-size: 0.75rem;">{{ \Carbon\Carbon::parse($osp->date_realisation)->format('d/m/Y') }}</div>
                                                                            <small class="text-success d-none d-lg-block" style="font-size: 0.6rem;">Réalisé le</small>
                                                                        </div>
                                                                    @endif
                                                                        

                                                                    {{-- État avance / retard --}}
                                                                    @if($etatDelai)
                                                                        <small class="fw-bold {{ $etatDelai['class'] }}" style="font-size: 0.65rem;">
                                                                            {{ $etatDelai['label'] }}
                                                                        </small>
                                                                    @endif
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @else
                                                    {{-- Cas OS sans OSP --}}
                                                    <tr class="transition-all hover-bg-light">
                                                        @if($loop->first && $pilier->objectifsStrategiques->first()->id == $os->id)
                                                            <td class="p-2 p-md-4 border-0 align-top" rowspan="{{ $pilierRowspan }}" style="border-left: 6px solid {{ $baseColor }} !important; background: {{ $baseColor }}08;">
                                                                <span class="badge mb-2 px-2 px-md-3 py-1 py-md-2 rounded-3 fw-bold shadow-sm" style="background: {{ $baseColor }}; color: white; font-size: 0.75rem;">{{ $pilier->code }}</span>
                                                                <h6 class="fw-bold text-dark lh-base" style="font-size: 0.85rem;">{{ $pilier->libelle }}</h6>
                                                            </td>
                                                        @endif
                                                        <td class="p-2 p-md-4 border-0 align-top" style="background: {{ $osColor }}05; border-left: 2px solid {{ $osColor }}20;">
                                                            <span class="badge mb-2 px-2 py-1 rounded-2 fw-bold" style="background: {{ $osColor }}15; color: {{ $osColor }}; border: 1px solid {{ $osColor }}30; font-size: 0.7rem;">{{ $pilier->code }}.{{ $os->code }}</span>
                                                            <h6 class="fw-bold text-dark lh-base small mb-1" style="font-size: 0.8rem;">{{ $os->libelle }}</h6>
                                                        </td>
                                                        <td colspan="1" class="p-2 p-md-4 border-0 border-start border-light text-center py-4">
                                                            <div class="text-muted small" style="font-size: 0.75rem;">Aucun objectif spécifique défini</div>
                                                        </td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                        @else
                                            {{-- Cas Pilier sans OS --}}
                                            <tr class="transition-all hover-bg-light">
                                                <td class="p-2 p-md-4 border-0 align-top" style="border-left: 6px solid {{ $baseColor }} !important; background: {{ $baseColor }}08;">
                                                    <span class="badge mb-2 px-2 px-md-3 py-1 py-md-2 rounded-3 fw-bold shadow-sm" style="background: {{ $baseColor }}; color: white; font-size: 0.75rem;">{{ $pilier->code }}</span>
                                                    <h6 class="fw-bold text-dark lh-base" style="font-size: 0.85rem;">{{ $pilier->libelle }}</h6>
                                                </td>
                                                <td colspan="3" class="p-2 p-md-4 border-0 border-start border-light text-center py-4 bg-light bg-opacity-25">
                                                    <div class="text-muted small" style="font-size: 0.75rem;">Aucun objectif stratégique défini pour ce pilier</div>
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>
                </div>

                <!-- Footer -->
                <div class="modal-footer bg-light px-3 px-md-4 py-3 shadow-inner">
                    <div class="d-flex justify-content-between align-items-center w-100 flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2 gap-md-3 flex-wrap">
                            <span class="badge bg-white shadow-sm text-dark px-2 px-md-3 py-1 py-md-2 border rounded-3 fw-medium" style="font-size: 0.75rem;">
                                <i class="fas fa-database me-2 text-primary"></i>{{ $filteredPiliers->count() }} Piliers affichés
                            </span>
                            <small class="text-secondary fw-semibold" style="font-size: 0.7rem;">Généré le {{ date('d/m/Y à H:i') }}</small>
                        </div>
                        <button type="button" class="btn btn-dark rounded-pill px-4 px-md-5 py-2 fw-bold shadow-sm" wire:click="closeModal">
                            <i class="fas fa-times me-2"></i>Fermer la vue
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal-backdrop fade show" style="z-index: 9998; backdrop-filter: blur(10px); background: rgba(15, 23, 42, 0.45);"></div>
    @endif

    <!-- Modals de commentaires restants (uniquement pour P, OS et OSP) -->
    <livewire:hierarchical-comments-modal wire:key="hierarchical-comments-modal" />

    <style>
        .modal-fullscreen .modal-content { border-radius: 0; }
        .shadow-inner { box-shadow: inset 0 2px 4px 0 rgba(0,0,0,0.06); }
        .transition-all { transition: all 0.25s ease-in-out; }
        .hover-bg-light:hover { background-color: #f8fafc !important; }
        .line-clamp-1 { display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; }
        .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .line-clamp-3 { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
        .avatar-circle-sm { border: 1px solid #e2e8f0; }
        .table thead th { vertical-align: middle; letter-spacing: 0.05rem; font-weight: 800; text-transform: uppercase; }
        .table tbody { border: 1px solid #f1f5f9; }
        .table-bordered > :not(caption) > * > * { border-width: 0 1px; }
        .btn-white { background-color: #ffffff; color: #475569; }
        .btn-white:hover { background-color: #f8fafc; color: #1e293b; transform: translateY(-1px); }
        .btn-white:disabled { opacity: 0.6; cursor: not-allowed; }
        
        /* Responsive */
        @media (max-width: 768px) {
            .h5-md { font-size: 1.25rem !important; }
            .table { font-size: 0.7rem; }
            .modal-header { padding: 1rem !important; }
            .modal-body { padding: 0.5rem !important; }
            .table th, .table td { padding: 0.5rem !important; min-width: 110px; }
            .hierarchical-row { font-size: 0.65rem; }
            .badge { font-size: 0.6rem !important; padding: 0.25rem 0.5rem !important; }
            /* Progress bars plus fines sur mobile */
            .hierarchical-row .progress { height: 3px !important; }
        }
        
        /* Styles hiérarchiques avec blur */
        .hierarchical-row {
            transition: all 0.3s ease;
        }
        .hierarchical-row:hover {
            transform: translateX(2px);
            box-shadow: inset 0 0 10px rgba(0,0,0,0.05);
        }
        
        /* Personnalisation Scrollbar */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</div>
