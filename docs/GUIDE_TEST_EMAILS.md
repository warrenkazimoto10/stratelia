# Guide : Tester tous les envois d’emails

Comment vérifier que chaque type d’email part correctement (SMTP, reset password, rappels, validations, etc.).

---

## 1. Tester la connexion SMTP (rapide)

Vérifie que la config mail (.env) et le serveur SMTP répondent.

```bash
php artisan test:smtp votre@email.com
```

- **Succès** : message « Email envoyé avec succès » → regarder la boîte de réception (et les spams).
- **Échec** : message d’erreur dans le terminal et dans `storage/logs/laravel.log`.

---

## 2. Tester le « Mot de passe oublié » (navigateur)

1. Ouvrir : `http://127.0.0.1:8000/login` (ou l’URL de votre app).
2. Cliquer sur **« Mot de passe oublié ? »**.
3. Saisir un email d’un utilisateur existant (ex. `moustapha.camara@cieria.com`).
4. Cliquer sur **« Envoyer le lien »**.
5. Vérifier :
   - le message de succès en vert sur la page ;
   - la réception de l’email avec le lien de réinitialisation (et les spams).
6. Cliquer sur le lien dans l’email → page « Réinitialiser le mot de passe » → saisir un nouveau mot de passe et valider.

Cet envoi est **synchrone** (pas de queue).

---

## 3. Tester tous les types d’emails (commande Artisan)

Une seule commande envoie des emails de test pour **tous** les types (progression, validation, reset password, rappel reporting, etc.) à une adresse donnée. Les emails sont **toujours envoyés directement** (pas de queue).

```bash
php artisan test:emails votre@email.com
```

Par défaut, si vous ne mettez pas d’email, c’est `moustapha.camara@cieria.com` qui est utilisé :

```bash
php artisan test:emails
```

**Types d’emails envoyés par `test:emails` :**

1. ProgressionUpdatedMail (objectif spécifique)  
2. ProgressionUpdatedMail (objectif stratégique)  
3. ProgressionUpdatedMail (pilier)  
4. ValidationStatusMail (demande)  
5. ValidationStatusMail (approuvée)  
6. ValidationStatusMail (refusée)  
7. ValidationStatusMail (expirée)  
8. ResetPasswordNotification  
9. ReportingReminder  

Vérifier la boîte de réception (et les spams) pour ces 9 emails.

---

## 4. Tester avec des données réelles (optionnel)

Si vous voulez des emails basés sur de vrais objectifs / validations en base :

```bash
php artisan test:emails:real votre@email.com --sync
```

---

## 5. En cas de souci

- **Vider le cache config après modification du .env :**
  ```bash
  php artisan config:clear
  ```

- **Consulter les logs :** `storage/logs/laravel.log`

---

## 6. Ordre recommandé pour tout tester

1. **Config**  
   ```bash
   php artisan config:clear
   ```

2. **SMTP**  
   ```bash
   php artisan test:smtp votre@email.com
   ```

3. **Mot de passe oublié**  
   Dans le navigateur : Login → Mot de passe oublié → saisir l’email → vérifier la réception.

4. **Tous les types d’emails**  
   ```bash
   php artisan test:emails votre@email.com
   ```  
   Puis vérifier la boîte de réception (et les spams) pour les 9 emails.

Si une étape échoue, regarder le message dans le terminal et `storage/logs/laravel.log`.
