// Gestion du drag & drop pour le calendrier

document.addEventListener('DOMContentLoaded', function() {
    initializeDragAndDrop();
});

function initializeDragAndDrop() {
    // Rendre les activités draggables dans la vue hebdomadaire
    const timelineEntries = document.querySelectorAll('.timeline-entry');
    
    timelineEntries.forEach(entry => {
        makeDraggable(entry);
    });
}

function makeDraggable(element) {
    if (!element) return;
    
    element.draggable = true;
    element.style.cursor = 'move';
    
    // Événement de début de drag
    element.addEventListener('dragstart', function(e) {
        e.dataTransfer.effectAllowed = 'move';
        e.dataTransfer.setData('text/plain', element.dataset.entryId || '');
        element.style.opacity = '0.5';
        
        // Stocker les données de l'activité
        e.dataTransfer.setData('application/json', JSON.stringify({
            id: element.dataset.entryId,
            date: element.dataset.entryDate,
            heureDebut: element.dataset.entryHeureDebut,
            heureFin: element.dataset.entryHeureFin,
        }));
    });
    
    // Événement de fin de drag
    element.addEventListener('dragend', function(e) {
        element.style.opacity = '1';
    });
    
    // Événement de survol pendant le drag
    element.addEventListener('dragover', function(e) {
        e.preventDefault();
        e.dataTransfer.dropEffect = 'move';
    });
}

// Fonction pour gérer le drop dans une cellule du calendrier
function handleDropInCell(cell, event) {
    event.preventDefault();
    
    const data = JSON.parse(event.dataTransfer.getData('application/json'));
    const entryId = data.id;
    
    if (!entryId) return;
    
    // Récupérer la date et l'heure depuis la cellule
    const date = cell.dataset.date || cell.closest('[data-date]')?.dataset.date;
    const hour = cell.dataset.hour || cell.closest('[data-hour]')?.dataset.hour;
    
    if (!date) {
        alert('Impossible de déterminer la date de destination.');
        return;
    }
    
    // Calculer les nouvelles heures
    let nouvelleHeureDebut = hour || data.heureDebut;
    let nouvelleHeureFin = null;
    
    if (data.heureDebut && data.heureFin) {
        // Calculer la durée
        const [startH, startM] = data.heureDebut.split(':').map(Number);
        const [endH, endM] = data.heureFin.split(':').map(Number);
        const startMinutes = startH * 60 + startM;
        const endMinutes = endH * 60 + endM;
        const durationMinutes = endMinutes - startMinutes;
        
        // Appliquer la même durée à partir de la nouvelle heure
        const [newStartH, newStartM] = nouvelleHeureDebut.split(':').map(Number);
        const newStartMinutes = newStartH * 60 + newStartM;
        const newEndMinutes = newStartMinutes + durationMinutes;
        const newEndH = Math.floor(newEndMinutes / 60);
        const newEndM = newEndMinutes % 60;
        nouvelleHeureFin = String(newEndH).padStart(2, '0') + ':' + String(newEndM).padStart(2, '0');
    } else {
        // Durée par défaut d'1 heure
        const [h, m] = nouvelleHeureDebut.split(':').map(Number);
        const endTime = new Date();
        endTime.setHours(h + 1, m, 0, 0);
        nouvelleHeureFin = endTime.toTimeString().slice(0, 5);
    }
    
    // Appeler l'API pour déplacer l'activité
    moveTimeEntry(entryId, date, nouvelleHeureDebut, nouvelleHeureFin);
}

// Fonction pour déplacer une activité
async function moveTimeEntry(entryId, date, heureDebut, heureFin) {
    try {
        const response = await fetch(`/api/time-entries/${entryId}/move`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                date: date,
                heure_debut: heureDebut,
                heure_fin: heureFin,
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            showSuccessMessage('Activité déplacée avec succès !');
            // Rafraîchir la page après un court délai
            setTimeout(() => {
                window.location.reload();
            }, 500);
        } else {
            if (data.overlap_warning) {
                const ignore = confirm(data.message + '\n\nVoulez-vous continuer quand même ?');
                if (ignore) {
                    // Réessayer avec ignore_overlap
                    moveTimeEntryWithIgnore(entryId, date, heureDebut, heureFin);
                }
            } else {
                showErrorMessage(data.message || 'Une erreur est survenue lors du déplacement.');
            }
        }
    } catch (error) {
        console.error('Erreur lors du déplacement:', error);
        showErrorMessage('Une erreur est survenue lors du déplacement.');
    }
}

// Fonction pour déplacer avec ignore_overlap
async function moveTimeEntryWithIgnore(entryId, date, heureDebut, heureFin) {
    try {
        const response = await fetch(`/api/time-entries/${entryId}/move`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                date: date,
                heure_debut: heureDebut,
                heure_fin: heureFin,
                ignore_overlap: true,
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            showSuccessMessage('Activité déplacée avec succès !');
            setTimeout(() => {
                window.location.reload();
            }, 500);
        } else {
            showErrorMessage(data.message || 'Une erreur est survenue.');
        }
    } catch (error) {
        console.error('Erreur:', error);
        showErrorMessage('Une erreur est survenue.');
    }
}

