@php
    $label = match($elementType) {
        'pilier' => 'Pilier stratégique',
        'objectif_strategique' => 'Objectif stratégique',
        'objectif_specifique' => 'Objectif spécifique',
        default => 'Élément',
    };

    $code = '';
    if ($elementType === 'objectif_specifique' && method_exists($element, 'getCodeCompletAttribute')) {
        $code = $element->code_complet ?? $element->code ?? '';
    } elseif ($elementType === 'objectif_strategique') {
        $code = $element->code_complet ?? $element->code ?? '';
    } elseif ($elementType === 'pilier') {
        $code = $element->code ?? '';
    }
    
    // Calculer la différence de progression
    $difference = $newValue - $oldValue;
    $isIncrease = $difference > 0;
    $progressColor = $isIncrease ? '#28A745' : ($difference < 0 ? '#FFC107' : '#00AE9E');
    $progressIcon = $isIncrease ? '📈' : ($difference < 0 ? '📉' : '➡️');
@endphp

<!-- Greeting -->
<div style="font-size: 24px; font-weight: 700; color: #00AE9E; margin-bottom: 10px;">
Bonjour {{ $name }} 👋
</div>
<!-- Notification Stratelia -->
<div style="font-size: 14px; font-weight: 500; color: #6C757D; margin-bottom: 20px; text-transform: uppercase; letter-spacing: 1px;">
Notification Stratelia
</div>

<!-- Header avec icône de progression -->
<div style="background: linear-gradient(135deg, #E0F7F5 0%, rgba(255,255,255,0.8) 100%); border-left: 4px solid {{ $progressColor }}; border-radius: 8px; padding: 25px; margin: 25px 0; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
    <div style="display: flex; align-items: center; gap: 15px;">
        <span style="font-size: 36px;">{{ $progressIcon }}</span>
        <div>
            <h2 style="margin: 0 0 5px 0; color: #00AE9E; font-size: 20px; font-weight: 700;">
                Mise à jour de progression
            </h2>
            <p style="margin: 0; color: #6C757D; font-size: 14px;">
                Votre {{ strtolower($label) }} a été mise à jour
            </p>
        </div>
    </div>
</div>

<!-- Message principal -->
<div style="font-size: 16px; line-height: 1.8; color: #2C3E50; margin-bottom: 25px;">
La progression de votre <strong>{{ strtolower($label) }}</strong>
@if($code)
<strong style="color: #00AE9E;">{{ $code }}</strong>
@endif
a été mise à jour avec succès.
</div>

<!-- Card d'information de progression -->
<div style="background: #F8F9FA; border-radius: 8px; padding: 25px; margin: 20px 0; border: 1px solid #E9ECEF;">
    @if(!empty($element->libelle))
    <div style="margin-bottom: 20px; padding-bottom: 15px; border-bottom: 1px solid #E9ECEF;">
        <div style="display: flex; align-items: flex-start; gap: 10px;">
            <span style="color: #00AE9E; font-weight: 600; min-width: 80px;">Libellé :</span>
            <span style="color: #2C3E50; flex: 1; font-weight: 500;">{{ $element->libelle }}</span>
        </div>
    </div>
    @endif
    
    <!-- Barre de progression visuelle -->
    <div style="margin-bottom: 20px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
            <span style="color: #6C757D; font-size: 14px; font-weight: 600;">Progression</span>
            <span style="color: {{ $progressColor }}; font-size: 14px; font-weight: 700;">
                {{ $isIncrease ? '+' : '' }}{{ number_format($difference, 1) }}%
            </span>
        </div>
        <div style="background: #E9ECEF; border-radius: 10px; height: 12px; overflow: hidden; position: relative;">
            <div style="background: linear-gradient(90deg, {{ $progressColor }} 0%, {{ $isIncrease ? '#34CE57' : '#FFD54F' }} 100%); height: 100%; width: {{ $oldValue }}%; transition: width 0.8s ease; position: absolute; left: 0;"></div>
            <div style="background: linear-gradient(90deg, {{ $progressColor }} 0%, {{ $isIncrease ? '#34CE57' : '#FFD54F' }} 100%); height: 100%; width: {{ $newValue }}%; transition: width 0.8s ease 0.3s; position: absolute; left: 0; box-shadow: 0 0 10px rgba(0,174,158,0.3);"></div>
        </div>
    </div>
    
    <!-- Comparaison avant/après -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 20px;">
        <div style="background: white; border-radius: 6px; padding: 15px; text-align: center; border: 2px solid #E9ECEF;">
            <div style="color: #6C757D; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">
                Ancienne
            </div>
            <div style="color: #6C757D; font-size: 24px; font-weight: 700;">
                {{ number_format($oldValue, 1) }}<span style="font-size: 16px;">%</span>
            </div>
        </div>
        <div style="background: linear-gradient(135deg, {{ $progressColor }}15 0%, {{ $progressColor }}25 100%); border-radius: 6px; padding: 15px; text-align: center; border: 2px solid {{ $progressColor }}; position: relative;">
            <div style="position: absolute; top: -10px; right: 10px; background: {{ $progressColor }}; color: white; padding: 4px 8px; border-radius: 12px; font-size: 10px; font-weight: 700;">
                NOUVEAU
            </div>
            <div style="color: #6C757D; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">
                Nouvelle
            </div>
            <div style="color: {{ $progressColor }}; font-size: 28px; font-weight: 700;">
                {{ number_format($newValue, 1) }}<span style="font-size: 18px;">%</span>
            </div>
        </div>
    </div>
</div>

<!-- Message d'encouragement -->
@if($isIncrease && $newValue >= 100)
<div style="background: linear-gradient(135deg, #D4EDDA 0%, #C3E6CB 100%); border-left: 4px solid #28A745; border-radius: 6px; padding: 18px; margin: 20px 0; text-align: center;">
    <div style="font-size: 32px; margin-bottom: 8px;">🎉</div>
    <div style="color: #155724; font-weight: 600; font-size: 16px;">
        Félicitations ! Objectif atteint à 100% !
    </div>
</div>
@elseif($isIncrease)
<div style="background: #E0F7F5; border-left: 4px solid #00AE9E; border-radius: 6px; padding: 15px; margin: 20px 0;">
    <div style="color: #006B5F; font-size: 14px; line-height: 1.6;">
        💪 Excellent travail ! Continuez sur cette lancée pour atteindre vos objectifs.
    </div>
</div>
@endif

@php
    $buttonUrl = url()->route(
        $elementType === 'pilier' ? 'piliers.show' :
        ($elementType === 'objectif_strategique' ? 'objectifs-strategiques.show' : 'objectifs-specifiques.show'),
        $element
    );
@endphp

<!-- Bouton d'action -->
<div style="margin: 30px 0; text-align: center;">
    <a href="{{ $buttonUrl }}" target="_blank" rel="noopener" style="display: inline-block; padding: 16px 36px; background: #00AE9E; color: #FFFFFF !important; text-decoration: none; border-radius: 8px; font-weight: 700; font-size: 16px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15); border: 2px solid #007A6E;">
        <span style="color: #FFFFFF !important; text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);">Voir le détail de l'objectif</span>
    </a>
</div>

<!-- Salutation -->
<div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #E9ECEF; color: #6C757D; font-size: 14px;">
Merci pour votre engagement sur vos objectifs,<br>
<strong style="color: #00AE9E;">L'équipe {{ config('app.name') }}</strong>
</div>
