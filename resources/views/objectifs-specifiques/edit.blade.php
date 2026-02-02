@extends('layouts.app')

@section('title', 'Modifier OSP | ' . $objectifSpecifique->libelle)

@php
    $baseColor = $objectifSpecifique->getHierarchicalColor(2);
    $textColor = $objectifSpecifique->getTextColor($baseColor);
    $os = $objectifSpecifique->objectifStrategique;
    $redirectToEdit = request('redirect_to', route('objectifs-specifiques.show', $objectifSpecifique));
@endphp

@section('content')
<div class="container-fluid p-0" style="background: #f8fafc; min-height: 100vh;">
    <!-- Header Premium -->
    <div class="header-premium shadow-sm mb-4" style="background: {{ $baseColor }}; color: {{ $textColor }}; padding: 3rem 2rem; position: relative; overflow: hidden;">
        <div style="position: absolute; top: -20px; right: -20px; font-size: 15rem; color: rgba(255,255,255,0.1); transform: rotate(-15deg);">
            <i class="fas fa-edit"></i>
        </div>
        
        <div class="container-fluid position-relative">
            <div class="d-flex align-items-center mb-4">
                <a href="{{ $redirectToEdit }}" class="btn btn-link p-0 me-3 text-white transition-all hover-scale">
                    <i class="fas fa-arrow-left fs-4"></i>
                </a>
                <nav aria-label="breadcrumb" style="flex: 1; overflow-x: auto; -webkit-overflow-scrolling: touch;">
                    <ol class="breadcrumb mb-0 bg-transparent p-0" style="display: flex; flex-wrap: nowrap; align-items: center; white-space: nowrap; margin: 0;">
                        <li class="breadcrumb-item" style="display: flex; align-items: center; flex-shrink: 0;"><a href="{{ route('dashboard.personal') }}" class="text-white-50 text-decoration-none">Dashboard</a></li>
                        <li class="breadcrumb-item" style="display: flex; align-items: center; flex-shrink: 0; margin-left: 0.5rem;"><span class="text-white-50 mx-1">/</span><a href="{{ route('piliers.index') }}" class="text-white-50 text-decoration-none">Piliers</a></li>
                        <li class="breadcrumb-item" style="display: flex; align-items: center; flex-shrink: 0; margin-left: 0.5rem;"><span class="text-white-50 mx-1">/</span><a href="{{ route('objectifs-specifiques.show', $objectifSpecifique) }}" class="text-white-50 text-decoration-none">{{ $objectifSpecifique->code }}</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page" style="display: flex; align-items: center; flex-shrink: 0; margin-left: 0.5rem;"><span class="text-white-50 mx-1">/</span>Modifier</li>
                    </ol>
                </nav>
            </div>

            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="display-5 fw-bold mb-2">Modifier l'Objectif Spécifique</h1>
                    <p class="lead text-white-50 mb-0">Mettez à jour les paramètres de votre objectif stratégique.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid px-4 pb-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-body p-5">
                        <form action="{{ route('objectifs-specifiques.update', $objectifSpecifique) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="redirect_to" value="{{ $redirectToEdit }}">
                            
                            <div class="row g-4 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-secondary small text-uppercase">Objectif Stratégique Parent <span class="text-danger">*</span></label>
                                    <select class="form-select border-0 bg-light rounded-3 py-3 @error('objectif_strategique_id') is-invalid @enderror" 
                                            name="objectif_strategique_id" required>
                                        @foreach(App\Models\ObjectifStrategique::all() as $o)
                                            <option value="{{ $o->id }}" {{ old('objectif_strategique_id', $objectifSpecifique->objectif_strategique_id) == $o->id ? 'selected' : '' }}>
                                                {{ $o->code_complet }} - {{ $o->libelle }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('objectif_strategique_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-secondary small text-uppercase">Code de l'OSP <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control border-0 bg-light rounded-3 py-3 @error('code') is-invalid @enderror" 
                                           name="code" value="{{ old('code', $objectifSpecifique->code) }}" required>
                                    @error('code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold text-secondary small text-uppercase">Libellé de l'objectif <span class="text-danger">*</span></label>
                                <input type="text" class="form-control border-0 bg-light rounded-3 py-3 @error('libelle') is-invalid @enderror" 
                                       name="libelle" value="{{ old('libelle', $objectifSpecifique->libelle) }}" required>
                                @error('libelle')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold text-secondary small text-uppercase">Description</label>
                                <textarea class="form-control border-0 bg-light rounded-3 py-3 @error('description') is-invalid @enderror" 
                                          name="description" rows="5">{{ old('description', $objectifSpecifique->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row g-4 mb-5">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-secondary small text-uppercase">Responsable</label>
                                    <select class="form-select border-0 bg-light rounded-3 py-3" name="owner_id">
                                        <option value="">Sélectionner un owner</option>
                                        @foreach(App\Models\User::all() as $user)
                                            <option value="{{ $user->id }}" {{ old('owner_id', $objectifSpecifique->owner_id) == $user->id ? 'selected' : '' }}>
                                                {{ $user->display_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-secondary small text-uppercase">Date d'échéance</label>
                                    <input type="date" class="form-control border-0 bg-light rounded-3 py-3" 
                                           name="date_echeance" value="{{ old('date_echeance', $objectifSpecifique->date_echeance ? $objectifSpecifique->date_echeance->format('Y-m-d') : '') }}">
                                </div>
                                {{-- Date de réalisation masquée - Elle est gérée automatiquement lorsque la progression passe à 100% --}}
                                {{-- <div class="col-md-4">
                                    <label class="form-label fw-bold text-secondary small text-uppercase">Date de réalisation</label>
                                    <input type="date" class="form-control border-0 bg-light rounded-3 py-3" 
                                           name="date_realisation" value="{{ old('date_realisation', $objectifSpecifique->date_realisation ? $objectifSpecifique->date_realisation->format('Y-m-d') : '') }}">
                                </div> --}}
                            </div>

                            <div class="d-flex justify-content-end gap-3 border-top pt-4">
                                <a href="{{ $redirectToEdit }}" class="btn btn-light px-4 py-3 fw-bold rounded-3">Annuler les changements</a>
                                <button type="submit" class="btn btn-primary px-5 py-3 fw-bold rounded-3 shadow-sm" style="background-color: {{ $baseColor }}; border-color: {{ $baseColor }};">
                                    <i class="fas fa-save me-2"></i>Mettre à jour l'objectif
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .header-premium { min-height: 280px; }
    .bg-light { background-color: #f1f5f9 !important; }
    .transition-all { transition: all 0.3s ease; }
    .hover-scale:hover { transform: scale(1.1); }
</style>
@endsection