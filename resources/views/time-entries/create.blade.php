@extends('layouts.app')

@section('title', 'Nouvelle activité')

@section('content')
<div class="container-fluid p-0" style="background: linear-gradient(to bottom, #f0f9ff 0%, #f8fafc 100%); min-height: 100vh;">
    <!-- Header -->
    <div class="header-premium-modern shadow-lg mb-4 mb-md-5" style="background: linear-gradient(135deg, #00AE9E 0%, #33C2B5 100%); color: white; padding: 4rem 2rem; position: relative; overflow: hidden;">
        <div class="container-fluid position-relative" style="z-index: 2;">
            <div class="d-flex align-items-center mb-2 mb-md-3">
                <div class="icon-wrapper me-2 me-md-3 d-none d-sm-flex" style="width: 50px; height: 50px; background: rgba(255,255,255,0.2); border-radius: 20px; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(10px);">
                    <i class="fas fa-plus-circle fs-2"></i>
                </div>
                <div>
                    <h1 class="display-4 fw-bold mb-1 mb-md-2" style="color: white; text-shadow: 0 2px 10px rgba(0,0,0,0.2);">
                        Nouvelle activité
                    </h1>
                    <p class="lead mb-0 d-none d-md-block" style="color: rgba(255,255,255,0.95); font-weight: 300;">
                        Renseignez votre activité quotidienne
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid px-2 px-md-4 pb-3 pb-md-5">
        @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-4 mb-4" role="alert">
            <h5 class="alert-heading"><i class="fas fa-exclamation-triangle me-2"></i>Erreurs de validation</h5>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif
        
        @if(session('overlap_warning'))
        <div class="alert alert-warning alert-dismissible fade show rounded-4 mb-4" role="alert">
            <h5 class="alert-heading"><i class="fas fa-exclamation-triangle me-2"></i>Chevauchement détecté</h5>
            <p class="mb-2">Cette activité chevauche avec {{ session('overlap_warning')['count'] }} autre(s) activité(s).</p>
            <p class="mb-0"><strong>Vous pouvez continuer en soumettant à nouveau le formulaire.</strong></p>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif
        
        <form action="{{ route('time-entries.store') }}" method="POST" id="timeEntryForm">
            @csrf
            <input type="hidden" name="redirect_to" value="{{ request('redirect_to', request()->header('referer', route('time-entries.index'))) }}">
            @if(session('overlap_warning'))
            <input type="hidden" name="ignore_overlap" value="1">
            @endif
            
            <div class="row g-2 g-md-4">
                <div class="col-12 col-lg-8">
                    <!-- Section Date et Heure -->
                    <div class="card border-0 shadow-sm rounded-4 mb-3 mb-md-4" style="background: white; overflow: hidden; border-top: 4px solid #00AE9E !important;">
                        <div class="card-header p-2 p-md-4" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); border-bottom: 2px solid #e2e8f0;">
                            <h5 class="mb-0 fw-bold text-dark">
                                <i class="fas fa-clock me-2 text-primary"></i>Date et Heure
                            </h5>
                        </div>
                        <div class="card-body p-2 p-md-4">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="date" class="form-label fw-bold">Date <span class="text-danger">*</span></label>
                                    <input type="date" name="date" id="date" class="form-control form-control-lg" value="{{ old('date', $date->format('Y-m-d')) }}" required aria-required="true" aria-describedby="date-help">
                                    <small id="date-help" class="form-text text-muted sr-only">Sélectionnez la date de l'activité</small>
                                </div>
                                
                                <!-- Mode plage horaire -->
                                <input type="hidden" name="time_mode" value="range">
                                
                                <div class="col-6 col-md-6">
                                    <label class="form-label fw-bold">Heure début <span class="text-danger">*</span></label>
                                    <input type="time" name="heure_debut" id="heure_debut" class="form-control form-control-lg" value="{{ old('heure_debut', isset($heureDebut) ? $heureDebut : '') }}" required>
                                </div>
                                <div class="col-6 col-md-6">
                                    <label class="form-label fw-bold">Heure fin <span class="text-danger">*</span></label>
                                    <input type="time" name="heure_fin" id="heure_fin" class="form-control form-control-lg" value="{{ old('heure_fin', isset($heureFin) ? $heureFin : '') }}" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section Lien Élément -->
                    <div class="card border-0 shadow-sm rounded-4 mb-3 mb-md-4" style="background: white; overflow: hidden;">
                        <div class="card-header p-2 p-md-4" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); border-bottom: 2px solid #e2e8f0;">
                            <h5 class="mb-0 fw-bold text-dark">
                                <i class="fas fa-link me-2 text-primary"></i>Lier à un élément stratégique <span class="text-muted small">(optionnel)</span>
                            </h5>
                        </div>
                        <div class="card-body p-2 p-md-4">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Type d'élément</label>
                                    <select name="element_type" id="element_type" class="form-select form-select-lg">
                                        <option value="">Aucun</option>
                                        @if(isset($hasPiliers) && $hasPiliers)
                                        <option value="pilier" {{ old('element_type') == 'pilier' ? 'selected' : '' }}>Pilier</option>
                                        @endif
                                        @if(isset($hasObjectifsStrategiques) && $hasObjectifsStrategiques)
                                        <option value="objectif_strategique" {{ old('element_type') == 'objectif_strategique' ? 'selected' : '' }}>Objectif Stratégique</option>
                                        @endif
                                        @if(isset($hasObjectifsSpecifiques) && $hasObjectifsSpecifiques)
                                        <option value="objectif_specifique" {{ old('element_type') == 'objectif_specifique' ? 'selected' : '' }}>Objectif Spécifique</option>
                                        @endif
                                        <option value="autre" {{ old('element_type') == 'autre' ? 'selected' : '' }}>
                                            Autre (activité administrative / support)
                                        </option>
                                    </select>
                                </div>
                                <div class="col-md-8" id="element_select_group">
                                    <label class="form-label fw-bold d-flex justify-content-between align-items-center">
                                        <span>Élément</span>
                                        <span class="text-muted small">Pour les activités administratives, laissez vide</span>
                                    </label>
                                    <select name="element_id" id="element_id" class="form-select form-select-lg" style="width: 100%;">
                                        <option value="">Rechercher un élément...</option>
                                    </select>
                                </div>
                                <div class="col-md-8" id="activity_kind_group" style="display: none;">
                                    <label class="form-label fw-bold">Type d'activité (si "Autre")</label>
                                    <select name="activity_kind" id="activity_kind" class="form-select form-select-lg">
                                        <option value="">Choisir...</option>
                                        <option value="administrative" {{ old('activity_kind') == 'administrative' ? 'selected' : '' }}>
                                            Activité administrative
                                        </option>
                                        <option value="support_filiale" {{ old('activity_kind') == 'support_filiale' ? 'selected' : '' }}>
                                            Support à une autre filiale
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div id="element_preview" class="mt-3" style="display: none;">
                                <span class="badge rounded-pill px-3 py-2" id="element_badge"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Section Description -->
                    <div class="card border-0 shadow-sm rounded-4 mb-3 mb-md-4" style="background: white; overflow: hidden;">
                        <div class="card-header p-2 p-md-4" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); border-bottom: 2px solid #e2e8f0;">
                            <h5 class="mb-0 fw-bold text-dark">
                                <i class="fas fa-align-left me-2 text-primary"></i>Description
                            </h5>
                        </div>
                        <div class="card-body p-2 p-md-4">
                            <label for="description" class="form-label fw-bold">Description de l'activité <span class="text-danger">*</span></label>
                            <textarea name="description" id="description" class="form-control" rows="4" maxlength="500" placeholder="Ex: Réunion avec les agents de AFG pour..." required aria-required="true" aria-describedby="description-help char_count" style="border-radius: 8px; padding: 12px;">{{ old('description') }}</textarea>
                            <small id="description-help" class="form-text text-muted sr-only">Décrivez l'activité effectuée</small>
                            <small class="text-muted">
                                <span id="char_count" aria-live="polite" aria-atomic="true">0</span>/500 caractères
                            </small>
                        </div>
                    </div>

                </div>

                <div class="col-12 col-lg-4">
                    <!-- Aide -->
                    <div class="card border-0 shadow-sm rounded-4 mb-3 mb-md-4" style="background: linear-gradient(135deg, #E3F2FD 0%, #BBDEFB 100%);">
                        <div class="card-body p-3 p-md-4">
                            <h6 class="fw-bold mb-3">
                                <i class="fas fa-info-circle me-2"></i>Astuce
                            </h6>
                            <p class="small mb-0">
                                Renseignez vos activités quotidiennes pour suivre votre temps de travail. Vous pouvez lier une activité à un élément stratégique (Pilier, OS, OSP) pour un meilleur suivi.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Boutons d'action -->
            <div class="d-flex flex-wrap gap-1 gap-md-2 justify-content-end mt-4 action-buttons-mobile">
                <a href="{{ request('redirect_to', route('time-entries.index')) }}" class="btn btn-outline-secondary rounded-pill action-btn-mobile">
                    <i class="fas fa-times me-1 me-md-2"></i><span class="btn-text-mobile">Annuler</span>
                </a>
                <button type="submit" class="btn btn-primary rounded-pill fw-bold shadow-sm action-btn-mobile">
                    <i class="fas fa-save me-1 me-md-2"></i><span class="btn-text-mobile">Enregistrer</span>
                </button>
                <button type="submit" name="create_another" value="1" class="btn btn-outline-primary rounded-pill action-btn-mobile">
                    <i class="fas fa-plus me-1 me-md-2"></i><span class="btn-text-mobile d-none d-md-inline">Enregistrer et créer une autre</span><span class="btn-text-mobile d-md-none">+ Créer</span>
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Calcul durée automatique (aide visuelle entre heure début et fin)
    document.getElementById('heure_debut')?.addEventListener('change', calculateDurationEstimate);
    document.getElementById('heure_fin')?.addEventListener('change', calculateDurationEstimate);

    function calculateDurationEstimate() {
        const start = document.getElementById('heure_debut').value;
        const end = document.getElementById('heure_fin').value;
        const durationField = document.getElementById('duree_heures');
        
        if (start && end && durationField) {
            const startTime = new Date('2000-01-01T' + start);
            const endTime = new Date('2000-01-01T' + end);
            const diff = (endTime - startTime) / (1000 * 60 * 60);
            if (diff > 0) {
                // Suggérer la durée calculée si le champ durée est vide
                if (!durationField.value) {
                    durationField.value = diff.toFixed(1);
                }
            }
        }
    }

    // Compteur de caractères
    const textarea = document.querySelector('textarea[name="description"]');
    const charCount = document.getElementById('char_count');
    if (textarea && charCount) {
        textarea.addEventListener('input', function() {
            charCount.textContent = this.value.length;
        });
        charCount.textContent = textarea.value.length;
    }

    // Select2 pour les éléments
    // Initialiser Select2 sur element_id au chargement
    const elementIdSelect = $('#element_id');
    if (typeof $.fn.select2 !== 'undefined') {
        elementIdSelect.select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: 'Rechercher un élément...',
            allowClear: true
        });
    }
    
    $('#element_type').on('change', function() {
        const type = $(this).val();
        const select = $('#element_id');
        const elementGroup = document.getElementById('element_select_group');
        const activityGroup = document.getElementById('activity_kind_group');
        
        // Cas "Autre" : pas d'élément stratégique, seulement activity_kind
        if (type === 'autre') {
            if (elementGroup) elementGroup.style.display = 'none';
            if (activityGroup) activityGroup.style.display = 'block';
            select.val('');
            select.prop('disabled', true);
            if (typeof $.fn.select2 !== 'undefined' && select.hasClass('select2-hidden-accessible')) {
                try {
                    select.select2('destroy');
                } catch (e) {
                    console.warn('Erreur lors de la destruction de Select2:', e);
                }
            }
            return;
        } else {
            if (elementGroup) elementGroup.style.display = 'block';
            if (activityGroup) activityGroup.style.display = 'none';
            $('#activity_kind').val('');
        }
        
        // Détruire Select2 si déjà initialisé
        if (typeof $.fn.select2 !== 'undefined' && select.hasClass('select2-hidden-accessible')) {
            try {
                select.select2('destroy');
            } catch (e) {
                console.warn('Erreur lors de la destruction de Select2:', e);
            }
        }
        
        // Vider et réinitialiser le select
        select.empty();
        select.prop('disabled', !type);
        
        if (type) {
            let options = [];
            @if(isset($piliers))
            if (type === 'pilier') {
                @foreach($piliers as $pilier)
                options.push({id: {{ $pilier->id }}, text: '[{{ $pilier->code }}] {{ $pilier->libelle }}'});
                @endforeach
            }
            @endif
            @if(isset($objectifsStrategiques))
            if (type === 'objectif_strategique') {
                @foreach($objectifsStrategiques as $os)
                options.push({id: {{ $os->id }}, text: '[{{ $os->code }}] {{ $os->libelle }}'});
                @endforeach
            }
            @endif
            @if(isset($objectifsSpecifiques))
            if (type === 'objectif_specifique') {
                @foreach($objectifsSpecifiques as $osp)
                options.push({id: {{ $osp->id }}, text: '[{{ $osp->code }}] {{ $osp->libelle }}'});
                @endforeach
            }
            @endif
            
            // Ajouter l'option par défaut
            select.append('<option value="">Rechercher un élément...</option>');
            
            // Ajouter toutes les options
            options.forEach(opt => {
                select.append(new Option(opt.text, opt.id, false, false));
            });
            
            // Réinitialiser Select2 avec les nouvelles options
            if (typeof $.fn.select2 !== 'undefined') {
                select.select2({
                    theme: 'bootstrap-5',
                    width: '100%',
                    placeholder: 'Rechercher un élément...',
                    allowClear: true
                });
            }
        } else {
            // Si aucun type sélectionné, juste réinitialiser Select2 vide
            select.append('<option value="">Rechercher un élément...</option>');
            if (typeof $.fn.select2 !== 'undefined') {
                select.select2({
                    theme: 'bootstrap-5',
                    width: '100%',
                    placeholder: 'Rechercher un élément...',
                    allowClear: true
                });
            }
        }
        
        // Masquer la prévisualisation
        const preview = document.getElementById('element_preview');
        if (preview) {
            preview.style.display = 'none';
        }
    });
    
    // Déclencher le changement au chargement si un type est déjà sélectionné
    const initialType = $('#element_type').val();
    if (initialType) {
        $('#element_type').trigger('change');
    }

    // Nettoyer element_type avant envoi si "autre" est sélectionné
    $('#timeEntryForm').on('submit', function() {
        const typeSelect = $('#element_type');
        if (typeSelect.val() === 'autre') {
            // On ne stocke pas "autre" dans la colonne morph, pour éviter les erreurs
            typeSelect.val('');
        }
    });

    // Prévisualisation élément
    $('#element_id').on('change', function() {
        const text = $(this).find('option:selected').text();
        const preview = document.getElementById('element_preview');
        const badge = document.getElementById('element_badge');
        
        if (text && text !== 'Rechercher un élément...' && preview && badge) {
            preview.style.display = 'block';
            badge.textContent = text;
        } else if (preview) {
            preview.style.display = 'none';
        }
    });
});
</script>
@endpush
@endsection
