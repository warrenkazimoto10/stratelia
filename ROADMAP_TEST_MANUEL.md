# 🧪 Roadmap de Test Manuel - Emails Stratelia

Guide étape par étape pour tester **manuellement** tous les emails avec les **vraies données** de la base.

---

## 📋 Prérequis

1. ✅ Base de données avec des données réelles
2. ✅ Serveur Laravel démarré (`php artisan serve`)
3. ✅ Configuration email correcte dans `.env`
4. ✅ Au moins 2 utilisateurs dans la base :
   - Un utilisateur avec un objectif spécifique (OSP)
   - Un utilisateur Owner d'un objectif stratégique (OS)
   - Un utilisateur Owner d'un pilier

---

## 🎯 Test 1 : Email de Progression (Objectif passe à 100%)

### **Objectif**
Vérifier que l'email est envoyé **UNIQUEMENT** quand un objectif passe à 100%.

### **Étapes**

1. **Identifier un objectif spécifique dans la base**
   ```sql
   -- Dans phpMyAdmin ou MySQL
   SELECT id, code, libelle, taux_avancement, owner_id 
   FROM objectif_specifiques 
   WHERE taux_avancement < 100 
   LIMIT 1;
   ```
   Note : ID de l'OSP = `X`, Owner ID = `Y`, OS Parent ID = `Z`

2. **Identifier le Owner de l'OS parent**
   ```sql
   SELECT u.id, u.name, u.email 
   FROM users u
   JOIN objectif_strategiques os ON os.owner_id = u.id
   JOIN objectif_specifiques osp ON osp.objectif_strategique_id = os.id
   WHERE osp.id = X;
   ```

3. **Vérifier les emails des destinataires**
   - Owner de l'OSP : `SELECT email FROM users WHERE id = Y;`
   - Owner de l'OS parent : Email trouvé à l'étape 2
   - Owner du pilier parent : `SELECT u.email FROM users u JOIN piliers p ON p.owner_id = u.id JOIN objectif_strategiques os ON os.pilier_id = p.id WHERE os.id = Z;`

4. **Modifier le taux d'avancement via l'interface**
   - Aller sur : `http://localhost/objectifs-specifiques/{X}`
   - Modifier le taux d'avancement de `XX%` à `100%`
   - Sauvegarder

5. **Vérifier les emails reçus**
   - ✅ Owner de l'OSP doit recevoir un email
   - ✅ Owner de l'OS parent doit recevoir un email
   - ✅ Owner du pilier parent doit recevoir un email
   - ✅ Email avec sujet : "Objectif spécifique {code} - progression mise à jour"

6. **Test négatif : Modification < 100%**
   - Modifier le taux de `100%` à `95%`
   - Sauvegarder
   - ✅ **AUCUN email ne doit être envoyé**

### **Résultat attendu**
- ✅ Email envoyé uniquement quand passage à 100%
- ✅ Pas d'email pour les modifications < 100%

---

## 🎯 Test 2 : Demande de Validation (Objectif spécifique)

### **Objectif**
Vérifier que seul le **Owner de l'OS parent** reçoit la demande de validation.

### **Étapes**

1. **Identifier un objectif spécifique à valider**
   ```sql
   SELECT id, code, libelle, taux_avancement, owner_id, objectif_strategique_id
   FROM objectif_specifiques 
   WHERE taux_avancement = 100 
   LIMIT 1;
   ```
   Note : ID de l'OSP = `X`, OS Parent ID = `Z`

2. **Identifier le Owner de l'OS parent**
   ```sql
   SELECT u.id, u.name, u.email 
   FROM users u
   JOIN objectif_strategiques os ON os.owner_id = u.id
   WHERE os.id = Z;
   ```
   Note : Email du Owner OS = `owner.os@example.com`

3. **Vérifier qu'il n'y a pas de validation en cours**
   ```sql
   SELECT * FROM validations 
   WHERE element_type = 'objectif_specifique' 
   AND element_id = X 
   AND status = 'pending';
   ```
   Si une validation existe, la supprimer ou attendre son expiration.

4. **Créer la demande de validation via l'interface**
   - Aller sur : `http://localhost/objectifs-specifiques/{X}`
   - Cliquer sur "Valider la complétion" ou équivalent
   - Confirmer la demande

