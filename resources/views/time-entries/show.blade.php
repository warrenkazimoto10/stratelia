@extends('layouts.app')

@section('title', 'Détail de l\'activité')

@section('content')
<div class="container-fluid p-0" style="background: linear-gradient(to bottom, #f0f9ff 0%, #f8fafc 100%); min-height: 100vh;">
    <!-- Header -->
    <div class="header-premium-modern shadow-lg mb-4 mb-md-5" style="background: linear-gradient(135deg, #00AE9E 0%, #33C2B5 100%); color: white; padding: 4rem 2rem; position: relative; overflow: hidden;">
        <div class="container-fluid position-relative" style="z-index: 2;">
            <div class="d-flex align-items-center mb-2 mb-md-3">
                <div class="icon-wrapper me-2 me-md-3 d-none d-sm-flex" style="width: 50px; height: 50px; background: rgba(255,255,255,0.2); border-radius: 20px; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(10px);">
                    <i class="fas fa-info-circle fs-2"></i>
                </div>
                <div>
                    <h1 class="display-4 fw-bold mb-1 mb-md-2" style="color: white; text-shadow: 0 2px 10px rgba(0,0,0,0.2);">
                        Détail de l'activité
                    </h1>
                    <p class="lead mb-0 d-none d-md-block" style="color: rgba(255,255,255,0.95); font-weight: 300;">
                        Visualisez toutes les informations de cette activité
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid px-2 px-md-4 pb-4 pb-md-5">
        <div class="row g-3 g-md-4">
            <div class="col-12 col-lg-8">
                <!-- Carte principale -->
                <div class="card border-0 shadow-sm rounded-4 mb-3 mb-md-4" style="background: white; overflow: hidden;">
                    <div class="card-header p-3 p-md-4" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); border-bottom: 2px solid #e2e8f0;">
                        <div class="d-flex flex-wrap justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-1 fw-bold text-dark">
                                    <i class="fas fa-calendar-day me-2 text-primary"></i>
                                    {{ $timeEntry->date?->format('d/m/Y') ?? '-' }}
                                </h5>
                                <div class="text-muted small">
                                    @php
                                        $duration = $timeEntry->getDurationInHours();
                                        $hours = floor($duration);
                                        $minutes = round(($duration - $hours) * 60);
                                    @endphp
                                    @if($timeEntry->heure_debut_formatted && $timeEntry->heure_fin_formatted)
                                        {{ $timeEntry->heure_debut_formatted }} - {{ $timeEntry->heure_fin_formatted }}
                                        ({{ $hours }}h{{ $minutes > 0 ? ' ' . $minutes . 'min' : '' }})
                                    @elseif($duration > 0)
                                        Durée : {{ $hours }}h{{ $minutes > 0 ? ' ' . $minutes . 'min' : '' }}
                                    @else
                                        Heures non renseignées
                                    @endif
                                </div>
                            </div>
                            @if($timeEntry->is_recurring)
                                <span class="badge bg-purple rounded-pill px-3 py-2" style="background:#9C27B0;">
                                    <i class="fas fa-sync-alt me-1"></i>Activité récurrente
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="card-body p-3 p-md-4">
                        <!-- Description -->
                        <div class="mb-4">
                            <h6 class="fw-bold text-secondary text-uppercase small mb-2">
                                <i class="fas fa-align-left me-2 text-primary"></i>Description
                            </h6>
                            <p class="mb-0" style="font-size: 1rem; line-height: 1.6;">
                                {{ $timeEntry->description ?: 'Aucune description fournie.' }}
                            </p>
                        </div>

                        <!-- Élément stratégique / Type d'activité -->
                        <div class="mb-4">
                            <h6 class="fw-bold text-secondary text-uppercase small mb-2">
                                <i class="fas fa-link me-2 text-primary"></i>Élément stratégique / Type d'activité
                            </h6>
                            @if($timeEntry->element)
                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    @php
                                        $icon = $timeEntry->element_type === 'pilier'
                                            ? 'layer-group'
                                            : ($timeEntry->element_type === 'objectif_strategique' ? 'bullseye' : 'crosshairs');
                                        $label = match($timeEntry->element_type) {
                                            'pilier' => 'Pilier',
                                            'objectif_strategique' => 'Objectif stratégique',
                                            'objectif_specifique' => 'Objectif spécifique',
                                            default => 'Élément'
                                        };
                                    @endphp
                                    <span class="badge rounded-pill px-3 py-2" style="background:#F3E5F5; color:#7B1FA2;">
                                        <i class="fas fa-{{ $icon }} me-1"></i>{{ $label }}
                                    </span>
                                    <span class="badge rounded-pill px-3 py-2" style="background:#E3F2FD; color:#1976D2;">
                                        {{ $timeEntry->element->code ?? '' }}
                                        @if(($timeEntry->element->libelle ?? null))
                                            - {{ $timeEntry->element->libelle }}
                                        @endif
                                    </span>
                                </div>
                            @else
                                @php
                                    $kind = $timeEntry->activity_kind ?? null;
                                @endphp
                                @if($kind === 'administrative')
                                    <span class="badge rounded-pill px-3 py-2" style="background:#E8F5E9; color:#388E3C;">
                                        <i class="fas fa-briefcase me-1"></i>Activité administrative
                                    </span>
                                @elseif($kind === 'support_filiale')
                                    <span class="badge rounded-pill px-3 py-2" style="background:#FFF3E0; color:#F57C00;">
                                        <i class="fas fa-hands-helping me-1"></i>Support à une autre filiale
                                    </span>
                                @else
                                    <p class="text-muted mb-0">
                                        Aucun élément stratégique lié.  
                                        <span class="d-block small">C’est le cas typique des activités administratives ou de support.</span>
                                    </p>
                                @endif
                            @endif
                        </div>

                        <!-- Informations techniques / méta -->
                        <div class="mb-3">
                            <h6 class="fw-bold text-secondary text-uppercase small mb-2">
                                <i class="fas fa-info-circle me-2 text-primary"></i>Informations complémentaires
                            </h6>
                            <div class="row g-2">
                                <div class="col-6 col-md-4">
                                    <div class="small text-muted">Créée le</div>
                                    <div class="fw-semibold">
                                        {{ optional($timeEntry->created_at)->format('d/m/Y H:i') ?? '-' }}
                                    </div>
                                </div>
                                <div class="col-6 col-md-4">
                                    <div class="small text-muted">Dernière mise à jour</div>
                                    <div class="fw-semibold">
                                        {{ optional($timeEntry->updated_at)->format('d/m/Y H:i') ?? '-' }}
                                    </div>
                                </div>
                                @if(auth()->user()?->isAdminGeneral() && $timeEntry->user)
                                <div class="col-12 col-md-4">
                                    <div class="small text-muted">Utilisateur</div>
                                    <div class="fw-semibold">
                                        <i class="fas fa-user me-1"></i>{{ $timeEntry->user->name ?? ('#'.$timeEntry->user_id) }}
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-4">
                <!-- Carte actions -->
                <div class="card border-0 shadow-sm rounded-4 mb-3 mb-md-4">
                    <div class="card-body p-3 p-md-4">
                        <h6 class="fw-bold mb-3">
                            <i class="fas fa-tools me-2 text-primary"></i>Actions
                        </h6>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ url()->previous() ?: route('time-entries.index') }}" class="btn btn-outline-secondary rounded-pill flex-grow-1">
                                <i class="fas fa-arrow-left me-1"></i>Retour
                            </a>
                            @if($timeEntry->canEdit())
                            <a href="{{ route('time-entries.edit', ['time_entry' => $timeEntry, 'redirect_to' => route('time-entries.show', $timeEntry)]) }}" class="btn btn-primary rounded-pill flex-grow-1">
                                <i class="fas fa-edit me-1"></i>Modifier
                            </a>
                            <form action="{{ route('time-entries.destroy', $timeEntry) }}" method="POST" class="flex-grow-1" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette activité ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger rounded-pill w-100">
                                    <i class="fas fa-trash me-1"></i>Supprimer
                                </button>
                            </form>
                            @else
                            <p class="text-muted small mb-0">
                                Cette activité n’est plus modifiable (au-delà de la période de 7 jours).
                            </p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Carte d’aide -->
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-3 p-md-4" style="background: linear-gradient(135deg, #E3F2FD 0%, #BBDEFB 100%);">
                        <h6 class="fw-bold mb-2">
                            <i class="fas fa-lightbulb me-2"></i>Astuce
                        </h6>
                        <p class="small mb-0">
                            Les activités sans élément stratégique sont parfaites pour suivre
                            <strong>l’administratif</strong> ou le <strong>support aux autres filiales</strong>.
                            Utilisez une description claire pour pouvoir les filtrer facilement dans vos exports.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

