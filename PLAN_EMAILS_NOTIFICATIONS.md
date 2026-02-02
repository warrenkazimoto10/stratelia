# 📧 Plan des Emails et Notifications Stratelia

Ce document détaille **qui reçoit quels emails** et **quand** selon les actions effectuées dans l'application.

---

## 📋 Table des Matières

1. [Emails de Progression](#1-emails-de-progression)
2. [Emails de Validation](#2-emails-de-validation)
3. [Emails de Reporting](#3-emails-de-reporting)
4. [Emails d'Authentification](#4-emails-dauthentification)
5. [Préférences Utilisateur](#5-préférences-utilisateur)

---

## 1. 📈 Emails de Progression

### **Quand ?**
✅ **UNIQUEMENT** lorsqu'un **objectif passe à 100%** (de moins de 100% à 100%)

**Les emails ne sont PAS envoyés pour** :
- ❌ Les modifications de progression < 100%
- ❌ Les changements de 100% vers une autre valeur
- ❌ Les ajustements mineurs

### **Qui reçoit l'email ?**

#### Pour un **Pilier stratégique** qui passe à 100% :
- ✅ **Owner du pilier**
- ✅ **Tous les admins généraux**

#### Pour un **Objectif stratégique** qui passe à 100% :
- ✅ **Owner de l'objectif stratégique**
- ✅ **Owner du pilier parent**
- ✅ **Tous les admins généraux**

#### Pour un **Objectif spécifique** qui passe à 100% :
- ✅ **Owner de l'objectif spécifique**
- ✅ **Owner de l'objectif stratégique parent**
- ✅ **Owner du pilier parent**
- ✅ **Tous les admins généraux**

### **Conditions d'envoi**
- ✅ L'objectif doit passer de **< 100%** à **100%** exactement
- ✅ L'utilisateur doit avoir une adresse email (`user->email` non vide)
- ✅ La préférence `email_progression_notifications` doit être activée (par défaut : `true`)

### **Type d'email**
- **Classe** : `ProgressionUpdatedMail`
- **Template** : `emails/progression-updated-html.blade.php`
- **Méthode d'envoi** : Queue (`->queue()`)

### **Fichiers concernés**
- `app/Services/NotificationService.php` → `notifyAvancementChange()`
- `app/Mail/ProgressionUpdatedMail.php`

---

## 2. ✅ Emails de Validation

### **2.1. Demande de Validation**

#### **Quand ?**
Lorsqu'une **demande de validation** est créée (ex: complétion à 100% d'un objectif spécifique).

#### **Qui reçoit l'email ?**

✅ **UNIQUEMENT pour un objectif spécifique** :
- ✅ **Le Owner de l'objectif stratégique parent**
- ❌ **PAS les admins généraux**

**Note** : Les validations ne concernent que les objectifs spécifiques.

#### **Conditions d'envoi**
- ✅ L'utilisateur doit avoir une adresse email
- ✅ La préférence `email_validation_requests` doit être activée (par défaut : `true`)

#### **Type d'email**
- **Classe** : `ValidationStatusMail`
- **Mode** : `'request'`
- **Template** : `emails/validation-status-html.blade.php`
- **Méthode d'envoi** : Synchrone (`->send()`)

---

### **2.2. Résultat de Validation**

#### **Quand ?**
Lorsqu'une validation est :
- ✅ **Approuvée** (`approved`)
- ❌ **Rejetée** (`rejected`)
- ⏰ **Expirée** (`expired`)

#### **Qui reçoit l'email ?**

✅ **UNIQUEMENT pour un objectif spécifique** :
- ✅ **Le Owner de l'objectif spécifique** (pas le demandeur)

**Note** : Les résultats de validation ne concernent que les objectifs spécifiques.

#### **Conditions d'envoi**
- ✅ L'utilisateur doit avoir une adresse email
- ✅ La préférence `email_validation_results` doit être activée (par défaut : `true`)

#### **Type d'email**
- **Classe** : `ValidationStatusMail`
- **Mode** : `'approved'`, `'rejected'`, ou `'expired'`
- **Template** : `emails/validation-status-html.blade.php`
- **Méthode d'envoi** : Synchrone (`->send()`)

### **Fichiers concernés**
- `app/Services/ValidationService.php` → `notifyValidators()` et `notifyRequester()`
- `app/Mail/ValidationStatusMail.php`

---

## 3. 📋 Emails de Reporting

### **Quand ?**
- 📅 **Automatiquement** : Le **vendredi** de chaque semaine (via commande `reporting:send-reminders`)
- 👤 **Manuellement** : Par un admin général depuis l'interface

### **Qui reçoit l'email ?**
- ✅ **Utilisateurs qui n'ont pas complété leur reporting hebdomadaire**
  - Utilisateurs avec des reportings manquants pour la semaine en cours

### **Conditions d'envoi**
- ✅ L'utilisateur doit avoir une adresse email
- ✅ La préférence `email_weekly_reporting_reminders` doit être activée (par défaut : `true`)
- ✅ L'utilisateur doit avoir des reportings en attente

### **Type d'email**
- **Classe** : `ReportingReminderMail`
- **Notification** : `ReportingReminder`
- **Template** : `emails/reporting-reminder-html.blade.php`
- **Méthode d'envoi** : Queue (`->notify()`)

### **Fichiers concernés**
- `app/Console/Commands/SendReportingReminders.php` → Commande automatique du vendredi
- `app/Http/Controllers/ReportingController.php` → `sendReminder()` (manuel)
- `app/Notifications/ReportingReminder.php`
- `app/Mail/ReportingReminderMail.php`

---

## 4. 🔐 Emails d'Authentification

### **4.1. Réinitialisation de Mot de Passe**

#### **Quand ?**
Lorsqu'un utilisateur demande une réinitialisation de mot de passe depuis la page de login.

#### **Qui reçoit l'email ?**
- ✅ **L'utilisateur qui a demandé la réinitialisation**

#### **Type d'email**
- **Classe** : `ResetPasswordMail`
- **Notification** : `ResetPasswordNotification`
- **Template** : `emails/reset-password-html.blade.php`
- **Méthode d'envoi** : Queue (`->notify()`)

### **Fichiers concernés**
- `app/Notifications/ResetPasswordNotification.php`
- `app/Mail/ResetPasswordMail.php`

---

## 5. ⚙️ Préférences Utilisateur

Chaque utilisateur peut activer/désactiver certains types d'emails via ses préférences :

| Préférence | Description | Valeur par défaut |
|------------|-------------|-------------------|
| `email_progression_notifications` | Emails de progression | `true` |
| `email_validation_requests` | Emails de demande de validation | `true` |
| `email_validation_results` | Emails de résultat de validation | `true` |
| `email_weekly_reporting_reminders` | Rappels de reporting hebdomadaire | `true` |

**Note** : Si une préférence n'existe pas dans la base de données, elle est considérée comme `true` par défaut.

---

## 📊 Récapitulatif par Action

### **Action : Objectif passe à 100%**

| Type d'élément | Destinataires | Condition |
|----------------|---------------|-----------|
| **Pilier** | Owner du pilier + Admins généraux | ✅ Passe à 100% |
| **Objectif stratégique** | Owner OS + Owner pilier + Admins généraux | ✅ Passe à 100% |
| **Objectif spécifique** | Owner OSP + Owner OS + Owner pilier + Admins généraux | ✅ Passe à 100% |

**Note** : Les modifications < 100% ne génèrent **AUCUN email**.

---

### **Action : Demande de validation**

| Type d'élément | Destinataires (validateurs) |
|----------------|----------------------------|
| **Objectif spécifique** | ✅ **UNIQUEMENT Owner de l'OS parent** (pas d'admins) |

**Note** : Les validations ne concernent que les objectifs spécifiques.

---

### **Action : Résultat de validation**

| Type d'élément | Statut | Destinataires |
|----------------|--------|---------------|
| **Objectif spécifique** | Approuvé/Rejeté/Expiré | ✅ **Owner de l'OSP + Demandeur** |

**Note** : Les résultats de validation ne concernent que les objectifs spécifiques. Les deux parties reçoivent l'email du résultat.

---

### **Action : Reporting hebdomadaire**

| Déclencheur | Destinataires |
|-------------|---------------|
| **Vendredi automatique** | Utilisateurs avec reportings manquants |
| **Manuel (admin)** | Utilisateur ciblé par l'admin |

---

## 🔍 Logique de Détermination des Destinataires

### **Méthode : `getUsersForElement()`**

Cette méthode détermine qui doit être notifié selon le type d'élément :

```php
// Pour un Pilier
- Owner du pilier
- Admins généraux

// Pour un Objectif Stratégique
- Owner de l'OS
- Owner du pilier parent
- Admins généraux

// Pour un Objectif Spécifique
- Owner de l'OSP
- Owner de l'OS parent
- Owner du pilier parent
- Admins généraux
```

**Fichier** : `app/Services/NotificationService.php` → ligne ~180-240

---

## 📝 Notes Importantes

1. **Tous les emails respectent les préférences utilisateur** avant l'envoi
2. **Les emails de validation sont envoyés de manière synchrone** (pas de queue)
3. **Les emails de progression utilisent la queue** (asynchrone)
4. **Les emails de reporting sont envoyés automatiquement le vendredi** via une commande cron
5. ✅ **NOUVEAU** : Les emails de progression sont envoyés **UNIQUEMENT** quand un objectif passe à 100%
6. ✅ **NOUVEAU** : Pour les objectifs spécifiques, seul le **Owner de l'OS parent** reçoit la demande de validation
7. ✅ **NOUVEAU** : Pour les objectifs spécifiques, seul le **Owner de l'OSP** reçoit le résultat de validation

---

## 🛠️ Commandes Utiles

### Tester tous les emails
```bash
php artisan test:emails --sync email@example.com
```

### Envoyer les rappels de reporting manuellement
```bash
php artisan reporting:send-reminders
```

### Vérifier les routes d'emails
```bash
php artisan route:list --name=password
```

---

**Dernière mise à jour** : {{ date('Y-m-d') }}
