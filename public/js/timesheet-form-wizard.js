// Gestion du formulaire wizard mobile

let currentStep = 1;
const totalSteps = 4;

document.addEventListener('DOMContentLoaded', function() {
    initializeWizard();
});

function initializeWizard() {
    updateStepDisplay();
    
    // Boutons navigation
    document.getElementById('next-btn')?.addEventListener('click', nextStep);
    document.getElementById('prev-btn')?.addEventListener('click', prevStep);
    
    // Presets de durée
    document.querySelectorAll('.preset-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const duration = parseInt(this.dataset.duration);
            applyDurationPreset(duration);
        });
    });
    
    // Compteur de caractères
    const descriptionTextarea = document.getElementById('wizard-description');
    if (descriptionTextarea) {
        descriptionTextarea.addEventListener('input', function() {
            document.getElementById('char-count').textContent = this.value.length;
        });
        document.getElementById('char-count').textContent = descriptionTextarea.value.length;
    }
    
    // Récurrence
    document.getElementById('wizard-recurring')?.addEventListener('change', function() {
        const options = document.getElementById('recurrence-options');
        if (this.checked) {
            options.style.display = 'block';
        } else {
            options.style.display = 'none';
        }
    });
    
    // Fréquence récurrence
    document.getElementById('wizard-recurring-frequency')?.addEventListener('change', function() {
        const weeklyDays = document.getElementById('weekly-days');
        if (this.value === 'weekly') {
            weeklyDays.style.display = 'block';
        } else {
            weeklyDays.style.display = 'none';
        }
    });
    
    // Jours de la semaine
    document.querySelectorAll('.day-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            this.classList.toggle('active');
            updateRecurringDays();
        });
    });
    
    // Charger les suggestions de description
    loadDescriptionSuggestions();
    
    // Calcul automatique de la durée
    const heureDebut = document.getElementById('wizard-heure-debut');
    const heureFin = document.getElementById('wizard-heure-fin');
    if (heureDebut && heureFin) {
        [heureDebut, heureFin].forEach(input => {
            input.addEventListener('change', function() {
                // Validation : heure fin > heure début
                if (heureDebut.value && heureFin.value) {
                    if (heureFin.value <= heureDebut.value) {
                        toastr.error('L\'heure de fin doit être supérieure à l\'heure de début');
                        heureFin.value = '';
                    }
                }
            });
        });
    }
}

function nextStep() {
    if (validateCurrentStep()) {
        if (currentStep < totalSteps) {
            currentStep++;
            updateStepDisplay();
        } else {
            // Dernière étape : soumettre le formulaire
            submitForm();
        }
    }
}

function prevStep() {
    if (currentStep > 1) {
        currentStep--;
        updateStepDisplay();
    }
}

function validateCurrentStep() {
    switch(currentStep) {
        case 1:
            const date = document.getElementById('wizard-date').value;
            const heureDebut = document.getElementById('wizard-heure-debut').value;
            const heureFin = document.getElementById('wizard-heure-fin').value;
            
            if (!date) {
                toastr.error('Veuillez sélectionner une date');
                return false;
            }
            if (!heureDebut || !heureFin) {
                toastr.error('Veuillez remplir les heures de début et de fin');
                return false;
            }
            if (heureFin <= heureDebut) {
                toastr.error('L\'heure de fin doit être supérieure à l\'heure de début');
                return false;
            }
            return true;
            
        case 2:
            const description = document.getElementById('wizard-description').value.trim();
            if (!description || description.length < 3) {
                toastr.error('Veuillez saisir une description (minimum 3 caractères)');
                return false;
            }
            // Sauvegarder dans localStorage pour suggestions
            saveDescriptionToSuggestions(description);
            return true;
            
        case 3:
            // Étape optionnelle, toujours valide
            return true;
            
        case 4:
            // Étape optionnelle, toujours valide
            return true;
            
        default:
            return true;
    }
}

