# Génération PDF via Assistant IA - Documentation

## Statut : ✅ Implémenté

L'assistant IA peut maintenant générer des rapports PDF (individuels et batch) via des commandes conversationnelles.

## Fonctionnalités Implémentées

### 1. Service Unifié d'Export (`ExportService`)

**Fichier** : `app/Services/ExportService.php`

Service centralisé pour toutes les générations PDF/Excel :
- `generateReportingPdf($reportingId)` - PDF d'un reporting
- `generateBatchReportingPdfs($userIds, $semaineStart)` - PDFs batch (ZIP)
- `generateTimeEntryPdf($userId, $startDate, $endDate)` - PDF feuille de temps
- `generateTimeEntryExcel($userId, $startDate, $endDate)` - Excel feuille de temps

### 2. API Endpoints (`ExportController`)

**Fichier** : `app/Http/Controllers/Api/ExportController.php`

Endpoints API protégés par authentification :
- `POST /api/exports/reporting/pdf` - Générer PDF d'un reporting
- `POST /api/exports/reporting/batch-pdf` - Générer PDFs batch (admin uniquement)
- `POST /api/exports/time-entry/pdf` - Générer PDF feuille de temps
- `POST /api/exports/time-entry/excel` - Générer Excel feuille de temps

**Sécurité** :
- Middleware `auth` requis
- Vérification des permissions (admin peut générer pour tous)
- Rate limiting : 10 requêtes/minute

### 3. Intégration Assistant IA

**Fichier** : `stratelia-ai-assistant/app/Services/AIExportService.php`

Service pour gérer les demandes d'export :
- `detectExportIntent($message)` - Détecte les demandes de génération PDF
- `extractExportParameters($message, $userId)` - Extrait user_ids, dates, etc.
- `handleExportRequest($message, $userId)` - Traite la demande complète

**Fichier** : `stratelia-ai-assistant/app/Services/AIChatService.php`

Détection automatique des demandes d'export dans le flux de conversation.

### 4. Correction des Modals

**Problème résolu** : Les modals ne pouvaient pas être cliqués car le widget AI avait un z-index trop élevé.

**Solutions appliquées** :
- Z-index du widget AI ajusté : `1040` (toggle) et `1045` (fenêtre)
- Z-index des modals : `1050` (toujours au-dessus)
- JavaScript pour fermer automatiquement le widget AI quand un modal s'ouvre

## Utilisation

### Via l'Assistant IA

**Exemples de commandes** :

1. **Générer un PDF pour un utilisateur** :
   - "génère le PDF pour DG SICTA"
   - "exporte en PDF le rapport de [nom utilisateur]"

2. **Générer plusieurs PDFs** :
   - "génère les PDFs pour tous les utilisateurs qui ont soumis leur rapport"
   - "génère les PDFs pour tous les utilisateurs de la liste"
   - "exporte en PDF tous les rapports de cette semaine"

3. **Générer avec semaine spécifique** :
   - "génère les PDFs pour la semaine 3"
   - "exporte les rapports de la semaine dernière"

### Via l'API Directement

**Endpoint unique** :
```bash
POST /api/exports/reporting/pdf
Body: { "reporting_id": 1 }
```

**Endpoint batch** (admin uniquement) :
```bash
POST /api/exports/reporting/batch-pdf
Body: {
  "user_ids": [1, 2, 3],
  "semaine_start": "2026-01-20"
}
```

## Flux de Génération

```
Utilisateur → Assistant IA
  "génère les PDFs pour tous les utilisateurs qui ont soumis leur rapport"
  
Assistant IA → AIExportService
  - Détecte demande export
  - Appelle AIReportingService pour obtenir liste utilisateurs
  - Extrait user_ids et semaine_start
  
AIExportService → Réponse
  - Retourne lien de téléchargement ou instructions
  - Pour batch : instructions pour utiliser l'API
  
Utilisateur → Stratelia
  - Clique sur le lien ou utilise l'interface
  - Télécharge le PDF/ZIP
```

## Fichiers Créés/Modifiés

### Nouveaux Fichiers

**Stratelia Main** :
- `app/Services/ExportService.php` - Service unifié d'export
- `app/Http/Controllers/Api/ExportController.php` - API endpoints

**Stratelia AI Assistant** :
- `app/Services/AIExportService.php` - Service pour exports via IA

### Fichiers Modifiés

**Stratelia Main** :
- `app/Http/Controllers/ReportingController.php` - Utilise `ExportService`
- `app/Http/Controllers/TimeEntryController.php` - Utilise `ExportService`
- `routes/api.php` - Routes API exports ajoutées
- `public/css/ai-chat-widget.css` - Z-index corrigés
- `resources/views/layouts/app.blade.php` - Z-index modals + JS

**Stratelia AI Assistant** :
- `app/Services/AIChatService.php` - Détection exports ajoutée

## Configuration

Dans `.env` de `stratelia-ai-assistant`, ajouter :
```env
STRATELIA_URL=http://localhost:8000
```

## Tests

1. Tester génération PDF unique : "génère le PDF pour [nom utilisateur]"
2. Tester génération batch : "génère les PDFs pour tous les utilisateurs qui ont soumis leur rapport"
3. Tester que les modals fonctionnent correctement avec le widget AI ouvert
4. Vérifier les permissions (admin vs utilisateur)

---

**Implémentation effectuée le :** 25/01/2024  
**Version :** 1.0  
**Statut :** ✅ Prêt à utiliser
