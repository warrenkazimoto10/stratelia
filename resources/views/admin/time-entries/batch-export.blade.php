@extends('layouts.app')

@section('title', 'Export en masse - Feuilles de temps')

@section('content')
<div class="container-fluid p-0" style="background: linear-gradient(to bottom, #f0f9ff 0%, #f8fafc 100%); min-height: 100vh;">
    <!-- Header -->
    <div class="header-premium-modern shadow-lg mb-4 mb-md-5" style="background: linear-gradient(135deg, #00AE9E 0%, #33C2B5 100%); color: white; padding: 4rem 2rem; position: relative; overflow: hidden;">
        <div class="container-fluid position-relative" style="z-index: 2;">
            <div class="d-flex align-items-center mb-2 mb-md-3">
                <div class="icon-wrapper me-2 me-md-3 d-none d-sm-flex" style="width: 50px; height: 50px; background: rgba(255,255,255,0.2); border-radius: 20px; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(10px);">
                    <i class="fas fa-download fs-2"></i>
                </div>
                <div>
                    <h1 class="display-4 fw-bold mb-1 mb-md-2" style="color: white; text-shadow: 0 2px 10px rgba(0,0,0,0.2);">
                        Export en masse
                    </h1>
                    <p class="lead mb-0 d-none d-md-block" style="color: rgba(255,255,255,0.95); font-weight: 300;">
                        Exporter les feuilles de temps de plusieurs utilisateurs
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid px-4 pb-5">
        <form action="{{ route('admin.time-entries.batch-export.process') }}" method="POST" id="batchExportForm">
            @csrf
            
            <div class="row g-4">
                <div class="col-12 col-lg-8">
                    <!-- Sélection utilisateurs -->
                    <div class="card border-0 shadow-sm rounded-4 mb-4" style="background: white; overflow: hidden;">
                        <div class="card-header p-4" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); border-bottom: 2px solid #e2e8f0;">
                            <div class="d-flex align-items-center justify-content-between">
                                <h5 class="mb-0 fw-bold text-dark">
                                    <i class="fas fa-users me-2 text-primary"></i>Sélection des utilisateurs
                                </h5>
                                <div>
                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="selectAll()">Tout sélectionner</button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="deselectAll()">Tout désélectionner</button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-2" style="max-height: 400px; overflow-y: auto;">
                                @foreach($users as $user)
                                <div class="col-12 col-md-6">
                                    <div class="form-check p-3 rounded" style="background: #f8fafc; border: 2px solid #e2e8f0;">
                                        <input class="form-check-input" type="checkbox" name="user_ids[]" value="{{ $user->id }}" id="user_{{ $user->id }}">
                                        <label class="form-check-label w-100" for="user_{{ $user->id }}">
                                            <div class="fw-bold">{{ $user->name }}</div>
                                            <small class="text-muted">{{ $user->email }}</small>
                                        </label>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Période -->
                    <div class="card border-0 shadow-sm rounded-4 mb-4" style="background: white; overflow: hidden;">
                        <div class="card-header p-4" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); border-bottom: 2px solid #e2e8f0;">
                            <h5 class="mb-0 fw-bold text-dark">
                                <i class="fas fa-calendar-alt me-2 text-primary"></i>Période
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Date début <span class="text-danger">*</span></label>
                                    <input type="date" name="start" class="form-control form-control-lg" value="{{ $startDate->format('Y-m-d') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Date fin <span class="text-danger">*</span></label>
                                    <input type="date" name="end" class="form-control form-control-lg" value="{{ $endDate->format('Y-m-d') }}" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Format -->
                    <div class="card border-0 shadow-sm rounded-4 mb-4" style="background: white; overflow: hidden;">
                        <div class="card-header p-4" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); border-bottom: 2px solid #e2e8f0;">
                            <h5 class="mb-0 fw-bold text-dark">
                                <i class="fas fa-file-export me-2 text-primary"></i>Format d'export
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="format" id="format_zip" value="zip" checked>
                                        <label class="form-check-label fw-bold" for="format_zip">
                                            ZIP avec fichiers PDF individuels
                                        </label>
                                        <small class="text-muted d-block ms-4">Chaque utilisateur aura son propre fichier PDF dans une archive ZIP</small>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="format" id="format_excel" value="excel_consolidated">
                                        <label class="form-check-label fw-bold" for="format_excel">
                                            Excel consolidé
                                        </label>
                                        <small class="text-muted d-block ms-4">Tous les utilisateurs dans un seul fichier Excel (une feuille par utilisateur)</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-4">
                    <!-- Aide -->
                    <div class="card border-0 shadow-sm rounded-4 mb-4" style="background: linear-gradient(135deg, #E3F2FD 0%, #BBDEFB 100%);">
                        <div class="card-body p-4">
                            <h6 class="fw-bold mb-3">
                                <i class="fas fa-info-circle me-2"></i>Information
                            </h6>
                            <p class="small mb-0">
                                L'export en masse peut prendre quelques instants selon le nombre d'utilisateurs sélectionnés. Veuillez patienter pendant le traitement.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Boutons -->
            <div class="d-flex gap-2 justify-content-end mt-4">
                <a href="{{ route('admin.time-entries.index') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2">
                    <i class="fas fa-times me-2"></i>Annuler
                </a>
                <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-sm" id="exportBtn">
                    <i class="fas fa-download me-2"></i>Exporter
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function selectAll() {
    document.querySelectorAll('input[name="user_ids[]"]').forEach(cb => cb.checked = true);
}

function deselectAll() {
    document.querySelectorAll('input[name="user_ids[]"]').forEach(cb => cb.checked = false);
}

document.getElementById('batchExportForm').addEventListener('submit', function(e) {
    const checked = document.querySelectorAll('input[name="user_ids[]"]:checked').length;
    if (checked === 0) {
        e.preventDefault();
        alert('Veuillez sélectionner au moins un utilisateur.');
        return false;
    }
    
    const btn = document.getElementById('exportBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Export en cours...';
});
</script>
@endpush
@endsection