// Fonction pour redimensionner une activité (glisser les bords)
function makeResizable(element) {
    if (!element) return;
    
    // Créer des handles de redimensionnement
    const resizeHandle = document.createElement('div');
    resizeHandle.className = 'resize-handle';
    resizeHandle.style.cssText = 'position: absolute; bottom: 0; left: 0; right: 0; height: 5px; cursor: ns-resize; background: rgba(0,0,0,0.1);';
    element.appendChild(resizeHandle);
    
    let isResizing = false;
    let startY = 0;
    let startHeight = 0;
    let startHeureFin = null;
    
    resizeHandle.addEventListener('mousedown', function(e) {
        e.preventDefault();
        e.stopPropagation();
        isResizing = true;
        startY = e.clientY;
        startHeight = element.offsetHeight;
        
        // Récupérer l'heure de fin actuelle
        const heureFinStr = element.dataset.entryHeureFin;
        if (heureFinStr) {
            startHeureFin = heureFinStr;
        }
        
        document.addEventListener('mousemove', handleResize);
        document.addEventListener('mouseup', stopResize);
    });
    
    function handleResize(e) {
        if (!isResizing) return;
        
        const deltaY = e.clientY - startY;
        const hourHeight = 60; // Hauteur d'une heure en pixels
        const deltaHours = deltaY / hourHeight;
        
        // Calculer la nouvelle heure de fin
        if (startHeureFin) {
            const [hours, minutes] = startHeureFin.split(':').map(Number);
            const totalMinutes = hours * 60 + minutes + (deltaHours * 60);
            const newHours = Math.floor(totalMinutes / 60);
            const newMinutes = totalMinutes % 60;
            const newHeureFin = String(newHours).padStart(2, '0') + ':' + String(newMinutes).padStart(2, '0');
            
            // Mettre à jour visuellement
            const newHeight = startHeight + deltaY;
            if (newHeight > 20) { // Hauteur minimale
                element.style.height = newHeight + 'px';
                element.dataset.tempHeureFin = newHeureFin;
            }
        }
    }
    
    function stopResize(e) {
        if (!isResizing) return;
        isResizing = false;
        
        const entryId = element.dataset.entryId;
        const nouvelleHeureFin = element.dataset.tempHeureFin;
        
        if (entryId && nouvelleHeureFin) {
            const heureDebut = element.dataset.entryHeureDebut;
            resizeTimeEntry(entryId, heureDebut, nouvelleHeureFin);
        }
        
        // Nettoyer
        delete element.dataset.tempHeureFin;
        document.removeEventListener('mousemove', handleResize);
        document.removeEventListener('mouseup', stopResize);
    }
}

// Fonction pour redimensionner une activité
async function resizeTimeEntry(entryId, heureDebut, heureFin) {
    try {
        const response = await fetch(`/api/time-entries/${entryId}/resize`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                heure_debut: heureDebut,
                heure_fin: heureFin,
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            showSuccessMessage('Activité redimensionnée avec succès !');
            setTimeout(() => {
                window.location.reload();
            }, 500);
        } else {
            if (data.overlap_warning) {
                const ignore = confirm(data.message + '\n\nVoulez-vous continuer quand même ?');
                if (ignore) {
                    resizeTimeEntryWithIgnore(entryId, heureDebut, heureFin);
                } else {
                    window.location.reload(); // Recharger pour annuler les changements visuels
                }
            } else {
                showErrorMessage(data.message || 'Une erreur est survenue.');
                window.location.reload();
            }
        }
    } catch (error) {
        console.error('Erreur lors du redimensionnement:', error);
        showErrorMessage('Une erreur est survenue.');
        window.location.reload();
    }
}

// Fonction pour redimensionner avec ignore_overlap
async function resizeTimeEntryWithIgnore(entryId, heureDebut, heureFin) {
    try {
        const response = await fetch(`/api/time-entries/${entryId}/resize`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                heure_debut: heureDebut,
                heure_fin: heureFin,
                ignore_overlap: true,
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            showSuccessMessage('Activité redimensionnée avec succès !');
            setTimeout(() => {
                window.location.reload();
            }, 500);
        } else {
            showErrorMessage(data.message || 'Une erreur est survenue.');
            window.location.reload();
        }
    } catch (error) {
        console.error('Erreur:', error);
        showErrorMessage('Une erreur est survenue.');
        window.location.reload();
    }
}

// Fonction pour dupliquer une activité (Ctrl/Cmd + drag)
function handleDuplicateDrag(element, event) {
    if (!(event.ctrlKey || event.metaKey)) {
        return; // Pas de duplication sans Ctrl/Cmd
    }
    
    const entryId = element.dataset.entryId;
    const date = element.dataset.entryDate;
    const heureDebut = element.dataset.entryHeureDebut;
    const heureFin = element.dataset.entryHeureFin;
    
    // Récupérer la date de destination depuis la cellule cible
    const targetCell = event.target.closest('[data-date]');
    const targetDate = targetCell?.dataset.date || date;
    const targetHour = targetCell?.dataset.hour || heureDebut;
    
    duplicateTimeEntry(entryId, targetDate, targetHour);
}

// Fonction pour dupliquer une activité
async function duplicateTimeEntry(entryId, date, heureDebut) {
    try {
        const response = await fetch(`/api/time-entries/${entryId}/duplicate`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                date: date,
                heure_debut: heureDebut,
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            showSuccessMessage('Activité dupliquée avec succès !');
            setTimeout(() => {
                window.location.reload();
            }, 500);
        } else {
            showErrorMessage(data.message || 'Une erreur est survenue lors de la duplication.');
        }
    } catch (error) {
        console.error('Erreur lors de la duplication:', error);
        showErrorMessage('Une erreur est survenue lors de la duplication.');
    }
}

// Fonctions utilitaires pour les messages
function showSuccessMessage(message) {
    if (typeof toastr !== 'undefined') {
        toastr.success(message);
    } else {
        alert(message);
    }
}

function showErrorMessage(message) {
    if (typeof toastr !== 'undefined') {
        toastr.error(message);
    } else {
        alert(message);
    }
}

// Exporter les fonctions globales
window.handleDropInCell = handleDropInCell;
window.handleDuplicateDrag = handleDuplicateDrag;
window.makeResizable = makeResizable;
