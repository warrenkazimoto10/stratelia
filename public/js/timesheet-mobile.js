// Gestion mobile pour la feuille de temps

document.addEventListener('DOMContentLoaded', function() {
    initializeMobileFeatures();
});

function initializeMobileFeatures() {
    // Détection tactile
    if ('ontouchstart' in window || navigator.maxTouchPoints > 0) {
        enableTouchFeatures();
    }
    
    // Optimisations performance
    enableLazyLoading();
    
    // Gestes swipe
    enableSwipeGestures();
}

function enableTouchFeatures() {
    // Ajouter classe pour styles spécifiques tactile
    document.body.classList.add('touch-device');
    
    // Améliorer les zones de clic
    const clickableElements = document.querySelectorAll('.timeline-entry, .entry-item, .calendar-day');
    clickableElements.forEach(el => {
        el.style.cursor = 'pointer';
        el.style.webkitTapHighlightColor = 'rgba(0, 174, 158, 0.2)';
    });
}

function enableLazyLoading() {
    // Lazy loading des images (si ajoutées plus tard)
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    if (img.dataset.src) {
                        img.src = img.dataset.src;
                        img.removeAttribute('data-src');
                        observer.unobserve(img);
                    }
                }
            });
        });
        
        document.querySelectorAll('img[data-src]').forEach(img => {
            imageObserver.observe(img);
        });
    }
}

function enableSwipeGestures() {
    // Swipe pour supprimer/modifier dans les listes
    const swipeableRows = document.querySelectorAll('.swipeable-row, tbody tr, .activity-item, .calendar-day-card');
    
    swipeableRows.forEach(row => {
        let touchStartX = 0;
        let touchStartY = 0;
        let touchEndX = 0;
        let touchEndY = 0;
        let isSwiping = false;
        let swipeDirection = null;
        
        row.addEventListener('touchstart', function(e) {
            touchStartX = e.touches[0].clientX;
            touchStartY = e.touches[0].clientY;
            isSwiping = false;
            swipeDirection = null;
        }, { passive: true });
        
        row.addEventListener('touchmove', function(e) {
            if (!isSwiping) {
                const deltaX = Math.abs(e.touches[0].clientX - touchStartX);
                const deltaY = Math.abs(e.touches[0].clientY - touchStartY);
                
                // Détecter si c'est un swipe horizontal
                if (deltaX > 10 && deltaX > deltaY) {
                    isSwiping = true;
                    swipeDirection = e.touches[0].clientX < touchStartX ? 'left' : 'right';
                    
                    // Feedback visuel pendant le swipe
                    row.style.transform = `translateX(${e.touches[0].clientX - touchStartX}px)`;
                    row.style.transition = 'none';
                }
            } else if (isSwiping && swipeDirection) {
                // Continuer le feedback visuel
                row.style.transform = `translateX(${e.touches[0].clientX - touchStartX}px)`;
            }
        }, { passive: true });
        
        row.addEventListener('touchend', function(e) {
            if (!isSwiping) {
                row.style.transform = '';
                row.style.transition = '';
                return;
            }
            
            touchEndX = e.changedTouches[0].clientX;
            touchEndY = e.changedTouches[0].clientY;
            const swipeDistance = touchEndX - touchStartX;
            const swipeThreshold = 80; // Seuil réduit pour mobile
            
            // Réinitialiser le transform
            row.style.transition = 'transform 0.3s ease';
            row.style.transform = '';
            
            // Swipe vers la gauche (supprimer)
            if (swipeDistance < -swipeThreshold) {
                handleSwipeLeft(row);
            }
            // Swipe vers la droite (modifier)
            else if (swipeDistance > swipeThreshold) {
                handleSwipeRight(row);
            }
            
            isSwiping = false;
            swipeDirection = null;
        }, { passive: true });
    });
}

function handleSwipeLeft(row) {
    const entryId = row.dataset.entryId || row.closest('[data-entry-id]')?.dataset.entryId;
    
    if (entryId) {
        // Afficher menu de suppression avec confirmation
        showSwipeDeleteMenu(row, entryId);
    } else {
        // Pour les cartes de jour, proposer de créer une activité
        const date = row.dataset.date || row.querySelector('[data-date]')?.dataset.date;
        if (date) {
            if (confirm('Voulez-vous créer une activité pour ce jour ?')) {
                openCreateModal(date);
            }
        }
    }
}

function showSwipeDeleteMenu(row, entryId) {
    // Créer ou afficher menu swipe
    let swipeMenu = row.querySelector('.swipe-actions');
    if (!swipeMenu) {
        swipeMenu = document.createElement('div');
        swipeMenu.className = 'swipe-actions';
        swipeMenu.innerHTML = `
            <button class="btn btn-danger rounded-pill px-4" onclick="confirmDeleteEntry(${entryId}, this)">
                <i class="fas fa-trash me-2"></i>Supprimer
            </button>
        `;
        row.style.position = 'relative';
        row.appendChild(swipeMenu);
    }
    
    row.classList.add('swiped');
    swipeMenu.style.display = 'flex';
    
    // Auto-fermer après 5 secondes
    setTimeout(() => {
        row.classList.remove('swiped');
        swipeMenu.style.display = 'none';
    }, 5000);
}

