<!-- Greeting -->
<div style="font-size: 24px; font-weight: 700; color: #00AE9E; margin-bottom: 10px;">
Bonjour {{ $name }} 👋
</div>
<!-- Notification Stratelia -->
<div style="font-size: 14px; font-weight: 500; color: #6C757D; margin-bottom: 20px; text-transform: uppercase; letter-spacing: 1px;">
Notification Stratelia
</div>

<!-- Header Card -->
<div style="background: linear-gradient(135deg, #FFF9E6 0%, rgba(255,255,255,0.8) 100%); border-left: 4px solid #FFC107; border-radius: 8px; padding: 25px; margin: 25px 0; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
    <div style="display: flex; align-items: center; gap: 15px;">
        <span style="font-size: 36px;">📋</span>
        <div>
            <h2 style="margin: 0 0 5px 0; color: #856404; font-size: 20px; font-weight: 700;">
                Rappel : Reporting hebdomadaire
            </h2>
            <p style="margin: 0; color: #6C757D; font-size: 14px;">
                Action requise
            </p>
        </div>
    </div>
</div>

<!-- Message principal -->
<div style="font-size: 16px; line-height: 1.8; color: #2C3E50; margin-bottom: 25px;">
Vous n'avez pas encore complété votre reporting hebdomadaire pour la semaine en cours.
</div>

<!-- Card d'information -->
<div style="background: #F8F9FA; border-radius: 8px; padding: 20px; margin: 20px 0; border: 1px solid #E9ECEF;">
    <div style="display: grid; gap: 12px;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <span style="color: #00AE9E; font-weight: 600; min-width: 120px;">Période concernée :</span>
            <span style="color: #2C3E50; font-weight: 500;">Du {{ $semaineStart }} au {{ $semaineEnd }}</span>
        </div>
        <div style="display: flex; align-items: center; gap: 10px;">
            <span style="color: #00AE9E; font-weight: 600; min-width: 120px;">Date limite :</span>
            <span style="color: #DC3545; font-weight: 600;">Dimanche {{ $deadline }}</span>
        </div>
    </div>
</div>

<!-- Reportings manquants -->
@if(count($pendingReportings) > 0)
<div style="background: #F8F9FA; border-radius: 8px; padding: 20px; margin: 20px 0; border: 1px solid #E9ECEF;">
    <div style="color: #00AE9E; font-weight: 600; margin-bottom: 12px; font-size: 15px;">
        Reportings manquants :
    </div>
    <ul style="margin: 0; padding-left: 20px; color: #2C3E50;">
        @foreach($pendingReportings as $pending)
        <li style="margin-bottom: 8px; line-height: 1.6;">{{ $pending['label'] }}</li>
        @endforeach
    </ul>
</div>
@endif

<!-- Bouton d'action -->
<div style="margin: 30px 0; text-align: center;">
    <a href="{{ $createUrl }}" target="_blank" rel="noopener" style="display: inline-block; padding: 16px 36px; background: #00AE9E; color: #FFFFFF !important; text-decoration: none; border-radius: 8px; font-weight: 700; font-size: 16px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15); border: 2px solid #007A6E;">
        <span style="color: #FFFFFF !important; text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);">Créer mon reporting</span>
    </a>
</div>

<!-- Message de rappel -->
<div style="font-size: 16px; line-height: 1.8; color: #2C3E50; margin-top: 25px; padding: 15px; background: #E0F7F5; border-left: 4px solid #00AE9E; border-radius: 6px;">
N'oubliez pas de soumettre votre reporting avant dimanche soir pour rester à jour.
</div>

<!-- Salutation -->
<div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #E9ECEF; color: #6C757D; font-size: 14px;">
Cordialement,<br>
<strong style="color: #00AE9E;">L'équipe {{ config('app.name') }}</strong>
</div>

<!-- Subcopy -->
<div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #E9ECEF; font-size: 12px; color: #6C757D; line-height: 1.6;">
Si vous avez des difficultés à cliquer sur le bouton "Créer mon reporting", copiez et collez l'URL ci-dessous dans votre navigateur web :<br>
<a href="{{ $createUrl }}" style="color: #00AE9E; word-break: break-all;">{{ $createUrl }}</a>
</div>
