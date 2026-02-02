@extends('layouts.app')

@section('title', 'Nouvelle activité')

@section('content')
<div class="container-fluid p-0" style="background: linear-gradient(to bottom, #f0f9ff 0%, #f8fafc 100%); min-height: 100vh; padding-bottom: 80px;">
    <!-- Header Compact Mobile -->
    <div class="header-mobile-compact shadow-sm mb-3" style="background: linear-gradient(135deg, #00AE9E 0%, #33C2B5 100%); color: white; padding: 1.5rem 1rem;">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h4 class="mb-0 fw-bold">Nouvelle activité</h4>
                <small class="opacity-75">Étape <span id="current-step">1</span>/4</small>
            </div>
            <a href="{{ request('redirect_to', route('time-entries.index')) }}" class="btn btn-sm btn-light rounded-pill">
                <i class="fas fa-times"></i>
            </a>
        </div>
        <!-- Barre de progression -->
        <div class="progress mt-3" style="height: 4px; background: rgba(255,255,255,0.3);">
            <div class="progress-bar bg-white" id="progress-bar" role="progressbar" style="width: 25%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
        </div>
    </div>

    <form action="{{ route('time-entries.store') }}" method="POST" id="mobileWizardForm">
        @csrf
        <input type="hidden" name="redirect_to" value="{{ request('redirect_to', request()->header('referer', route('time-entries.index'))) }}">
        
        <!-- Étape 1 : Date et Heure -->
        <div class="wizard-step" data-step="1">
            <div class="container-fluid px-3">
                <div class="card border-0 shadow-sm rounded-4 mb-3" style="background: white;">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">
                            <i class="fas fa-calendar-alt me-2 text-primary"></i>Quand ?
                        </h5>
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold mb-2">Date <span class="text-danger">*</span></label>
                            <input type="date" name="date" id="wizard-date" class="form-control form-control-lg" value="{{ old('date', $date->format('Y-m-d')) }}" required style="font-size: 16px;">
                        </div>
                        
                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <label class="form-label fw-bold mb-2">Heure début <span class="text-danger">*</span></label>
                                <input type="time" name="heure_debut" id="wizard-heure-debut" class="form-control form-control-lg" value="{{ old('heure_debut', '09:00') }}" required style="font-size: 16px;">
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-bold mb-2">Heure fin <span class="text-danger">*</span></label>
                                <input type="time" name="heure_fin" id="wizard-heure-fin" class="form-control form-control-lg" value="{{ old('heure_fin', '10:00') }}" required style="font-size: 16px;">
                            </div>
                        </div>
                        
                        <!-- Presets rapides -->
                        <div class="mb-3">
                            <label class="form-label fw-bold mb-2">Durées rapides</label>
                            <div class="d-flex flex-wrap gap-2">
                                <button type="button" class="btn btn-outline-primary rounded-pill preset-btn" data-duration="1">
                                    1h
                                </button>
                                <button type="button" class="btn btn-outline-primary rounded-pill preset-btn" data-duration="2">
                                    2h
                                </button>
                                <button type="button" class="btn btn-outline-primary rounded-pill preset-btn" data-duration="3">
                                    3h
                                </button>
                                <button type="button" class="btn btn-outline-primary rounded-pill preset-btn" data-duration="4">
                                    4h
                                </button>
                                <button type="button" class="btn btn-outline-primary rounded-pill preset-btn" data-duration="8">
                                    Journée
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Étape 2 : Description -->
        <div class="wizard-step d-none" data-step="2">
            <div class="container-fluid px-3">
                <div class="card border-0 shadow-sm rounded-4 mb-3" style="background: white;">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">
                            <i class="fas fa-align-left me-2 text-primary"></i>Quoi ?
                        </h5>
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold mb-2">Description <span class="text-danger">*</span></label>
                            <textarea name="description" id="wizard-description" class="form-control" rows="6" maxlength="500" placeholder="Ex: Réunion avec les agents de AFG pour planification..." required style="font-size: 16px; border-radius: 12px;">{{ old('description') }}</textarea>
                            <small class="text-muted">
                                <span id="char-count">0</span>/500 caractères
                            </small>
                        </div>
                        
                        <!-- Suggestions fréquentes (localStorage) -->
                        <div id="description-suggestions" class="mb-3" style="display: none;">
                            <label class="form-label fw-bold mb-2">Suggestions</label>
                            <div id="suggestions-list" class="d-flex flex-column gap-2">
                                <!-- Rempli par JavaScript -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Étape 3 : Élément stratégique (optionnel) -->
        <div class="wizard-step d-none" data-step="3">
            <div class="container-fluid px-3">
                <div class="card border-0 shadow-sm rounded-4 mb-3" style="background: white;">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">
                            <i class="fas fa-link me-2 text-primary"></i>Lier à un élément ? <span class="text-muted small">(optionnel)</span>
                        </h5>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold mb-2">Type d'élément</label>
                            <select name="element_type" id="wizard-element-type" class="form-select form-select-lg" style="font-size: 16px;">
                                <option value="">Aucun</option>
                                <option value="pilier" {{ old('element_type') == 'pilier' ? 'selected' : '' }}>Pilier</option>
                                <option value="objectif_strategique" {{ old('element_type') == 'objectif_strategique' ? 'selected' : '' }}>Objectif Stratégique</option>
                                <option value="objectif_specifique" {{ old('element_type') == 'objectif_specifique' ? 'selected' : '' }}>Objectif Spécifique</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold mb-2">Élément</label>
                            <select name="element_id" id="wizard-element-id" class="form-select form-select-lg" style="font-size: 16px; width: 100%;">
                                <option value="">Sélectionner un élément...</option>
                            </select>
                        </div>
                        
                        <div class="alert alert-info mb-0">
                            <i class="fas fa-info-circle me-2"></i>
                            <small>Vous pouvez passer cette étape si vous ne souhaitez pas lier l'activité à un élément stratégique.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Étape 4 : Récurrence (optionnel) -->
        <div class="wizard-step d-none" data-step="4">
            <div class="container-fluid px-3">
                <div class="card border-0 shadow-sm rounded-4 mb-3" style="background: white;">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">
                            <i class="fas fa-sync-alt me-2 text-primary"></i>Répéter ? <span class="text-muted small">(optionnel)</span>
                        </h5>
                        
                        <div class="mb-3">
                            <div class="form-check form-switch" style="font-size: 1.1rem;">
                                <input class="form-check-input" type="checkbox" name="is_recurring" id="wizard-recurring" value="1" {{ old('is_recurring') ? 'checked' : '' }} style="width: 3rem; height: 1.5rem; cursor: pointer;">
                                <label class="form-check-label fw-bold ms-3" for="wizard-recurring" style="cursor: pointer; user-select: none;">
                                    Créer une activité récurrente
                                </label>
                            </div>
                        </div>
                        
                        <div id="recurrence-options" style="display: none;">
                        <div class="mb-3">
                            <label class="form-label fw-bold mb-2">Fréquence</label>
                            <select name="recurring_frequency" id="wizard-recurring-frequency" class="form-select form-select-lg" style="font-size: 16px;">
                                <option value="daily">Quotidienne</option>
                                <option value="weekly">Hebdomadaire</option>
                                <option value="monthly">Mensuelle</option>
                            </select>
                        </div>
                        
                        <div class="mb-3" id="weekly-days" style="display: none;">
                            <label class="form-label fw-bold mb-2">Jours de la semaine</label>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach(['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'] as $index => $day)
                                <button type="button" class="btn btn-outline-primary rounded-pill day-btn" data-day="{{ $index + 1 }}" style="min-height: 44px; min-width: 50px;">
                                    {{ $day }}
                                </button>
                                @endforeach
                            </div>
                            <input type="hidden" name="recurring_days" id="recurring-days" value="">
                        </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold mb-2">Date de fin (optionnel)</label>
                                <input type="date" name="recurring_end_date" id="wizard-recurring-end" class="form-control form-control-lg" style="font-size: 16px;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Boutons de navigation -->
        <div class="fixed-bottom bg-white border-top shadow-lg p-3" style="z-index: 1000; padding-bottom: calc(1rem + env(safe-area-inset-bottom)) !important;">
            <div class="container-fluid px-3">
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-pill flex-grow-1" id="prev-btn" style="display: none; min-height: 50px; font-size: 16px;">
                        <i class="fas fa-arrow-left me-2"></i>Précédent
                    </button>
                    <button type="button" class="btn btn-primary rounded-pill flex-grow-1 fw-bold" id="next-btn" style="min-height: 50px; font-size: 16px;">
                        Suivant<i class="fas fa-arrow-right ms-2"></i>
                    </button>
                    <button type="submit" class="btn btn-success rounded-pill flex-grow-1 fw-bold" id="submit-btn" style="display: none; min-height: 50px; font-size: 16px;">
                        <i class="fas fa-check me-2"></i>Enregistrer
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script src="{{ asset('js/timesheet-form-wizard.js') }}"></script>
<script>
// Initialiser les éléments pour Select2
const piliers = @json($piliers);
const objectifsStrategiques = @json($objectifsStrategiques);
const objectifsSpecifiques = @json($objectifsSpecifiques);

