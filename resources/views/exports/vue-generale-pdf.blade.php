<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vue Générale Hiérarchique - PDF</title>
    <style>
        @page {
            margin: 10mm 10mm 10mm 10mm;
        }
        
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 9px;
            line-height: 1.3;
            margin: 0;
            padding: 0;
            color: #333;
        }
        
        .header {
            margin-bottom: 15px;
            border-bottom: 2px solid #4472C4;
            padding-bottom: 8px;
        }
        
        .logo-container {
            text-align: left;
            margin-bottom: 8px;
        }
        
        .logo-container img {
            max-height: 45px;
            width: auto;
        }
        
        .title {
            font-size: 16px;
            font-weight: bold;
            color: #4472C4;
            margin-bottom: 5px;
            text-align: center;
        }
        
        .subtitle {
            font-size: 10px;
            color: #666;
            font-style: italic;
            text-align: center;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            font-size: 8px;
            page-break-inside: auto;
        }
        
        tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }
        
        th, td {
            border: 1px solid #ddd;
            padding: 5px;
            text-align: left;
            vertical-align: top;
            word-wrap: break-word;
        }
        
        th {
            background-color: #1e293b;
            color: white;
            font-weight: bold;
            text-align: center;
            font-size: 8px;
            padding: 8px 5px;
        }
        
        .pilier-cell {
            font-weight: bold;
            vertical-align: middle;
        }
        
        .os-cell {
            vertical-align: middle;
        }
        
        .osp-cell {
            vertical-align: top;
        }
        
        .progress-bar {
            width: 100%;
            height: 6px;
            background-color: #f0f0f0;
            border: 1px solid #ccc;
            border-radius: 2px;
            overflow: hidden;
            margin-top: 2px;
        }
        
        .progress-fill {
            height: 100%;
            background-color: #28a745;
            transition: width 0.3s ease;
        }
        
        .code {
            font-weight: bold;
            color: #4472C4;
            font-size: 7.5px;
        }
        
        .libelle {
            margin: 2px 0;
            font-size: 7.5px;
        }
        
        .percentage {
            font-weight: bold;
            color: #28a745;
            font-size: 8px;
        }
        
        .owner {
            font-style: italic;
            color: #666;
            font-size: 7px;
            margin-top: 2px;
        }
        
        .date {
            font-size: 7.5px;
            color: #333;
            text-align: center;
        }
        
        .ecart {
            font-size: 7px;
            font-weight: bold;
            text-align: center;
        }
        
        .ecart.retard {
            color: #dc3545;
        }
        
        .ecart.avance {
            color: #28a745;
        }
        
        .stats {
            margin-top: 15px;
            padding: 8px;
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            font-size: 8px;
        }
        
        .stats h3 {
            margin: 0 0 8px 0;
            color: #4472C4;
            font-size: 10px;
        }
        
        .stats-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 4px;
        }
        
        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo-container">
            @php
                $logoPath = str_replace('\\', '/', public_path('images/logo-mayelia.png'));
            @endphp
            @if(file_exists($logoPath))
            <img src="{{ $logoPath }}" alt="Mayelia Participations">
            @endif
        </div>
        <div class="title">VUE GÉNÉRALE HIÉRARCHIQUE - PILOTAGE STRATÉGIQUE</div>
        <div class="subtitle">Export généré le {{ $dateExport }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th colspan="2" style="width: 20%;">PILIER</th>
                <th colspan="2" style="width: 25%;">COMITÉ STRATÉGIQUE (OS)</th>
                <th colspan="2" style="width: 25%;">COMITÉ DE PILOTAGE (OSP)</th>
                <th style="width: 10%;">ÉCHÉANCE</th>
                <th style="width: 10%;">RÉALISATION</th>
                <th style="width: 10%;">ÉCART</th>
                <th style="width: 10%;">PROGRESSION</th>
            </tr>
            <tr style="background-color: #D9E1F2;">
                <th>Code</th>
                <th>Libellé</th>
                <th>Code</th>
                <th>Libellé</th>
                <th>Code</th>
                <th>Libellé</th>
                <th>Date limite</th>
                <th>Date réalisée</th>
                <th>Délai</th>
                <th>%</th>
            </tr>
        </thead>
        <tbody>
            @foreach($piliers as $pilier)
                @php
                    $baseColor = $pilier->color ?? '#007bff';
                    $hex = ltrim($baseColor, '#');
                    $r = hexdec(substr($hex, 0, 2));
                    $g = hexdec(substr($hex, 2, 2));
                    $b = hexdec(substr($hex, 4, 2));
                    $pilierBg = "rgba({$r}, {$g}, {$b}, 0.3)";
                    $osBg = "rgba({$r}, {$g}, {$b}, 0.2)";
                    $echeanceBg = "rgba({$r}, {$g}, {$b}, 0.1)";
                    $avancementBg = "rgba({$r}, {$g}, {$b}, 0.02)";
                @endphp
                @if($pilier->objectifsStrategiques->count() > 0)
                    @foreach($pilier->objectifsStrategiques as $objectifStrategique)
                        @if($objectifStrategique->objectifsSpecifiques->count() > 0)
                            @foreach($objectifStrategique->objectifsSpecifiques as $objectifSpecifique)
                                <tr style="background: linear-gradient(to right, {{ $pilierBg }} 0%, {{ $pilierBg }} 20%, {{ $osBg }} 20%, {{ $osBg }} 45%, {{ $echeanceBg }} 45%, {{ $echeanceBg }} 65%, {{ $avancementBg }} 65%, {{ $avancementBg }} 100%);">
                                    <!-- PILIER -->
                                    <td class="pilier-cell" style="background: {{ $pilierBg }};">
                                        <div class="code">{{ $pilier->code }}</div>
                                        <div class="percentage">{{ number_format($pilier->taux_avancement ?? 0, 0) }}%</div>
                                    </td>
                                    <td class="pilier-cell" style="background: {{ $pilierBg }};">
                                        <div class="libelle">{{ $pilier->libelle }}</div>
                                    </td>
                                    
                                    <!-- OBJECTIF STRATÉGIQUE -->
                                    <td class="os-cell" style="background: {{ $osBg }};">
                                        <div class="code">{{ $pilier->code }}.{{ $objectifStrategique->code }}</div>
                                        <div class="percentage">{{ number_format($objectifStrategique->taux_avancement ?? 0, 0) }}%</div>
                                        <div class="owner">{{ $objectifStrategique->owner->display_name ?? 'Non assigné' }}</div>
                                    </td>
                                    <td class="os-cell" style="background: {{ $osBg }};">
                                        <div class="libelle">{{ $objectifStrategique->libelle }}</div>
                                    </td>
                                    
                                    <!-- OBJECTIF SPÉCIFIQUE -->
                                    <td class="osp-cell">
                                        <div class="code">{{ $pilier->code }}.{{ $objectifStrategique->code }}.{{ $objectifSpecifique->code }}</div>
                                        <div class="percentage">{{ number_format($objectifSpecifique->taux_avancement ?? 0, 0) }}%</div>
                                        <div class="owner">{{ $objectifSpecifique->owner->display_name ?? 'Non assigné' }}</div>
                                    </td>
                                    <td class="osp-cell">
                                        <div class="libelle">{{ $objectifSpecifique->libelle }}</div>
                                    </td>
                                    
                                    <!-- DATES ET PROGRESSION -->
                                    <td class="date" style="background: {{ $echeanceBg }};">
                                        {{ $objectifSpecifique->date_echeance ? \Carbon\Carbon::parse($objectifSpecifique->date_echeance)->format('d/m/Y') : 'Non définie' }}
                                    </td>
                                    <td class="date">
                                        {{ $objectifSpecifique->date_realisation ? \Carbon\Carbon::parse($objectifSpecifique->date_realisation)->format('d/m/Y') : '-' }}
                                    </td>
                                    <td class="ecart {{ $calculateEcart($objectifSpecifique->date_echeance, $objectifSpecifique->date_realisation) && str_contains($calculateEcart($objectifSpecifique->date_echeance, $objectifSpecifique->date_realisation), 'retard') ? 'retard' : 'avance' }}">
                                        {{ $calculateEcart($objectifSpecifique->date_echeance, $objectifSpecifique->date_realisation) ?: '-' }}
                                    </td>
                                    <td style="background: {{ $avancementBg }};">
                                        <div class="progress-bar">
                                            <div class="progress-fill" style="width: {{ $objectifSpecifique->taux_avancement ?? 0 }}%; background-color: {{ $baseColor }};"></div>
                                        </div>
                                        <div class="percentage">{{ number_format($objectifSpecifique->taux_avancement ?? 0, 0) }}%</div>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr style="background: linear-gradient(to right, {{ $pilierBg }} 0%, {{ $pilierBg }} 20%, {{ $osBg }} 20%, {{ $osBg }} 100%);">
                                <!-- PILIER -->
                                <td class="pilier-cell" style="background: {{ $pilierBg }};">
                                    <div class="code">{{ $pilier->code }}</div>
                                    <div class="percentage">{{ number_format($pilier->taux_avancement ?? 0, 0) }}%</div>
                                </td>
                                <td class="pilier-cell" style="background: {{ $pilierBg }};">
                                    <div class="libelle">{{ $pilier->libelle }}</div>
                                </td>
                                
                                <!-- OBJECTIF STRATÉGIQUE -->
                                <td class="os-cell" style="background: {{ $osBg }};">
                                    <div class="code">{{ $pilier->code }}.{{ $objectifStrategique->code }}</div>
                                    <div class="percentage">{{ number_format($objectifStrategique->taux_avancement ?? 0, 0) }}%</div>
                                    <div class="owner">{{ $objectifStrategique->owner->display_name ?? 'Non assigné' }}</div>
                                </td>
                                <td class="os-cell" colspan="7" style="background: {{ $osBg }};">
                                    <div class="libelle">Aucun objectif spécifique</div>
                                </td>
                            </tr>
                        @endif
                    @endforeach
                @else
                    <tr style="background: {{ $pilierBg }};">
                        <!-- PILIER -->
                        <td class="pilier-cell" style="background: {{ $pilierBg }};">
                            <div class="code">{{ $pilier->code }}</div>
                            <div class="percentage">{{ number_format($pilier->taux_avancement ?? 0, 0) }}%</div>
                        </td>
                        <td class="pilier-cell" colspan="9" style="background: {{ $pilierBg }};">
                            <div class="libelle">Aucun objectif stratégique</div>
                        </td>
                    </tr>
                @endif
            @endforeach
        </tbody>
    </table>

    <div class="stats">
        <h3>STATISTIQUES D'EXPORT</h3>
        <div class="stats-row">
            <span><strong>Total Piliers:</strong> {{ $piliers->count() }}</span>
            <span><strong>Total Objectifs Stratégiques:</strong> {{ $piliers->sum(function($p) { return $p->objectifsStrategiques->count(); }) }}</span>
        </div>
        <div class="stats-row">
            <span><strong>Total Objectifs Spécifiques:</strong> {{ $piliers->sum(function($p) { return $p->objectifsStrategiques->sum(function($os) { return $os->objectifsSpecifiques->count(); }); }) }}</span>
            <span><strong>Progression Globale:</strong> {{ number_format($piliers->avg('taux_avancement') ?? 0, 0) }}%</span>
        </div>
    </div>
</body>
</html>
