<!-- Bottom Navigation Bar pour Mobile -->
<div class="mobile-bottom-nav d-block d-md-none">
    <nav class="bottom-nav-bar">
        <a href="{{ route('dashboard.personal') }}" class="nav-item {{ request()->routeIs('dashboard.personal') ? 'active' : '' }}" aria-label="Accueil">
            <i class="fas fa-home"></i>
            <span>Accueil</span>
        </a>
        <a href="{{ route('piliers.index') }}" class="nav-item {{ request()->routeIs('piliers.*') ? 'active' : '' }}" aria-label="Piliers">
            <i class="fas fa-layer-group"></i>
            <span>Piliers</span>
        </a>
        <a href="{{ route('reportings.index') }}" class="nav-item {{ request()->routeIs('reportings.*') ? 'active' : '' }}" aria-label="Reporting Hebdomadaire">
            <i class="fas fa-file-alt"></i>
            <span>Reporting</span>
        </a>
        <a href="{{ route('time-entries.index') }}" class="nav-item {{ request()->routeIs('time-entries.*') ? 'active' : '' }}" aria-label="Feuille de temps">
            <i class="fas fa-clock"></i>
            <span>Temps</span>
        </a>
        <button type="button" class="nav-item" onclick="toggleMobileMenu()" aria-label="Menu">
            <i class="fas fa-bars"></i>
            <span>Menu</span>
        </button>
    </nav>
</div>

<!-- Menu mobile slide-in (Sidebar) -->
<div class="mobile-menu-overlay" id="mobileMenuOverlay" onclick="closeMobileMenu()"></div>
<div class="mobile-menu" id="mobileMenu">
    <div class="mobile-menu-header">
        <h5 class="mb-0 fw-bold"><i class="fas fa-tachometer-alt me-2"></i>Navigation</h5>
        <button type="button" class="btn-close" onclick="closeMobileMenu()" aria-label="Fermer"></button>
    </div>
    <div class="mobile-menu-body">
        <!-- Mon Profil -->
        <a href="{{ route('profile.show') }}" class="mobile-menu-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <i class="fas fa-user-circle me-3"></i>
            <span>Mon Profil</span>
        </a>
        
        @if(Auth::user()->isAdminGeneral())
        <!-- Dashboard Global -->
        <a href="{{ route('dashboard.admin') }}" class="mobile-menu-item {{ request()->routeIs('dashboard.admin') ? 'active' : '' }}">
            <i class="fas fa-chart-line me-3"></i>
            <span>Dashboard Global</span>
        </a>
        
        <!-- Gestion Utilisateurs -->
        <a href="{{ route('admin.users') }}" class="mobile-menu-item {{ request()->routeIs('admin.*') && !request()->routeIs('admin.time-entries.*') ? 'active' : '' }}">
            <i class="fas fa-users-cog me-3"></i>
            <span>Gestion Utilisateurs</span>
        </a>
        
        <!-- Feuilles de temps Admin -->
        <a href="{{ route('admin.time-entries.dashboard') }}" class="mobile-menu-item {{ request()->routeIs('admin.time-entries.*') ? 'active' : '' }}">
            <i class="fas fa-clock me-3"></i>
            <span>Feuilles de temps (Admin)</span>
        </a>
        @endif
        
        <!-- Sous-menus Time Entries (si on est dans cette section) -->
        @if(request()->routeIs('time-entries.*'))
        <div class="mobile-submenu">
            <h6 class="mobile-submenu-title">Feuille de temps</h6>
            <a href="{{ route('time-entries.index') }}" class="mobile-menu-item mobile-submenu-item {{ request()->routeIs('time-entries.index') ? 'active' : '' }}">
                <i class="fas fa-list me-3"></i>
                <span>Mes activités</span>
            </a>
            <a href="{{ route('time-entries.calendar') }}" class="mobile-menu-item mobile-submenu-item {{ request()->routeIs('time-entries.calendar') ? 'active' : '' }}">
                <i class="fas fa-calendar me-3"></i>
                <span>Calendrier</span>
            </a>
            <a href="{{ route('time-entries.stats') }}" class="mobile-menu-item mobile-submenu-item {{ request()->routeIs('time-entries.stats') ? 'active' : '' }}">
                <i class="fas fa-chart-line me-3"></i>
                <span>Statistiques</span>
            </a>
            <a href="{{ route('time-entries.create', ['redirect_to' => request()->routeIs('time-entries.calendar') ? route('time-entries.calendar') : route('time-entries.index')]) }}" class="mobile-menu-item mobile-submenu-item" onclick="closeMobileMenu()">
                <i class="fas fa-plus me-3"></i>
                <span>Créer une activité</span>
            </a>
        </div>
        @endif
        
        <!-- Reporting -->
        <a href="{{ route('reporting') }}" class="mobile-menu-item {{ request()->routeIs('reporting') ? 'active' : '' }}">
            <i class="fas fa-chart-bar me-3"></i>
            <span>Reporting</span>
        </a>
        
        <hr class="my-3">
        
        <!-- Déconnexion -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="mobile-menu-item btn btn-link text-danger p-0 w-100 text-start">
                <i class="fas fa-sign-out-alt me-3"></i>
                <span>Déconnexion</span>
            </button>
        </form>
    </div>
</div>
