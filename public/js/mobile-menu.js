// Gestion du menu mobile avec debugging

function toggleMobileMenu() {
    console.log('🍔 toggleMobileMenu() appelée');
    
    const menu = document.getElementById('mobileMenu');
    const overlay = document.getElementById('mobileMenuOverlay');
    
    console.log('📋 Éléments trouvés:', {
        menu: menu,
        overlay: overlay,
        menuHasShow: menu ? menu.classList.contains('show') : false
    });
    
    if (!menu || !overlay) {
        console.error('❌ Éléments du menu mobile non trouvés!');
        return;
    }
    
    if (menu.classList.contains('show')) {
        console.log('🔒 Fermeture du menu mobile');
        closeMobileMenu();
    } else {
        console.log('🔓 Ouverture du menu mobile');
        openMobileMenu();
    }
}

function openMobileMenu() {
    console.log('🔓 openMobileMenu() appelée');
    
    const menu = document.getElementById('mobileMenu');
    const overlay = document.getElementById('mobileMenuOverlay');
    
    if (!menu || !overlay) {
        console.error('❌ Éléments du menu mobile non trouvés dans openMobileMenu!');
        return;
    }
    
    // Ajouter les classes show
    menu.classList.add('show');
    overlay.classList.add('show');
    
    // Bloquer le scroll du body
    document.body.style.overflow = 'hidden';
    document.body.classList.add('menu-open');
    
    console.log('✅ Menu mobile ouvert, classes ajoutées:', {
        menuShow: menu.classList.contains('show'),
        overlayShow: overlay.classList.contains('show'),
        bodyOverflow: document.body.style.overflow
    });
}

function closeMobileMenu() {
    console.log('🔒 closeMobileMenu() appelée');
    
    const menu = document.getElementById('mobileMenu');
    const overlay = document.getElementById('mobileMenuOverlay');
    
    if (!menu || !overlay) {
        console.error('❌ Éléments du menu mobile non trouvés dans closeMobileMenu!');
        return;
    }
    
    // Retirer les classes show
    menu.classList.remove('show');
    overlay.classList.remove('show');
    
    // Restaurer le scroll du body
    document.body.style.overflow = '';
    document.body.classList.remove('menu-open');
    
    console.log('✅ Menu mobile fermé, classes retirées');
}

// Fermer le menu au clic sur un lien
document.addEventListener('DOMContentLoaded', function() {
    const menuItems = document.querySelectorAll('.mobile-menu-item');
    menuItems.forEach(item => {
        item.addEventListener('click', function() {
            setTimeout(closeMobileMenu, 300); // Délai pour laisser la navigation se faire
        });
    });
    
    // Fermer au swipe gauche
    let touchStartX = 0;
    const menu = document.getElementById('mobileMenu');
    
    if (menu) {
        menu.addEventListener('touchstart', function(e) {
            touchStartX = e.touches[0].clientX;
        }, { passive: true });
        
        menu.addEventListener('touchend', function(e) {
            const touchEndX = e.changedTouches[0].clientX;
            const swipeDistance = touchStartX - touchEndX;
            
            if (swipeDistance > 100) {
                closeMobileMenu();
            }
        }, { passive: true });
    }
});

// Exposer les fonctions globalement
window.toggleMobileMenu = toggleMobileMenu;
window.openMobileMenu = openMobileMenu;
window.closeMobileMenu = closeMobileMenu;
