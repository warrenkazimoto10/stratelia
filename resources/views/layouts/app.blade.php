<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Plateforme de Stratelia')</title>
    
    @livewireStyles
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    <!-- Font Awesome (local) -->
    <link href="{{ asset('fontawesome/all.min.css') }}" rel="stylesheet">
    <!-- CSS personnalisé pour les corrections de scroll -->
    <link href="{{ asset('css/hierarchique-v2-scroll-fix.css') }}" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- CSS du calendrier des activités -->
    <link href="{{ asset('css/activity-calendar.css') }}" rel="stylesheet">
    <!-- CSS des optimisations mobiles -->
    <link href="{{ asset('css/mobile-optimizations.css') }}" rel="stylesheet">
    <!-- CSS responsive mobile global -->
    <link href="{{ asset('css/mobile-responsive.css') }}" rel="stylesheet">
    <!-- CSS feuille de temps -->
    <link href="{{ asset('css/timesheet.css') }}" rel="stylesheet">
    <!-- CSS mobile feuille de temps -->
    <link href="{{ asset('css/timesheet-mobile.css') }}" rel="stylesheet">
    <!-- CSS animations feuille de temps -->
    <link href="{{ asset('css/timesheet-animations.css') }}" rel="stylesheet">
    <!-- CSS bottom navigation mobile -->
    <link href="{{ asset('css/mobile-bottom-nav.css') }}" rel="stylesheet">
    <!-- CSS correctifs menu mobile (DOIT ÊTRE EN DERNIER pour les overrides) -->
    <link href="{{ asset('css/mobile-menu-fix.css') }}" rel="stylesheet">
    <!-- Toastr CSS -->
    <link href="https://cdn.jsdelivr.net/npm/toastr@2.1.4/build/toastr.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-green: #00AE9E;
            --light-green: #33C2B5;
            --lighter-green: #66D5CC;
            --very-light-green: #99E8E2;
            --white: #FFFFFF;
            --light-gray: #F8F9FA;
            --gray: #6C757D;
            --dark-gray: #343A40;
            --success-green: #00AE9E;
            --warning-orange: #FFC107;
            --danger-red: #DC3545;
            --info-blue: #17A2B8;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--light-gray);
            color: var(--dark-gray);
            line-height: 1.6;
        }

        /* Header */
        .navbar {
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--light-green) 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 1rem 0;
            height: 80px; /* Hauteur fixe pour la navbar */
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--white) !important;
        }

        .navbar-nav .nav-link {
            color: var(--white) !important;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        .navbar-nav .nav-link:hover {
            background-color: rgba(255,255,255,0.2);
            transform: translateY(-1px);
        }

        .navbar-nav .nav-link.active {
            background-color: rgba(255,255,255,0.3);
        }

        /* Sidebar */
        .sidebar {
            background: var(--white);
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            height: calc(100vh - 80px);
            position: fixed;
            top: 80px; /* Commencer juste en dessous de la navbar */
            left: 0;
            width: 280px;
            overflow-y: auto;
            z-index: 1000;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            transform: translateX(0);
        }

        .sidebar.collapsed {
            width: 70px;
            transform: translateX(0);
        }

        .sidebar.hidden {
            transform: translateX(-100%);
            box-shadow: none;
        }

        /* Animation de la sidebar */
        .sidebar {
            will-change: transform;
        }

        /* Style du bouton toggle quand la sidebar est masquée */
        .sidebar-toggle.sidebar-hidden {
            background-color: rgba(255,255,255,0.1);
        }

        .sidebar-toggle.sidebar-hidden:hover {
            background-color: rgba(255,255,255,0.2);
        }

        .sidebar-header {
            padding: 1.5rem;
            border-bottom: 1px solid var(--light-gray);
            background: var(--very-light-green);
        }

        .sidebar-menu {
            padding: 1rem 0;
        }

        .sidebar-menu .nav-item {
            margin: 0.25rem 1rem;
        }

        .sidebar-menu .nav-link {
            color: var(--dark-gray);
            padding: 0.75rem 1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .sidebar-menu .nav-link:hover {
            background-color: var(--very-light-green);
            color: var(--primary-green);
            transform: translateX(5px);
        }

        .sidebar-menu .nav-link.active {
            background-color: var(--primary-green);
            color: var(--white);
        }

        .sidebar-menu .nav-link i {
            width: 20px;
            text-align: center;
        }

        /* Main Content */
        .main-content {
            margin-left: 280px;
            padding: 2rem;
            padding-top: calc(2rem + 80px); /* Ajouter l'espace pour la navbar */
            min-height: calc(100vh - 80px);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow-x: auto; /* Permettre le scroll horizontal si nécessaire */
            overflow-y: auto; /* Permettre le scroll vertical si nécessaire */
        }

        .main-content.expanded {
            margin-left: 70px;
        }

        .main-content.full-width {
            margin-left: 0;
        }

        /* Sur mobile et tablettes, le contenu doit toujours être en pleine largeur,
           même si la sidebar est présente ou masquée */
        @media (max-width: 992px) {
            .main-content,
            .main-content.expanded,
            .main-content.full-width {
                margin-left: 0 !important;
                padding-left: 1rem;
                padding-right: 1rem;
            }
        }

        /* Cards */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            background: var(--white);
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--light-green) 100%);
            color: var(--white);
            border-radius: 12px 12px 0 0 !important;
            padding: 1.25rem 1.5rem;
            font-weight: 600;
        }

        .card-body {
            padding: 1.5rem;
        }

        /* Buttons */
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--light-green) 100%);
            border: none;
            border-radius: 8px;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(0, 174, 158, 0.4);
        }

        .btn-success {
            background-color: var(--success-green);
            border: none;
            border-radius: 8px;
        }

        .btn-warning {
            background-color: var(--warning-orange);
            border: none;
            border-radius: 8px;
        }

        .btn-danger {
            background-color: var(--danger-red);
            border: none;
            border-radius: 8px;
        }

        /* Tables */
        .table {
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .table thead th {
            background: var(--very-light-green);
            border: none;
            font-weight: 600;
            color: var(--dark-gray);
            padding: 1rem;
        }

        .table tbody td {
            padding: 1rem;
            border: none;
            border-bottom: 1px solid var(--light-gray);
        }

        .table tbody tr:hover {
            background-color: var(--very-light-green);
        }

        /* Progress Bars */
        .progress {
            height: 8px;
            border-radius: 4px;
            background-color: var(--light-gray);
        }

        .progress-bar {
            background: linear-gradient(90deg, var(--primary-green) 0%, var(--light-green) 100%);
            border-radius: 4px;
        }

        /* Status Badges */
        .badge {
            padding: 0.5rem 0.75rem;
            border-radius: 6px;
            font-weight: 500;
        }

        .badge-success {
            background-color: var(--success-green);
            color: var(--white);
        }

        .badge-warning {
            background-color: var(--warning-orange);
            color: var(--dark-gray);
        }

        .badge-danger {
            background-color: var(--danger-red);
            color: var(--white);
        }

        .badge-info {
            background-color: var(--info-blue);
            color: var(--white);
        }

        /* Stats Cards */
        .stats-card {
            background: linear-gradient(135deg, var(--white) 0%, var(--very-light-green) 100%);
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
        }

        .stats-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
        }

        .stats-card .icon {
            font-size: 2.5rem;
            color: var(--primary-green);
            margin-bottom: 1rem;
        }

        .stats-card .number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--dark-gray);
            margin-bottom: 0.5rem;
        }

        .stats-card .label {
            color: var(--gray);
            font-weight: 500;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                width: 280px;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
                padding: 1rem;
                padding-top: calc(60px + 0.5rem) !important; /* Réduire l'espace sur mobile */
            }
            
            .header-premium-modern {
                margin-top: 0 !important;
                margin-bottom: 1rem !important;
                padding: 1.5rem 1rem !important; /* Réduire le padding sur mobile */
            }
            
            /* Réduire l'espace entre le container-fluid et le header-premium-modern */
            .container-fluid.p-0 > .header-premium-modern:first-child {
                margin-top: 0 !important;
            }

            .navbar-brand {
                font-size: 1.25rem;
            }
            
            /* Header responsive - Layout horizontal forcé */
            .navbar {
                padding: 0.75rem 0 !important;
                height: 70px !important;
            }
            
            .navbar-nav {
                flex-direction: row !important;
                align-items: center !important;
                gap: 0.5rem !important;
            }
            
            .navbar-nav .nav-item {
                margin: 0 !important;
                display: flex !important;
                align-items: center !important;
            }
            
            .navbar-nav .nav-link {
                padding: 0.5rem !important;
                font-size: 0.9rem !important;
                min-width: 44px !important;
                min-height: 44px !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                border-radius: 0.375rem !important;
                background: rgba(255, 255, 255, 0.1) !important;
                border: 1px solid rgba(255, 255, 255, 0.2) !important;
            }
            
            .navbar-nav .nav-link:hover {
                background: rgba(255, 255, 255, 0.2) !important;
                transform: translateY(-1px) !important;
            }
            
            /* Optimisation des composants Livewire sur mobile */
            .validation-center, .notification-center {
                position: relative !important;
            }
            
            /* Boutons de validation et notification optimisés */
            .btn-validation-mobile, .btn-notification-mobile {
                padding: 0.5rem !important;
                min-width: 44px !important;
                min-height: 44px !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                border-radius: 0.375rem !important;
                background: rgba(255, 255, 255, 0.1) !important;
                border: 1px solid rgba(255, 255, 255, 0.2) !important;
                color: white !important;
                margin: 0 0.25rem !important;
            }
            
            .btn-validation-mobile:hover, .btn-notification-mobile:hover {
                background: rgba(255, 255, 255, 0.2) !important;
                transform: translateY(-1px) !important;
            }

            /* Badges des compteurs (notifications / validations) dans le header */
            .navbar .btn-validation-mobile .badge,
            .navbar .btn-notification-mobile .badge {
                position: absolute !important;
                top: -4px !important;
                right: -4px !important;
                left: auto !important;
                transform: none !important;
                min-width: 18px !important;
                height: 18px !important;
                padding: 0 4px !important;
                font-size: 0.65rem !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                box-shadow: 0 0 0 2px rgba(0, 0, 0, 0.15);
            }
            
            /* Dropdown utilisateur sur mobile - Positionnement corrigé */
            .navbar-nav .dropdown {
                position: relative !important;
            }
            
            .navbar-nav .dropdown-toggle {
                background: rgba(255, 255, 255, 0.1) !important;
                border: 1px solid rgba(255, 255, 255, 0.2) !important;
                color: white !important;
                padding: 0.5rem 0.75rem !important;
                min-width: 120px !important;
                text-align: left !important;
                display: flex !important;
                align-items: center !important;
                justify-content: space-between !important;
                border-radius: 0.375rem !important;
            }
            
            .navbar-nav .dropdown-menu {
                position: fixed !important;
                top: 70px !important;
                right: 0 !important;
                left: 0 !important;
                width: 100% !important;
                margin: 0 !important;
                border-radius: 0 !important;
                border: none !important;
                background: white !important;
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15) !important;
                z-index: 1050 !important;
            }
        }

        /* Toggle Button */
        .sidebar-toggle {
            background: none;
            border: none;
            color: var(--white);
            font-size: 1.25rem;
            padding: 0.5rem;
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        .sidebar-toggle:hover {
            background-color: rgba(255,255,255,0.2);
        }

        /* Alerts */
        .alert {
            border: none;
            border-radius: 8px;
            padding: 1rem 1.5rem;
        }

        .alert-success {
            background-color: var(--very-light-green);
            color: var(--success-green);
        }

        .alert-danger {
            background-color: #FFEBEE;
            color: var(--danger-red);
        }

        /* Forms */
        .form-control, .form-select {
            border: 2px solid var(--light-gray);
            border-radius: 8px;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-green);
            box-shadow: 0 0 0 0.2rem rgba(76, 175, 80, 0.25);
        }

        /* Modal */
        .modal-content {
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }

        .modal-header {
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--light-green) 100%);
            color: var(--white);
            border-radius: 12px 12px 0 0;
        }

        .modal-title {
            font-weight: 600;
        }

        /* Modal Styles */
        .modal-backdrop {
            background-color: rgba(0, 0, 0, 0.7) !important;
            z-index: 1040 !important;
        }
        
        .modal {
            z-index: 1050 !important;
        }
        
        .modal-xl {
            max-width: 95% !important;
        }
        
        .modal-dialog-centered {
            display: flex;
            align-items: center;
            min-height: calc(100% - 1rem);
        }
        
        .modal-content {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }
        
        .modal-header {
            border-bottom: 2px solid var(--primary-green);
            border-radius: 15px 15px 0 0;
        }
        
        .modal-body {
            padding: 2rem;
        }
        
        .modal-footer {
            border-top: 2px solid var(--light-gray);
            border-radius: 0 0 15px 15px;
        }
        
        /* Card Styles */
        .card {
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
        }
        
        .card-header {
            border-radius: 10px 10px 0 0 !important;
            font-weight: 600;
        }
        
        /* Button Styles */
        .btn {
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
        }
        
        /* Progress Bar Styles */
        .progress {
            border-radius: 10px;
            background-color: var(--light-gray);
        }
        
        .progress-bar {
            border-radius: 10px;
        }
        
        /* Badge Styles */
        .badge {
            border-radius: 6px;
            font-weight: 500;
        }
        
        /* Animation pour les modales */
        .modal.fade .modal-dialog {
            transition: transform 0.3s ease-out;
            transform: translate(0, -50px);
        }
        
        .modal.show .modal-dialog {
            transform: none;
        }

        /* Styles pour la vue générale */
        .modal-fullscreen {
            max-width: 100% !important;
            margin: 0 !important;
        }
        
        .modal-fullscreen .modal-content {
            border-radius: 0;
            min-height: 100vh;
        }
        
        .sticky-top {
            position: sticky;
            top: 0;
            z-index: 1020;
        }
        
        /* Styles pour le modal de vue générale amélioré */
        .bg-gradient-primary {
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--light-green) 100%);
        }
        
        .modal-toolbar {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }
        
        #vueGeneraleModal .modal-content {
            border: none;
            border-radius: 0;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        }
        
        #vueGeneraleModal .modal-header {
            padding: 1.5rem 2rem;
        }
        
        #vueGeneraleModal .modal-toolbar {
            padding: 1rem 2rem;
        }
        
        #vueGeneraleModal .modal-footer {
            padding: 1rem 2rem;
        }
        
        /* Amélioration du tableau */
        #tableauVueGenerale {
            font-size: 0.9rem;
        }
        
        #tableauVueGenerale th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
            background: linear-gradient(135deg, #343a40 0%, #495057 100%);
            border: none;
            padding: 1rem 0.5rem;
        }
        
        #tableauVueGenerale td {
            vertical-align: middle;
            padding: 0.75rem 0.5rem;
            border-bottom: 1px solid #e9ecef;
        }
        
        #tableauVueGenerale tr:hover {
            background-color: rgba(76, 175, 80, 0.05);
            transform: scale(1.001);
            transition: all 0.2s ease;
        }
        
        /* Styles pour les niveaux hiérarchiques */
        .hierarchy-level-1 {
            background: linear-gradient(135deg, rgba(13, 110, 253, 0.1) 0%, rgba(13, 110, 253, 0.05) 100%);
            font-weight: 600;
        }
        
        .hierarchy-level-2 {
            background: linear-gradient(135deg, rgba(255, 193, 7, 0.1) 0%, rgba(255, 193, 7, 0.05) 100%);
            font-weight: 500;
        }
        
        .hierarchy-level-3 {
            background: linear-gradient(135deg, rgba(25, 135, 84, 0.1) 0%, rgba(25, 135, 84, 0.05) 100%);
        }
        
        .hierarchy-level-4 {
            background: linear-gradient(135deg, rgba(13, 202, 240, 0.1) 0%, rgba(13, 202, 240, 0.05) 100%);
        }
        
        .hierarchy-level-5 {
            background: linear-gradient(135deg, rgba(248, 249, 250, 0.5) 0%, rgba(248, 249, 250, 0.3) 100%);
        }
        
        /* Indentation progressive */
        .indent-1 { padding-left: 1rem !important; }
        .indent-2 { padding-left: 2rem !important; }
        .indent-3 { padding-left: 3rem !important; }
        .indent-4 { padding-left: 4rem !important; }
        .indent-5 { padding-left: 5rem !important; }
        
        /* Badges améliorés */
        .badge-progress {
            font-size: 0.75rem;
            padding: 0.5rem 0.75rem;
            border-radius: 20px;
            font-weight: 600;
        }
        
        /* Boutons d'action */
        .btn-action {
            padding: 0.25rem 0.5rem;
            font-size: 0.8rem;
            border-radius: 6px;
            transition: all 0.2s ease;
        }
        
        .btn-action:hover {
            transform: translateY(-1px);
            box-shadow: 0 3px 8px rgba(0,0,0,0.15);
        }
        
        /* Vue cartes */
        .card-hierarchy {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            margin-bottom: 1rem;
        }
        
        .card-hierarchy:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        
        .card-hierarchy .card-header {
            border-radius: 12px 12px 0 0;
            font-weight: 600;
        }
        
        /* Animations */
        .fade-in {
            animation: fadeIn 0.5s ease-in;
            opacity: 0;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            #vueGeneraleModal .modal-header,
            #vueGeneraleModal .modal-toolbar,
            #vueGeneraleModal .modal-footer {
                padding: 1rem;
            }
            
            #tableauVueGenerale {
                font-size: 0.8rem;
            }
            
            .indent-1, .indent-2, .indent-3, .indent-4, .indent-5 {
                padding-left: 0.5rem !important;
            }
            
            /* Header responsive */
            .navbar-brand {
                font-size: 1.1rem !important;
            }
            
            .navbar-nav .nav-item {
                margin-right: 0.5rem !important;
            }
            
            .navbar-nav .nav-link {
                padding: 0.5rem 0.75rem !important;
                font-size: 0.9rem !important;
            }
            
            /* Sidebar responsive */
            .sidebar {
                width: 100% !important;
                left: -100% !important;
                transition: left 0.3s ease;
            }
            
            .sidebar.show {
                left: 0 !important;
            }
            
            .main-content {
                margin-left: 0 !important;
                width: 100% !important;
            }
        }
        
        @media (max-width: 576px) {
            .navbar-brand {
                font-size: 1rem !important;
            }
            
            .navbar-brand i {
                margin-right: 0.5rem !important;
            }
            
            .navbar-nav .nav-item {
                margin-right: 0.25rem !important;
            }
            
            .navbar-nav .nav-link {
                padding: 0.375rem 0.5rem !important;
                font-size: 0.85rem !important;
            }
            
            .btn {
                font-size: 0.875rem !important;
                padding: 0.375rem 0.75rem !important;
            }
            
            .container-fluid {
                padding: 0.5rem !important;
            }
        }
        
        /* Ensure content doesn't overlap with navbar */
        body {
            padding-top: 80px; /* Fallback pour le body */
        }

        /* Styles pour l'animation de défilement du modal hiérarchique */
        .hierarchy-container {
            position: relative;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }
        
        .hierarchy-view {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            padding: 1.5rem;
            overflow-y: auto;
            background: white;
            transition: transform 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            transform: translateX(100%);
        }
        
        .hierarchy-view.active {
            transform: translateX(0);
        }
        
        .hierarchy-view.previous {
            transform: translateX(-100%);
        }
        
        .hierarchy-view.slide-in {
            animation: slideInFromRight 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
        }
        
        .hierarchy-view.slide-out {
            animation: slideOutToLeft 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
        }
        
        .hierarchy-view.slide-back-in {
            animation: slideInFromLeft 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
        }
        
        .hierarchy-view.slide-back-out {
            animation: slideOutToRight 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
        }
        
        @keyframes slideInFromRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        @keyframes slideOutToLeft {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(-100%);
                opacity: 0;
            }
        }
        
        @keyframes slideInFromLeft {
            from {
                transform: translateX(-100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        @keyframes slideOutToRight {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }
        
        /* Amélioration des cartes dans le modal hiérarchique */
        .hierarchy-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            margin-bottom: 1rem;
            overflow: hidden;
        }
        
        .hierarchy-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        
        .hierarchy-card .card-header {
            border-radius: 12px 12px 0 0;
            font-weight: 600;
            padding: 1rem 1.5rem;
        }
        
        .hierarchy-card .card-body {
            padding: 1.5rem;
        }
        
        /* Boutons d'action améliorés */
        .btn-hierarchy-action {
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.2s ease;
            border: none;
        }
        
        .btn-hierarchy-action:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        
        .btn-hierarchy-action.btn-view {
            background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
            color: white;
        }
        
        .btn-hierarchy-action.btn-edit {
            background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
            color: #212529;
        }
        
        .btn-hierarchy-action.btn-add {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
        }
        
        /* Indicateur de navigation */
        .navigation-indicator {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: rgba(0,0,0,0.1);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            color: #6c757d;
            z-index: 10;
        }
        
        /* Animation pour les éléments qui apparaissent */
        .fade-in-up {
            animation: fadeInUp 0.6s ease-out;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Responsive pour le modal hiérarchique */
        @media (max-width: 768px) {
            .hierarchy-view {
                padding: 1rem;
            }
            
            .hierarchy-card .card-body {
                padding: 1rem;
            }
            
            .btn-hierarchy-action {
                padding: 0.4rem 0.8rem;
                font-size: 0.9rem;
            }
        }
        
        /* Styles responsifs pour très petits écrans */
        @media (max-width: 576px) {
            .navbar {
                padding: 0.5rem 0 !important;
                height: 65px !important;
            }
            
            .navbar-brand {
                font-size: 1.1rem !important;
            }
            
            .navbar-nav .nav-item {
                margin-right: 0.25rem !important;
            }
            
            .navbar-nav .nav-link {
                padding: 0.375rem 0.5rem !important;
                font-size: 0.85rem !important;
            }
            
            .sidebar-toggle {
                font-size: 1.1rem !important;
                padding: 0.375rem !important;
            }
            
            /* Dropdown utilisateur sur très petits écrans */
            .dropdown-menu {
                top: 65px !important;
                position: fixed !important;
                right: 0 !important;
                left: 0 !important;
                width: 100% !important;
                margin: 0 !important;
                border-radius: 0 !important;
                border: none !important;
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15) !important;
            }
        }
        
        @media (max-width: 480px) {
            .navbar {
                padding: 0.375rem 0 !important;
                height: 60px !important;
            }
            
            .navbar-brand {
                font-size: 1rem !important;
            }
            
            .main-content {
                padding-top: calc(60px + 0.25rem) !important; /* Encore moins d'espace sur très petits écrans */
            }
            
            .header-premium-modern {
                margin-top: 0 !important;
                margin-bottom: 0.75rem !important;
                padding: 1.25rem 0.75rem !important; /* Encore moins de padding sur très petits écrans */
            }
            
            .navbar-nav .nav-item {
                margin-right: 0.125rem !important;
            }
            
            .navbar-nav .nav-link {
                padding: 0.25rem 0.375rem !important;
                font-size: 0.8rem !important;
            }
            
            .sidebar-toggle {
                font-size: 1rem !important;
                padding: 0.25rem !important;
            }
            
            /* Dropdown utilisateur sur ultra-petits écrans */
            .dropdown-menu {
                top: 60px !important;
                position: fixed !important;
                right: 0 !important;
                left: 0 !important;
                width: 100% !important;
                margin: 0 !important;
                border-radius: 0 !important;
                border: none !important;
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15) !important;
            }
        }
    </style>

    @stack('styles')
    
    <!-- Styles pour les commentaires hiérarchiques -->
    <link href="{{ asset('css/hierarchical-comments.css') }}" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container-fluid">
            <button class="sidebar-toggle me-3" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>

            <a class="navbar-brand" href="{{ route('dashboard.personal') }}">
                <i class="fas fa-chart-line me-2 me-sm-2 me-md-2"></i>
                <span class="d-none d-sm-inline">Stratelia</span>
                <span class="d-sm-none">S</span>
            </a>

            <div class="navbar-nav ms-auto d-flex align-items-center">
                <!-- Centre de validations -->
                <div class="nav-item me-1 me-sm-2 me-md-3">
                    <livewire:validation-center />
                </div>
                
                <!-- Centre de notifications -->
                <div class="nav-item me-1 me-sm-2 me-md-3">
                    <livewire:notification-center />
                </div>
                
                <!-- Menu utilisateur -->
                <div class="nav-item dropdown d-none d-md-block" id="userDropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" id="userDropdownToggle">
                        <i class="fas fa-user-circle me-2"></i>
                        <span class="d-none d-sm-inline">{{ Auth::user()->name }}</span>
                        <i class="fas fa-chevron-down ms-1"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" id="userDropdownMenu">
                        <li>
                            <a class="dropdown-item" href="{{ route('profile.show') }}">
                                <i class="fas fa-user me-2"></i>
                                Mon Profil
                            </a>
                        </li>
                        @if(Auth::user()->isAdminGeneral())
                        <li>
                            <a class="dropdown-item" href="{{ route('admin.users') }}">
                                <i class="fas fa-users-cog me-2"></i>
                                Gestion Utilisateurs
                            </a>
                        </li>
                        @endif
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="fas fa-sign-out-alt me-2"></i>
                                    Déconnexion
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </nav>

    <!-- Overlay pour la sidebar mobile -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h6 class="mb-0"><i class="fas fa-tachometer-alt me-2"></i>Navigation</h6>
        </div>
        
        <div class="sidebar-menu">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard.personal') ? 'active' : '' }}" href="{{ route('dashboard.personal') }}">
                        <i class="fas fa-home"></i>
                        <span>Accueil</span>
                    </a>
                </li>
                {{-- Bouton Dashboard Général masqué
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="fas fa-chart-line"></i>
                        <span>Dashboard Général</span>
                    </a>
                </li>
                --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.show') }}">
                        <i class="fas fa-user-circle"></i>
                        <span>Mon Profil</span>
                    </a>
                </li>
                
                @if(Auth::user()->isAdminGeneral())
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard.admin') ? 'active' : '' }}" href="{{ route('dashboard.admin') }}">
                        <i class="fas fa-chart-line"></i>
                        <span>Dashboard Global</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.*') && !request()->routeIs('admin.time-entries.*') ? 'active' : '' }}" href="{{ route('admin.users') }}">
                        <i class="fas fa-users-cog"></i>
                        <span>Gestion Utilisateurs</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.time-entries.*') ? 'active' : '' }}" href="{{ route('admin.time-entries.dashboard') }}">
                        <i class="fas fa-clock"></i>
                        <span>Feuilles de temps (Admin)</span>
                    </a>
                </li>
                @if(request()->routeIs('admin.time-entries.*'))
                <div class="submenu ms-4">
                    <a class="nav-link {{ request()->routeIs('admin.time-entries.dashboard') ? 'active' : '' }}" href="{{ route('admin.time-entries.dashboard') }}">
                        <i class="fas fa-tachometer-alt" aria-hidden="true"></i>
                        <span>Dashboard</span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.time-entries.index') ? 'active' : '' }}" href="{{ route('admin.time-entries.index') }}">
                        <i class="fas fa-list" aria-hidden="true"></i>
                        <span>Toutes les entrées</span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.time-entries.stats') ? 'active' : '' }}" href="{{ route('admin.time-entries.stats') }}">
                        <i class="fas fa-chart-bar" aria-hidden="true"></i>
                        <span>Statistiques</span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.time-entries.batch-export') ? 'active' : '' }}" href="{{ route('admin.time-entries.batch-export') }}">
                        <i class="fas fa-download" aria-hidden="true"></i>
                        <span>Export en masse</span>
                    </a>
                </div>
                @endif
                @endif
                
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('piliers.*') ? 'active' : '' }}" href="{{ route('piliers.index') }}">
                        <i class="fas fa-layer-group"></i>
                        <span>Piliers</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('time-entries.*') || request()->routeIs('time-entries.stats') ? 'active' : '' }}" href="{{ route('time-entries.index') }}" aria-label="Feuille de temps">
                        <i class="fas fa-clock" aria-hidden="true"></i>
                        <span>Feuille de temps</span>
                    </a>
                    @if(request()->routeIs('time-entries.*'))
                    <div class="submenu ms-4">
                        <a class="nav-link {{ request()->routeIs('time-entries.index') ? 'active' : '' }}" href="{{ route('time-entries.index') }}" aria-label="Liste des activités">
                            <i class="fas fa-list" aria-hidden="true"></i>
                            <span>Mes activités</span>
                        </a>
                        <a class="nav-link {{ request()->routeIs('time-entries.calendar') ? 'active' : '' }}" href="{{ route('time-entries.calendar') }}" aria-label="Calendrier">
                            <i class="fas fa-calendar" aria-hidden="true"></i>
                            <span>Calendrier</span>
                        </a>
                        <a class="nav-link {{ request()->routeIs('time-entries.stats') ? 'active' : '' }}" href="{{ route('time-entries.stats') }}" aria-label="Statistiques">
                            <i class="fas fa-chart-line" aria-hidden="true"></i>
                            <span>Statistiques</span>
                        </a>
                    </div>
                    @endif
                </li>
                
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('reportings.*') ? 'active' : '' }}" href="{{ route('reportings.index') }}">
                        <i class="fas fa-file-alt"></i>
                        <span>Reportings Hebdomadaires</span>
                    </a>
                </li>
                
                {{-- Menus masqués pour tous les utilisateurs --}}
                {{-- 
                @if(Auth::user()->isAdminGeneral() || Auth::user()->isOwnerOS())
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('objectifs-strategiques.*') ? 'active' : '' }}" href="{{ route('objectifs-strategiques.index') }}">
                        <i class="fas fa-bullseye"></i>
                        <span>Objectifs Stratégiques</span>
                    </a>
                </li>
                @endif
                
                @if(Auth::user()->isAdminGeneral() || Auth::user()->isOwnerOS() || Auth::user()->isOwnerPIL())
                                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('objectifs-specifiques.*') ? 'active' : '' }}" href="{{ route('objectifs-specifiques.index') }}">
                        <i class="fas fa-crosshairs"></i>
                        <span>Objectifs Spécifiques</span>
                    </a>
                                </li>
                            @endif

                @if(Auth::user()->isAdminGeneral() || Auth::user()->isOwnerOS() || Auth::user()->isOwnerPIL() || Auth::user()->isOwnerAction())
                                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('actions.*') ? 'active' : '' }}" href="{{ route('actions.index') }}">
                        <i class="fas fa-tasks"></i>
                        <span>Actions</span>
                    </a>
                                </li>
                            @endif
                
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('sous-actions.*') ? 'active' : '' }}" href="{{ route('sous-actions.index') }}">
                        <i class="fas fa-list-check"></i>
                        <span>Sous-Actions</span>
                    </a>
                </li>
                --}}
                
                {{-- Lien Reporting masqué --}}
                {{-- 
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('reporting') ? 'active' : '' }}" href="{{ route('reporting') }}">
                        <i class="fas fa-chart-bar"></i>
                        <span>Reporting</span>
                    </a>
                </li>
                --}}
                
                                {{-- Menu Utilisateurs masqué pour tous les utilisateurs --}}
                {{-- 
                @if(Auth::user()->isAdminGeneral())
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                        <i class="fas fa-users"></i>
                        <span>Utilisateurs</span>
                    </a>
                </li>
                @endif
                --}}
                
                <!-- Séparateur -->
                <li><hr class="dropdown-divider my-3"></li>
                
            
                <!-- Bouton Déconnexion -->
                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="nav-link btn btn-link p-0 w-100 text-start">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Déconnexion</span>
                        </button>
                    </form>
                </li>
                    </ul>
                </div>
    </div>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

            @yield('content')
    </div>

    <!-- Toast Container -->
    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999;">
        <div id="toast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <i id="toastIcon" class="fas fa-info-circle me-2"></i>
                <strong id="toastTitle" class="me-auto">Notification</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div id="toastBody" class="toast-body">
                <!-- Le contenu sera défini par JavaScript -->
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Script pour le dropdown utilisateur -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            console.log('🔧 Initialisation du dropdown utilisateur...');
            
            // Récupérer les éléments du dropdown
            const userDropdown = document.getElementById('userDropdown');
            const userDropdownToggle = document.getElementById('userDropdownToggle');
            const userDropdownMenu = document.getElementById('userDropdownMenu');
            
            console.log('📋 Éléments trouvés:', {
                dropdown: userDropdown,
                toggle: userDropdownToggle,
                menu: userDropdownMenu
            });
            
            if (userDropdown && userDropdownToggle && userDropdownMenu) {
                // Initialiser le dropdown Bootstrap
                const dropdown = new bootstrap.Dropdown(userDropdownToggle, {
                    autoClose: true,
                    boundary: 'viewport'
                });
                
                console.log('✅ Dropdown Bootstrap initialisé:', dropdown);
                
                // Ajouter des événements de débogage
                userDropdownToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    console.log('🖱️ Clic sur le toggle du dropdown');
                    
                    // Toggle manuel si nécessaire
                    if (userDropdownMenu.classList.contains('show')) {
                        userDropdownMenu.classList.remove('show');
                        userDropdownToggle.setAttribute('aria-expanded', 'false');
                    } else {
                        userDropdownMenu.classList.add('show');
                        userDropdownToggle.setAttribute('aria-expanded', 'true');
                    }
                });
                
                // Fermer le dropdown en cliquant ailleurs
                document.addEventListener('click', function(e) {
                    if (!userDropdown.contains(e.target)) {
                        userDropdownMenu.classList.remove('show');
                        userDropdownToggle.setAttribute('aria-expanded', 'false');
                    }
                });
                
                // Ajouter des styles de débogage
                userDropdownToggle.style.cursor = 'pointer';
                userDropdownToggle.style.userSelect = 'none';
                
                console.log('🎯 Événements du dropdown configurés');
                
            } else {
                console.error('❌ Éléments du dropdown non trouvés');
            }
        });
    </script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    
    <script>
        // Fonction pour initialiser Select2 avec gestion des événements clavier
        function initializeSelect2(selectElement) {
            $(selectElement).select2({
                theme: 'bootstrap-5',
                placeholder: $(selectElement).find('option[value=""]').text() || 'Sélectionner un owner...',
                allowClear: true,
                width: '100%',
                dropdownParent: $(selectElement).closest('.modal').length ? $(selectElement).closest('.modal') : $('body'),
                language: {
                    noResults: function() {
                        return "Aucun résultat trouvé";
                    },
                    searching: function() {
                        return "Recherche en cours...";
                    }
                }
            });

            // Empêcher la fermeture du dropdown lors de la frappe dans le champ de recherche
            $(selectElement).on('select2:open', function() {
                // Délai pour laisser Select2 créer le champ de recherche
                setTimeout(function() {
                    var $search = $('.select2-search__field');
                    if ($search.length) {
                        // Empêcher la propagation des événements clavier
                        $search.on('keydown', function(e) {
                            // Laisser passer les touches de navigation (flèches, Enter, Escape)
                            if ([38, 40, 13, 27].indexOf(e.which) !== -1) {
                                return true;
                            }
                            // Empêcher la propagation pour toutes les autres touches
                            e.stopPropagation();
                            e.stopImmediatePropagation();
                        });
                        
                        // Empêcher que le focus perdu ferme le dropdown
                        $search.on('blur', function(e) {
                            // Ne pas fermer si on clique dans le dropdown
                            setTimeout(function() {
                                if (!$(document.activeElement).closest('.select2-container').length) {
                                    // Ne rien faire, laisser Select2 gérer
                                }
                            }, 200);
                        });
                    }
                }, 100);
            });
        }

        // Initialiser Select2 pour tous les selects d'owner
        $(document).ready(function() {
            // Sélecteurs pour les selects d'owner (par ID, classe, ou attribut data-select2-owner)
            $('select[name="owner_id"], select[id*="owner"], select[data-select2-owner="true"], select.select2-owner').each(function() {
                initializeSelect2(this);
            });
        });

        // Réinitialiser Select2 après les mises à jour Livewire
        document.addEventListener('livewire:init', () => {
            Livewire.hook('morph.updated', ({ el, component }) => {
                // Réinitialiser Select2 après chaque mise à jour Livewire
                setTimeout(() => {
                    $('select[name="owner_id"], select[id*="owner"], select[data-select2-owner="true"], select.select2-owner').each(function() {
                        // Si Select2 est déjà initialisé, le détruire d'abord
                        if ($(this).hasClass('select2-hidden-accessible')) {
                            $(this).select2('destroy');
                        }
                        // Réinitialiser Select2 avec la fonction helper
                        initializeSelect2(this);
                    });
                }, 200);
            });
        });
    </script>
    
    <script>
        // Fonction pour afficher les toasts
        function showToast(type, message, title = null) {
            const toast = document.getElementById('toast');
            const toastIcon = document.getElementById('toastIcon');
            const toastTitle = document.getElementById('toastTitle');
            const toastBody = document.getElementById('toastBody');
            
            // Définir les styles selon le type
            let iconClass, titleText, bgClass;
            
            switch(type) {
                case 'success':
                    iconClass = 'fas fa-check-circle text-success';
                    titleText = title || 'Succès';
                    bgClass = 'bg-success text-white';
                    break;
                case 'error':
                    iconClass = 'fas fa-exclamation-circle text-danger';
                    titleText = title || 'Erreur';
                    bgClass = 'bg-danger text-white';
                    break;
                case 'warning':
                    iconClass = 'fas fa-exclamation-triangle text-warning';
                    titleText = title || 'Attention';
                    bgClass = 'bg-warning text-dark';
                    break;
                case 'info':
                default:
                    iconClass = 'fas fa-info-circle text-info';
                    titleText = title || 'Information';
                    bgClass = 'bg-info text-white';
                    break;
            }
            
            // Mettre à jour le contenu
            toastIcon.className = iconClass;
            toastTitle.textContent = titleText;
            toastBody.textContent = message;
            
            // Appliquer la classe de couleur
            toast.className = `toast ${bgClass}`;
            
            // Afficher le toast
            const bsToast = new bootstrap.Toast(toast);
            bsToast.show();
        }
        
        // Fonction pour afficher un toast de chargement
        function showLoadingToast(message = 'Chargement en cours...') {
            const toast = document.getElementById('toast');
            const toastIcon = document.getElementById('toastIcon');
            const toastTitle = document.getElementById('toastTitle');
            const toastBody = document.getElementById('toastBody');
            
            toastIcon.className = 'fas fa-spinner fa-spin text-primary';
            toastTitle.textContent = 'Chargement';
            toastBody.textContent = message;
            toast.className = 'toast bg-primary text-white';
            
            const bsToast = new bootstrap.Toast(toast);
            bsToast.show();
            
            return bsToast;
        }

        // ========================================
        // FONCTIONS POUR LES COMMENTAIRES HIÉRARCHIQUES
        // ========================================
        
        /**
         * Fonction pour ouvrir le modal de commentaires hiérarchiques
         * @param {string} elementType - Type d'élément (pilier, objectif_strategique, objectif_specifique, action, sous_action)
         * @param {number} elementId - ID de l'élément
         */
        function openHierarchicalComments(elementType, elementId) {
            console.log('🔍 [DEBUG] Ouverture du modal de commentaires hiérarchiques:', elementType, elementId);
            if (typeof Livewire !== 'undefined') {
                Livewire.dispatch('openHierarchicalCommentsModal', { 
                    elementType: elementType, 
                    elementId: elementId 
                });
            } else {
                console.error('❌ [ERROR] Livewire not initialized');
                alert('Erreur: Livewire n\'est pas initialisé');
            }
        }

        // ========================================
        // FIN FONCTIONS COMMENTAIRES HIÉRARCHIQUES
        // ========================================

        // Gestion de la sidebar (uniquement sur desktop)
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('sidebar');
            const sidebarOverlay = document.getElementById('sidebarOverlay');
            const mainContent = document.getElementById('mainContent');
            
            // Vérifier que tous les éléments existent
            if (!sidebarToggle || !sidebar || !mainContent) {
                console.error('❌ Éléments sidebar manquants:', {
                    sidebarToggle: !!sidebarToggle,
                    sidebar: !!sidebar,
                    mainContent: !!mainContent
                });
                return;
            }
            
            console.log('✅ Éléments sidebar trouvés');
            
            // Vérifier si nous sommes sur mobile et si le bottom nav est présent
            function isMobileWithBottomNav() {
                return window.innerWidth <= 767 && document.querySelector('.mobile-bottom-nav');
            }
            
            // Ne pas sortir prématurément - initialiser toujours l'event listener
            // On vérifiera la largeur d'écran dans le handler
            
            // Récupérer l'état de la sidebar depuis le localStorage (desktop seulement)
            const sidebarState = localStorage.getItem('sidebarState') || 'visible';
            
            // Appliquer l'état initial uniquement sur desktop
            if (window.innerWidth > 767 && !isMobileWithBottomNav()) {
                if (sidebarState === 'hidden') {
                    sidebar.classList.add('hidden');
                    mainContent.classList.add('full-width');
                    sidebarToggle.classList.add('sidebar-hidden');
                    sidebarToggle.innerHTML = '<i class="fas fa-chevron-right"></i>';
                } else {
                    sidebar.classList.remove('hidden');
                    mainContent.classList.remove('full-width');
                    sidebarToggle.classList.remove('sidebar-hidden');
                    sidebarToggle.innerHTML = '<i class="fas fa-bars"></i>';
                }
            }
            
            // Fonction pour fermer la sidebar sur mobile
            function closeSidebarMobile() {
                if (window.innerWidth <= 768) {
                    sidebar.classList.remove('show');
                    sidebarOverlay.classList.remove('show');
                    document.body.style.overflow = '';
                }
            }
            
            // Gérer le clic sur le bouton toggle
            sidebarToggle.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                console.log('🔘 Bouton toggle cliqué, largeur écran:', window.innerWidth);
                console.log('🔘 isMobileWithBottomNav:', isMobileWithBottomNav());
                
                // Vérifier à nouveau si nous sommes sur mobile avec bottom nav
                if (isMobileWithBottomNav()) {
                    console.log('⚠️ Toggle désactivé sur mobile avec bottom nav');
                    return; // Ne rien faire sur mobile
                }
                
                if (window.innerWidth <= 768) {
                    // Sur mobile (sans bottom nav), toggle simple avec overlay
                    if (sidebar && sidebarOverlay) {
                        if (sidebar.classList.contains('show')) {
                            sidebar.classList.remove('show');
                            sidebarOverlay.classList.remove('show');
                            document.body.style.overflow = '';
                        } else {
                            sidebar.classList.add('show');
                            sidebarOverlay.classList.add('show');
                            document.body.style.overflow = 'hidden';
                        }
                    }
                } else {
                    // Sur desktop, comportement normal sans overlay
                    console.log('🖥️ Desktop - Toggle sidebar');
                    console.log('📊 État actuel - hidden:', sidebar.classList.contains('hidden'));
                    
                    if (sidebar.classList.contains('hidden')) {
                        // Afficher la sidebar
                        console.log('👁️ Affichage de la sidebar');
                        sidebar.classList.remove('hidden');
                        sidebar.style.display = 'block';
                        sidebar.style.visibility = 'visible';
                        sidebar.style.transform = 'translateX(0)';
                        
                        if (mainContent) {
                            mainContent.classList.remove('full-width');
                        }
                        
                        sidebarToggle.classList.remove('sidebar-hidden');
                        sidebarToggle.innerHTML = '<i class="fas fa-bars"></i>';
                        localStorage.setItem('sidebarState', 'visible');
                        
                        // Animation d'entrée fluide
                        sidebar.style.transition = 'all 0.3s cubic-bezier(0.4, 0, 0.2, 1)';
                        
                        // Ajouter une classe pour l'animation
                        sidebar.classList.add('sidebar-visible');
                        
                        // S'assurer que l'overlay est masqué sur desktop
                        if (sidebarOverlay) {
                            sidebarOverlay.classList.remove('show');
                        }
                    } else {
                        // Masquer la sidebar
                        console.log('🙈 Masquage de la sidebar');
                        sidebar.classList.add('hidden');
                        sidebar.style.transform = 'translateX(-100%)';
                        
                        if (mainContent) {
                            mainContent.classList.add('full-width');
                        }
                        
                        sidebarToggle.classList.add('sidebar-hidden');
                        sidebarToggle.innerHTML = '<i class="fas fa-chevron-right"></i>';
                        localStorage.setItem('sidebarState', 'hidden');
                        
                        // Animation de sortie fluide
                        sidebar.style.transition = 'all 0.3s cubic-bezier(0.4, 0, 0.2, 1)';
                        
                        // Retirer la classe d'animation
                        sidebar.classList.remove('sidebar-visible');
                        
                        // S'assurer que l'overlay est masqué sur desktop
                        if (sidebarOverlay) {
                            sidebarOverlay.classList.remove('show');
                        }
                    }
                    
                    console.log('✅ Toggle terminé - hidden:', sidebar.classList.contains('hidden'));
                }
            });
            
            // Gérer le clic sur l'overlay pour fermer la sidebar
            if (sidebarOverlay) {
                sidebarOverlay.addEventListener('click', closeSidebarMobile);
            }
            
            // Fermer la sidebar en cliquant sur un lien (mobile uniquement)
            const sidebarLinks = sidebar.querySelectorAll('.nav-link');
            sidebarLinks.forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth <= 768) {
                        closeSidebarMobile();
                    }
                });
            });
            
            // Gestion responsive
            function handleResize() {
                if (window.innerWidth <= 768) {
                    // Sur mobile, la sidebar est masquée par défaut
                    sidebar.classList.remove('show');
                    if (sidebarOverlay) {
                        sidebarOverlay.classList.remove('show');
                    }
                    sidebar.classList.add('hidden');
                    sidebar.style.transform = 'translateX(-100%)';
                    if (mainContent) {
                        mainContent.classList.add('full-width');
                    }
                    sidebarToggle.classList.add('sidebar-hidden');
                    sidebarToggle.innerHTML = '<i class="fas fa-bars"></i>';
                    document.body.style.overflow = '';
                } else {
                    // Sur desktop, restaurer l'état sauvegardé et masquer l'overlay
                    sidebar.classList.remove('show');
                    if (sidebarOverlay) {
                        sidebarOverlay.classList.remove('show');
                    }
                    
                    // Récupérer l'état actuel depuis localStorage
                    const currentState = localStorage.getItem('sidebarState') || 'visible';
                    
                    if (currentState === 'visible') {
                        sidebar.classList.remove('hidden');
                        sidebar.style.display = 'block';
                        sidebar.style.visibility = 'visible';
                        sidebar.style.transform = 'translateX(0)';
                        if (mainContent) {
                            mainContent.classList.remove('full-width');
                        }
                        sidebarToggle.classList.remove('sidebar-hidden');
                        sidebarToggle.innerHTML = '<i class="fas fa-bars"></i>';
                    } else {
                        sidebar.classList.add('hidden');
                        sidebar.style.transform = 'translateX(-100%)';
                        if (mainContent) {
                            mainContent.classList.add('full-width');
                        }
                        sidebarToggle.classList.add('sidebar-hidden');
                        sidebarToggle.innerHTML = '<i class="fas fa-chevron-right"></i>';
                    }
                }
            }
            
            // Écouter les changements de taille d'écran
            window.addEventListener('resize', handleResize);
            
            // Appliquer le comportement initial
            handleResize();
        });
    </script>

    <!-- Toastr JS -->
    <script src="https://cdn.jsdelivr.net/npm/toastr@2.1.4/build/toastr.min.js"></script>
    <!-- Scripts accessibilité -->
    <script src="{{ asset('js/accessibility.js') }}"></script>
    <!-- Scripts mobile -->
    <script src="{{ asset('js/timesheet-mobile.js') }}"></script>
    <script src="{{ asset('js/mobile-menu.js') }}"></script>
    
    <script>
        // Configuration Toastr
        toastr.options = {
            "closeButton": true,
            "debug": false,
            "newestOnTop": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "preventDuplicates": false,
            "onclick": null,
            "showDuration": "300",
            "hideDuration": "1000",
            "timeOut": "5000",
            "extendedTimeOut": "1000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        };
        
        // Afficher les messages de session avec Toastr
        @if(session('success'))
            toastr.success('{{ session('success') }}');
        @endif
        
        @if(session('error'))
            toastr.error('{{ session('error') }}');
        @endif
        
        @if(session('warning'))
            toastr.warning('{{ session('warning') }}');
        @endif
        
        @if(session('info'))
            toastr.info('{{ session('info') }}');
        @endif
    </script>
    
    <!-- Bottom Navigation Mobile -->
    @include('partials.mobile-bottom-nav')
    
    
    @livewireScripts
    
    <!-- Protection contre l'utilisation de Livewire avant son chargement -->
    <script>
    // Attendre que Livewire soit chargé avant d'exécuter les scripts
    (function() {
        // Si Livewire n'est pas encore chargé, attendre un peu
        if (typeof Livewire === 'undefined') {
            // Créer un stub temporaire pour éviter les erreurs
            window.Livewire = {
                hook: function() { 
                    console.warn('Livewire non encore chargé, hook ignoré');
                    return null; 
                },
                on: function() { 
                    console.warn('Livewire non encore chargé, on ignoré');
                    return null; 
                },
                emit: function() { 
                    console.warn('Livewire non encore chargé, emit ignoré');
                    return null; 
                }
            };
            
            // Attendre que Livewire soit chargé
            document.addEventListener('livewire:init', function() {
                console.log('✅ Livewire initialisé');
            }, { once: true });
        }
    })();
    </script>
    
    @stack('scripts')
    
    <!-- Fonction globale pour toggle les sections de filtres -->
    <script>
    // Fonction réutilisable pour toggle les sections de filtres
    window.toggleFilterSection = function(button) {
        const targetId = button.getAttribute('data-target');
        const container = document.getElementById(targetId);
        const icon = button.querySelector('i');
        
        if (container && icon) {
            // Utiliser une classe CSS au lieu de style.display pour contourner !important
            if (container.classList.contains('filters-visible')) {
                container.classList.remove('filters-visible');
                icon.classList.remove('fa-chevron-up');
                icon.classList.add('fa-chevron-down');
            } else {
                container.classList.add('filters-visible');
                icon.classList.remove('fa-chevron-down');
                icon.classList.add('fa-chevron-up');
            }
        }
    };

    // Masquer toutes les sections de filtres par défaut sur mobile
    document.addEventListener('DOMContentLoaded', function() {
        if (window.innerWidth <= 767) {
            const filterContainers = document.querySelectorAll('[id*="FilterFormContainer"], [id*="filterFormContainer"]');
            filterContainers.forEach(container => {
                container.classList.remove('filters-visible');
            });
        }
        
        // Gérer le redimensionnement
        window.addEventListener('resize', function() {
            const filterContainers = document.querySelectorAll('[id*="FilterFormContainer"], [id*="filterFormContainer"]');
            if (window.innerWidth > 767) {
                filterContainers.forEach(container => container.classList.add('filters-visible'));
            } else {
                filterContainers.forEach(container => container.classList.remove('filters-visible'));
                // Réinitialiser les icônes
                document.querySelectorAll('[onclick*="toggleFilterSection"]').forEach(btn => {
                    const icon = btn.querySelector('i');
                    if (icon) {
                        icon.classList.remove('fa-chevron-up');
                        icon.classList.add('fa-chevron-down');
                    }
                });
            }
        });
    });
    </script>
    
    <!-- Script de débogage pour le menu mobile -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Vérifier que tous les éléments du menu mobile sont présents
            const debugElements = {
                bottomNav: document.querySelector('.mobile-bottom-nav'),
                bottomNavButton: document.querySelector('.mobile-bottom-nav .nav-item[onclick="toggleMobileMenu()"]'),
                mobileMenu: document.getElementById('mobileMenu'),
                mobileMenuOverlay: document.getElementById('mobileMenuOverlay')
            };
            
            console.log('🔍 Debug éléments menu mobile:', debugElements);
            
            // Vérifier la largeur d'écran
            console.log('📱 Largeur écran:', window.innerWidth);
            
            // Vérifier les CSS chargés
            const cssFiles = Array.from(document.styleSheets).map(sheet => {
                try {
                    return sheet.href || 'inline styles';
                } catch (e) {
                    return 'inaccessible';
                }
            }).filter(href => href.includes('mobile'));
            
            console.log('🎨 CSS mobile chargés:', cssFiles);
            
            // Test de la fonction toggleMobileMenu
            if (typeof window.toggleMobileMenu === 'function') {
                console.log('✅ toggleMobileMenu est disponible');
            } else {
                console.error('❌ toggleMobileMenu n\'est pas disponible');
            }
            
            // Vérifier les styles appliqués
            if (debugElements.mobileMenu) {
                const menuStyles = window.getComputedStyle(debugElements.mobileMenu);
                console.log('🎨 Styles du menu mobile:', {
                    position: menuStyles.position,
                    zIndex: menuStyles.zIndex,
                    transform: menuStyles.transform,
                    visibility: menuStyles.visibility,
                    display: menuStyles.display
                });
            }
            
            if (debugElements.mobileMenuOverlay) {
                const overlayStyles = window.getComputedStyle(debugElements.mobileMenuOverlay);
                console.log('🎨 Styles de l\'overlay:', {
                    position: overlayStyles.position,
                    zIndex: overlayStyles.zIndex,
                    opacity: overlayStyles.opacity,
                    visibility: overlayStyles.visibility
                });
            }
        });
        
        // Hook pour debug des erreurs JavaScript
        window.addEventListener('error', function(e) {
            if (e.message.includes('toggleMobileMenu') || e.filename.includes('mobile')) {
                console.error('🚨 Erreur JavaScript liée au menu mobile:', e);
            }
        });
    </script>
    
    <!-- Composant Livewire pour synchronisation multi-navigateurs -->
    <livewire:global-progress-sync wire:key="global-progress-sync" />
    
    <!-- Script pour la mise à jour en temps réel de la progression et validation -->
    <script>
        document.addEventListener('livewire:init', () => {
            // Écouter les événements de progression mise à jour
            Livewire.on('progress-updated', (data) => {
                console.log('🔄 Progression mise à jour en temps réel:', data);
                
                // Mettre à jour les cercles de progression
                updateProgressCircles(data);
                
                // Mettre à jour les barres de progression
                updateProgressBars(data);
                
                // Mettre à jour les pourcentages affichés
                updateProgressPercentages(data);
            });
            
            // Écouter les événements de validation approuvée
            Livewire.on('validation-approved', (data) => {
                console.log('✅ Validation approuvée en temps réel:', data);
                
                // Mettre à jour la progression si incluse dans les données
                if (data.taux_avancement !== undefined) {
                    updateProgressCircles(data);
                    updateProgressBars(data);
                    updateProgressPercentages(data);
                }
                
                // Mettre à jour les badges de validation
                updateValidationBadges(data);
            });
        });
        
        // Fonction pour mettre à jour les cercles de progression
        function updateProgressCircles(data) {
            const { element_type, element_id, taux_avancement, objectif_strategique_id, objectif_strategique_taux, pilier_id, pilier_taux } = data;
            
            // Mettre à jour l'OSP - Recherche flexible
            if (element_type === 'objectif_specifique' && element_id) {
                // Recherche par attribut data
                let ospCircle = document.querySelector(`[data-osp-id="${element_id}"] .progress-circle, [data-osp-id="${element_id}"] .progress-circle-fill`);
                let ospText = document.querySelector(`[data-osp-id="${element_id}"] .progress-text`);
                
                // Si pas trouvé, chercher dans les cartes/éléments liés
                if (!ospCircle) {
                    const ospCard = document.querySelector(`[data-osp-id="${element_id}"], .card[data-id="${element_id}"], [data-objectif-specifique-id="${element_id}"]`);
                    if (ospCard) {
                        ospCircle = ospCard.querySelector('.progress-circle, .progress-circle-fill');
                        ospText = ospCard.querySelector('.progress-text');
                    }
                }
                
                // Si toujours pas trouvé, chercher par ID dans les URLs ou autres attributs
                if (!ospCircle) {
                    const allCards = document.querySelectorAll('.card, [class*="osp"], [class*="objectif-specifique"]');
                    allCards.forEach(card => {
                        const link = card.querySelector(`a[href*="/objectifs-specifiques/${element_id}"], a[href*="/osp/${element_id}"]`);
                        if (link) {
                            ospCircle = card.querySelector('.progress-circle, .progress-circle-fill');
                            ospText = card.querySelector('.progress-text');
                        }
                    });
                }
                
                if (ospCircle) {
                    updateCircleProgress(ospCircle, taux_avancement);
                }
                if (ospText) {
                    ospText.textContent = `${parseFloat(taux_avancement).toFixed(1)}%`;
                }
            }
            
            // Mettre à jour l'OS - Recherche flexible
            if (objectif_strategique_id && objectif_strategique_taux !== undefined) {
                let osCircle = document.querySelector(`[data-os-id="${objectif_strategique_id}"] .progress-circle, [data-os-id="${objectif_strategique_id}"] .progress-circle-fill`);
                let osText = document.querySelector(`[data-os-id="${objectif_strategique_id}"] .progress-text`);
                
                if (!osCircle) {
                    const osCard = document.querySelector(`[data-os-id="${objectif_strategique_id}"], .card[data-id="${objectif_strategique_id}"], [data-objectif-strategique-id="${objectif_strategique_id}"]`);
                    if (osCard) {
                        osCircle = osCard.querySelector('.progress-circle, .progress-circle-fill');
                        osText = osCard.querySelector('.progress-text');
                    }
                }
                
                if (!osCircle) {
                    const allCards = document.querySelectorAll('.card, [class*="os"], [class*="objectif-strategique"]');
                    allCards.forEach(card => {
                        const link = card.querySelector(`a[href*="/objectifs-strategiques/${objectif_strategique_id}"], a[href*="/os/${objectif_strategique_id}"]`);
                        if (link) {
                            osCircle = card.querySelector('.progress-circle, .progress-circle-fill');
                            osText = card.querySelector('.progress-text');
                        }
                    });
                }
                
                if (osCircle) {
                    updateCircleProgress(osCircle, objectif_strategique_taux);
                }
                if (osText) {
                    osText.textContent = `${parseFloat(objectif_strategique_taux).toFixed(1)}%`;
                }
            }
            
            // Mettre à jour le Pilier - Recherche flexible
            if (pilier_id && pilier_taux !== undefined) {
                let pilierCircle = document.querySelector(`[data-pilier-id="${pilier_id}"] .progress-circle, [data-pilier-id="${pilier_id}"] .progress-circle-fill`);
                let pilierText = document.querySelector(`[data-pilier-id="${pilier_id}"] .progress-text`);
                
                if (!pilierCircle) {
                    const pilierCard = document.querySelector(`[data-pilier-id="${pilier_id}"], .card[data-id="${pilier_id}"], [data-pilier-id="${pilier_id}"]`);
                    if (pilierCard) {
                        pilierCircle = pilierCard.querySelector('.progress-circle, .progress-circle-fill');
                        pilierText = pilierCard.querySelector('.progress-text');
                    }
                }
                
                if (!pilierCircle) {
                    const allCards = document.querySelectorAll('.card, [class*="pilier"]');
                    allCards.forEach(card => {
                        const link = card.querySelector(`a[href*="/piliers/${pilier_id}"], a[href*="/pilier/${pilier_id}"]`);
                        if (link) {
                            pilierCircle = card.querySelector('.progress-circle, .progress-circle-fill');
                            pilierText = card.querySelector('.progress-text');
                        }
                    });
                }
                
                if (pilierCircle) {
                    updateCircleProgress(pilierCircle, pilier_taux);
                }
                if (pilierText) {
                    pilierText.textContent = `${parseFloat(pilier_taux).toFixed(1)}%`;
                }
            }
        }
        
        // Fonction pour mettre à jour un cercle de progression
        function updateCircleProgress(circle, value) {
            if (!circle) return;
            const percentage = Math.min(100, Math.max(0, parseFloat(value)));
            
            // Obtenir le rayon depuis le viewBox ou l'attribut r
            const svg = circle.closest('svg');
            let radius = 50; // Par défaut
            if (svg) {
                const viewBox = svg.getAttribute('viewBox');
                if (viewBox) {
                    const match = viewBox.match(/\d+/g);
                    if (match && match.length >= 4) {
                        radius = Math.min(parseInt(match[2]), parseInt(match[3])) / 2 - 5; // Approximatif
                    }
                }
                const rAttr = circle.getAttribute('r');
                if (rAttr) {
                    radius = parseFloat(rAttr);
                }
            }
            
            const circumference = 2 * Math.PI * radius;
            const offset = circumference - (percentage / 100) * circumference;
            circle.style.strokeDashoffset = offset;
            
            // Mettre à jour aussi l'attribut CSS si présent
            if (circle.parentElement) {
                circle.parentElement.style.setProperty('--progress', `${percentage}%`);
            }
        }
        
        // Fonction pour mettre à jour les barres de progression
        function updateProgressBars(data) {
            const { element_type, element_id, taux_avancement, objectif_strategique_id, objectif_strategique_taux, pilier_id, pilier_taux } = data;
            
            // Mettre à jour l'OSP
            if (element_type === 'objectif_specifique' && element_id) {
                const ospBar = document.querySelector(`[data-osp-id="${element_id}"] .progress-bar`);
                if (ospBar) {
                    ospBar.style.width = `${taux_avancement}%`;
                    ospBar.setAttribute('aria-valuenow', taux_avancement);
                }
            }
            
            // Mettre à jour l'OS
            if (objectif_strategique_id && objectif_strategique_taux !== undefined) {
                const osBar = document.querySelector(`[data-os-id="${objectif_strategique_id}"] .progress-bar`);
                if (osBar) {
                    osBar.style.width = `${objectif_strategique_taux}%`;
                    osBar.setAttribute('aria-valuenow', objectif_strategique_taux);
                }
            }
            
            // Mettre à jour le Pilier
            if (pilier_id && pilier_taux !== undefined) {
                const pilierBar = document.querySelector(`[data-pilier-id="${pilier_id}"] .progress-bar`);
                if (pilierBar) {
                    pilierBar.style.width = `${pilier_taux}%`;
                    pilierBar.setAttribute('aria-valuenow', pilier_taux);
                }
            }
        }
        
        // Fonction pour mettre à jour les pourcentages affichés
        function updateProgressPercentages(data) {
            const { element_type, element_id, taux_avancement, objectif_strategique_id, objectif_strategique_taux, pilier_id, pilier_taux } = data;
            
            // Mettre à jour tous les éléments qui affichent le pourcentage
            document.querySelectorAll(`[data-osp-id="${element_id}"]`).forEach(el => {
                const percentEl = el.querySelector('.taux-avancement, .progress-percentage, [data-progress]');
                if (percentEl) {
                    percentEl.textContent = `${parseFloat(taux_avancement).toFixed(1)}%`;
                }
            });
            
            if (objectif_strategique_id && objectif_strategique_taux !== undefined) {
                document.querySelectorAll(`[data-os-id="${objectif_strategique_id}"]`).forEach(el => {
                    const percentEl = el.querySelector('.taux-avancement, .progress-percentage, [data-progress]');
                    if (percentEl) {
                        percentEl.textContent = `${parseFloat(objectif_strategique_taux).toFixed(1)}%`;
                    }
                });
            }
            
            if (pilier_id && pilier_taux !== undefined) {
                document.querySelectorAll(`[data-pilier-id="${pilier_id}"]`).forEach(el => {
                    const percentEl = el.querySelector('.taux-avancement, .progress-percentage, [data-progress]');
                    if (percentEl) {
                        percentEl.textContent = `${parseFloat(pilier_taux).toFixed(1)}%`;
                    }
                });
            }
        }
        
        // Fonction pour mettre à jour les badges de validation
        function updateValidationBadges(data) {
            const { element_type, element_id } = data;
            
            if (element_type === 'objectif_specifique' && element_id) {
                const badge = document.querySelector(`[data-osp-id="${element_id}"] .badge-validation, [data-osp-id="${element_id}"] .statut-validation`);
                if (badge) {
                    badge.textContent = 'Validé';
                    badge.className = 'badge bg-success statut-validation';
                }
            }
        }
        
        // Intercepter les réponses AJAX pour déclencher les événements en temps réel
        const originalFetch = window.fetch;
        window.fetch = async function(...args) {
            const response = await originalFetch.apply(this, args);
            
            // Vérifier si la réponse contient un header X-Progress-Event
            const progressEventHeader = response.headers.get('X-Progress-Event');
            if (progressEventHeader) {
                try {
                    const progressData = JSON.parse(progressEventHeader);
                    // Déclencher l'événement Livewire
                    if (window.Livewire) {
                        Livewire.dispatch('progress-updated', progressData);
                    }
                    // Déclencher aussi un événement DOM pour compatibilité
                    window.dispatchEvent(new CustomEvent('progress-updated', { detail: progressData }));
                } catch (e) {
                    console.error('Erreur lors du parsing de X-Progress-Event:', e);
                }
            }
            
            // Cloner la réponse pour pouvoir la lire plusieurs fois
            const clonedResponse = response.clone();
            
            // Vérifier si c'est une réponse JSON avec progress_data
            if (response.headers.get('content-type')?.includes('application/json')) {
                clonedResponse.json().then(data => {
                    if (data.progress_data) {
                        // Déclencher l'événement Livewire
                        if (window.Livewire) {
                            Livewire.dispatch('progress-updated', data.progress_data);
                        }
                        // Déclencher aussi un événement DOM
                        window.dispatchEvent(new CustomEvent('progress-updated', { detail: data.progress_data }));
                    }
                }).catch(() => {});
            }
            
            return response;
        };
        
        // Intercepter aussi les requêtes XMLHttpRequest (pour compatibilité)
        const originalXHROpen = XMLHttpRequest.prototype.open;
        const originalXHRSend = XMLHttpRequest.prototype.send;
        
        XMLHttpRequest.prototype.open = function(...args) {
            this._url = args[1];
            return originalXHROpen.apply(this, args);
        };
        
        XMLHttpRequest.prototype.send = function(...args) {
            this.addEventListener('load', function() {
                // Vérifier le header X-Progress-Event
                const progressEventHeader = this.getResponseHeader('X-Progress-Event');
                if (progressEventHeader) {
                    try {
                        const progressData = JSON.parse(progressEventHeader);
                        if (window.Livewire) {
                            Livewire.dispatch('progress-updated', progressData);
                        }
                        window.dispatchEvent(new CustomEvent('progress-updated', { detail: progressData }));
                    } catch (e) {
                        console.error('Erreur lors du parsing de X-Progress-Event:', e);
                    }
                }
                
                // Vérifier si la réponse JSON contient progress_data
                if (this.responseType === '' || this.responseType === 'json') {
                    try {
                        const data = JSON.parse(this.responseText);
                        if (data.progress_data) {
                            if (window.Livewire) {
                                Livewire.dispatch('progress-updated', data.progress_data);
                            }
                            window.dispatchEvent(new CustomEvent('progress-updated', { detail: data.progress_data }));
                        }
                    } catch (e) {
                        // Ce n'est pas du JSON, ignorer
                    }
                }
            });
            
            return originalXHRSend.apply(this, args);
        };
        
        // Écouter aussi les événements DOM personnalisés (pour compatibilité avec d'autres scripts)
        window.addEventListener('progress-updated', (event) => {
            if (event.detail) {
                updateProgressCircles(event.detail);
                updateProgressBars(event.detail);
                updateProgressPercentages(event.detail);
            }
        });
        
        window.addEventListener('validation-approved', (event) => {
            if (event.detail) {
                updateProgressCircles(event.detail);
                updateProgressBars(event.detail);
                updateProgressPercentages(event.detail);
                updateValidationBadges(event.detail);
            }
        });
    </script>
    
    <!-- Composant Livewire pour les commentaires hiérarchiques -->
    <livewire:hierarchical-comments-modal wire:key="hierarchical-comments-modal" />
    
    <!-- Script pour corriger les dropdowns et la sidebar mobile -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Fonction pour forcer la largeur des panneaux
            function forceFullWidthPanels() {
                const validationPanel = document.querySelector('.validation-panel');
                const notificationPanel = document.querySelector('.notification-panel');
                
                if (window.innerWidth <= 768) {
                    if (validationPanel) {
                        validationPanel.style.width = '100vw';
                        validationPanel.style.maxWidth = '100vw';
                        validationPanel.style.left = '0';
                        validationPanel.style.right = '0';
                        validationPanel.style.margin = '0';
                        validationPanel.style.borderRadius = '0';
                    }
                    
                    if (notificationPanel) {
                        notificationPanel.style.width = '100vw';
                        notificationPanel.style.maxWidth = '100vw';
                        notificationPanel.style.left = '0';
                        notificationPanel.style.right = '0';
                        notificationPanel.style.borderRadius = '0';
                    }
                }
            }
            
            // Exécuter au chargement
            forceFullWidthPanels();
            
            // Exécuter lors du redimensionnement
            window.addEventListener('resize', function() {
                forceFullWidthPanels();
                if (window.innerWidth > 768) {
                    // Fermer la sidebar sur desktop
                    const sidebar = document.getElementById('sidebar');
                    const sidebarOverlay = document.getElementById('sidebarOverlay');
                    if (sidebar) sidebar.classList.remove('show');
                    if (sidebarOverlay) sidebarOverlay.classList.remove('show');
                    document.body.style.overflow = '';
                }
            });
            
            // Observer les changements dans le DOM pour les panneaux
            const observer = new MutationObserver(function(mutations) {
                mutations.forEach(function(mutation) {
                    if (mutation.type === 'childList') {
                        forceFullWidthPanels();
                    }
                });
            });
            
            observer.observe(document.body, {
                childList: true,
                subtree: true
            });
        });
    </script>

    <!-- CSS pour corriger les scrollbars multiples sur mobile et améliorer le dropdown -->
    <style>
        /* ========================================
           AMÉLIORATION DU DROPDOWN UTILISATEUR
           ======================================== */
        
        #userDropdown {
            position: relative;
        }
        
        #userDropdownToggle {
            cursor: pointer !important;
            user-select: none;
            transition: all 0.2s ease;
            border-radius: 8px;
            padding: 8px 12px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        #userDropdownToggle:hover {
            background: rgba(255, 255, 255, 0.2) !important;
            border-color: rgba(255, 255, 255, 0.3);
            transform: translateY(-1px);
        }
        
        #userDropdownToggle:active {
            transform: translateY(0);
        }
        
        #userDropdownMenu {
            margin-top: 8px;
            border: none;
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12);
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
            min-width: 220px;
        }
        
        #userDropdownMenu .dropdown-item {
            padding: 12px 16px;
            border-radius: 8px;
            margin: 2px 8px;
            transition: all 0.2s ease;
            font-weight: 500;
        }
        
        #userDropdownMenu .dropdown-item:hover {
            background: rgba(0, 123, 255, 0.1);
            color: #0056b3;
            transform: translateX(4px);
        }
        
        #userDropdownMenu .dropdown-item.text-danger:hover {
            background: rgba(220, 53, 69, 0.1);
            color: #c82333;
        }
        
        #userDropdownMenu .dropdown-divider {
            margin: 8px 16px;
            border-color: rgba(0, 0, 0, 0.1);
        }
        
        /* Animation d'ouverture/fermeture */
        #userDropdownMenu.show {
            animation: dropdownFadeIn 0.2s ease-out;
        }
        
        @keyframes dropdownFadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        
        /* Responsive pour mobile */
        @media (max-width: 768px) {
            #userDropdown {
                display: none !important;
            }
            
            #userDropdownToggle {
                padding: 6px 10px;
            }
            
            #userDropdownMenu {
                min-width: 200px;
                right: 0;
                left: auto;
            }
        }
        
        /* ========================================
           CORRECTION SCROLLBARS MULTIPLES SUR MOBILE
           ======================================== */
        
        @media (max-width: 768px) {
            /* Permettre le scroll dans toutes les directions sur mobile */
            html, body {
                overflow-x: auto !important;  /* Permettre le scroll horizontal */
                overflow-y: auto !important;  /* Permettre le scroll vertical */
                position: relative;
            }
            
            /* Supprimer les scrollbars de la sidebar sur mobile */
            .sidebar {
                overflow: visible !important;
            }
            
            /* Permettre le scroll sur les conteneurs principaux */
            .main-content {
                overflow-x: auto !important;  /* Permettre le scroll horizontal */
                overflow-y: auto !important;  /* Permettre le scroll vertical */
                margin-left: 0 !important;
                padding: 1rem !important;
            }
            
            /* Permettre le scroll sur les cards et conteneurs */
            .card,
            .card-body,
            .container-fluid,
            .row,
            .col-12 {
                overflow: visible !important;
            }
            
            /* Améliorer le scroll sur mobile */
            body {
                -webkit-overflow-scrolling: touch;
            }
        }
        
        @media (max-width: 576px) {
            /* Masquer tous les scrollbars non essentiels sur très petits écrans */
            * {
                scrollbar-width: none !important;
                -ms-overflow-style: none !important;
            }
            
            *::-webkit-scrollbar {
                display: none !important;
            }
            
            /* Permettre le scroll dans toutes les directions */
            body {
                overflow-y: auto !important;
                overflow-x: auto !important;  /* Permettre le scroll horizontal */
            }
        }
        
        /* ========================================
           FIN CORRECTION SCROLLBARS MULTIPLES
           ======================================== */
    </style>

    @if(Auth::check())
        <!-- Widget Chat IA Stratelia -->
        @include('components.ai-chat-widget')
        
        <!-- Styles du Widget Chat IA -->
        <link rel="stylesheet" href="{{ asset('css/ai-chat-widget.css') }}">
        
        <!-- Scripts du Widget Chat IA -->
        <script src="{{ asset('js/ai-chat-widget.js') }}"></script>
        <script src="{{ asset('js/ai-voice-recognition.js') }}"></script>
        <script src="{{ asset('js/ai-voice-synthesis.js') }}"></script>
        
        <script>
            // Configuration et initialisation du Widget Chat IA
            (function() {
                const config = {
                    apiUrl: '{{ env("AI_ASSISTANT_URL", "http://localhost:8001") }}/api/ai/chat',
                    userId: {{ Auth::id() }},
                    voiceEnabled: true,
                };

                function initWidget() {
                    if (typeof AIChatWidget === 'undefined') {
                        console.warn('AIChatWidget not loaded');
                        return;
                    }

                    window.aiChatWidget = new AIChatWidget(config);

                    // Initialize voice recognition
                    if (typeof AIVoiceRecognition !== 'undefined') {
                        window.aiVoiceRecognition = new AIVoiceRecognition(window.aiChatWidget);
                    }

                    // Initialize voice synthesis
                    if (typeof AIVoiceSynthesis !== 'undefined') {
                        window.aiVoiceSynthesis = new AIVoiceSynthesis();
                    }

                    // Load settings
                    if (window.aiChatWidget) {
                        window.aiChatWidget.loadSettings();
                    }
                }

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', initWidget);
                } else {
                    initWidget();
                }

                // Fermer le widget AI quand un modal s'ouvre
                document.addEventListener('show.bs.modal', function (event) {
                    if (window.aiChatWidget && window.aiChatWidget.isOpen) {
                        window.aiChatWidget.close();
                    }
                });
            })();
        </script>
    @endif
</body>
</html>