function handleSwipeRight(row) {
    const entryId = row.dataset.entryId || row.closest('[data-entry-id]')?.dataset.entryId;
    
    if (entryId) {
        // Rediriger vers l'édition
        window.location.href = `/time-entries/${entryId}/edit`;
    } else {
        // Pour les cartes de jour, ouvrir le modal de création
        const date = row.dataset.date || row.querySelector('[data-date]')?.dataset.date;
        if (date) {
            openCreateModal(date);
        }
    }
}

// Fonction pour confirmer la suppression
function confirmDeleteEntry(entryId, button) {
    if (confirm('Êtes-vous sûr de vouloir supprimer cette activité ?')) {
        // Désactiver le bouton
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Suppression...';
        
        // Créer le formulaire de suppression
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/time-entries/${entryId}`;
        form.innerHTML = `
            <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]')?.content}">
            <input type="hidden" name="_method" value="DELETE">
        `;
        document.body.appendChild(form);
        form.submit();
    } else {
        // Fermer le menu swipe
        const row = button.closest('.swiped, .activity-item, tbody tr');
        if (row) {
            row.classList.remove('swiped');
            const swipeMenu = row.querySelector('.swipe-actions');
            if (swipeMenu) {
                swipeMenu.style.display = 'none';
            }
        }
    }
}

// Exposer globalement
window.confirmDeleteEntry = confirmDeleteEntry;

// Optimisation du scroll
let scrollTimeout;
window.addEventListener('scroll', function() {
    clearTimeout(scrollTimeout);
    document.body.classList.add('scrolling');
    
    scrollTimeout = setTimeout(() => {
        document.body.classList.remove('scrolling');
    }, 150);
}, { passive: true });

// Pull to refresh (simple version)
let pullToRefreshStartY = 0;
let pullToRefreshDistance = 0;
const pullToRefreshThreshold = 80;

document.addEventListener('touchstart', function(e) {
    if (window.scrollY === 0) {
        pullToRefreshStartY = e.touches[0].clientY;
    }
}, { passive: true });

document.addEventListener('touchmove', function(e) {
    if (pullToRefreshStartY > 0 && window.scrollY === 0) {
        pullToRefreshDistance = e.touches[0].clientY - pullToRefreshStartY;
        if (pullToRefreshDistance > 0 && pullToRefreshDistance < 150) {
            // Feedback visuel (peut être amélioré avec un indicateur)
        }
    }
}, { passive: true });

document.addEventListener('touchend', function(e) {
    if (pullToRefreshDistance > pullToRefreshThreshold && window.scrollY === 0) {
        // Rafraîchir la page
        window.location.reload();
    }
    pullToRefreshStartY = 0;
    pullToRefreshDistance = 0;
}, { passive: true });

// Prévenir le zoom sur double-tap (iOS)
let lastTouchEnd = 0;
document.addEventListener('touchend', function(e) {
    const now = Date.now();
    if (now - lastTouchEnd <= 300) {
        e.preventDefault();
    }
    lastTouchEnd = now;
}, { passive: false });

// Améliorer la performance sur mobile
if (window.DeviceMotionEvent) {
    // Désactiver certaines animations si l'appareil est en mouvement (économise la batterie)
    let lastAcceleration = 0;
    window.addEventListener('devicemotion', function(e) {
        const acceleration = Math.abs(e.acceleration.x) + Math.abs(e.acceleration.y) + Math.abs(e.acceleration.z);
        if (Math.abs(acceleration - lastAcceleration) > 2) {
            document.body.classList.add('device-moving');
        } else {
            document.body.classList.remove('device-moving');
        }
        lastAcceleration = acceleration;
    }, { passive: true });
}

// Détection de la connexion
if ('connection' in navigator) {
    const connection = navigator.connection || navigator.mozConnection || navigator.webkitConnection;
    if (connection) {
        // Réduire les fonctionnalités si connexion lente
        if (connection.effectiveType === 'slow-2g' || connection.effectiveType === '2g') {
            document.body.classList.add('slow-connection');
            // Désactiver certaines fonctionnalités gourmandes
            disableHeavyFeatures();
        }
    }
}

function disableHeavyFeatures() {
    // Désactiver les animations complexes
    const style = document.createElement('style');
    style.textContent = `
        * {
            animation-duration: 0.01ms !important;
            transition-duration: 0.01ms !important;
        }
    `;
    document.head.appendChild(style);
}
