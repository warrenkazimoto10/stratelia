// Gestion de la feuille de temps

document.addEventListener('DOMContentLoaded', function() {
    // Initialisation
    initializeTimesheet();
});

function initializeTimesheet() {
    // Validation des formulaires
    setupFormValidation();
    
    // Gestion du calendrier
    setupCalendar();
    
    // Vérification des chevauchements
    setupOverlapCheck();
}

// Validation des formulaires
function setupFormValidation() {
    const forms = document.querySelectorAll('#timeEntryForm');
    
    forms.forEach(form => {
        if (!form) return;
        
        form.addEventListener('submit', function(e) {
            const timeMode = document.querySelector('input[name="time_mode"]:checked')?.value;
            
            if (timeMode === 'range') {
                const heureDebut = document.getElementById('heure_debut')?.value;
                const heureFin = document.getElementById('heure_fin')?.value;
                
                if (!heureDebut || !heureFin) {
                    e.preventDefault();
                    alert('Veuillez remplir les heures de début et de fin.');
                    return false;
                }
                
                if (heureDebut >= heureFin) {
                    e.preventDefault();
                    alert('L\'heure de fin doit être supérieure à l\'heure de début.');
                    return false;
                }
            } else if (timeMode === 'duration') {
                const duree = document.getElementById('duree_heures')?.value;
                
                if (!duree || parseFloat(duree) <= 0) {
                    e.preventDefault();
                    alert('Veuillez saisir une durée valide.');
                    return false;
                }
            }
        });
    });
}

// Gestion du calendrier
function setupCalendar() {
    // Navigation mois/semaine
    window.changeMonth = function(direction) {
        const currentDate = new Date(document.getElementById('currentMonthDisplay')?.dataset.date || new Date());
        currentDate.setMonth(currentDate.getMonth() + direction);
        
        const dateStr = currentDate.toISOString().split('T')[0];
        const view = document.getElementById('viewToggle')?.checked ? 'week' : 'month';
        const url = window.location.pathname + '?date=' + dateStr + '&view=' + view;
        window.location.href = url;
    };
    
    window.goToToday = function() {
        const today = new Date().toISOString().split('T')[0];
        const view = document.getElementById('viewToggle')?.checked ? 'week' : 'month';
        const url = window.location.pathname + '?date=' + today + '&view=' + view;
        window.location.href = url;
    };
    
    window.toggleView = function() {
        const view = document.getElementById('viewToggle')?.checked ? 'week' : 'month';
        const currentDate = new Date(document.getElementById('currentMonthDisplay')?.dataset.date || new Date());
        const dateStr = currentDate.toISOString().split('T')[0];
        const url = window.location.pathname + '?date=' + dateStr + '&view=' + view;
        window.location.href = url;
    };
}

// Vérification des chevauchements
function setupOverlapCheck() {
    const heureDebutInput = document.getElementById('heure_debut');
    const heureFinInput = document.getElementById('heure_fin');
    const dateInput = document.querySelector('input[name="date"]');
    
    if (heureDebutInput && heureFinInput && dateInput) {
        [heureDebutInput, heureFinInput, dateInput].forEach(input => {
            input.addEventListener('change', function() {
                checkOverlap();
            });
        });
    }
}

async function checkOverlap() {
    const date = document.querySelector('input[name="date"]')?.value;
    const heureDebut = document.getElementById('heure_debut')?.value;
    const heureFin = document.getElementById('heure_fin')?.value;
    const timeEntryId = document.querySelector('input[name="_method"]')?.value === 'PUT' 
        ? window.location.pathname.split('/').pop() 
        : null;
    
    if (!date || !heureDebut || !heureFin) {
        return;
    }
    
    try {
        const response = await fetch('{{ route("api.time-entries.check-overlap") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
            },
            body: JSON.stringify({
                date: date,
                heure_debut: heureDebut,
                heure_fin: heureFin,
                time_entry_id: timeEntryId
            })
        });
        
        const data = await response.json();
        
        if (data.has_overlap) {
            showOverlapWarning(data);
        } else {
            hideOverlapWarning();
        }
    } catch (error) {
        console.error('Erreur lors de la vérification des chevauchements:', error);
    }
}

function showOverlapWarning(data) {
    // Afficher un avertissement visuel
    const warningDiv = document.getElementById('overlap-warning') || createOverlapWarning();
    warningDiv.style.display = 'block';
    warningDiv.innerHTML = `
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Chevauchement détecté !</strong> Cette activité chevauche avec ${data.count} autre(s) activité(s).
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
}

function hideOverlapWarning() {
    const warningDiv = document.getElementById('overlap-warning');
    if (warningDiv) {
        warningDiv.style.display = 'none';
    }
}

function createOverlapWarning() {
    const div = document.createElement('div');
    div.id = 'overlap-warning';
    div.style.display = 'none';
    const form = document.getElementById('timeEntryForm');
    if (form) {
        form.insertBefore(div, form.firstChild);
    }
    return div;
}

// Calcul des totaux
async function loadTotals(date) {
    try {
        const response = await fetch(`{{ route('api.time-entries.totals') }}?date=${date}`);
        const data = await response.json();
        
        // Mettre à jour les affichages de totaux
        updateTotalsDisplay(data);
    } catch (error) {
        console.error('Erreur lors du chargement des totaux:', error);
    }
}

function updateTotalsDisplay(totals) {
    // Mettre à jour les éléments d'affichage des totaux
    const dayTotal = document.getElementById('total-day');
    const weekTotal = document.getElementById('total-week');
    const monthTotal = document.getElementById('total-month');
    
    if (dayTotal) {
        dayTotal.textContent = totals.day.total_hours + 'h';
    }
    if (weekTotal) {
        weekTotal.textContent = totals.week.total_hours + 'h';
    }
    if (monthTotal) {
        monthTotal.textContent = totals.month.total_hours + 'h';
    }
}

// Fonctions utilitaires
function formatTime(hours, minutes) {
    let result = '';
    if (hours > 0) {
        result += hours + 'h';
    }
    if (minutes > 0) {
        result += (result ? ' ' : '') + minutes + 'min';
    }
    return result || '0h';
}

function parseTime(timeString) {
    const parts = timeString.split(':');
    return {
        hours: parseInt(parts[0]),
        minutes: parseInt(parts[1])
    };
}

// Export des fonctions globales
window.timesheet = {
    checkOverlap: checkOverlap,
    loadTotals: loadTotals,
    formatTime: formatTime,
    parseTime: parseTime
};
