# Vérification des préférences de notifications

Ce document décrit où et comment les préférences sont utilisées, et comment les tester.

---

## Colonnes en base (table `users`)

| Colonne | Type | Défaut | Description |
|---------|------|--------|-------------|
| `email_progression_notifications` | boolean | true | Emails quand un objectif passe à 100% |
| `email_validation_requests` | boolean | true | Emails pour les demandes de validation (Owner OS) |
| `email_validation_results` | boolean | true | Emails pour les résultats de validation (approuvé/rejeté/expiré) |
| `email_weekly_reporting_reminders` | boolean | true | Rappels hebdomadaires de reporting |

Migration : `database/migrations/2026_01_28_120000_add_email_preferences_to_users_table.php`

---

## Où les préférences sont utilisées

### 1. Progression (objectif à 100%)

- **Fichier** : `app/Services/NotificationService.php`
- **Méthode** : `notifyAvancementChange()`
- **Condition** : `($user->email_progression_notifications ?? true)`
- **Comportement** : si `false`, aucun email de progression n’est envoyé.

### 2. Demandes de validation

- **Fichier** : `app/Services/ValidationService.php`
- **Méthode** : `notifyValidators()`
- **Condition** : `($validator->email_validation_requests ?? true)`
- **Comportement** : si `false`, le validateur (Owner OS) ne reçoit pas l’email de demande.

### 3. Résultats de validation

- **Fichier** : `app/Services/ValidationService.php`
- **Méthode** : `notifyRequester()`
- **Condition** : `($recipient->email_validation_results ?? true)` pour chaque destinataire (Owner OSP + demandeur)
- **Comportement** : si `false`, ce destinataire ne reçoit pas l’email de résultat.

### 4. Rappels de reporting

- **Commande** : `app/Console/Commands/SendReportingReminders.php`
  - **Condition** : `($user->email_weekly_reporting_reminders ?? true)` → si `false`, l’utilisateur est ignoré.
- **Contrôleur** : `app/Http/Controllers/ReportingController.php` → `sendReminder()`
  - **Condition** : si `false`, retour 400 avec message explicite, aucun email envoyé.

---

## Interface utilisateur

### Modification des préférences

- **Route** : `GET /profile/edit` → formulaire d’édition du profil.
- **Vue** : `resources/views/profile/edit.blade.php`
- **Champs** : 4 checkboxes (nom = nom de la colonne, value = 1).
- **Soumission** : `PUT /profile` → `ProfileController@update` enregistre les 4 booléens via `$request->boolean(...)`.

Comportement des checkboxes HTML : si une case n’est pas cochée, le champ n’est pas envoyé.  
`$request->boolean('email_...')` renvoie alors `false`, ce qui enregistre bien “désactivé”.

### Affichage des préférences

- **Route** : `GET /profile` → page « Mon Profil ».
- **Vue** : `resources/views/profile/show.blade.php`
- **Bloc** : carte « Préférences d’emails » avec 4 lignes (activé = icône verte, désactivé = icône grise) + lien « Modifier les préférences » vers `profile.edit`.

---

## Checklist de test manuel

1. **Migration**
   - [ ] `php artisan migrate` exécutée sans erreur.
   - [ ] Les colonnes existent :  
     `SELECT email_progression_notifications, email_validation_requests, email_validation_results, email_weekly_reporting_reminders FROM users LIMIT 1;`

2. **Profil – Édition**
   - [ ] Aller sur « Mon Profil » → « Modifier le Profil ».
   - [ ] Les 4 cases reflètent les valeurs en base (cochées = true, décochées = false).
   - [ ] Décocher « Mises à jour de progression » → Enregistrer → recharger la page : la case reste décochée.
   - [ ] Vérifier en base : `email_progression_notifications = 0` pour cet utilisateur.

3. **Profil – Affichage**
   - [ ] Sur « Mon Profil », la carte « Préférences d’emails » affiche les bonnes icônes (vert = activé, gris = désactivé).
   - [ ] Le lien « Modifier les préférences » mène bien au formulaire d’édition.

4. **Progression**
   - [ ] Utilisateur A : `email_progression_notifications = 0`. Mettre un de ses objectifs à 100% → aucun email de progression pour A.
   - [ ] Utilisateur B : `email_progression_notifications = 1`. Même scénario → B reçoit l’email.

5. **Demandes de validation**
   - [ ] Owner OS avec `email_validation_requests = 0`. Créer une demande de validation sur un OSP dont il est Owner OS → il ne reçoit pas l’email de demande.
   - [ ] Même utilisateur avec `email_validation_requests = 1` → il reçoit l’email.

6. **Résultats de validation**
   - [ ] Owner OSP ou demandeur avec `email_validation_results = 0`. Approuver/Rejeter la validation → ce destinataire ne reçoit pas l’email de résultat.
   - [ ] Avec `email_validation_results = 1` → il reçoit l’email.

7. **Rappels de reporting**
   - [ ] Utilisateur avec `email_weekly_reporting_reminders = 0`. En tant qu’admin, déclencher « Envoyer un rappel » pour cet utilisateur → message d’erreur (400) « Cet utilisateur a désactivé les rappels… », aucun email envoyé.
   - [ ] Avec `email_weekly_reporting_reminders = 1` → rappel envoyé (si reportings manquants).
   - [ ] Commande `php artisan reporting:send-reminders` : les utilisateurs avec préférence à `false` ne reçoivent pas d’email.

---

## Valeurs NULL / anciens comptes

Pour les utilisateurs créés avant l’ajout des colonnes, les champs peuvent être `NULL`.  
Partout dans le code on utilise `?? true` :  
- `$user->email_progression_notifications ?? true` → si NULL, considéré comme activé.  
Les vues utilisent `filter_var(..., FILTER_VALIDATE_BOOLEAN)` avec la même logique pour l’affichage (NULL = activé).

---

## Résumé

- Les 4 préférences sont en base, éditables dans le profil et affichées sur « Mon Profil ».
- Chaque envoi d’email (progression, demande de validation, résultat de validation, rappel reporting) vérifie la préférence correspondante avant envoi.
- La désactivation des rappels reporting est aussi respectée lors de l’envoi manuel par l’admin (réponse 400 + pas d’email).
