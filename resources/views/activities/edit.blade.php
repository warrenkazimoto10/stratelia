@extends('layouts.app')

@section('title', 'Modifier l\'activité | Stratelia')

@section('content')
@php
    $redirectTo = request('redirect_to', url()->previous());
@endphp

<div class="container-fluid p-0" style="background: #f8fafc; min-height: 100vh;">
    <!-- Header Premium -->
    <div class="header-premium shadow-sm mb-4" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; padding: 3rem 2rem; position: relative; overflow: hidden;">
        <div style="position: absolute; top: -20px; right: -20px; font-size: 15rem; color: rgba(255,255,255,0.1); transform: rotate(-15deg);">
            <i class="fas fa-edit"></i>
        </div>
        
        <div class="container-fluid position-relative">
            <div class="d-flex align-items-center mb-4">
                <a href="{{ $redirectTo }}" class="btn btn-link p-0 me-3 text-white transition-all hover-scale">
                    <i class="fas fa-arrow-left fs-4"></i>
                </a>
                <nav aria-label="breadcrumb" style="flex: 1; overflow-x: auto; -webkit-overflow-scrolling: touch;">
                    <ol class="breadcrumb mb-0 bg-transparent p-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard.personal') }}" class="text-white-50 text-decoration-none">Dashboard</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">Modifier l'activité</li>
                    </ol>
                </nav>
            </div>

            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="display-5 fw-bold mb-2">Modifier l'activité</h1>
                    <p class="lead text-white-50 mb-0">{{ $activity->titre }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid px-4">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h5 class="fw-bold text-dark mb-0">Informations de l'activité</h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('activities.update', $activity->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="_method" value="POST">
                            <input type="hidden" name="redirect_to" value="{{ $redirectTo }}">
                            
                            <div class="row g-4 mb-4">
                                <div class="col-md-8">
                                    <label class="form-label fw-bold text-secondary small text-uppercase">Titre de l'activité <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control border-0 bg-light rounded-3 py-3 @error('titre') is-invalid @enderror" 
                                           name="titre" value="{{ old('titre', $activity->titre) }}" placeholder="Titre de l'activité" required>
                                    @error('titre')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-secondary small text-uppercase">Priorité <span class="text-danger">*</span></label>
                                    <select class="form-select border-0 bg-light rounded-3 py-3 @error('priorite') is-invalid @enderror" 
                                            name="priorite" required>
                                        <option value="basse" {{ old('priorite', $activity->priorite) == 'basse' ? 'selected' : '' }}>Basse</option>
                                        <option value="moyenne" {{ old('priorite', $activity->priorite) == 'moyenne' ? 'selected' : '' }}>Moyenne</option>
                                        <option value="haute" {{ old('priorite', $activity->priorite) == 'haute' ? 'selected' : '' }}>Haute</option>
                                        <option value="critique" {{ old('priorite', $activity->priorite) == 'critique' ? 'selected' : '' }}>Critique</option>
                                    </select>
                                    @error('priorite')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold text-secondary small text-uppercase">Description</label>
                                <textarea class="form-control border-0 bg-light rounded-3 @error('description') is-invalid @enderror" 
                                          name="description" rows="3" placeholder="Description de l'activité">{{ old('description', $activity->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row g-4 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-secondary small text-uppercase">Date de début <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control border-0 bg-light rounded-3 py-3 @error('date_debut') is-invalid @enderror" 
                                           name="date_debut" value="{{ old('date_debut', $activity->date_debut->format('Y-m-d')) }}" required>
                                    @error('date_debut')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-secondary small text-uppercase">Date de fin <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control border-0 bg-light rounded-3 py-3 @error('date_fin') is-invalid @enderror" 
                                           name="date_fin" value="{{ old('date_fin', $activity->date_fin->format('Y-m-d')) }}" required>
                                    @error('date_fin')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row g-4 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-secondary small text-uppercase">Statut</label>
                                    <select class="form-select border-0 bg-light rounded-3 py-3 @error('statut') is-invalid @enderror" 
                                            name="statut">
                                        <option value="en_attente" {{ old('statut', $activity->statut) == 'en_attente' ? 'selected' : '' }}>En attente</option>
                                        <option value="en_cours" {{ old('statut', $activity->statut) == 'en_cours' ? 'selected' : '' }}>En cours</option>
                                        <option value="termine" {{ old('statut', $activity->statut) == 'termine' ? 'selected' : '' }}>Terminé</option>
                                        <option value="bloque" {{ old('statut', $activity->statut) == 'bloque' ? 'selected' : '' }}>Bloqué</option>
                                    </select>
                                    @error('statut')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-secondary small text-uppercase">Taux d'avancement (%)</label>
                                    <input type="number" class="form-control border-0 bg-light rounded-3 py-3 @error('taux_avancement') is-invalid @enderror" 
                                           name="taux_avancement" value="{{ old('taux_avancement', $activity->taux_avancement) }}" 
                                           min="0" max="100" step="0.1">
                                    @error('taux_avancement')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold text-secondary small text-uppercase">Assigné à</label>
                                <select class="form-select border-0 bg-light rounded-3 py-3 @error('owner_id') is-invalid @enderror" 
                                        name="owner_id">
                                    <option value="">Sélectionner un utilisateur</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ old('owner_id', $activity->owner_id) == $user->id ? 'selected' : '' }}>
                                            {{ $user->display_name ?? $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('owner_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold text-secondary small text-uppercase">Notes</label>
                                <textarea class="form-control border-0 bg-light rounded-3 @error('notes') is-invalid @enderror" 
                                          name="notes" rows="2" placeholder="Notes supplémentaires">{{ old('notes', $activity->notes) }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-4 pt-4 border-top">
                                <a href="{{ $redirectTo }}" class="btn btn-outline-secondary rounded-pill px-4">
                                    <i class="fas fa-times me-2"></i>Annuler
                                </a>
                                <button type="submit" class="btn btn-primary rounded-pill px-4">
                                    <i class="fas fa-save me-2"></i>Enregistrer les modifications
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
