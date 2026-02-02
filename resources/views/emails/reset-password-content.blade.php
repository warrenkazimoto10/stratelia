<!-- Greeting -->
<div style="font-size: 24px; font-weight: 700; color: #00AE9E; margin-bottom: 10px;">
Bonjour {{ $name }} 👋
</div>
<!-- Notification Stratelia -->
<div style="font-size: 14px; font-weight: 500; color: #6C757D; margin-bottom: 20px; text-transform: uppercase; letter-spacing: 1px;">
Notification Stratelia
</div>

<!-- Message principal -->
<div style="font-size: 16px; line-height: 1.8; color: #2C3E50; margin-bottom: 25px;">
Vous recevez cet email parce que nous avons reçu une demande de réinitialisation de mot de passe pour votre compte.
</div>

<!-- Bouton d'action -->
<div style="margin: 30px 0; text-align: center;">
    <a href="{{ $resetUrl }}" target="_blank" rel="noopener" style="display: inline-block; padding: 16px 36px; background: #00AE9E; color: #FFFFFF !important; text-decoration: none; border-radius: 8px; font-weight: 700; font-size: 16px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15); border: 2px solid #007A6E;">
        <span style="color: #FFFFFF !important; text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);">Réinitialiser mon mot de passe</span>
    </a>
</div>

<!-- Message de sécurité -->
<div style="font-size: 16px; line-height: 1.8; color: #2C3E50; margin-top: 25px; padding: 15px; background: #FFF9E6; border-left: 4px solid #FFC107; border-radius: 6px;">
Si vous n'êtes pas à l'origine de cette demande, aucune action n'est requise.
</div>

<!-- Salutation -->
<div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #E9ECEF; color: #6C757D; font-size: 14px;">
Cordialement,<br>
<strong style="color: #00AE9E;">L'équipe {{ config('app.name') }}</strong>
</div>

<!-- Subcopy -->
<div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #E9ECEF; font-size: 12px; color: #6C757D; line-height: 1.6;">
Si vous avez des difficultés à cliquer sur le bouton "Réinitialiser mon mot de passe", copiez et collez l'URL ci-dessous dans votre navigateur web :<br>
<a href="{{ $resetUrl }}" style="color: #00AE9E; word-break: break-all;">{{ $resetUrl }}</a>
</div>
