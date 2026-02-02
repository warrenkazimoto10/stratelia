# Fonctionnalités CRUD via Assistant IA - Documentation

## Statut : ✅ Implémenté (Partiel)

L'assistant IA peut maintenant effectuer des opérations CRUD sur les principales entités de Stratelia via des commandes conversationnelles.

## Fonctionnalités Implémentées

### ✅ CRUD Piliers
- **Créer** : "créer moi un pilier, code P3, libellé 'LA TRANSFORMATION'"
- **Modifier** : "modifier le pilier P2, changer le libellé en 'LA CROISSANCE OPTIMISÉE'"
- **Supprimer** : "supprimer le pilier P3"
- **Permissions** : Admin uniquement

### ✅ CRUD Objectifs Stratégiques
- **Créer** : "créer un objectif stratégique pour le pilier 2, code OS4, libellé 'Développement Digital'"
  - **Clarification intelligente** : Si owner non spécifié, l'assistant liste les owners disponibles
- **Modifier** : "modifier OS3, changer l'owner pour [nom utilisateur]"
- **Supprimer** : "supprimer OS3"
- **Permissions** : Admin uniquement (create/update), Admin ou Owner (delete)

### ✅ CRUD Objectifs Spécifiques
- **Créer** : "créer un objectif spécifique pour OS3, code OSP5, libellé 'Formation équipe'"
  - **Clarification intelligente** : Liste des owners disponibles si non spécifié
- **Modifier** : "modifier OSP3, changer le libellé en 'Formation avancée'"
- **Mise à jour progression** : "mettre à jour la progression de OSP3 à 75%"
- **Supprimer** : "supprimer OSP3"
- **Permissions** : Admin, Owner, Owner OS (create), Admin ou Owner OSP (update progression)

### ✅ CRUD TimeEntry
- **Créer** : "ajouter une activité le 25/01/2024 de 9h à 12h, description 'Réunion équipe'"
- **Modifier** : "modifier l'activité du 25/01, changer l'heure de fin à 13h"
- **Supprimer** : "supprimer l'activité du 25/01 à 9h"
- **Permissions** : Utilisateur propriétaire ou admin

### ✅ CRUD Reporting
- **Créer** : "créer un rapport pour la semaine du 20/01/2024"
- **Permissions** : Utilisateur connecté

### ⚠️ Fonctionnalités en Stub (À compléter)
- **CRUD Budget** : Messages indiquant que la fonctionnalité n'est pas encore disponible
- **CRUD Users** : Messages indiquant que la fonctionnalité n'est pas encore disponible
- **Validation Complétion** : Messages indiquant que la fonctionnalité n'est pas encore disponible
- **CRUD Commentaires** : Messages indiquant que la fonctionnalité n'est pas encore disponible

## Système de Clarification Intelligente

### Liste d'options

Quand un paramètre est manquant (ex: owner), l'assistant :
1. Identifie le paramètre manquant
2. Récupère la liste des options possibles selon les permissions
3. Présente la liste numérotée
4. Attend la réponse de l'utilisateur (numéro ou nom)
5. Continue avec l'opération

**Exemple** :
```
User : "créer un objectif stratégique pour le pilier 2, code OS4, libellé 'Développement Digital'"

IA : "Pour créer cet objectif stratégique, j'ai besoin de connaître l'owner.

Voici les owners disponibles :
1. Jean Dupont (jean@example.com) - Owner OS
2. Marie Martin (marie@example.com) - Owner

Quel owner voulez-vous assigner ? (répondez par le numéro ou le nom)"

User : "1" ou "Jean Dupont"

IA : "Parfait ! Objectif stratégique OS4 'Développement Digital' créé avec succès pour le pilier P2, owner : Jean Dupont."
```

## Architecture

### Services AI Assistant

- **AICrudService** : Détection et routage des opérations CRUD
- **AIPilierService** : CRUD Piliers
- **AIObjectifStrategiqueService** : CRUD OS avec clarification owners
- **AIObjectifSpecifiqueService** : CRUD OSP avec clarification owners + update progression
- **AITimeEntryService** : CRUD TimeEntry
- **AIReportingService** : CRUD Reportings (étendu)
- **AIBudgetService** : Stub (à compléter)
- **AIUserService** : Stub (à compléter)
- **AIValidationService** : Stub (à compléter)
- **AICommentService** : Stub (à compléter)

### API Endpoints Stratelia Main

**Fichier** : `app/Http/Controllers/Api/CrudController.php`

