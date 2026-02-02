# ✅ Checklist de Déploiement Stratelia

## 🎯 Scénarios

- [ ] **Scénario 1 : Déploiement séparé** (LWS + VPS)
- [ ] **Scénario 2 : Déploiement sur LWS** (les deux sur LWS) ⭐

> 📚 **Guide pour déploiement sur LWS :** `DEPLOIEMENT_LWS_COMPLET.md`

---

## 📦 stratelia-main (LWS)

### Préparation
- [ ] Fichiers transférés sur le serveur LWS
- [ ] Composer installé sur le serveur
- [ ] Accès à la base de données MySQL

### Configuration
- [ ] Fichier `.env` créé et configuré
- [ ] `APP_ENV=production`
- [ ] `APP_DEBUG=false`
- [ ] `APP_URL` configuré (https://votre-domaine.com)
- [ ] `AI_ASSISTANT_URL` configuré (https://vps-votre-domaine.com:8001)
- [ ] Base de données configurée
- [ ] `APP_KEY` généré

### Installation
- [ ] `composer install --optimize-autoloader --no-dev` exécuté
- [ ] Permissions `storage/` et `bootstrap/cache/` configurées (755)
- [ ] Propriétaire `www-data` configuré
- [ ] Migrations exécutées : `php artisan migrate --force`

### Optimisation
- [ ] `php artisan config:cache`
- [ ] `php artisan route:cache`
- [ ] `php artisan view:cache`
- [ ] `php artisan event:cache`
- [ ] `php artisan optimize`

### Tests
- [ ] Application accessible : `https://votre-domaine.com`
- [ ] Widget de chat IA visible
- [ ] Test d'envoi de message : "bonjour"
- [ ] Logs vérifiés : `storage/logs/laravel.log`

---

## 🤖 stratelia-ai-assistant (VPS Plesk)

### Préparation
- [ ] Fichiers transférés sur le VPS
- [ ] Composer installé
- [ ] Ollama installé et fonctionnel
- [ ] Accès SSH root/sudo

### Configuration
- [ ] Fichier `.env` créé et configuré
- [ ] `APP_ENV=production`
- [ ] `APP_DEBUG=false`
- [ ] `APP_URL` configuré (https://vps-votre-domaine.com:8001)
- [ ] `STRATELIA_URL` configuré (https://votre-domaine.com)
- [ ] `DB_STRATELIA_*` configuré (connexion à la base LWS)
- [ ] `CORS_ALLOWED_ORIGINS` configuré
- [ ] `OLLAMA_URL` configuré (http://localhost:11434)
- [ ] `OLLAMA_MODEL` configuré (mistral)
- [ ] `APP_KEY` généré

### Installation
- [ ] `composer install --optimize-autoloader --no-dev` exécuté
- [ ] Permissions `storage/` et `bootstrap/cache/` configurées (755)
- [ ] Propriétaire `www-data` configuré

### Configuration Nginx
- [ ] Fichier de configuration créé dans `/etc/nginx/sites-available/`
- [ ] Lien symbolique créé dans `/etc/nginx/sites-enabled/`
- [ ] Configuration testée : `sudo nginx -t`
- [ ] Nginx rechargé : `sudo systemctl reload nginx`

### Configuration Firewall
- [ ] Port 8001 ouvert : `sudo firewall-cmd --permanent --add-port=8001/tcp`
- [ ] Firewall rechargé : `sudo firewall-cmd --reload`
- [ ] Port vérifié : `sudo firewall-cmd --list-ports`

### Configuration PHP-FPM
- [ ] `max_execution_time = 300` dans `php.ini`
- [ ] `memory_limit = 512M` dans `php.ini`
- [ ] `request_terminate_timeout = 300` dans `pool.d/www.conf`
- [ ] PHP-FPM redémarré : `sudo systemctl restart php8.1-fpm`

### Optimisation
- [ ] `php artisan config:cache`
- [ ] `php artisan route:cache`
- [ ] `php artisan view:cache`
- [ ] `php artisan optimize`

### Tests
- [ ] Ollama fonctionne : `curl http://localhost:11434/api/tags`
- [ ] Application accessible : `curl https://vps-votre-domaine.com:8001/up`
- [ ] Endpoint chat testé : `curl -X POST https://vps-votre-domaine.com:8001/api/ai/chat ...`
- [ ] Logs vérifiés : `storage/logs/laravel.log`

---

## 🔗 Connexion entre les deux projets

### Base de données
- [ ] Utilisateur MySQL créé sur LWS : `stratelia_ai@IP_DU_VPS`
- [ ] Permissions accordées : `GRANT SELECT, INSERT, UPDATE, DELETE`
- [ ] Connexion testée depuis le VPS
- [ ] Variables `DB_STRATELIA_*` configurées dans `.env` du VPS

### CORS
- [ ] `CORS_ALLOWED_ORIGINS` contient l'URL de `stratelia-main`
- [ ] Middleware `EnableCors` actif
- [ ] Test de requête depuis `stratelia-main` vers `stratelia-ai-assistant`

### Communication
- [ ] Widget de chat envoie des requêtes vers le VPS
- [ ] Réponses reçues correctement
- [ ] Pas d'erreur CORS dans la console du navigateur
- [ ] Logs des deux côtés vérifiés

---

## 🔒 Sécurité

### stratelia-main
- [ ] SSL/HTTPS activé
- [ ] `APP_DEBUG=false` en production
- [ ] Permissions fichiers correctes
- [ ] `.env` non accessible publiquement

### stratelia-ai-assistant
- [ ] SSL/HTTPS activé (optionnel pour port 8001)
- [ ] `APP_DEBUG=false` en production
- [ ] Permissions fichiers correctes
- [ ] `.env` non accessible publiquement
- [ ] Firewall configuré (seulement port 8001 ouvert)
- [ ] Utilisateur MySQL avec permissions limitées

---

## 📊 Monitoring

- [ ] Logs Laravel configurés
- [ ] Rotation des logs configurée
- [ ] Monitoring des erreurs 500
- [ ] Vérification de la disponibilité Ollama

---

## 🆘 En cas de problème

1. **Vérifier les logs :**
   - `storage/logs/laravel.log` (les deux projets)
   - `/var/log/nginx/error.log` (VPS)
   - `journalctl -u ollama` (VPS)

2. **Tester les connexions :**
   - MySQL : `mysql -h IP -u user -p database`
   - Ollama : `curl http://localhost:11434/api/tags`
   - Application : `curl https://url/up`

3. **Vérifier les configurations :**
   - `.env` des deux projets
   - Nginx
   - Firewall
   - PHP-FPM

---

## 📞 Support

Documentation complète :
- `DEPLOIEMENT.md` : Guide complet
- `DEPLOIEMENT_RAPIDE.md` : Guide express
- `CONFIGURATION_MYSQL_DISTANT.md` : Configuration MySQL
- `DEPLOIEMENT_LWS.md` : Guide spécifique LWS
