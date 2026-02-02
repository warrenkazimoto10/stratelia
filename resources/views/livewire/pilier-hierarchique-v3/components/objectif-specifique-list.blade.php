<!-- Vue détail d'un Objectif Spécifique - Version Responsive Complète -->
<style>
    /* Variables CSS pour la cohérence */
    :root {
        --objectif-specifique-primary: {{ $pilier->getHierarchicalColor(3) ?? '#28a745' }};
        --objectif-specifique-text: {{ $pilier->getTextColor($pilier->getHierarchicalColor(3)) ?? '#ffffff' }};
        --objectif-specifique-secondary: {{ $pilier->getHierarchicalColor(4) ?? '#17a2b8' }};
        --objectif-specifique-accent: {{ $pilier->getHierarchicalColor(5) ?? '#6f42c1' }};
        --objectif-strategique-primary: {{ $pilier->getHierarchicalColor(2) ?? '#6c757d' }};
        --pilier-primary: {{ $pilier->getHierarchicalColor(1) ?? '#007bff' }};
        --shadow-light: 0 2px 4px rgba(0,0,0,0.1);
        --shadow-medium: 0 4px 8px rgba(0,0,0,0.15);
        --shadow-heavy: 0 8px 16px rgba(0,0,0,0.2);
        --border-radius: 8px;
        --border-radius-lg: 12px;
        --transition: all 0.3s ease;
    }

    /* Container principal */
    .objectif-specifique-detail-responsive {
        background: #f8f9fa;
        min-height: 100vh;
    }

    /* Header de l'objectif spécifique - Responsive */
    .objectif-specifique-header {
        background: white;
        color: #2c3e50;
        padding: 1.5rem;
        border: 3px solid var(--objectif-specifique-primary);
        border-radius: var(--border-radius-lg);
        margin: 1rem;
        box-shadow: var(--shadow-light);
        position: relative;
    }

    .objectif-specifique-header-content {
        position: relative;
        z-index: 2;
    }

    .objectif-specifique-icon-container {
        display: flex;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .objectif-specifique-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        background: var(--objectif-specifique-primary);
        color: white;
        border: 2px solid var(--objectif-specifique-primary);
        box-shadow: var(--shadow-light);
        transition: var(--transition);
    }

    .objectif-specifique-icon:hover {
        transform: scale(1.05);
        box-shadow: var(--shadow-heavy);
    }

    .objectif-specifique-info {
        flex: 1;
        margin-left: 1.5rem;
    }

    .objectif-specifique-title {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        color: var(--objectif-specifique-primary);
    }

    .objectif-specifique-subtitle {
        font-size: 1rem;
        color: #6c757d;
        margin-bottom: 0.5rem;
    }

    .objectif-specifique-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        margin-top: 1rem;
    }

    .meta-badge {
        background: #f8f9fa;
        border: 2px solid var(--objectif-specifique-primary);
        border-radius: 20px;
        padding: 0.4rem 0.8rem;
        font-size: 0.85rem;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 0.4rem;
        color: var(--objectif-specifique-primary);
    }

    /* Progression circulaire responsive */
    .progress-container {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-top: 2rem;
    }

    .progress-circle-responsive {
        position: relative;
        width: 120px;
        height: 120px;
    }

    .progress-svg {
        width: 100%;
        height: 100%;
        transform: rotate(-90deg);
    }

    .progress-circle-bg {
        fill: none;
        stroke: #e9ecef;
        stroke-width: 6;
    }

    .progress-circle-fill {
        fill: none;
        stroke: var(--objectif-specifique-primary);
        stroke-width: 6;
        stroke-linecap: round;
        transition: stroke-dashoffset 0.5s ease;
    }

    .progress-text {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
        color: var(--objectif-specifique-primary);
        font-weight: 700;
        font-size: 1.2rem;
    }

    .progress-label {
        margin-top: 0.5rem;
        font-size: 0.8rem;
        color: #6c757d;
        text-align: center;
    }

    /* Cartes des parents */
    .parents-cards-container {
        margin: 2rem 1rem;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }

    .parent-card {
        background: white;
        border: 2px solid;
        border-radius: var(--border-radius-lg);
        box-shadow: var(--shadow-light);
        overflow: hidden;
    }

    .parent-card.pilier-card {
        border-color: var(--pilier-primary);
    }

    .parent-card.objectif-strategique-card {
        border-color: var(--objectif-strategique-primary);
    }

    .parent-card-header {
        padding: 1rem 1.5rem;
        color: white;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .parent-card-header.pilier-header {
        background: var(--pilier-primary);
    }

    .parent-card-header.objectif-strategique-header {
        background: var(--objectif-strategique-primary);
    }

    .parent-card-body {
        padding: 1.5rem;
    }

    .parent-card-title {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .parent-card-title.pilier-title {
        color: var(--pilier-primary);
    }

    .parent-card-title.objectif-strategique-title {
        color: var(--objectif-strategique-primary);
    }

    .parent-card-description {
        color: #6c757d;
        font-size: 0.9rem;
        margin-bottom: 1rem;
        line-height: 1.4;
    }

    .parent-card-meta {
        display: flex;
        gap: 1rem;
        align-items: center;
        margin-bottom: 1rem;
    }

    .parent-card-progress {
        display: flex;
        align-items: center;
        gap: 1rem;
        justify-content: center;
    }

    .parent-progress-circle {
        position: relative;
        width: 60px;
        height: 60px;
    }

    .parent-progress-svg {
        width: 100%;
        height: 100%;
        transform: rotate(-90deg);
    }

    .parent-progress-text {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
        font-weight: 700;
        font-size: 0.9rem;
    }

    .parent-progress-text.pilier-progress {
        color: var(--pilier-primary);
    }

    .parent-progress-text.objectif-strategique-progress {
        color: var(--objectif-strategique-primary);
    }

    /* Section des actions */
    .actions-section {
        background: white;
        margin: 2rem 1rem;
        border-radius: var(--border-radius-lg);
        box-shadow: var(--shadow-light);
        overflow: hidden;
    }

    .section-header {
        background: linear-gradient(135deg, var(--objectif-specifique-secondary) 0%, var(--objectif-specifique-secondary) 100%);
        color: white;
        padding: 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .section-title {
        font-size: 1.5rem;
        font-weight: 600;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .section-actions {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .btn-responsive {
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 500;
        transition: var(--transition);
        display: flex;
        align-items: center;
        gap: 0.5rem;
        text-decoration: none;
        border: none;
        cursor: pointer;
    }

    .btn-responsive:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-medium);
    }

    .btn-primary-responsive {
        background: var(--objectif-specifique-secondary);
        color: white;
    }

    .btn-primary-responsive:hover {
        background: var(--objectif-specifique-secondary);
        color: white;
        filter: brightness(1.1);
    }

    /* Tableau responsive */
    .table-container {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .table-responsive-custom {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.9rem;
    }

    .table-responsive-custom thead {
        background: var(--objectif-specifique-secondary);
        color: white;
    }

    .table-responsive-custom th {
        padding: 1rem 0.75rem;
        text-align: left;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        white-space: nowrap;
    }

    .table-responsive-custom td {
        padding: 1rem 0.75rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f3f4;
    }

    .table-responsive-custom tbody tr:hover {
        background: #f8f9fa;
        transition: var(--transition);
    }

    /* Badges et éléments */
    .badge-responsive {
        padding: 0.4rem 0.8rem;
        border-radius: 15px;
        font-size: 0.8rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
    }

    .badge-code {
        background: var(--objectif-specifique-secondary);
        color: white;
    }

    .badge-progress {
        background: var(--objectif-specifique-primary);
        color: white;
    }
    
    .progress-details-section {
        background: white;
    }
    
    .progress-card {
        background: #f8f9fa;
        border: 2px solid var(--objectif-specifique-primary);
        border-radius: var(--border-radius-lg);
        padding: 1.5rem;
        text-align: center;
        transition: var(--transition);
    }
    
    .progress-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-medium);
    }
    
    .progress-card-header {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        font-weight: 600;
        color: var(--objectif-specifique-primary);
        margin-bottom: 1rem;
    }
    
    .progress-card-value {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--objectif-specifique-primary);
    }

    .badge-warning {
        background: #ffc107;
        color: #212529;
    }

    .badge-light {
        background: #f8f9fa;
        color: #6c757d;
    }

    /* Barre de progression */
    .progress-bar-responsive {
        height: 8px;
        border-radius: 4px;
        background: #e9ecef;
        overflow: hidden;
        position: relative;
    }

    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, var(--objectif-specifique-primary), var(--objectif-specifique-secondary));
        border-radius: 4px;
        transition: width 0.5s ease;
        position: relative;
    }

    .progress-fill::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        animation: shimmer 2s infinite;
    }

    @keyframes shimmer {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(100%); }
    }

    /* Boutons d'action */
    .action-buttons {
        display: flex;
        gap: 0.25rem;
        flex-wrap: wrap;
    }

    .btn-action-responsive {
        width: 32px;
        height: 32px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
        transition: var(--transition);
        border: 1px solid transparent;
        cursor: pointer;
    }

    .btn-action-responsive:hover {
        transform: scale(1.1);
        box-shadow: var(--shadow-medium);
    }

    .btn-view {
        background: #e3f2fd;
        color: #1976d2;
        border-color: #bbdefb;
    }

    .btn-edit {
        background: #fff3e0;
        color: #f57c00;
        border-color: #ffcc02;
    }

    .btn-delete {
        background: #ffebee;
        color: #d32f2f;
        border-color: #ffcdd2;
    }

    /* États vides */
    .empty-state {
        text-align: center;
        padding: 3rem 1rem;
        color: #6c757d;
    }

    .empty-state-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }

    .empty-state-title {
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .empty-state-description {
        margin-bottom: 2rem;
    }


    /* Responsive Breakpoints */
    @media (max-width: 1200px) {
        .objectif-specifique-title {
            font-size: 1.4rem;
        }
        
        .table-responsive-custom th,
        .table-responsive-custom td {
            padding: 0.75rem 0.5rem;
            font-size: 0.85rem;
        }
        
        .table-responsive-custom th:nth-child(4),
        .table-responsive-custom td:nth-child(4) {
            display: none;
        }
    }

    @media (max-width: 992px) {
        .objectif-specifique-header {
            padding: 1.2rem;
        }
        
        .objectif-specifique-icon-container {
            flex-direction: column;
            text-align: center;
        }
        
        .objectif-specifique-info {
            margin-left: 0;
            margin-top: 1rem;
        }
        
        .objectif-specifique-meta {
            justify-content: center;
        }
        
        /* Garder les cartes parents côte à côte même en tablette */
        .parents-cards-container {
            grid-template-columns: 1fr 1fr;
            gap: 0.8rem;
        }
        
        /* Ajuster le contenu des cartes pour tablette */
        .parent-card-body {
            padding: 1rem;
        }
        
        .parent-card-title {
            font-size: 1rem;
        }
        
        .parent-card-description {
            font-size: 0.8rem;
        }
        
        .parent-progress-circle {
            width: 50px;
            height: 50px;
        }
        
        .parent-progress-text {
            font-size: 0.8rem;
        }
        
        .section-header {
            flex-direction: column;
            align-items: stretch;
        }
        
        .section-actions {
            justify-content: center;
        }
        
        
        .table-responsive-custom th:nth-child(5),
        .table-responsive-custom td:nth-child(5) {
            display: none;
        }
    }

    @media (max-width: 768px) {
        .table-responsive-custom th,
        .table-responsive-custom td {
            padding: 0.5rem 0.3rem;
            font-size: 0.8rem;
        }
        
        .table-responsive-custom th {
            font-size: 0.75rem;
        }
        
        .table-responsive-custom th:nth-child(4),
        .table-responsive-custom td:nth-child(4),
        .table-responsive-custom th:nth-child(5),
        .table-responsive-custom td:nth-child(5) {
            display: none;
        }
        
        .objectif-specifique-title {
            font-size: 1.25rem;
        }
        
        .progress-circle-responsive {
            width: 80px;
            height: 80px;
        }
        
        .progress-text {
            font-size: 1rem;
        }
        
        .objectif-specifique-header {
            padding: 1rem;
            margin: 0.5rem;
        }
        
        .objectif-specifique-icon-container {
            flex-direction: column;
            text-align: center;
        }
        
        .objectif-specifique-info {
            margin-left: 0;
            margin-top: 1rem;
        }
        
        /* Garder les cartes parents côte à côte même en mobile */
        .parents-cards-container {
            grid-template-columns: 1fr 1fr;
            gap: 0.5rem;
            margin: 1rem 0.5rem;
        }
        
        /* Ajuster le contenu des cartes pour mobile */
        .parent-card-body {
            padding: 0.8rem;
        }
        
        .parent-card-title {
            font-size: 0.9rem;
        }
        
        .parent-card-description {
            font-size: 0.75rem;
            margin-bottom: 0.8rem;
        }
        
        .parent-card-meta {
            margin-bottom: 0.8rem;
        }
        
        .parent-progress-circle {
            width: 40px;
            height: 40px;
        }
        
        .parent-progress-text {
            font-size: 0.7rem;
        }
        
        .parent-card-progress {
            gap: 0.5rem;
        }
        
        .parent-card-progress .small {
            font-size: 0.65rem;
        }
        
    }

    @media (max-width: 576px) {
        .objectif-specifique-header {
            padding: 0.8rem;
            margin: 0.3rem;
        }
        
        .objectif-specifique-icon {
            width: 50px;
            height: 50px;
            font-size: 1.2rem;
        }
        
        .objectif-specifique-title {
            font-size: 1.1rem;
        }
        
        .table-responsive-custom th,
        .table-responsive-custom td {
            padding: 0.3rem 0.2rem;
            font-size: 0.75rem;
        }
        
        .table-responsive-custom th {
            font-size: 0.7rem;
        }
        
        .badge-responsive {
            padding: 0.2rem 0.4rem;
            font-size: 0.7rem;
        }
        
        .btn-action-responsive {
            width: 28px;
            height: 28px;
            font-size: 0.7rem;
        }
        
        /* Garder les cartes parents côte à côte même en très petit mobile */
        .parents-cards-container {
            grid-template-columns: 1fr 1fr;
            gap: 0.3rem;
            margin: 0.8rem 0.3rem;
        }
        
        /* Ajuster encore plus le contenu pour très petit mobile */
        .parent-card-body {
            padding: 0.6rem;
        }
        
        .parent-card-title {
            font-size: 0.8rem;
        }
        
        .parent-card-description {
            font-size: 0.7rem;
            margin-bottom: 0.6rem;
        }
        
        .parent-card-meta {
            margin-bottom: 0.6rem;
        }
        
        .parent-progress-circle {
            width: 35px;
            height: 35px;
        }
        
        .parent-progress-text {
            font-size: 0.65rem;
        }
        
        .parent-card-progress {
            gap: 0.3rem;
        }
        
        .parent-card-progress .small {
            font-size: 0.6rem;
        }
        
        .parent-card-header {
            padding: 0.8rem 1rem;
            font-size: 0.85rem;
        }
    }
</style>

@if(!$selectedObjectifSpecifique)
    <div class="alert alert-warning m-4">
        <i class="fas fa-exclamation-triangle me-2"></i>
        <strong>Aucun objectif spécifique sélectionné</strong><br>
        Veuillez sélectionner un objectif spécifique pour afficher ses détails.
    </div>
@else
<div class="objectif-specifique-detail-responsive">
    <!-- Header de l'objectif spécifique responsive -->
    <div class="objectif-specifique-header">
        <div class="objectif-specifique-header-content">
            <div class="objectif-specifique-icon-container">
                <div class="objectif-specifique-icon">
                    <i class="fas fa-list"></i>
                </div>
                <div class="objectif-specifique-info">
                    <h1 class="objectif-specifique-title">{{ $selectedObjectifSpecifique->libelle }}</h1>
                    <div class="objectif-specifique-subtitle">
                        <strong>Code:</strong> {{ $pilier->code }}.{{ $selectedObjectifStrategique->code }}.{{ $selectedObjectifSpecifique->code }}
                    </div>
                    @if($selectedObjectifSpecifique->description)
                        <p class="mb-0 text-muted">{{ $selectedObjectifSpecifique->description }}</p>
                    @endif
                </div>
            </div>
            
            <div class="objectif-specifique-meta">
                <div class="meta-badge">
                    <i class="fas fa-user"></i>
                    <span>Propriétaire: {{ $selectedObjectifSpecifique->owner ? $selectedObjectifSpecifique->owner->name : 'Non assigné' }}</span>
                </div>
                
                <div class="meta-badge">
                    <i class="fas fa-bullseye"></i>
                    <span>OS: {{ $selectedObjectifStrategique->libelle }}</span>
                </div>
                
                @php
                    $maxEcheanceOSP = $selectedObjectifSpecifique->getMaxEcheanceDate();
                @endphp
                <div class="meta-badge">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Échéance: {{ $maxEcheanceOSP ? \Carbon\Carbon::parse($maxEcheanceOSP)->format('d/m/Y') : 'Aucune' }}</span>
                </div>
            </div>
            
            <!-- Progression circulaire responsive -->
            <div class="progress-container">
                <div class="progress-circle-responsive">
                    <svg class="progress-svg" viewBox="0 0 120 120">
                        <circle class="progress-circle-bg" cx="60" cy="60" r="50"/>
                        <circle class="progress-circle-fill" 
                                cx="60" cy="60" r="50"
                                stroke-dasharray="{{ 2 * pi() * 50 }}"
                                stroke-dashoffset="{{ 2 * pi() * 50 * (1 - $selectedObjectifSpecifique->taux_avancement / 100) }}"/>
                    </svg>
                    <div class="progress-text">
                        {{ number_format($selectedObjectifSpecifique->taux_avancement, 1) }}%
                    </div>
                </div>
                <div class="progress-label">Progression globale</div>
            </div>
        </div>
    </div>

    <!-- Cartes des parents -->
    <div class="parents-cards-container">
        <!-- Carte du pilier parent -->
        <div class="parent-card pilier-card">
            <div class="parent-card-header pilier-header">
                <i class="fas fa-layer-group"></i>
                <span>Pilier Parent</span>
            </div>
            <div class="parent-card-body">
                <div class="parent-card-title pilier-title">{{ $pilier->libelle }}</div>
                <div class="parent-card-description">
                    {{ $pilier->description ? Str::limit($pilier->description, 80) : 'Aucune description disponible' }}
                </div>
                <div class="parent-card-meta">
                    <span class="text-muted me-2">Code :</span>
                    <span class="badge-responsive badge-code">{{ $pilier->code }}</span>
                </div>
                <div class="parent-card-progress">
                    <div class="parent-progress-circle">
                        <svg class="parent-progress-svg" viewBox="0 0 60 60">
                            <circle cx="30" cy="30" r="25" stroke="#e9ecef" stroke-width="4" fill="none"/>
                            <circle cx="30" cy="30" r="25" stroke="{{ $pilier->getHierarchicalColor(1) }}" stroke-width="4" fill="none" 
                                    stroke-dasharray="{{ 2 * pi() * 25 }}"
                                    stroke-dashoffset="{{ 2 * pi() * 25 * (1 - $pilier->taux_avancement / 100) }}"/>
                        </svg>
                        <div class="parent-progress-text pilier-progress">
                            {{ number_format($pilier->taux_avancement, 1) }}%
                        </div>
                    </div>
                    <div>
                        <div class="small text-muted">Progression Pilier</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Carte de l'objectif stratégique parent -->
        <div class="parent-card objectif-strategique-card">
            <div class="parent-card-header objectif-strategique-header">
                <i class="fas fa-bullseye"></i>
                <span>Objectif Stratégique Parent</span>
            </div>
            <div class="parent-card-body">
                <div class="parent-card-title objectif-strategique-title">{{ $selectedObjectifStrategique->libelle }}</div>
                <div class="parent-card-description">
                    {{ $selectedObjectifStrategique->description ? Str::limit($selectedObjectifStrategique->description, 80) : 'Aucune description disponible' }}
                </div>
                <div class="parent-card-meta">
                    <span class="text-muted me-2">Code :</span>
                    <span class="badge-responsive badge-code">{{ $pilier->code }}.{{ $selectedObjectifStrategique->code }}</span>
                </div>
                <div class="parent-card-progress">
                    <div class="parent-progress-circle">
                        <svg class="parent-progress-svg" viewBox="0 0 60 60">
                            <circle cx="30" cy="30" r="25" stroke="#e9ecef" stroke-width="4" fill="none"/>
                            <circle cx="30" cy="30" r="25" stroke="{{ $pilier->getHierarchicalColor(2) }}" stroke-width="4" fill="none" 
                                    stroke-dasharray="{{ 2 * pi() * 25 }}"
                                    stroke-dashoffset="{{ 2 * pi() * 25 * (1 - $selectedObjectifStrategique->taux_avancement / 100) }}"/>
                        </svg>
                        <div class="parent-progress-text objectif-strategique-progress">
                            {{ number_format($selectedObjectifStrategique->taux_avancement, 1) }}%
                        </div>
                    </div>
                    <div>
                        <div class="small text-muted">Progression OS</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section de gestion de progression -->
    <div class="actions-section">
        <div class="section-header">
            <h2 class="section-title">
                <i class="fas fa-chart-line"></i>
                Progression et Échéances
            </h2>
            
            @if($selectedObjectifSpecifique)
                <div class="section-actions">
                    <button type="button" 
                            class="btn-responsive btn-primary-responsive" 
                            wire:click="setObjectifSpecifiqueToEdit({{ $selectedObjectifSpecifique->id }})">
                        <i class="fas fa-edit"></i>
                        <span class="d-none d-md-inline">Modifier la progression</span>
                        <span class="d-md-none">Modifier</span>
                    </button>
                </div>
            @endif
        </div>

        <div class="progress-details-section p-4">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="progress-card">
                        <div class="progress-card-header">
                            <i class="fas fa-percentage"></i>
                            <span>Taux d'avancement</span>
                        </div>
                        <div class="progress-card-value">
                            {{ number_format($selectedObjectifSpecifique->taux_avancement ?? 0, 1) }}%
                        </div>
                        <div class="progress-bar-responsive mt-2">
                            <div class="progress-fill" 
                                 style="width: {{ $selectedObjectifSpecifique->taux_avancement ?? 0 }}%"></div>
                        </div>
                        @if($selectedObjectifSpecifique)
                        <div class="mt-3">
                            <label class="form-label small">Modifier la progression :</label>
                            <div class="input-group">
                                <input type="number" 
                                       class="form-control" 
                                       min="0" 
                                       max="100" 
                                       step="0.1"
                                       value="{{ $selectedObjectifSpecifique->taux_avancement ?? 0 }}"
                                       wire:model.lazy="editOSPTauxAvancement"
                                       placeholder="0-100"
                                       id="progress-input-{{ $selectedObjectifSpecifique->id }}">
                                <span class="input-group-text">%</span>
                                <button type="button" 
                                        class="btn btn-primary btn-sm"
                                        wire:click="updateOSPProgressFromInput({{ $selectedObjectifSpecifique->id }})"
                                        title="Sauvegarder la progression">
                                    <i class="fas fa-save"></i>
                                </button>
                            </div>
                            <small class="form-text text-muted">Valeur entre 0 et 100</small>
                        </div>
                        @endif
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="progress-card">
                        <div class="progress-card-header">
                            <i class="fas fa-calendar-alt"></i>
                            <span>Date d'échéance</span>
                        </div>
                        <div class="progress-card-value">
                            @if($selectedObjectifSpecifique->date_echeance)
                                {{ \Carbon\Carbon::parse($selectedObjectifSpecifique->date_echeance)->format('d/m/Y') }}
                            @else
                                <span class="text-muted">Non définie</span>
                            @endif
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="progress-card">
                        <div class="progress-card-header">
                            <i class="fas fa-check-circle"></i>
                            <span>Date de réalisation</span>
                        </div>
                        <div class="progress-card-value">
                            @if($selectedObjectifSpecifique->date_realisation)
                                {{ \Carbon\Carbon::parse($selectedObjectifSpecifique->date_realisation)->format('d/m/Y') }}
                            @else
                                <span class="text-muted">Non réalisé</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Inclure les modals -->
@include('livewire.pilier-hierarchique-v3.components.modals')
@endif
