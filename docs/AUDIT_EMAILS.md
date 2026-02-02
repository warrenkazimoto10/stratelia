# Audit des envois d’emails – Stratelia

Vérification de tous les types d’emails du projet et de la présence du destinataire (« To ») pour éviter l’exception Symfony « An email must have a "To", "Cc", or "Bcc" header ».

---

## 1. Emails corrigés (Mailable sans « To » défini dans la notification)

| Type | Fichier | Correction |
|------|---------|------------|
| **Réinitialisation mot de passe** | `ResetPasswordNotification` → `ResetPasswordMail` | Déjà corrigé : `->to($notifiable->getEmailForPasswordReset())` dans la notification. |
| **Rappel reporting hebdo** | `ReportingReminder` → `ReportingReminderMail` | Corrigé : `->to($notifiable->email)` ajouté dans `toMail()`. |

---

## 2. Emails OK – « To » défini par l’appelant

| Type | Fichier | Appelant | Commentaire |
|------|---------|----------|-------------|
| **Progression mise à jour** | `ProgressionUpdatedMail` | `NotificationService` | `Mail::to($user->email)->queue(...)` : le destinataire est bien défini. |
| **Statut validation** | `ValidationStatusMail` | `ValidationService` | `Mail::to($validator->email)->send(...)` et `Mail::to($recipient->email)->send(...)` : destinataire défini. |

---

## 3. Notifications utilisant `MailMessage` (Laravel gère le « To »)

| Notification | Fichier | Statut |
|--------------|---------|--------|
| Rappel feuille de temps | `TimeEntryReminder` | OK – Laravel affecte le destinataire depuis le notifiable. |
| Échéance approchante | `EcheanceApprochante` | OK – idem. |
| Objectif spécifique assigné | `ObjectifSpecifiqueAssigned` | OK – idem. |
| Objectif stratégique assigné | `ObjectifStrategiqueAssigned` | OK – idem. |

---

## 4. Commandes de test

- `TestAllEmails`, `TestEmailsWithRealData`, `TestSmtpConnection` : utilisent `Mail::to(...)` explicitement → OK.

---

## 5. Envoi direct (pas de queue)

Tous les emails sont envoyés **directement** (synchrone). Aucun `queue:work` n’est nécessaire.

- **ResetPasswordNotification**, **ReportingReminder**, **ProgressionUpdatedMail**, **TimeEntryReminder**, **EcheanceApprochante**, **ObjectifSpecifiqueAssigned**, **ObjectifStrategiqueAssigned** : envoi immédiat via `send()` ou notification sans `ShouldQueue`.
- **NotificationService** : utilise `Mail::to()->send()` pour ProgressionUpdatedMail.

---

## Résumé

- **2 types** utilisaient un Mailable retourné par une notification sans « To » : **ResetPasswordNotification** (déjà corrigé) et **ReportingReminder** (corrigé dans cet audit).
- Tous les autres envois (Mail::to(...), MailMessage) ont un destinataire correctement défini.

Date de l’audit : 2026-02-02.
