@component('mail::message')
@php
    $name = $recipient?->name ?? 'Bonjour';
    $element = $validation->getElement();
    $code = '';
    $libelle = '';
    
    if ($element) {
        $code = method_exists($element, 'getCodeCompletAttribute')
            ? ($element->code_complet ?? $element->code ?? '')
            : ($element->code ?? '');
        $libelle = $element->libelle ?? '';
    } else {
        $code = 'N/A';
        $libelle = 'Élément non trouvé';
    }
    
    // Définir les couleurs et icônes selon le mode
    $modeConfig = match($mode) {
        'request' => [
            'icon' => '🔔',
            'color' => '#00AE9E',
            'bgColor' => '#E0F7F5',
            'title' => 'Nouvelle demande de validation',
            'badge' => 'En attente',
            'badgeColor' => '#FFC107'
        ],
        'approved' => [
            'icon' => '✅',
            'color' => '#28A745',
            'bgColor' => '#D4EDDA',
            'title' => 'Validation approuvée',
            'badge' => 'Approuvé',
            'badgeColor' => '#28A745'
        ],
        'rejected' => [
            'icon' => '❌',
            'color' => '#DC3545',
            'bgColor' => '#F8D7DA',
            'title' => 'Validation refusée',
            'badge' => 'Refusé',
            'badgeColor' => '#DC3545'
        ],
        'expired' => [
            'icon' => '⏰',
            'color' => '#6C757D',
            'bgColor' => '#E9ECEF',
            'title' => 'Validation expirée',
            'badge' => 'Expiré',
            'badgeColor' => '#6C757D'
        ],
        default => [
            'icon' => '📋',
            'color' => '#00AE9E',
            'bgColor' => '#E0F7F5',
            'title' => 'Mise à jour de validation',
            'badge' => 'Mise à jour',
            'badgeColor' => '#00AE9E'
        ]
    };
@endphp

<!-- Greeting -->
<div style="font-size: 24px; font-weight: 700; color: #00AE9E; margin-bottom: 20px; animation: fadeIn 0.6s ease-out;">
Bonjour {{ $name }} 👋
</div>

<!-- Header Card avec icône et badge -->
<div style="background: linear-gradient(135deg, {{ $modeConfig['bgColor'] }} 0%, rgba(255,255,255,0.8) 100%); border-left: 4px solid {{ $modeConfig['color'] }}; border-radius: 8px; padding: 25px; margin: 25px 0; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 15px;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <span style="font-size: 32px; animation: pulse 2s ease-in-out infinite;">{{ $modeConfig['icon'] }}</span>
            <h2 style="margin: 0; color: {{ $modeConfig['color'] }}; font-size: 20px; font-weight: 700;">
                {{ $modeConfig['title'] }}
            </h2>
        </div>
        <span style="background: {{ $modeConfig['badgeColor'] }}; color: white; padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">
            {{ $modeConfig['badge'] }}
        </span>
    </div>
</div>

<!-- Message principal -->
<div style="font-size: 16px; line-height: 1.8; color: #2C3E50; margin-bottom: 25px;">
@if($mode === 'request')
Une nouvelle **demande de validation** a été créée pour l'objectif suivant :
@elseif($mode === 'approved')
Votre **demande de validation** a été **approuvée** avec succès ! 🎉
@elseif($mode === 'rejected')
Votre **demande de validation** a été **refusée** pour l'objectif suivant :
@elseif($mode === 'expired')
Votre **demande de validation** a **expiré** pour l'objectif suivant :
@else
La validation liée à l'objectif ci-dessous a été mise à jour :
@endif
</div>