function updateStepDisplay() {
    // Masquer toutes les étapes
    document.querySelectorAll('.wizard-step').forEach(step => {
        step.classList.add('d-none');
    });
    
    // Afficher l'étape courante
    const currentStepEl = document.querySelector(`.wizard-step[data-step="${currentStep}"]`);
    if (currentStepEl) {
        currentStepEl.classList.remove('d-none');
    }
    
    // Mettre à jour l'indicateur
    document.getElementById('current-step').textContent = currentStep;
    const progress = (currentStep / totalSteps) * 100;
    document.getElementById('progress-bar').style.width = progress + '%';
    document.getElementById('progress-bar').setAttribute('aria-valuenow', progress);
    
    // Boutons navigation
    const prevBtn = document.getElementById('prev-btn');
    const nextBtn = document.getElementById('next-btn');
    const submitBtn = document.getElementById('submit-btn');
    
    if (currentStep === 1) {
        prevBtn.style.display = 'none';
        nextBtn.style.display = 'block';
        submitBtn.style.display = 'none';
    } else if (currentStep === totalSteps) {
        prevBtn.style.display = 'block';
        nextBtn.style.display = 'none';
        submitBtn.style.display = 'block';
    } else {
        prevBtn.style.display = 'block';
        nextBtn.style.display = 'block';
        submitBtn.style.display = 'none';
    }
    
    // Scroll vers le haut
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function applyDurationPreset(hours) {
    const heureDebut = document.getElementById('wizard-heure-debut');
    const heureFin = document.getElementById('wizard-heure-fin');
    
    if (!heureDebut.value) {
        heureDebut.value = '09:00';
    }
    
    const [h, m] = heureDebut.value.split(':').map(Number);
    const endTime = new Date();
    endTime.setHours(h + hours, m, 0, 0);
    
    const endHours = String(endTime.getHours()).padStart(2, '0');
    const endMinutes = String(endTime.getMinutes()).padStart(2, '0');
    heureFin.value = `${endHours}:${endMinutes}`;
    
    // Feedback visuel
    document.querySelectorAll('.preset-btn').forEach(btn => btn.classList.remove('active'));
    const clickedBtn = event.target.closest('.preset-btn');
    if (clickedBtn) {
        clickedBtn.classList.add('active');
        setTimeout(() => {
            clickedBtn.classList.remove('active');
        }, 300);
    }
    
    // Feedback haptique si supporté
    if (navigator.vibrate) {
        navigator.vibrate(50);
    }
}

function updateRecurringDays() {
    const selectedDays = [];
    document.querySelectorAll('.day-btn.active').forEach(btn => {
        selectedDays.push(btn.dataset.day);
    });
    const daysInput = document.getElementById('recurring-days');
    if (daysInput) {
        daysInput.value = JSON.stringify(selectedDays);
    }
    
    // Feedback visuel : au moins un jour doit être sélectionné pour hebdomadaire
    if (selectedDays.length === 0 && document.getElementById('wizard-recurring-frequency')?.value === 'weekly') {
        const weeklyDaysDiv = document.getElementById('weekly-days');
        if (weeklyDaysDiv) {
            weeklyDaysDiv.style.border = '2px solid #dc3545';
            setTimeout(() => {
                weeklyDaysDiv.style.border = '';
            }, 2000);
        }
    }
}

function loadDescriptionSuggestions() {
    const suggestions = JSON.parse(localStorage.getItem('timeEntryDescriptions') || '[]');
    if (suggestions.length > 0) {
        const container = document.getElementById('suggestions-list');
        const suggestionsDiv = document.getElementById('description-suggestions');
        
        // Afficher les 5 plus fréquentes
        const topSuggestions = suggestions
            .sort((a, b) => (b.count || 0) - (a.count || 0))
            .slice(0, 5);
        
        topSuggestions.forEach(suggestion => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'btn btn-outline-secondary text-start rounded-pill';
            btn.textContent = suggestion.text;
            btn.onclick = () => {
                document.getElementById('wizard-description').value = suggestion.text;
                document.getElementById('char-count').textContent = suggestion.text.length;
            };
            container.appendChild(btn);
        });
        
        suggestionsDiv.style.display = 'block';
    }
}

function saveDescriptionToSuggestions(description) {
    let suggestions = JSON.parse(localStorage.getItem('timeEntryDescriptions') || '[]');
    
    // Chercher si existe déjà
    const existing = suggestions.find(s => s.text === description);
    if (existing) {
        existing.count = (existing.count || 0) + 1;
    } else {
        suggestions.push({ text: description, count: 1 });
    }
    
    // Garder seulement les 20 plus récentes
    suggestions = suggestions.slice(-20);
    
    localStorage.setItem('timeEntryDescriptions', JSON.stringify(suggestions));
}

function submitForm() {
    const form = document.getElementById('mobileWizardForm');
    
    // Préparer les données de récurrence si nécessaire
    if (document.getElementById('wizard-recurring')?.checked) {
        const frequency = document.getElementById('wizard-recurring-frequency').value;
        const daysInput = document.getElementById('recurring-days');
        const days = daysInput.value ? JSON.parse(daysInput.value) : [];
        const endDate = document.getElementById('wizard-recurring-end').value;
        
        const pattern = {
            frequency: frequency,
            days: frequency === 'weekly' ? days : [],
        };
        
        // Créer un input hidden pour recurring_pattern
        let patternInput = document.getElementById('recurring-pattern-input');
        if (!patternInput) {
            patternInput = document.createElement('input');
            patternInput.type = 'hidden';
            patternInput.name = 'recurring_pattern';
            patternInput.id = 'recurring-pattern-input';
            form.appendChild(patternInput);
        }
        patternInput.value = JSON.stringify(pattern);
        
        // Ajouter is_recurring
        let recurringInput = document.getElementById('is-recurring-input');
        if (!recurringInput) {
            recurringInput = document.createElement('input');
            recurringInput.type = 'hidden';
            recurringInput.name = 'is_recurring';
            recurringInput.id = 'is-recurring-input';
            recurringInput.value = '1';
            form.appendChild(recurringInput);
        }
        
        // Ajouter recurring_end_date si fourni
        if (endDate) {
            let endDateInput = document.getElementById('recurring-end-date-input');
            if (!endDateInput) {
                endDateInput = document.createElement('input');
                endDateInput.type = 'hidden';
                endDateInput.name = 'recurring_end_date';
                endDateInput.id = 'recurring-end-date-input';
                form.appendChild(endDateInput);
            }
            endDateInput.value = endDate;
        }
    }
    
    // Afficher loader
    const submitBtn = document.getElementById('submit-btn');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Enregistrement...';
    
    // Soumettre
    form.submit();
}
