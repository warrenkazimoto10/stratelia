// Gestion de la création rapide depuis le calendrier

document.addEventListener('DOMContentLoaded', function() {
    initializeQuickAdd();
});

function initializeQuickAdd() {
    // Fonction globale pour ouvrir le modal quick-add
    window.openQuickAddModal = function(date, heureDebut = null, heureFin = null) {
        const modal = new bootstrap.Modal(document.getElementById('quickAddModal'));
        const form = document.getElementById('quickAddForm');
        
        // Pré-remplir les champs
        if (date) {
            document.getElementById('quickAddDate').value = date;
        } else {
            document.getElementById('quickAddDate').value = new Date().toISOString().split('T')[0];
        }
        
        if (heureDebut) {
            document.getElementById('quickAddHeureDebut').value = heureDebut;
        }
        
        if (heureFin) {
            document.getElementById('quickAddHeureFin').value = heureFin;
        }
        
        // Réinitialiser la description
        document.getElementById('quickAddDescription').value = '';
        document.getElementById('quickAddCharCount').textContent = '0';
        
        // Gérer la soumission du formulaire
        form.addEventListener('submit', handleQuickAddSubmit, { once: true });
        
        // Ouvrir le modal
        modal.show();
    };
    
    // Gérer la soumission AJAX du formulaire
    function handleQuickAddSubmit(e) {
        e.preventDefault();
        
        const form = e.target;
        const formData = new FormData(form);
        const submitButton = form.querySelector('button[type="submit"]');
        const originalText = submitButton.innerHTML;
        
        // Désactiver le bouton et afficher un loader
        submitButton.disabled = true;
        submitButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Enregistrement...';
        
        // Envoyer la requête AJAX
        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            }
        })
        .then(response => {
            const contentType = response.headers.get('content-type');
            if (contentType && contentType.includes('application/json')) {
                return response.json().then(data => {
                    if (!response.ok) {
                        throw data;
                    }
                    return data;
                });
            }
            // Si ce n'est pas du JSON, c'est probablement une redirection HTML
            if (response.ok) {
                return { success: true, message: 'Activité créée avec succès !' };
            }
            throw new Error('Une erreur est survenue');
        })
        .then(data => {
            // Succès - fermer le modal et rafraîchir la page
            const modal = bootstrap.Modal.getInstance(document.getElementById('quickAddModal'));
            modal.hide();
            
            // Afficher un message de succès
            showSuccessMessage('Activité créée avec succès !');
            
            // Rafraîchir la page après un court délai
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        })
        .catch(error => {
            // Erreur - réactiver le bouton et afficher l'erreur
            submitButton.disabled = false;
            submitButton.innerHTML = originalText;
            
            // Afficher l'erreur
            const errorMessage = error.message || (typeof error === 'string' ? error : 'Une erreur est survenue lors de la création.');
            showErrorMessage(errorMessage);
            
            // Si c'est une erreur de validation, afficher les erreurs
            if (error.errors) {
                displayValidationErrors(error.errors);
            }
            
            // Si c'est un avertissement de chevauchement, proposer d'ignorer
            if (error.overlap_warning) {
                const ignoreOverlap = confirm(error.message + '\n\nVoulez-vous continuer quand même ?');
                if (ignoreOverlap) {
                    formData.append('ignore_overlap', '1');
                    form.dispatchEvent(new Event('submit'));
                }
            }
        });
    }
    
    // Fonction pour afficher les erreurs de validation
    function displayValidationErrors(errors) {
        // Créer un conteneur d'erreurs s'il n'existe pas
        let errorContainer = document.getElementById('quickAddErrors');
        if (!errorContainer) {
            errorContainer = document.createElement('div');
            errorContainer.id = 'quickAddErrors';
            errorContainer.className = 'alert alert-danger';
            const form = document.getElementById('quickAddForm');
            form.insertBefore(errorContainer, form.querySelector('.modal-body'));
        }
        
        // Afficher les erreurs
        let errorHtml = '<ul class="mb-0">';
        for (const [field, messages] of Object.entries(errors)) {
            messages.forEach(message => {
                errorHtml += `<li>${message}</li>`;
            });
        }
        errorHtml += '</ul>';
        errorContainer.innerHTML = errorHtml;
    }
    
    // Fonction pour afficher un message de succès
    function showSuccessMessage(message) {
        // Utiliser Toastr si disponible, sinon alert
        if (typeof toastr !== 'undefined') {
            toastr.success(message);
        } else {
            alert(message);
        }
    }
    
    // Fonction pour afficher un message d'erreur
    function showErrorMessage(message) {
        // Utiliser Toastr si disponible, sinon alert
        if (typeof toastr !== 'undefined') {
            toastr.error(message);
        } else {
            alert(message);
        }
    }
}