5. **Vérifier les emails reçus**
   - ✅ **UNIQUEMENT** `owner.os@example.com` doit recevoir un email
   - ❌ Les admins généraux ne doivent **PAS** recevoir d'email
   - ❌ Le Owner de l'OSP ne doit **PAS** recevoir d'email (c'est une demande, pas un résultat)
   - ✅ Email avec sujet contenant "Demande de validation"

### **Résultat attendu**
- ✅ Seul le Owner de l'OS parent reçoit l'email
- ✅ Pas d'email aux admins généraux

---

## 🎯 Test 3 : Résultat de Validation (Approuvé)

### **Objectif**
Vérifier que seul le **Owner de l'OSP** reçoit le résultat de validation.

### **Étapes**

1. **Utiliser la validation créée au Test 2**
   - Validation ID = `V` (de l'étape précédente)

2. **Identifier le Owner de l'OSP**
   ```sql
   SELECT u.id, u.name, u.email 
   FROM users u
   JOIN objectif_specifiques osp ON osp.owner_id = u.id
   JOIN validations v ON v.element_id = osp.id
   WHERE v.id = V AND v.element_type = 'objectif_specifique';
   ```
   Note : Email du Owner OSP = `owner.osp@example.com`

3. **Se connecter comme Owner de l'OS parent**
   - Aller sur : `http://localhost/login`
   - Se connecter avec le compte du Owner de l'OS parent

4. **Approuver la validation**
   - Aller sur la page de validation ou dashboard
   - Trouver la validation pour l'OSP `X`
   - Cliquer sur "Approuver"
   - Ajouter un commentaire optionnel
   - Confirmer

5. **Vérifier les emails reçus**
   - ✅ `owner.osp@example.com` doit recevoir un email
   - ✅ Le demandeur (celui qui a créé la validation) doit **AUSSI** recevoir un email
   - ✅ Email avec sujet contenant "Validation approuvée"

### **Résultat attendu**
- ✅ Seul le Owner de l'OSP reçoit l'email de résultat
- ✅ Pas d'email au demandeur

---

## 🎯 Test 4 : Résultat de Validation (Rejeté)

### **Objectif**
Vérifier que seul le **Owner de l'OSP** reçoit le résultat de rejet.

### **Étapes**

1. **Créer une nouvelle demande de validation**
   - Répéter les étapes 1-4 du Test 2 pour créer une nouvelle validation
   - Validation ID = `V2`

2. **Se connecter comme Owner de l'OS parent**

3. **Rejeter la validation**
   - Trouver la validation pour l'OSP
   - Cliquer sur "Rejeter"
   - Ajouter une raison de rejet (obligatoire)
   - Confirmer

4. **Vérifier les emails reçus**
   - ✅ **UNIQUEMENT** le Owner de l'OSP doit recevoir un email
   - ✅ Email avec sujet contenant "Validation refusée"
   - ✅ Email doit contenir la raison du rejet

### **Résultat attendu**
- ✅ Seul le Owner de l'OSP reçoit l'email de rejet
- ✅ La raison du rejet est incluse dans l'email

---

## 🎯 Test 5 : Email de Réinitialisation de Mot de Passe

### **Objectif**
Vérifier que l'email de réinitialisation fonctionne correctement.

### **Étapes**

1. **Aller sur la page de login**
   - `http://localhost/login`

2. **Cliquer sur "Mot de passe oublié"**
   - Lien généralement en bas de la page

3. **Entrer un email réel**
   - Utiliser un email d'un utilisateur existant dans la base
   - Exemple : `moustapha.camara@cieria.com`

4. **Soumettre le formulaire**

5. **Vérifier l'email reçu**
   - ✅ L'utilisateur doit recevoir un email
   - ✅ Email avec sujet : "Réinitialisation de votre mot de passe Stratelia"
   - ✅ Email contient un bouton "Réinitialiser mon mot de passe"
   - ✅ Le lien doit pointer vers `/password/reset/{token}?email=...`

6. **Tester le lien**
   - Cliquer sur le bouton dans l'email
   - ✅ La page de réinitialisation doit s'ouvrir
   - ✅ Les champs email et token doivent être pré-remplis

### **Résultat attendu**
- ✅ Email reçu correctement
- ✅ Lien fonctionne et redirige vers la page de réinitialisation

---

## 🎯 Test 6 : Email de Rappel Reporting

### **Objectif**
Vérifier que les rappels de reporting sont envoyés correctement.

### **Étapes**

1. **Identifier un utilisateur avec des reportings manquants**
   ```sql
   -- Vérifier les utilisateurs actifs
   SELECT id, name, email 
   FROM users 
   WHERE email IS NOT NULL 
   LIMIT 5;
   ```



2. **Vérifier les reportings de la semaine en cours**
   - Aller sur : `http://localhost/reportings`
   - Vérifier quels utilisateurs ont des reportings manquants

3. **Envoyer un rappel manuellement (en tant qu'admin)**
   - Se connecter comme admin général
   - Aller sur la page de gestion des reportings
   - Trouver un utilisateur avec des reportings manquants
   - Cliquer sur "Envoyer un rappel"

4. **OU utiliser la commande**
   ```bash
   php artisan reporting:send-reminders
   ```
   Note : Cette commande ne fonctionne que le vendredi

5. **Vérifier l'email reçu**
   - ✅ L'utilisateur doit recevoir un email
   - ✅ Email avec sujet : "📋 Rappel : Reporting hebdomadaire à compléter"
   - ✅ Email contient la période concernée
   - ✅ Email contient la liste des reportings manquants
   - ✅ Email contient un bouton "Créer mon reporting"

6. **Tester le lien**
   - Cliquer sur le bouton
   - ✅ Redirige vers `/reportings/create`

### **Résultat attendu**
- ✅ Email reçu avec toutes les informations
- ✅ Lien fonctionne correctement

---

## 📊 Checklist de Vérification Globale

### **Pour chaque email, vérifier :**

- [ ] ✅ **Logo Mayelia** s'affiche correctement (pas de texte "Mayelia Logo")
- [ ] ✅ **"Notification Stratelia"** apparaît sous le titre/greeting
- [ ] ✅ **Bouton d'action** : texte blanc visible, contraste correct
- [ ] ✅ **Bouton d'action** : lien fonctionne et redirige correctement
- [ ] ✅ **Design cohérent** : couleurs Stratelia, animations CSS
- [ ] ✅ **Responsive** : email s'affiche bien sur mobile
- [ ] ✅ **Destinataires corrects** : seuls les bons utilisateurs reçoivent l'email

---

## 🔍 Commandes Utiles pour les Tests

### **Voir les utilisateurs**
```bash
php artisan tinker
>>> User::select('id', 'name', 'email')->get();
```

### **Voir les objectifs spécifiques**
```bash
php artisan tinker
>>> ObjectifSpecifique::with('objectifStrategique.pilier')->select('id', 'code', 'libelle', 'taux_avancement', 'owner_id')->get();
```

### **Voir les validations en cours**
```bash
php artisan tinker
>>> Validation::pending()->with('requestedBy', 'validatedBy')->get();
```

### **Tester un email spécifique**
```bash
# Email de progression
php artisan test:emails --sync ton.email@example.com

# Voir les logs
tail -f storage/logs/laravel.log
```

---

## 🐛 Dépannage

### **Problème : Aucun email reçu**

1. **Vérifier la configuration email**
   ```bash
   php artisan tinker
   >>> config('mail.mailers.smtp');
   ```

2. **Tester la connexion SMTP**
   ```bash
   php artisan test:smtp ton.email@example.com
   ```

3. **Vérifier les logs**
   ```bash
   tail -f storage/logs/laravel.log
   ```

4. **Vérifier la queue** (si emails en queue)
   ```bash
   php artisan queue:work
   ```

### **Problème : Email reçu mais design incorrect**

1. **Vider le cache**
   ```bash
   php artisan view:clear
   php artisan config:clear
   php artisan cache:clear
   ```

2. **Vérifier les templates**
   - Vérifier que les fichiers `.blade.php` existent dans `resources/views/emails/`

### **Problème : Mauvais destinataires**

1. **Vérifier la logique dans le code**
   - `app/Services/NotificationService.php` → `getUsersForElement()`
   - `app/Models/Validation.php` → `getValidatorsForElement()`

2. **Vérifier les préférences utilisateur**
   ```sql
   SELECT id, name, email, 
          email_progression_notifications,
          email_validation_requests,
          email_validation_results,
          email_weekly_reporting_reminders
   FROM users;
   ```

---

## 📝 Notes Importantes

1. **Les emails de progression** sont envoyés via la **queue** (asynchrone)
   - Si tu ne vois pas l'email immédiatement, vérifie que la queue tourne : `php artisan queue:work`

2. **Les emails de validation** sont envoyés de manière **synchrone**
   - Ils devraient arriver immédiatement

3. **Les emails de reporting** sont envoyés via la **queue**
   - Vérifier la queue si nécessaire

4. **Pour tester avec des données réelles**, utilise toujours des utilisateurs et objectifs existants dans la base

5. **Ne pas modifier les données de production** sans sauvegarde

---

## ✅ Résumé des Tests

| Test | Type d'Email | Destinataire Attendu | Condition |
|------|--------------|---------------------|-----------|
| Test 1 | Progression | Owner OSP + Owner OS + Owner Pilier | ✅ Passe à 100% |
| Test 2 | Demande Validation | Owner OS parent uniquement | ✅ OSP à 100% |
| Test 3 | Résultat Validation (Approuvé) | Owner OSP + Demandeur | ✅ Validation approuvée |
| Test 4 | Résultat Validation (Rejeté) | Owner OSP + Demandeur | ✅ Validation rejetée |
| Test 5 | Reset Password | Utilisateur demandeur | ✅ Demande reset |
| Test 6 | Rappel Reporting | Utilisateur avec reportings manquants | ✅ Vendredi ou manuel |

---

**Dernière mise à jour** : {{ date('Y-m-d') }}

**Bon test ! 🚀**
