@extends('layouts.app')

@section('title', 'Rapport - ' . $reporting->semaine_label)

@section('content')
<div class="container-fluid p-0" style="background: #f5f7fa; min-height: 100vh;">
    <!-- En-tête Professionnel -->
    <div class="report-header" style="background: linear-gradient(135deg, #1e293b 0%, #334155 100%); color: white; padding: 1.5rem 1rem; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-12 col-md-8">
                    <div class="d-flex align-items-center mb-2 mb-md-3">
                        <div class="report-logo d-none d-sm-flex" style="width: 50px; height: 50px; background: rgba(255,255,255,0.15); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-right: 1rem;">
                            <i class="fas fa-file-alt" style="font-size: 1.5rem;"></i>
                        </div>
                        <div>
                            <h1 class="mb-0" style="font-size: 1.5rem; font-weight: 700; letter-spacing: -0.5px;">Rapport Hebdomadaire</h1>
                            <p class="mb-0 mt-1 mt-md-2" style="font-size: 0.9rem; opacity: 0.9; font-weight: 300;">{{ $reporting->semaine_label }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-4 text-md-end mt-2 mt-md-0">
                    <div class="report-badge" style="display: inline-block; background: rgba(255,255,255,0.15); padding: 0.5rem 1rem; border-radius: 50px; backdrop-filter: blur(10px);">
                        {!! $reporting->statut_badge !!}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Barre d'informations -->
    <div class="report-info-bar" style="background: white; border-bottom: 1px solid #e2e8f0; padding: 1rem;">
        <div class="container-fluid">
            <div class="row g-2 g-md-4">
                <div class="col-6 col-md-3">
                    <div class="info-item">
                        <div class="info-label" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; color: #64748b; font-weight: 600; margin-bottom: 0.5rem;">Auteur</div>
                        <div class="info-value" style="font-size: 1rem; font-weight: 600; color: #1e293b;">
                            <i class="fas fa-user-circle me-2 text-primary"></i>{{ $reporting->user->name }}
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="info-item">
                        <div class="info-label" style="font-size: 0.65rem; text-transform: uppercase; letter-spacing: 1px; color: #64748b; font-weight: 600; margin-bottom: 0.25rem;">Type de Rapport</div>
                        <div class="info-value" style="font-size: 0.875rem; font-weight: 600; color: #1e293b;">
                            @if($reporting->type === 'global')
                                <span class="badge bg-info px-2 px-md-3 py-1 py-md-2 small"><i class="fas fa-globe me-1 me-md-2"></i><span class="d-none d-sm-inline">Rapport Global</span><span class="d-sm-none">Global</span></span>
                            @else
                                <span class="badge bg-primary px-2 px-md-3 py-1 py-md-2 small"><i class="fas fa-cube me-1 me-md-2"></i><span class="d-none d-sm-inline">Rapport par Élément</span><span class="d-sm-none">Élément</span></span>
                            @endif
                        </div>
                    </div>
                </div>
                @if($reporting->type === 'element')
                <div class="col-6 col-md-3">
                    <div class="info-item">
                        <div class="info-label" style="font-size: 0.65rem; text-transform: uppercase; letter-spacing: 1px; color: #64748b; font-weight: 600; margin-bottom: 0.25rem;">Élément</div>
                        <div class="info-value" style="font-size: 0.875rem; font-weight: 600; color: #1e293b;">
                            <span class="badge bg-secondary px-2 px-md-3 py-1 py-md-2 small">{{ $reporting->getElementCode() ?? 'N/A' }}</span>
                            <div class="small text-muted mt-1 d-none d-md-block">{{ $reporting->getElementName() }}</div>
                        </div>
                    </div>
                </div>
                @endif
                <div class="col-6 col-md-3">
                    <div class="info-item">
                        <div class="info-label" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; color: #64748b; font-weight: 600; margin-bottom: 0.5rem;">Date de Soumission</div>
                        <div class="info-value" style="font-size: 1rem; font-weight: 600; color: #1e293b;">
                            @if($reporting->soumis_at)
                                <i class="fas fa-calendar-check me-2 text-success"></i>{{ $reporting->soumis_at->format('d/m/Y à H:i') }}
                            @else
                                <span class="text-muted">Non soumis</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contenu Principal -->
    <div class="container-fluid px-4 py-5">
        <div class="row">
            <!-- Colonne Principale -->
            <div class="col-lg-8">
                <!-- Activités Automatiques de la Semaine - Masquée temporairement -->
                @if(false && isset($weeklyLogs) && count($weeklyLogs) > 0)
                <div class="report-section mb-5" style="display: none;">
                    <div class="section-header" style="border-left: 4px solid #8b5cf6; padding-left: 1.5rem; margin-bottom: 1.5rem;">
                        <h2 class="section-title" style="font-size: 1.5rem; font-weight: 700; color: #1e293b; margin: 0; display: flex; align-items: center;">
                            <span class="section-icon" style="width: 40px; height: 40px; background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-right: 1rem; color: white;">
                                <i class="fas fa-magic"></i>
                            </span>
                            Activités Automatiques de la Semaine
                            <span class="badge bg-light text-dark ms-3 px-3 py-2">{{ count($weeklyLogs) }}</span>
                        </h2>
                    </div>
                    <div class="section-content" style="background: white; border-radius: 12px; padding: 2rem; box-shadow: 0 2px 8px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
                        <div class="list-group">
                            @foreach($weeklyLogs as $log)
                            <div class="list-group-item border-0 border-bottom rounded-0 mb-0 p-3" style="background: transparent;">
                                <div class="text-dark" style="line-height: 1.8; color: #334155;">
                                    <i class="fas fa-circle me-2" style="font-size: 0.5rem; color: #8b5cf6; vertical-align: middle;"></i>
                                    {{ $log['description'] }}
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

                <!-- Activités Réalisées -->
                @if($reporting->activites_realisees)
                <div class="report-section mb-5">
                    <div class="section-header" style="border-left: 4px solid #10b981; padding-left: 1.5rem; margin-bottom: 1.5rem;">
                        <h2 class="section-title" style="font-size: 1.5rem; font-weight: 700; color: #1e293b; margin: 0; display: flex; align-items: center;">
                            <span class="section-icon" style="width: 40px; height: 40px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-right: 1rem; color: white;">
                                <i class="fas fa-tasks"></i>
                            </span>
                            Activités Réalisées
                        </h2>
                    </div>
                    <div class="section-content" style="background: white; border-radius: 12px; padding: 2rem; box-shadow: 0 2px 8px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
                        <div class="report-content">
                            {!! $reporting->activites_realisees !!}
                        </div>
                    </div>
                </div>
                @endif

                <!-- Difficultés Rencontrées -->
                @if($reporting->difficultes)
                <div class="report-section mb-5">
                    <div class="section-header" style="border-left: 4px solid #f59e0b; padding-left: 1.5rem; margin-bottom: 1.5rem;">
                        <h2 class="section-title" style="font-size: 1.5rem; font-weight: 700; color: #1e293b; margin: 0; display: flex; align-items: center;">
                            <span class="section-icon" style="width: 40px; height: 40px; background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-right: 1rem; color: white;">
                                <i class="fas fa-exclamation-triangle"></i>
                            </span>
                            Difficultés Rencontrées
                        </h2>
                    </div>
                    <div class="section-content" style="background: white; border-radius: 12px; padding: 2rem; box-shadow: 0 2px 8px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
                        <div class="report-content">
                            {!! $reporting->difficultes !!}
                        </div>
                    </div>
                </div>
                @endif

                <!-- Commentaires Libres -->
                @if($reporting->commentaires)
                <div class="report-section mb-5">
                    <div class="section-header" style="border-left: 4px solid #3b82f6; padding-left: 1.5rem; margin-bottom: 1.5rem;">
                        <h2 class="section-title" style="font-size: 1.5rem; font-weight: 700; color: #1e293b; margin: 0; display: flex; align-items: center;">
                            <span class="section-icon" style="width: 40px; height: 40px; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-right: 1rem; color: white;">
                                <i class="fas fa-comments"></i>
                            </span>
                            Commentaires Libres
                        </h2>
                    </div>
                    <div class="section-content" style="background: white; border-radius: 12px; padding: 2rem; box-shadow: 0 2px 8px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
                        <div class="report-content">
                            {!! $reporting->commentaires !!}
                        </div>
                    </div>
                </div>
                @endif

                <!-- Pièces Jointes -->
                @if($reporting->attachments->count() > 0)
                <div class="report-section mb-5">
                    <div class="section-header" style="border-left: 4px solid #8b5cf6; padding-left: 1.5rem; margin-bottom: 1.5rem;">
                        <h2 class="section-title" style="font-size: 1.5rem; font-weight: 700; color: #1e293b; margin: 0; display: flex; align-items: center;">
                            <span class="section-icon" style="width: 40px; height: 40px; background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-right: 1rem; color: white;">
                                <i class="fas fa-paperclip"></i>
                            </span>
                            Pièces Jointes
                            <span class="badge bg-light text-dark ms-3 px-3 py-2">{{ $reporting->attachments->count() }}</span>
                        </h2>
                    </div>
                    <div class="section-content" style="background: white; border-radius: 12px; padding: 2rem; box-shadow: 0 2px 8px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
                        <div class="row g-3">
                            @foreach($reporting->attachments as $attachment)
                            <div class="col-md-6">
                                <div class="attachment-card" style="background: #f8fafc; border: 2px solid #e2e8f0; border-radius: 12px; padding: 1.25rem; transition: all 0.3s ease;">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="d-flex align-items-center flex-grow-1">
                                            <div class="file-icon-wrapper" style="width: 50px; height: 50px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-right: 1rem; color: white; font-size: 1.5rem;">
                                                <i class="fas fa-file"></i>
                                            </div>
                                            <div class="flex-grow-1" style="min-width: 0;">
                                                <div class="file-name" style="font-weight: 600; color: #1e293b; margin-bottom: 0.25rem; word-break: break-word;">{{ $attachment->original_filename }}</div>
                                                <div class="file-size text-muted" style="font-size: 0.875rem;">{{ $attachment->formatted_size }}</div>
                                            </div>
                                        </div>
                                        <a href="{{ $attachment->file_url }}" target="_blank" class="btn btn-sm btn-primary rounded-pill px-3" style="white-space: nowrap;">
                                            <i class="fas fa-download me-2"></i>Télécharger
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Actions -->
                <div class="report-sidebar-card mb-4" style="background: white; border-radius: 12px; padding: 1.5rem; box-shadow: 0 2px 8px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; position: sticky; top: 2rem;">
                    <h5 class="sidebar-title" style="font-size: 1.1rem; font-weight: 700; color: #1e293b; margin-bottom: 1.5rem; display: flex; align-items: center;">
                        <i class="fas fa-cog me-2 text-primary"></i>Actions
                    </h5>
                    <div class="d-grid gap-2">
                        <a href="{{ route('reportings.pdf', $reporting) }}" class="btn btn-primary rounded-pill py-2 fw-bold" style="box-shadow: 0 2px 8px rgba(59, 130, 246, 0.3);">
                            <i class="fas fa-file-pdf me-2"></i>Télécharger PDF
                        </a>
                        @if($reporting->user_id === auth()->id() || auth()->user()->isAdminGeneral())
                        @if($reporting->statut === 'brouillon')
                        <a href="{{ route('reportings.edit', $reporting) }}" class="btn btn-warning rounded-pill py-2 fw-bold" style="box-shadow: 0 2px 8px rgba(245, 158, 11, 0.3);">
                            <i class="fas fa-edit me-2"></i>Modifier le Rapport
                        </a>
                        <form action="{{ route('reportings.destroy', $reporting) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce rapport ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger w-100 rounded-pill py-2 fw-bold" style="box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);">
                                <i class="fas fa-trash me-2"></i>Supprimer
                            </button>
                        </form>
                        @else
                        <div class="alert alert-info mb-0 text-center py-2">
                            <small><i class="fas fa-info-circle me-1"></i>Ce rapport est soumis et ne peut plus être modifié.</small>
                        </div>
                        @endif
                        @endif
                        <a href="{{ route('reportings.index') }}" class="btn btn-outline-secondary rounded-pill py-2">
                            <i class="fas fa-arrow-left me-2"></i>Retour à la liste
                        </a>
                    </div>
                </div>

                <!-- Métadonnées -->
                <div class="report-sidebar-card mb-4" style="background: white; border-radius: 12px; padding: 1.5rem; box-shadow: 0 2px 8px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
                    <h5 class="sidebar-title" style="font-size: 1.1rem; font-weight: 700; color: #1e293b; margin-bottom: 1.5rem; display: flex; align-items: center;">
                        <i class="fas fa-info-circle me-2 text-info"></i>Informations
                    </h5>
                    <div class="metadata-list">
                        <div class="metadata-item mb-3 pb-3" style="border-bottom: 1px solid #e2e8f0;">
                            <div class="metadata-label" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; color: #64748b; font-weight: 600; margin-bottom: 0.5rem;">Créé le</div>
                            <div class="metadata-value" style="font-size: 0.95rem; font-weight: 600; color: #1e293b;">
                                <i class="fas fa-calendar-plus me-2 text-primary"></i>{{ $reporting->created_at->format('d/m/Y à H:i') }}
                            </div>
                        </div>
                        @if($reporting->updated_at !== $reporting->created_at)
                        <div class="metadata-item mb-3 pb-3" style="border-bottom: 1px solid #e2e8f0;">
                            <div class="metadata-label" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; color: #64748b; font-weight: 600; margin-bottom: 0.5rem;">Modifié le</div>
                            <div class="metadata-value" style="font-size: 0.95rem; font-weight: 600; color: #1e293b;">
                                <i class="fas fa-edit me-2 text-warning"></i>{{ $reporting->updated_at->format('d/m/Y à H:i') }}
                            </div>
                        </div>
                        @endif
                        @if($reporting->soumis_at)
                        <div class="metadata-item">
                            <div class="metadata-label" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; color: #64748b; font-weight: 600; margin-bottom: 0.5rem;">Soumis le</div>
                            <div class="metadata-value" style="font-size: 0.95rem; font-weight: 600; color: #1e293b;">
                                <i class="fas fa-check-circle me-2 text-success"></i>{{ $reporting->soumis_at->format('d/m/Y à H:i') }}
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Statistiques -->
                <div class="report-sidebar-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 12px; padding: 1.5rem; color: white; box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);">
                    <h5 class="sidebar-title mb-3" style="font-size: 1.1rem; font-weight: 700; color: white; display: flex; align-items: center;">
                        <i class="fas fa-chart-bar me-2"></i>Statistiques
                    </h5>
                    <div class="stats-list">
                        <div class="stat-item mb-3">
                            <div class="stat-label" style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.25rem;">Sections remplies</div>
                            <div class="stat-value" style="font-size: 1.5rem; font-weight: 700;">
                                @php
                                    $sectionsCount = 0;
                                    if($reporting->activites_realisees) $sectionsCount++;
                                    if($reporting->difficultes) $sectionsCount++;
                                    if($reporting->commentaires) $sectionsCount++;
                                @endphp
                                {{ $sectionsCount }}/3
                            </div>
                        </div>
                        <div class="stat-item mb-3">
                            <div class="stat-label" style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.25rem;">Pièces jointes</div>
                            <div class="stat-value" style="font-size: 1.5rem; font-weight: 700;">{{ $reporting->attachments->count() }}</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-label" style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.25rem;">Statut</div>
                            <div class="stat-value" style="font-size: 1rem; font-weight: 600;">
                                {!! $reporting->statut_badge !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Styles pour le contenu riche */
.report-content {
    line-height: 1.8;
    color: #1e293b;
    font-size: 1rem;
}

.report-content p {
    margin-bottom: 1.25rem;
    color: #334155;
}

.report-content h1, 
.report-content h2, 
.report-content h3, 
.report-content h4 {
    margin-top: 2rem;
    margin-bottom: 1rem;
    font-weight: 700;
    color: #1e293b;
}

.report-content h1 { font-size: 2rem; }
.report-content h2 { font-size: 1.75rem; }
.report-content h3 { font-size: 1.5rem; }
.report-content h4 { font-size: 1.25rem; }

.report-content ul, 
.report-content ol {
    margin-bottom: 1.25rem;
    padding-left: 2rem;
    color: #334155;
}

.report-content li {
    margin-bottom: 0.5rem;
}

.report-content a {
    color: #3b82f6;
    text-decoration: underline;
    transition: color 0.2s;
}

.report-content a:hover {
    color: #2563eb;
}

.report-content blockquote {
    border-left: 4px solid #3b82f6;
    padding-left: 1.5rem;
    margin: 1.5rem 0;
    font-style: italic;
    color: #64748b;
}

.report-content code {
    background: #f1f5f9;
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    font-family: 'Courier New', monospace;
    font-size: 0.9em;
    color: #e11d48;
}

.report-content pre {
    background: #1e293b;
    color: #e2e8f0;
    padding: 1rem;
    border-radius: 8px;
    overflow-x: auto;
    margin: 1.5rem 0;
}

.report-content img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    margin: 1.5rem 0;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.report-content table {
    width: 100%;
    border-collapse: collapse;
    margin: 1.5rem 0;
}

.report-content table th,
.report-content table td {
    padding: 0.75rem;
    border: 1px solid #e2e8f0;
    text-align: left;
}

.report-content table th {
    background: #f8fafc;
    font-weight: 600;
    color: #1e293b;
}

/* Hover effects */
.attachment-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    border-color: #667eea !important;
}

/* Responsive */
@media (max-width: 768px) {
    .report-header {
        padding: 2rem 1rem !important;
    }
    
    .report-header h1 {
        font-size: 1.75rem !important;
    }
    
    .section-title {
        font-size: 1.25rem !important;
    }
    
    .report-info-bar {
        padding: 1rem !important;
    }
}
</style>

@endsection
