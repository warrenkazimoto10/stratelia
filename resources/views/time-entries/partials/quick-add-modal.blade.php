<!-- Modal Quick Add -->
<div class="modal fade" id="quickAddModal" tabindex="-1" aria-labelledby="quickAddModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 pb-0" style="background: linear-gradient(135deg, #00AE9E 0%, #33C2B5 100%); color: white; border-radius: 1rem 1rem 0 0 !important;">
                <h5 class="modal-title fw-bold" id="quickAddModalLabel">
                    <i class="fas fa-plus-circle me-2"></i>Nouvelle activité rapide
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="quickAddForm" method="POST" action="{{ route('time-entries.store') }}">
                @csrf
                <input type="hidden" name="redirect_to" value="{{ request('redirect_to', request()->header('referer', route('time-entries.index'))) }}">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Date <span class="text-danger">*</span></label>
                        <input type="date" name="date" id="quickAddDate" class="form-control form-control-lg" required>
                    </div>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-bold">Heure début <span class="text-danger">*</span></label>
                            <input type="time" name="heure_debut" id="quickAddHeureDebut" class="form-control form-control-lg" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold">Heure fin <span class="text-danger">*</span></label>
                            <input type="time" name="heure_fin" id="quickAddHeureFin" class="form-control form-control-lg" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Description <span class="text-danger">*</span></label>
                        <textarea name="description" id="quickAddDescription" class="form-control" rows="3" maxlength="500" placeholder="Ex: Réunion avec les agents de AFG..." required></textarea>
                        <small class="text-muted">
                            <span id="quickAddCharCount">0</span>/500 caractères
                        </small>
                    </div>
                    
                    <div class="alert alert-info mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        <small>Pour plus d'options (lien élément, récurrence), utilisez le formulaire complet.</small>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary rounded-pill" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Annuler
                    </button>
                    <button type="button" class="btn btn-outline-primary rounded-pill" onclick="openFullForm()">
                        <i class="fas fa-cog me-2"></i>Plus d'options
                    </button>
                    <button type="submit" class="btn btn-primary rounded-pill fw-bold">
                        <i class="fas fa-save me-2"></i>Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openFullForm() {
    const date = document.getElementById('quickAddDate').value;
    const heureDebut = document.getElementById('quickAddHeureDebut').value;
    const heureFin = document.getElementById('quickAddHeureFin').value;
    const description = document.getElementById('quickAddDescription').value;
    
    // Construire l'URL avec les paramètres
    const url = new URL('{{ route('time-entries.create') }}', window.location.origin);
    if (date) url.searchParams.set('date', date);
    
    // Ajouter redirect_to selon la route actuelle
    const currentPath = window.location.pathname;
    const redirectTo = currentPath.includes('/calendar') 
        ? '{{ route('time-entries.calendar') }}' 
        : '{{ route('time-entries.index') }}';
    url.searchParams.set('redirect_to', redirectTo);
    
    // Ouvrir le formulaire complet dans une nouvelle page ou rediriger
    window.location.href = url.toString() + 
        (heureDebut ? '&heure_debut=' + heureDebut : '') +
        (heureFin ? '&heure_fin=' + heureFin : '') +
        (description ? '&description=' + encodeURIComponent(description) : '');
}

// Compteur de caractères
document.getElementById('quickAddDescription')?.addEventListener('input', function() {
    document.getElementById('quickAddCharCount').textContent = this.value.length;
});
</script>