// Gérer le changement de type d'élément
document.getElementById('wizard-element-type')?.addEventListener('change', function() {
    const type = this.value;
    const select = document.getElementById('wizard-element-id');
    if (!select) return;
    
    select.innerHTML = '<option value="">Sélectionner un élément...</option>';
    
    if (type === 'pilier') {
        piliers.forEach(p => {
            const option = document.createElement('option');
            option.value = p.id;
            option.textContent = `[${p.code}] ${p.libelle}`;
            select.appendChild(option);
        });
    } else if (type === 'objectif_strategique') {
        objectifsStrategiques.forEach(os => {
            const option = document.createElement('option');
            option.value = os.id;
            option.textContent = `[${os.code}] ${os.libelle}`;
            select.appendChild(option);
        });
    } else if (type === 'objectif_specifique') {
        objectifsSpecifiques.forEach(osp => {
            const option = document.createElement('option');
            option.value = osp.id;
            option.textContent = `[${osp.code}] ${osp.libelle}`;
            select.appendChild(option);
        });
    }
});
</script>
@endpush

@push('styles')
<style>
/* Ajustements pour safe area iPhone */
@supports (padding: max(0px)) {
    .fixed-bottom {
        padding-bottom: max(1rem, env(safe-area-inset-bottom)) !important;
    }
}
</style>
@endpush
@endsection
