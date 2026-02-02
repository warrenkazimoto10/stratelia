<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feuille de Temps - {{ $user->name }}</title>
    <style>
        @page {
            margin: 15mm;
        }
        
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 10px;
            line-height: 1.4;
            margin: 0;
            padding: 0;
            color: #333;
        }
        
        .header {
            margin-bottom: 20px;
            border-bottom: 3px solid #00AE9E;
            padding-bottom: 10px;
        }
        
        .title {
            font-size: 18px;
            font-weight: bold;
            color: #00AE9E;
            margin-bottom: 5px;
            text-align: center;
        }
        
        .subtitle {
            font-size: 11px;
            color: #666;
            text-align: center;
        }
        
        .info-section {
            margin-bottom: 15px;
            padding: 10px;
            background: #f8fafc;
            border-radius: 5px;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }
        
        .info-label {
            font-weight: bold;
            color: #00AE9E;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            font-size: 9px;
        }
        
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        
        th {
            background-color: #00AE9E;
            color: white;
            font-weight: bold;
            text-align: center;
        }
        
        tr:nth-child(even) {
            background-color: #f8fafc;
        }
        
        .total-row {
            background-color: #E8F5E9 !important;
            font-weight: bold;
        }
        
        .summary {
            margin-top: 20px;
            padding: 15px;
            background: #f8fafc;
            border-radius: 5px;
        }
        
        .summary-title {
            font-size: 14px;
            font-weight: bold;
            color: #00AE9E;
            margin-bottom: 10px;
        }
        
        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }
        
        .footer {
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 8px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">Feuille de Temps</div>
        <div class="subtitle">{{ $user->name }} - {{ $dateExport }}</div>
    </div>

    <div class="info-section">
        <div class="info-row">
            <span class="info-label">Utilisateur :</span>
            <span>{{ $user->name }} @if($user->poste)({{ $user->poste }})@endif</span>
        </div>
        @if($startDate && $endDate)
        <div class="info-row">
            <span class="info-label">Période :</span>
            <span>Du {{ $startDate->format('d/m/Y') }} au {{ $endDate->format('d/m/Y') }}</span>
        </div>
        @endif
        <div class="info-row">
            <span class="info-label">Date d'export :</span>
            <span>{{ $dateExport }}</span>
        </div>
    </div>

    @if($entries->count() > 0)
    <table>
        <thead>
            <tr>
                <th style="width: 10%;">Date</th>
                <th style="width: 12%;">Heure début</th>
                <th style="width: 12%;">Heure fin</th>
                <th style="width: 10%;">Durée</th>
                <th style="width: 40%;">Description</th>
                <th style="width: 16%;">Élément</th>
            </tr>
        </thead>
        <tbody>
            @foreach($entriesByDate as $date => $dayEntries)
                @foreach($dayEntries as $entry)
                <tr>
                    <td>{{ $entry->date->format('d/m/Y') }}</td>
                    <td>{{ $entry->heure_debut_formatted }}</td>
                    <td>{{ $entry->heure_fin_formatted }}</td>
                    <td>
                        @php
                            $duration = $entry->getDurationInHours();
                            $hours = floor($duration);
                            $minutes = round(($duration - $hours) * 60);
                        @endphp
                        {{ $hours }}h{{ $minutes > 0 ? ' ' . $minutes . 'min' : '' }}
                    </td>
                    <td>{{ $entry->description }}</td>
                    <td>
                        @if($entry->element)
                            {{ $entry->element->code ?? '' }} - {{ Str::limit($entry->element->libelle ?? '', 20) }}
                        @else
                            -
                        @endif
                    </td>
                </tr>
                @endforeach
            @endforeach
            <tr class="total-row">
                <td colspan="3" style="text-align: right; font-weight: bold;">TOTAL :</td>
                <td style="font-weight: bold;">
                    @php
                        $totalHours = $totals['total_hours'];
                        $hours = floor($totalHours);
                        $minutes = round(($totalHours - $hours) * 60);
                    @endphp
                    {{ $hours }}h{{ $minutes > 0 ? ' ' . $minutes . 'min' : '' }}
                </td>
                <td colspan="2"></td>
            </tr>
        </tbody>
    </table>

    <div class="summary">
        <div class="summary-title">Résumé</div>
        <div class="summary-item">
            <span>Nombre total d'entrées :</span>
            <span><strong>{{ $totals['entries_count'] }}</strong></span>
        </div>
        <div class="summary-item">
            <span>Total heures :</span>
            <span><strong>{{ number_format($totals['total_hours'], 2) }} heures</strong></span>
        </div>
        <div class="summary-item">
            <span>Total minutes :</span>
            <span><strong>{{ $totals['total_minutes'] }} minutes</strong></span>
        </div>
    </div>
    @else
    <div style="text-align: center; padding: 40px; color: #999;">
        <p>Aucune entrée pour cette période.</p>
    </div>
    @endif

    <div class="footer">
        Document généré le {{ $dateExport }} - Plateforme Stratelia
    </div>
</body>
</html>
