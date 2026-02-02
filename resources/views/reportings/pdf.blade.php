<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport Hebdomadaire - {{ $reporting->semaine_label }}</title>
    <style>
        @page {
            margin: 15mm 15mm 15mm 15mm;
        }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 10pt;
            line-height: 1.5;
            color: #1e293b;
            margin: 0;
            padding: 0;
        }

        .page-wrapper {
            width: 100%;
        }

        .header {
            border-bottom: 2px solid #00AE9E;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }

        .header-top {
            display: table;
            width: 100%;
        }

        .header-left {
            display: table-cell;
            vertical-align: middle;
            width: 33%;
            font-size: 8.5pt;
            color: #64748b;
        }

        .logo-container {
            margin-bottom: 8px;
        }

        .logo-container img {
            max-height: 50px;
            width: auto;
        }

        .header-left .date-line {
            font-weight: 600;
            text-transform: uppercase;
        }

        .header-center {
            display: table-cell;
            vertical-align: middle;
            width: 34%;
            text-align: center;
        }

        .header-center h1 {
            font-size: 16pt;
            font-weight: 700;
            color: #111827;
            margin: 0;
            letter-spacing: 0.5px;
        }

        .header-center .subtitle {
            font-size: 9pt;
            color: #6b7280;
            margin-top: 2px;
        }

        .header-right {
            display: table-cell;
            vertical-align: middle;
            width: 33%;
            text-align: right;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 8pt;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-soumis {
            background: #dcfce7;
            color: #166534;
        }

        .status-brouillon {
            background: #f1f5f9;
            color: #475569;
        }

        .identity-block {
            margin-top: 10px;
            padding: 8px 10px;
            border-radius: 6px;
            border: 1px solid #e5e7eb;
            background: #f9fafb;
            font-size: 9pt;
        }

        .identity-row {
            display: table;
            width: 100%;
        }

        .identity-label {
            display: table-cell;
            width: 22%;
            font-weight: 600;
            color: #6b7280;
        }

        .identity-value {
            display: table-cell;
            width: 78%;
            color: #111827;
        }

        .content {
            margin-top: 10px;
        }

        .section {
            margin-bottom: 10px;
            page-break-inside: avoid;
        }

        .section-title {
            font-size: 11pt;
            font-weight: 700;
            color: #111827;
            margin: 0 0 4px 0;
            border-left: 3px solid #00AE9E;
            padding-left: 6px;
        }

        .section-body {
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            padding: 8px 10px;
            background: #ffffff;
            font-size: 9pt;
        }

        .section-body p {
            margin: 0 0 6px 0;
            text-align: justify;
        }

        .section-body ul,
        .section-body ol {
            margin: 0 0 6px 16px;
        }

        .section-body li {
            margin-bottom: 3px;
        }

        .attachments-list {
            margin: 0;
            padding-left: 14px;
            font-size: 8.5pt;
        }

        .attachments-list li {
            margin-bottom: 2px;
        }

        .footer {
            margin-top: 6px;
            padding-top: 4px;
            border-top: 1px solid #e5e7eb;
            font-size: 8pt;
            color: #6b7280;
            text-align: right;
        }
    </style>
</head>
<body>
@php
    $start = \Carbon\Carbon::parse($reporting->semaine_start);
    $end = \Carbon\Carbon::parse($reporting->semaine_end);
@endphp

<div class="page-wrapper">
    <div class="header">
        <div class="logo-container" style="text-align: center; margin-bottom: 10px;">
            @php
                $logoPath = str_replace('\\', '/', public_path('images/logo-mayelia.png'));
            @endphp
            <img src="{{ $logoPath }}" alt="Mayelia Participations" style="max-height: 50px; width: auto;">
        </div>
        <div class="header-top">
            <div class="header-left">
                <div class="date-line">
                    Semaine {{ $reporting->numero_semaine }} {{ $reporting->annee }}
                </div>
                <div>
                    Du {{ $start->format('d/m/Y') }} au {{ $end->format('d/m/Y') }}
                </div>
            </div>
            <div class="header-center">
                <h1>Rapport Hebdomadaire</h1>
                <div class="subtitle">
                    {{ $reporting->getElementCode() ? $reporting->getElementCode() . ' - ' . $reporting->getElementName() : 'Rapport Global' }}
                </div>
            </div>
            <div class="header-right">
                @if($reporting->statut === 'soumis')
                    <span class="status-badge status-soumis">Soumis</span>
                @else
                    <span class="status-badge status-brouillon">Brouillon</span>
                @endif
            </div>
        </div>

        <div class="identity-block">
            <div class="identity-row">
                <span class="identity-label">Auteur</span>
                <span class="identity-value">{{ $reporting->user->name }}</span>
            </div>
            <div class="identity-row">
                <span class="identity-label">Type</span>
                <span class="identity-value">
                    @if($reporting->type === 'global')
                        Rapport global sur l'activité hebdomadaire
                    @else
                        Rapport ciblé sur l'élément {{ $reporting->getElementCode() ?? 'N/A' }} - {{ $reporting->getElementName() }}
                    @endif
                </span>
            </div>
            @if($reporting->soumis_at)
            <div class="identity-row">
                <span class="identity-label">Soumis le</span>
                <span class="identity-value">{{ $reporting->soumis_at->format('d/m/Y à H:i') }}</span>
            </div>
            @endif
        </div>
    </div>

    <div class="content">
        @php
            // S'assurer que selectedLogs est un tableau et qu'il contient des données
            $hasSelectedLogs = isset($selectedLogs) && is_array($selectedLogs) && count($selectedLogs) > 0;
        @endphp
        
        @if(false && $hasSelectedLogs)
        <div class="section" style="display: none;">
            <h2 class="section-title">1. Activités Automatiques de la Semaine</h2>
            <div class="section-body">
                <ul style="margin: 0; padding-left: 16px; list-style-type: disc;">
                    @foreach($selectedLogs as $log)
                    <li style="margin-bottom: 6px;">
                        @if(is_array($log) && isset($log['description']))
                            {{ $log['description'] }}
                        @elseif(is_string($log))
                            {{ $log }}
                        @else
                            {{ json_encode($log) }}
                        @endif
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
        @endif

        @if($reporting->activites_realisees)
        <div class="section">
            <h2 class="section-title">1. Activités réalisées</h2>
            <div class="section-body">
                {!! $reporting->activites_realisees !!}
            </div>
        </div>
        @endif

        @if($reporting->difficultes)
        <div class="section">
            <h2 class="section-title">@if($hasSelectedLogs)3. @elseif($reporting->activites_realisees)2. @else 1. @endif Difficultés rencontrées</h2>
            <div class="section-body">
                {!! $reporting->difficultes !!}
            </div>
        </div>
        @endif

        @if($reporting->commentaires)
        <div class="section">
            <h2 class="section-title">
                @php
                    $sectionNum = 2;
                    if (isset($selectedLogs) && count($selectedLogs) > 0) $sectionNum++;
                    if ($reporting->activites_realisees) $sectionNum++;
                    if ($reporting->difficultes) $sectionNum++;
                @endphp
                {{ $sectionNum }}. Commentaires et recommandations
            </h2>
            <div class="section-body">
                {!! $reporting->commentaires !!}
            </div>
        </div>
        @endif

        @if($reporting->attachments->count() > 0)
        <div class="section">
            <h2 class="section-title">
                @php
                    $sectionNum = 2;
                    if ($hasSelectedLogs) $sectionNum++;
                    if ($reporting->activites_realisees) $sectionNum++;
                    if ($reporting->difficultes) $sectionNum++;
                    if ($reporting->commentaires) $sectionNum++;
                @endphp
                {{ $sectionNum }}. Pièces jointes ({{ $reporting->attachments->count() }})
            </h2>
            <div class="section-body">
                <ul class="attachments-list">
                    @foreach($reporting->attachments as $attachment)
                        <li>
                            {{ $attachment->original_filename }} – {{ $attachment->formatted_size }}
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
        @endif
    </div>

    <div class="footer">
        Rapport généré le {{ now()->format('d/m/Y à H:i') }} – {{ $reporting->user->name }}
    </div>
</div>
</body>
</html>
