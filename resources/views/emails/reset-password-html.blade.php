<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="fr">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<meta name="color-scheme" content="light">
<meta name="supported-color-schemes" content="light">
<title>{{ config('app.name') }} - Réinitialisation de mot de passe</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background-color: #F5F7FA; color: #2C3E50; line-height: 1.6; -webkit-font-smoothing: antialiased; }
.wrapper { width: 100%; background-color: #F5F7FA; padding: 20px 0; }
.content { max-width: 600px; margin: 0 auto; background-color: #FFFFFF; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0, 174, 158, 0.1); }
.header { background: linear-gradient(135deg, #00AE9E 0%, #007A6E 100%); padding: 30px 20px; text-align: center; position: relative; overflow: hidden; }
.header::before { content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%; background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent); animation: shimmer 3s infinite; }
@keyframes shimmer { 0% { left: -100%; } 100% { left: 100%; } }
.header img { max-width: 180px; height: auto; display: block; margin: 0 auto 15px; }
.header-text { color: white; font-size: 14px; font-weight: 500; letter-spacing: 0.5px; opacity: 0.95; }
.body { width: 100%; padding: 40px 30px; }
.footer { width: 100%; padding: 30px; background-color: #F8F9FA; border-top: 1px solid #E9ECEF; text-align: center; color: #6C757D; font-size: 13px; }
.footer a { color: #00AE9E; text-decoration: none; }
.footer a:hover { text-decoration: underline; }
@media only screen and (max-width: 600px) {
    .wrapper { padding: 0; }
    .content { border-radius: 0; }
    .body { padding: 30px 20px !important; }
    .footer { padding: 20px !important; }
    .header { padding: 25px 15px !important; }
}
</style>
</head>
<body>
<table class="wrapper" width="100%" cellpadding="0" cellspacing="0" role="presentation">
<tr><td align="center">
<table class="content" width="100%" cellpadding="0" cellspacing="0" role="presentation">
<!-- Header -->
<tr><td class="header">
<a href="{{ url('/') }}" style="display: inline-block; text-decoration: none;">
    <img src="https://mayeliaparticipations.com//wp-content/uploads/2025/08/LOGO-MAYELIA-PARTICIPATIONS.png" alt="Mayelia Participations" width="180" style="max-width: 180px; height: auto; display: block; margin: 0 auto 15px; border: 0; outline: none; text-decoration: none;">
    <div class="header-text">{{ config('app.name', 'Stratelia') }}</div>
</a>
</td></tr>

<!-- Body -->
<tr><td class="body">
{!! $content !!}
</td></tr>

<!-- Footer -->
<tr><td class="footer">
<div style="margin-bottom: 15px;">
    <a href="{{ url('/') }}" style="color: #00AE9E; text-decoration: none; font-weight: 500;">{{ config('app.name', 'Stratelia') }}</a>
</div>
© {{ date('Y') }} {{ config('app.name', 'Stratelia') }}. Tous droits réservés.
</td></tr>
</table>
</td></tr>
</table>
</body>
</html>
