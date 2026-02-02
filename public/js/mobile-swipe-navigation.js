// Navigation par swipe pour le calendrier mobile

document.addEventListener('DOMContentLoaded', function() {
    initializeSwipeNavigation();
});

function initializeSwipeNavigation() {
    // Swipe pour changer de mois/semaine dans le calendrier
    const calendarContainer = document.getElementById('calendar-container');
    if (!calendarContainer) return;
    
    let touchStartX = 0;
    let touchStartY = 0;
    let isSwiping = false;
    
    calendarContainer.addEventListener('touchstart', function(e) {
        touchStartX = e.touches[0].clientX;
        touchStartY = e.touches[0].clientY;
        isSwiping = false;
    }, { passive: true });
    
    calendarContainer.addEventListener('touchmove', function(e) {
        if (!isSwiping) {
            const deltaX = Math.abs(e.touches[0].clientX - touchStartX);
            const deltaY = Math.abs(e.touches[0].clientY - touchStartY);
            
            // Détecter swipe horizontal
            if (deltaX > 20 && deltaX > deltaY) {
                isSwiping = true;
            }
        }
    }, { passive: true });
    
    calendarContainer.addEventListener('touchend', function(e) {
        if (!isSwiping) return;
        
        const touchEndX = e.changedTouches[0].clientX;
        const swipeDistance = touchEndX - touchStartX;
        const swipeThreshold = 100;
        
        // Swipe gauche = mois suivant
        if (swipeDistance < -swipeThreshold) {
            if (typeof changeMonth === 'function') {
                changeMonth(1);
            }
        }
        // Swipe droite = mois précédent
        else if (swipeDistance > swipeThreshold) {
            if (typeof changeMonth === 'function') {
                changeMonth(-1);
            }
        }
        
        isSwiping = false;
    }, { passive: true });
}
