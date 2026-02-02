// Améliorations d'accessibilité pour la feuille de temps

document.addEventListener('DOMContentLoaded', function() {
    initializeAccessibility();
});

function initializeAccessibility() {
    // Navigation clavier
    setupKeyboardNavigation();
    
    // Raccourcis clavier
    setupKeyboardShortcuts();
    
    // Améliorer le focus visible
    improveFocusVisibility();
    
    // Gestion des annonces pour lecteurs d'écran
    setupScreenReaderAnnouncements();
}

function setupKeyboardNavigation() {
    // Améliorer la navigation Tab
    const focusableElements = document.querySelectorAll(
        'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
    );
    
    // Créer un ordre de tabulation logique
    focusableElements.forEach((el, index) => {
        if (!el.hasAttribute('tabindex')) {
            el.setAttribute('tabindex', '0');
        }
    });
    
    // Gestion du focus trap dans les modals
    const modals = document.querySelectorAll('.modal');
    modals.forEach(modal => {
        modal.addEventListener('keydown', function(e) {
            if (e.key === 'Tab') {
                trapFocus(modal, e);
            }
        });
    });
}

function trapFocus(modal, event) {
    const focusableElements = modal.querySelectorAll(
        'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
    );
    
    const firstElement = focusableElements[0];
    const lastElement = focusableElements[focusableElements.length - 1];
    
    if (event.shiftKey) {
        // Shift + Tab
        if (document.activeElement === firstElement) {
            event.preventDefault();
            lastElement.focus();
        }
    } else {
        // Tab
        if (document.activeElement === lastElement) {
            event.preventDefault();
            firstElement.focus();
        }
    }
}

function setupKeyboardShortcuts() {
    // Raccourcis globaux (seulement si pas dans un input)
    document.addEventListener('keydown', function(e) {
        const isInput = e.target.tagName === 'INPUT' || 
                       e.target.tagName === 'TEXTAREA' || 
                       e.target.isContentEditable;
        
        if (isInput && !e.ctrlKey && !e.metaKey) {
            return; // Laisser les raccourcis de saisie normaux
        }
        
        // C pour créer une nouvelle activité
        if (e.key === 'c' || e.key === 'C') {
            if (!isInput) {
                e.preventDefault();
                const createLink = document.querySelector('a[href*="time-entries/create"]');
                if (createLink) {
                    createLink.click();
                }
            }
        }
        
        // E pour éditer (si sur une ligne de tableau)
        if (e.key === 'e' || e.key === 'E') {
            if (!isInput && e.target.closest('tr')) {
                e.preventDefault();
                const editBtn = e.target.closest('tr').querySelector('a[href*="/edit"]');
                if (editBtn) {
                    editBtn.click();
                }
            }
        }
        
        // Escape pour fermer les modals
        if (e.key === 'Escape') {
            const openModal = document.querySelector('.modal.show');
            if (openModal) {
                const closeBtn = openModal.querySelector('[data-bs-dismiss="modal"]');
                if (closeBtn) {
                    closeBtn.click();
                }
            }
        }
        
        // Flèches pour navigation calendrier
        if (e.key === 'ArrowLeft' && !isInput) {
            const prevBtn = document.getElementById('prevBtn');
            if (prevBtn && document.activeElement !== prevBtn) {
                e.preventDefault();
                prevBtn.click();
            }
        }
        
        if (e.key === 'ArrowRight' && !isInput) {
            const nextBtn = document.getElementById('nextBtn');
            if (nextBtn && document.activeElement !== nextBtn) {
                e.preventDefault();
                nextBtn.click();
            }
        }
    });
}

function improveFocusVisibility() {
    // Améliorer la visibilité du focus
    const style = document.createElement('style');
    style.textContent = `
        *:focus-visible {
            outline: 3px solid #00AE9E !important;
            outline-offset: 2px !important;
            border-radius: 4px;
        }
        
        .btn:focus-visible,
        a:focus-visible {
            box-shadow: 0 0 0 3px rgba(0, 174, 158, 0.3) !important;
        }
        
        /* Skip link pour navigation clavier */
        .skip-link {
            position: absolute;
            top: -40px;
            left: 0;
            background: #00AE9E;
            color: white;
            padding: 8px;
            text-decoration: none;
            z-index: 100;
        }
        
        .skip-link:focus {
            top: 0;
        }
    `;
    document.head.appendChild(style);
    
    // Ajouter skip link si absent
    if (!document.querySelector('.skip-link')) {
        const skipLink = document.createElement('a');
        skipLink.href = '#main-content';
        skipLink.className = 'skip-link';
        skipLink.textContent = 'Aller au contenu principal';
        document.body.insertBefore(skipLink, document.body.firstChild);
    }
}

function setupScreenReaderAnnouncements() {
    // Créer une région pour les annonces
    const announcementRegion = document.createElement('div');
    announcementRegion.id = 'aria-live-region';
    announcementRegion.setAttribute('aria-live', 'polite');
    announcementRegion.setAttribute('aria-atomic', 'true');
    announcementRegion.className = 'sr-only';
    announcementRegion.style.cssText = 'position: absolute; left: -10000px; width: 1px; height: 1px; overflow: hidden;';
    document.body.appendChild(announcementRegion);
    
    // Fonction pour annoncer aux lecteurs d'écran
    window.announceToScreenReader = function(message) {
        announcementRegion.textContent = message;
        // Réinitialiser après un court délai pour permettre la ré-annonce
        setTimeout(() => {
            announcementRegion.textContent = '';
        }, 1000);
    };
    
    // Annoncer les changements de page
    const pageTitle = document.querySelector('h1');
    if (pageTitle) {
        announceToScreenReader('Page chargée : ' + pageTitle.textContent);
    }
    
    // Annoncer les actions importantes
    document.addEventListener('click', function(e) {
        const target = e.target.closest('button, a');
        if (target) {
            const action = target.getAttribute('aria-label') || target.textContent.trim();
            if (action && target.classList.contains('btn-primary')) {
                // Actions importantes seulement
            }
        }
    });
}

// Améliorer les labels et descriptions
function enhanceFormLabels() {
    // S'assurer que tous les inputs ont des labels associés
    document.querySelectorAll('input, select, textarea').forEach(input => {
        if (!input.id) {
            const label = input.closest('.form-group, .mb-3')?.querySelector('label');
            if (label && !label.getAttribute('for')) {
                const id = 'input-' + Math.random().toString(36).substr(2, 9);
                input.id = id;
                label.setAttribute('for', id);
            }
        }
        
        // Ajouter aria-describedby pour les messages d'aide
        const helpText = input.nextElementSibling;
        if (helpText && helpText.classList.contains('text-muted')) {
            const helpId = 'help-' + input.id;
            helpText.id = helpId;
            input.setAttribute('aria-describedby', helpId);
        }
    });
}

// Initialiser les améliorations de formulaires
enhanceFormLabels();

// Observer les changements DOM pour les nouveaux éléments
if ('MutationObserver' in window) {
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.addedNodes.length) {
                enhanceFormLabels();
            }
        });
    });
    
    observer.observe(document.body, {
        childList: true,
        subtree: true
    });
}