Endpoints disponibles :
- `POST /api/crud/piliers` - Create pilier
- `PUT /api/crud/piliers/{id}` - Update pilier
- `DELETE /api/crud/piliers/{id}` - Delete pilier
- `GET /api/crud/piliers/by-code/{code}` - Get pilier by code
- `POST /api/crud/objectifs-strategiques` - Create OS
- `PUT /api/crud/objectifs-strategiques/{id}` - Update OS
- `DELETE /api/crud/objectifs-strategiques/{id}` - Delete OS
- `GET /api/crud/objectifs-strategiques/by-code/{code}` - Get OS by code
- `POST /api/crud/objectifs-specifiques` - Create OSP
- `PUT /api/crud/objectifs-specifiques/{id}` - Update OSP
- `PATCH /api/crud/objectifs-specifiques/{id}/taux-avancement` - Update progression
- `DELETE /api/crud/objectifs-specifiques/{id}` - Delete OSP
- `GET /api/crud/objectifs-specifiques/by-code/{code}` - Get OSP by code
- `POST /api/crud/time-entries` - Create time entry
- `PUT /api/crud/time-entries/{id}` - Update time entry
- `DELETE /api/crud/time-entries/{id}` - Delete time entry
- `POST /api/crud/reportings` - Create reporting

**Sécurité** :
- Middleware `auth` sur tous les endpoints
- Vérification des permissions dans chaque méthode
- Rate limiting : 30 requêtes/minute
- Validation des données

## Exemples d'utilisation

### Création Objectif Stratégique avec clarification

```
User : "créer moi un objectif stratégique pour le pilier 2, le code est OS4 et voici le libellé : Développement Digital"

IA : "Pour créer cet objectif stratégique, j'ai besoin de connaître l'owner.

Voici les owners disponibles :
1. Jean Dupont (jean@example.com) - Owner OS
2. Marie Martin (marie@example.com) - Owner

Quel owner voulez-vous assigner ?"

User : "1"

IA : "Parfait ! Objectif stratégique OS4 'Développement Digital' créé avec succès pour le pilier P2, owner : Jean Dupont."
```

### Mise à jour Progression

```
User : "mettre à jour la progression de OSP3 à 75%"

IA : "✅ Progression de OSP3 mise à jour : 45% → 75%. Excellent progrès !"
```

### Création Time Entry

```
User : "ajouter une activité le 25/01 de 9h à 12h, description 'Réunion équipe'"

IA : "✅ Activité ajoutée avec succès :
- Date : 25/01/2024
- Heure : 9h00 - 12h00
- Durée : 3 heures
- Description : Réunion équipe"
```

## Détection des intentions CRUD

L'assistant détecte automatiquement :
- **Create** : "créer", "ajouter", "nouveau", "créer moi un"
- **Update** : "modifier", "changer", "mettre à jour", "éditer"
- **Delete** : "supprimer", "effacer", "retirer", "enlever"
- **Read** : "afficher", "lister", "voir", "montrer"

## Extraction des paramètres

L'assistant extrait automatiquement :
- **Codes d'entités** : P1, P2, OS3, OSP5
- **Dates** : 25/01, 25/01/2024, aujourd'hui, demain
- **Heures** : 9h, 09:00, de 9h à 12h
- **Pourcentages** : 75%, à 75
- **Noms d'utilisateurs** : Correspondance partielle ou exacte
- **Numéros de liste** : 1, 2, 3 (pour répondre aux listes d'options)

## Fichiers créés/modifiés

### Nouveaux fichiers Stratelia AI Assistant

- `app/Services/AICrudService.php`
- `app/Services/AIPilierService.php`
- `app/Services/AIObjectifStrategiqueService.php`
- `app/Services/AIObjectifSpecifiqueService.php`
- `app/Services/AITimeEntryService.php`
- `app/Services/AIBudgetService.php` (stub)
- `app/Services/AIUserService.php` (stub)
- `app/Services/AIValidationService.php` (stub)
- `app/Services/AICommentService.php` (stub)

### Nouveaux fichiers Stratelia Main

- `app/Http/Controllers/Api/CrudController.php`
- `routes/api.php` - Routes CRUD ajoutées

### Fichiers modifiés

**Stratelia AI Assistant** :
- `app/Services/AIChatService.php` - Détection CRUD ajoutée
- `app/Services/AIReportingService.php` - Méthodes CRUD ajoutées

## Prochaines étapes

Pour compléter l'implémentation :
1. Implémenter les services stub (Budget, User, Validation, Comment)
2. Améliorer la gestion des réponses de clarification (conversation multi-tours)
3. Ajouter support pour move/resize TimeEntry
4. Implémenter CRUD complet pour Reportings (update, delete)
5. Ajouter gestion des attachments

---

**Implémentation effectuée le :** 25/01/2024  
**Version :** 1.0  
**Statut :** ✅ Fonctionnel pour Piliers, OS, OSP, TimeEntry, Reporting (create)
