@extends('layouts.app')

@section('title', 'Nouveau OSP | Stratelia')

@section('content')
@php
    $redirectToCreate = request('redirect_to', route('objectifs-specifiques.index'));
@endphp
<div class="container-fluid p-0" style="background: #f8fafc; min-height: 100vh;">
    <!-- Header Premium -->
    <div class="header-premium shadow-sm mb-4" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 3rem 2rem; position: relative; overflow: hidden;">
        <div style="position: absolute; top: -20px; right: -20px; font-size: 15rem; color: rgba(255,255,255,0.1); transform: rotate(-15deg);">
            <i class="fas fa-plus-circle"></i>
        </div>
        
        <div class="container-fluid position-relative">
            <div class="d-flex align-items-center mb-4">
                <a href="{{ route('objectifs-specifiques.index') }}" class="btn btn-link p-0 me-3 text-white transition-all hover-scale">
                    <i class="fas fa-arrow-left fs-4"></i>
                </a>
                <nav aria-label="breadcrumb" style="flex: 1; overflow-x: auto; -webkit-overflow-scrolling: touch;">
                    <ol class="breadcrumb mb-0 bg-transparent p-0" style="display: flex; flex-wrap: nowrap; align-items: center; white-space: nowrap; margin: 0;">
                        <li class="breadcrumb-item" style="display: flex; align-items: center; flex-shrink: 0;"><a href="{{ route('dashboard.personal') }}" class="text-white-50 text-decoration-none">Dashboard</a></li>
                        <li class="breadcrumb-item" style="display: flex; align-items: center; flex-shrink: 0; margin-left: 0.5rem;"><span class="text-white-50 mx-1">/</span><a href="{{ route('piliers.index') }}" class="text-white-50 text-decoration-none">Piliers</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page" style="display: flex; align-items: center; flex-shrink: 0; margin-left: 0.5rem;"><span class="text-white-50 mx-1">/</span>Nouvel OSP</li>
                    </ol>
                </nav>
            </div>

            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="display-5 fw-bold mb-2">Nouvel Objectif Spécifique</h1>
                    <p class="lead text-white-50 mb-0">Définissez un objectif opérationnel concret pour votre stratégie.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid px-4">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h5 class="fw-bold text-dark mb-0">Configurations de l'Objectif</h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('objectifs-specifiques.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="redirect_to" value="{{ $redirectToCreate }}">
                            <div class="row g-4 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-secondary small text-uppercase">Objectif Stratégique Parent <span class="text-danger">*</span></label>
                                    <select class="form-select border-0 bg-light rounded-3 py-3 @error('objectif_strategique_id') is-invalid @enderror" 
                                            name="objectif_strategique_id" id="osSelect" required>
                                        <option value="">Sélectionner l'OS parent</option>
                                        @foreach($objectifsStrategiques as $os)
                                            <option value="{{ $os->id }}" {{ (old('objectif_strategique_id') == $os->id || request('objectif_strategique_id') == $os->id) ? 'selected' : '' }}>
                                                {{ $os->code_complet }} - {{ $os->libelle }}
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
                                           name="code" value="{{ old('code') }}" placeholder="Ex: OSP-1.1" required>
                                    @error('code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold text-secondary small text-uppercase">Libellé de l'objectif <span class="text-danger">*</span></label>
                                <input type="text" class="form-control border-0 bg-light rounded-3 py-3 @error('libelle') is-invalid @enderror" 
                                       name="libelle" value="{{ old('libelle') }}" placeholder="Décrivez l'objectif en quelques mots" required>
                                @error('libelle')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold text-secondary small text-uppercase">Description détaillée</label>
                                <textarea class="form-control border-0 bg-light rounded-3 py-3 @error('description') is-invalid @enderror" 
                                          name="description" rows="4" placeholder="Précisez le contexte et les résultats attendus">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row g-4 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-secondary small text-uppercase">Responsable (Owner)</label>
                                    <select class="form-select border-0 bg-light rounded-3 py-3 @error('owner_id') is-invalid @enderror" name="owner_id">
                                        <option value="">Assigner un responsable</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}" {{ old('owner_id') == $user->id ? 'selected' : '' }}>
                                                {{ $user->display_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-secondary small text-uppercase">Date d'échéance</label>
                                    <input type="date" class="form-control border-0 bg-light rounded-3 py-3" name="date_echeance" value="{{ old('date_echeance') }}">
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-3 pt-3">
                                <a href="{{ $redirectToCreate }}" class="btn btn-light px-4 py-3 fw-bold rounded-3">Annuler</a>
                                <button type="submit" class="btn btn-primary px-5 py-3 fw-bold rounded-3 shadow-sm">Créer l'objectif</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold text-dark mb-4 border-bottom pb-3">Informations</h5>
                        <div class="info-item d-flex mb-3">
                            <div class="icon-circle bg-success-soft text-success me-3">
                                <i class="fas fa-bullseye"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Directives</h6>
                                <p class="text-secondary small mb-0">L'OSP est le dernier niveau de la hiérarchie. Il sert de base pour mesurer la stratégie.</p>
                            </div>
                        </div>
                        <div class="info-item d-flex">
                            <div class="icon-circle bg-primary-soft text-primary me-3">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Impact</h6>
                                <p class="text-secondary small mb-0">La progression saisie sur cet OSP remontera automatiquement vers l'OS et le Pilier associé.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="osDetailsCard" class="card border-0 shadow-sm rounded-4 overflow-hidden transition-all" style="display: none;">
                    <div id="osCardHeader" class="card-header border-0 py-3 px-4">
                        <h6 class="fw-bold text-white mb-0">Détails OS Parent</h6>
                    </div>
                    <div class="card-body p-4">
                        <div id="osInfoContent"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .header-premium { min-height: 280px; }
    .bg-light { background-color: #f1f5f9 !important; }
    .icon-circle { width: 40px; height: 40px; border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .bg-success-soft { background-color: #ecfdf5; }
    .bg-primary-soft { background-color: #eff6ff; }
    .transition-all { transition: all 0.3s ease; }
    .hover-scale:hover { transform: scale(1.1); }
</style>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const osSelect = document.getElementById('osSelect');
    const osCard = document.getElementById('osDetailsCard');
    const osHeader = document.getElementById('osCardHeader');
    const osContent = document.getElementById('osInfoContent');
    
    const osData = @json($objectifsStrategiques);

    function updateOSInfo() {
        const id = osSelect.value;
        const os = osData.find(o => o.id == id);
        
        if (os) {
            const color = os.pilier ? os.pilier.color : '#007bff';
            osHeader.style.backgroundColor = color;
            osContent.innerHTML = `
                <div class="mb-3">
                    <label class="text-secondary small fw-bold text-uppercase d-block mb-1">Libellé</label>
                    <span class="fw-bold text-dark">${os.libelle}</span>
                </div>
                <div class="mb-3">
                    <label class="text-secondary small fw-bold text-uppercase d-block mb-1">Pilier</label>
                    <span class="badge px-3 py-2 rounded-3" style="background: ${color}20; color: ${color}; border: 1px solid ${color}40;">
                        ${os.pilier ? os.pilier.libelle : 'N/A'}
                    </span>
                </div>
                <div>
                    <label class="text-secondary small fw-bold text-uppercase d-block mb-1">Progression actuelle</label>
                    <div class="d-flex align-items-center">
                        <div class="progress flex-grow-1 rounded-pill" style="height: 6px; background: #eaedf0;">
                            <div class="progress-bar rounded-pill" style="width: ${os.taux_avancement}%; background: ${color};"></div>
                        </div>
                        <span class="ms-3 fw-bold" style="color: ${color}">${parseFloat(os.taux_avancement).toFixed(1)}%</span>
                    </div>
                </div>
            `;
            osCard.style.display = 'block';
        } else {
            osCard.style.display = 'none';
        }
    }

    osSelect.addEventListener('change', updateOSInfo);
    if (osSelect.value) updateOSInfo();
});
</script>
@endpush
@endsection