<!-- Card d'information de l'objectif -->
<div style="background: #F8F9FA; border-radius: 8px; padding: 20px; margin: 20px 0; border: 1px solid #E9ECEF;">
    <div style="display: grid; gap: 12px;">
        @if($code)
        <div style="display: flex; align-items: center; gap: 10px;">
            <span style="color: #00AE9E; font-weight: 600; min-width: 80px;">Code :</span>
            <span style="color: #2C3E50; font-weight: 700; font-size: 15px;">{{ $code }}</span>
        </div>
        @endif
        @if($libelle)
        <div style="display: flex; align-items: flex-start; gap: 10px;">
            <span style="color: #00AE9E; font-weight: 600; min-width: 80px;">Libellé :</span>
            <span style="color: #2C3E50; flex: 1;">{{ $libelle }}</span>
        </div>
        @endif
        
        <div style="margin-top: 10px; padding-top: 15px; border-top: 1px solid #E9ECEF;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <span style="color: #00AE9E; font-weight: 600; min-width: 80px;">Type :</span>
                <span style="color: #2C3E50;">
                    @if($validation->type === 'completion')
                        Achèvement (passage à 100 %)
                    @elseif($validation->type === 'progression_decrease')
                        Diminution de progression
                    @else
                        {{ ucfirst($validation->type ?? 'validation') }}
                    @endif
                </span>
            </div>
        </div>
        
        @if($validation->type === 'progression_decrease')
        <div style="display: flex; align-items: center; gap: 10px; margin-top: 8px;">
            <span style="color: #00AE9E; font-weight: 600; min-width: 80px;">Progression :</span>
            <div style="display: flex; align-items: center; gap: 15px;">
                <span style="color: #6C757D;">Actuelle : <strong>{{ $validation->current_value }}%</strong></span>
                <span style="color: #00AE9E;">→</span>
                <span style="color: #28A745;">Demandée : <strong>{{ $validation->requested_value }}%</strong></span>
            </div>
        </div>
        @elseif($validation->type === 'completion')
        <div style="display: flex; align-items: center; gap: 10px; margin-top: 8px;">
            <span style="color: #00AE9E; font-weight: 600; min-width: 80px;">Progression :</span>
            <div style="display: flex; align-items: center; gap: 15px;">
                <span style="color: #6C757D;">Actuelle : <strong>{{ $validation->current_value ?? 99 }}%</strong></span>
                <span style="color: #00AE9E;">→</span>
                <span style="color: #28A745;">Cible : <strong>100%</strong></span>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Raison de la demande ou du refus -->
@if($mode === 'request' && $validation->reason)
<div style="background: #FFF9E6; border-left: 4px solid #FFC107; border-radius: 6px; padding: 18px; margin: 20px 0;">
    <div style="font-weight: 600; color: #856404; margin-bottom: 8px; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px;">
        💬 Raison de la demande
    </div>
    <div style="color: #2C3E50; line-height: 1.7; font-style: italic;">
        "{{ $validation->reason }}"
    </div>
</div>
@endif

@if($mode === 'rejected' && $validation->rejection_reason)
<div style="background: #F8D7DA; border-left: 4px solid #DC3545; border-radius: 6px; padding: 18px; margin: 20px 0;">
    <div style="font-weight: 600; color: #721C24; margin-bottom: 8px; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px;">
        📝 Raison du refus
    </div>
    <div style="color: #2C3E50; line-height: 1.7;">
        {{ $validation->rejection_reason }}
    </div>
</div>
@endif

@php
    $buttonUrl = null;
    $buttonText = null;
    $buttonColor = match($mode) {
        'approved' => 'success',
        'rejected' => 'error',
        default => 'primary'
    };
    
    if ($element && $validation->element_id) {
        try {
            switch ($validation->element_type) {
                case 'objectif_specifique':
                    $buttonUrl = route('objectifs-specifiques.show', $element->id ?? $validation->element_id);
                    $buttonText = 'Voir l\'objectif spécifique';
                    break;
                case 'objectif_strategique':
                    $buttonUrl = route('objectifs-strategiques.show', $element->id ?? $validation->element_id);
                    $buttonText = 'Voir l\'objectif stratégique';
                    break;
                case 'pilier':
                    $buttonUrl = route('piliers.show', $element->id ?? $validation->element_id);
                    $buttonText = 'Voir le pilier';
                    break;
            }
        } catch (\Exception $e) {
            $buttonUrl = null;
        }
    }
@endphp

@if($buttonUrl && $buttonText)
@component('mail::button', ['url' => $buttonUrl, 'color' => $buttonColor])
{{ $buttonText }}
@endcomponent
@endif

<!-- Salutation -->
<div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #E9ECEF; color: #6C757D; font-size: 14px;">
Merci pour votre confiance,<br>
<strong style="color: #00AE9E;">L'équipe {{ config('app.name') }}</strong>
</div>

@endcomponent
