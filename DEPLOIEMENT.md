# Guide de Déploiement Stratelia

Ce guide explique comment déployer les deux projets Stratelia.

## 🎯 Scénarios de déploiement

### Scénario 1 : Déploiement séparé (recommandé pour production)
- **stratelia-main** : Déployé sur LWS (hébergeur web)
- **stratelia-ai-assistant** : Déployé sur VPS Plesk (où Ollama est installé)

### Scénario 2 : Déploiement sur le même serveur LWS
- **stratelia-main** et **stratelia-ai-assistant** : Déployés sur LWS

> 📚 **Guides détaillés :**
> - **Déploiement séparé :**
>   - Pour LWS : Voir `DEPLOIEMENT_LWS.md`
>   - Pour VPS : Voir `DEPLOIEMENT_VPS.md` dans le projet `stratelia-ai-assistant`
> - **Déploiement sur LWS :** Voir `DEPLOIEMENT_LWS_COMPLET.md` ⭐

---

## 📦 Partie 1 : Déploiement de stratelia-main sur LWS

### Prérequis
- Compte LWS avec accès SSH/FTP
- PHP 8.1+ avec extensions : mbstring, xml, curl, zip, gd, pdo_mysql
- MySQL/MariaDB
- Composer installé
- Accès à la base de données

### Étapes de déploiement

#### 1. Préparer le projet localement

```bash
cd stratelia-main

# Installer les dépendances
composer install --optimize-autoloader --no-dev

# Créer le fichier .env de production
cp .env.example .env
```

#### 2. Configurer le fichier .env pour LWS

```env
APP_NAME=Stratelia
APP_ENV=production
APP_KEY=base64:VOTRE_CLE_GENEREE
APP_DEBUG=false
APP_URL=https://votre-domaine.com

LOG_CHANNEL=stack
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nom_de_votre_base
DB_USERNAME=votre_utilisateur_db
DB_PASSWORD=votre_mot_de_passe_db

# Connexion à la base de données stratelia (si différente)
DB_STRATELIA_HOST=127.0.0.1
DB_STRATELIA_PORT=3306
DB_STRATELIA_DATABASE=nom_base_stratelia
DB_STRATELIA_USERNAME=utilisateur_stratelia
DB_STRATELIA_PASSWORD=mot_de_passe_stratelia

# URL de l'assistant IA (sur le VPS)
AI_ASSISTANT_URL=https://vps-votre-domaine.com:8001

# Mail (selon configuration LWS)
MAIL_MAILER=smtp
MAIL_HOST=smtp.lws.fr
MAIL_PORT=587
MAIL_USERNAME=votre_email@domaine.com
MAIL_PASSWORD=votre_mot_de_passe
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@votre-domaine.com
MAIL_FROM_NAME="${APP_NAME}"

# Cache et sessions
CACHE_DRIVER=file
SESSION_DRIVER=file
QUEUE_CONNECTION=sync
```

#### 3. Générer la clé d'application

```bash
php artisan key:generate
```

#### 4. Transférer les fichiers sur LWS

**Option A : Via FTP/SFTP**
- Transférer tous les fichiers sauf :
  - `node_modules/`
  - `.git/`
  - `.env.example`
  - `storage/logs/*.log`
  - `storage/framework/cache/*`
  - `storage/framework/sessions/*`
  - `storage/framework/views/*`

**Option B : Via Git (recommandé)**
```bash
# Sur le serveur LWS
git clone https://github.com/votre-repo/stratelia-main.git
cd stratelia-main
composer install --optimize-autoloader --no-dev
```

#### 5. Configurer les permissions

```bash
# Sur le serveur LWS
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

#### 6. Exécuter les migrations

```bash
php artisan migrate --force
```

#### 7. Optimiser Laravel

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
```

#### 8. Configurer le serveur web (Apache/Nginx)

**Apache (.htaccess déjà présent)**
- S'assurer que `mod_rewrite` est activé
- DocumentRoot doit pointer vers `/public`

**Nginx (si utilisé)**
```nginx
server {
    listen 80;
    server_name votre-domaine.com;
    root /chemin/vers/stratelia-main/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

---

## 🚀 Partie 2 : Déploiement de stratelia-ai-assistant sur VPS Plesk

### Prérequis
- VPS avec Plesk installé
- Ollama installé et fonctionnel (sur le port 11434)
- PHP 8.1+ avec extensions
- MySQL/MariaDB
- Composer
- Accès SSH root ou sudo

### Étapes de déploiement

#### 1. Préparer le projet localement

```bash
cd stratelia-ai-assistant

# Installer les dépendances
composer install --optimize-autoloader --no-dev

# Créer le fichier .env de production
cp .env.example .env
```

#### 2. Configurer le fichier .env pour VPS

```env
APP_NAME=Stratelia AI Assistant
APP_ENV=production
APP_KEY=base64:VOTRE_CLE_GENEREE
APP_DEBUG=false
APP_URL=https://vps-votre-domaine.com:8001

LOG_CHANNEL=stack
LOG_LEVEL=error

# Connexion à la base de données stratelia (même base que stratelia-main)
DB_CONNECTION=mysql
DB_HOST=IP_DU_SERVEUR_LWS_OU_HOSTNAME
DB_PORT=3306
DB_DATABASE=nom_base_stratelia
DB_USERNAME=utilisateur_stratelia
DB_PASSWORD=mot_de_passe_stratelia

# Connexion spécifique pour la base stratelia
DB_STRATELIA_HOST=IP_DU_SERVEUR_LWS_OU_HOSTNAME
DB_STRATELIA_PORT=3306
DB_STRATELIA_DATABASE=nom_base_stratelia
DB_STRATELIA_USERNAME=utilisateur_stratelia
DB_STRATELIA_PASSWORD=mot_de_passe_stratelia

# URL de l'application principale (sur LWS)
STRATELIA_URL=https://votre-domaine.com

# Configuration Ollama
OLLAMA_URL=http://localhost:11434
OLLAMA_MODEL=mistral
OLLAMA_TIMEOUT=120

# CORS - Autoriser les requêtes depuis stratelia-main
CORS_ALLOWED_ORIGINS=https://votre-domaine.com,http://localhost:8000
```

#### 3. Transférer les fichiers sur le VPS

**Via SSH/SCP :**
```bash
# Depuis votre machine locale
scp -r stratelia-ai-assistant root@vps-ip:/var/www/

# Ou via Git
ssh root@vps-ip
cd /var/www
git clone https://github.com/votre-repo/stratelia-ai-assistant.git
cd stratelia-ai-assistant
composer install --optimize-autoloader --no-dev
```

#### 4. Configurer les permissions

```bash
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

#### 5. Générer la clé d'application

```bash
php artisan key:generate
```

#### 6. Optimiser Laravel

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

#### 7. Configurer Nginx pour le port 8001

Créer un fichier de configuration Nginx :

```bash
sudo nano /etc/nginx/sites-available/stratelia-ai-assistant
```

Contenu :
```nginx
server {
    listen 8001;
    server_name vps-votre-domaine.com;
    root /var/www/stratelia-ai-assistant/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_read_timeout 300;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Activer la configuration :
```bash
sudo ln -s /etc/nginx/sites-available/stratelia-ai-assistant /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

#### 8. Configurer le firewall (firewalld)

```bash
# Autoriser le port 8001
sudo firewall-cmd --permanent --add-port=8001/tcp
sudo firewall-cmd --reload

# Vérifier
sudo firewall-cmd --list-ports
```

#### 9. Configurer PHP-FPM pour les timeouts longs

```bash
sudo nano /etc/php/8.1/fpm/php.ini
```

Modifier :
```ini
max_execution_time = 300
memory_limit = 512M
```

```bash
sudo nano /etc/php/8.1/fpm/pool.d/www.conf
```

Ajouter/modifier :
```ini
request_terminate_timeout = 300
```

Redémarrer PHP-FPM :
```bash
sudo systemctl restart php8.1-fpm
```

#### 10. Vérifier qu'Ollama fonctionne

```bash
# Tester Ollama
curl http://localhost:11434/api/tags

# Vérifier que le modèle est disponible
curl http://localhost:11434/api/show -d '{"name": "mistral"}'
```

---

## 🔗 Partie 3 : Configuration de la connexion entre les deux projets

### 1. Configuration de la base de données

**Option A : Base de données partagée (recommandé)**
- La base de données `stratelia` est accessible depuis les deux serveurs
- Configurer les permissions MySQL pour autoriser l'accès distant depuis le VPS

> 📚 **Guide détaillé :** Voir `CONFIGURATION_MYSQL_DISTANT.md`

**Sur le serveur LWS (MySQL) :**
```sql
-- Créer un utilisateur pour l'accès distant
CREATE USER 'stratelia_ai'@'IP_DU_VPS' IDENTIFIED BY 'mot_de_passe_securise';
GRANT SELECT, INSERT, UPDATE, DELETE ON nom_base_stratelia.* TO 'stratelia_ai'@'IP_DU_VPS';
FLUSH PRIVILEGES;
```

**Option B : Réplication ou API**
- Utiliser l'API CRUD de `stratelia-main` pour les opérations
- Nécessite une authentification API (tokens)

**Option C : Tunnel SSH (Plus sécurisé)**
- Créer un tunnel SSH pour accéder à MySQL sans ouvrir le port 3306
- Voir `CONFIGURATION_MYSQL_DISTANT.md` pour les détails

### 2. Configuration CORS

Le middleware CORS dans `stratelia-ai-assistant` doit autoriser les requêtes depuis `stratelia-main`.

Vérifier dans `app/Http/Middleware/EnableCors.php` :
```php
// S'assurer que l'origine de stratelia-main est autorisée
$allowedOrigins = [
    'https://votre-domaine.com',
    'http://localhost:8000', // Pour développement
];
```

### 3. Test de la connexion

**Depuis stratelia-main :**
```bash
# Tester la connexion à l'assistant IA
curl -X POST https://vps-votre-domaine.com:8001/api/ai/chat \
  -H "Content-Type: application/json" \
  -H "Origin: https://votre-domaine.com" \
  -d '{"message": "test", "user_id": 1}'
```

---

## 🔒 Partie 4 : Sécurité et Optimisations

### 1. Sécuriser l'assistant IA

**Créer un middleware d'authentification API (optionnel mais recommandé) :**

```php
// app/Http/Middleware/ApiAuth.php
public function handle($request, Closure $next)
{
    $apiKey = $request->header('X-API-Key');
    $validKey = env('API_SECRET_KEY');
    
    if ($apiKey !== $validKey) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }
    
    return $next($request);
}
```

Ajouter dans `.env` de `stratelia-ai-assistant` :
```env
API_SECRET_KEY=votre_cle_secrete_tres_longue_et_aleatoire
```

Ajouter dans `.env` de `stratelia-main` :
```env
AI_ASSISTANT_API_KEY=votre_cle_secrete_tres_longue_et_aleatoire
```

### 2. SSL/HTTPS

**Pour stratelia-main (LWS) :**
- Activer SSL via le panneau LWS
- Utiliser Let's Encrypt (gratuit)

**Pour stratelia-ai-assistant (VPS) :**
```bash
# Installer Certbot
sudo apt install certbot python3-certbot-nginx

# Obtenir un certificat
sudo certbot --nginx -d vps-votre-domaine.com
```

### 3. Optimisations Laravel

**stratelia-main :**
```bash
php artisan optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

**stratelia-ai-assistant :**
```bash
php artisan optimize
php artisan config:cache
php artisan route:cache
```

### 4. Monitoring et logs

**Configurer la rotation des logs :**
```bash
# Sur les deux serveurs
sudo nano /etc/logrotate.d/stratelia
```

Contenu :
```
/var/www/stratelia-main/storage/logs/*.log {
    daily
    rotate 14
    compress
    delaycompress
    notifempty
    create 0640 www-data www-data
    sharedscripts
}
```

---

## 🧪 Partie 5 : Tests de déploiement

### 1. Test de stratelia-main

1. Accéder à `https://votre-domaine.com`
2. Vérifier que le widget de chat IA apparaît
3. Tester une requête simple : "bonjour"
4. Vérifier les logs : `storage/logs/laravel.log`

### 2. Test de stratelia-ai-assistant

1. Tester l'endpoint de santé :
```bash
curl https://vps-votre-domaine.com:8001/api/ai/chat \
  -X POST \
  -H "Content-Type: application/json" \
  -H "Origin: https://votre-domaine.com" \
  -d '{"message": "bonjour", "user_id": 1}'
```

2. Vérifier les logs : `storage/logs/laravel.log`

### 3. Test de la connexion entre les deux

1. Depuis `stratelia-main`, envoyer un message via le widget
2. Vérifier que la requête arrive sur `stratelia-ai-assistant`
3. Vérifier que la réponse revient correctement
4. Vérifier les logs des deux côtés

---

## 🔧 Partie 6 : Dépannage

### Problèmes courants

#### 1. Erreur CORS
**Symptôme :** `Access-Control-Allow-Origin header is missing`

**Solution :**
- Vérifier que `CORS_ALLOWED_ORIGINS` dans `.env` de `stratelia-ai-assistant` contient l'URL de `stratelia-main`
- Vérifier que le middleware `EnableCors` est bien enregistré dans `bootstrap/app.php`

#### 2. Timeout Ollama
**Symptôme :** `cURL error 28: Operation timed out`

**Solution :**
- Vérifier qu'Ollama fonctionne : `curl http://localhost:11434/api/tags`
- Augmenter `OLLAMA_TIMEOUT` dans `.env`
- Vérifier les ressources du serveur (RAM, CPU)

#### 3. Erreur de connexion à la base de données
**Symptôme :** `SQLSTATE[HY000] [2002] Connection refused`

**Solution :**
- Vérifier que MySQL autorise les connexions distantes
- Vérifier le firewall
- Vérifier les credentials dans `.env`

#### 4. Erreur 500 sur l'assistant IA
**Symptôme :** `500 Internal Server Error`

**Solution :**
- Vérifier les logs : `storage/logs/laravel.log`
- Vérifier les permissions : `chmod -R 755 storage`
- Vérifier que PHP-FPM fonctionne : `sudo systemctl status php8.1-fpm`

---

## 📝 Checklist de déploiement

### stratelia-main (LWS)
- [ ] Fichiers transférés
- [ ] `.env` configuré
- [ ] `APP_KEY` généré
- [ ] Permissions `storage/` et `bootstrap/cache/` correctes
- [ ] Migrations exécutées
- [ ] Cache optimisé
- [ ] SSL/HTTPS activé
- [ ] `AI_ASSISTANT_URL` pointant vers le VPS
- [ ] Test du widget de chat

### stratelia-ai-assistant (VPS)
- [ ] Fichiers transférés
- [ ] `.env` configuré
- [ ] `APP_KEY` généré
- [ ] Permissions `storage/` et `bootstrap/cache/` correctes
- [ ] Nginx configuré sur le port 8001
- [ ] Firewall ouvert pour le port 8001
- [ ] PHP-FPM configuré avec timeout élevé
- [ ] Ollama fonctionnel et accessible
- [ ] `STRATELIA_URL` pointant vers LWS
- [ ] `CORS_ALLOWED_ORIGINS` configuré
- [ ] Connexion à la base de données testée
- [ ] Test de l'endpoint `/api/ai/chat`

### Connexion entre les deux
- [ ] Base de données accessible depuis le VPS
- [ ] CORS configuré correctement
- [ ] Test de communication réussi
- [ ] Logs vérifiés des deux côtés

---

## 🚀 Commandes utiles

### Sur stratelia-main (LWS)
```bash
# Vider le cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Optimiser
php artisan optimize

# Vérifier les logs
tail -f storage/logs/laravel.log
```

### Sur stratelia-ai-assistant (VPS)
```bash
# Vider le cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# Optimiser
php artisan optimize

# Vérifier les logs
tail -f storage/logs/laravel.log

# Vérifier Ollama
curl http://localhost:11434/api/tags

# Redémarrer Nginx
sudo systemctl restart nginx

# Redémarrer PHP-FPM
sudo systemctl restart php8.1-fpm
```

---

## 📞 Support

En cas de problème, vérifier :
1. Les logs Laravel : `storage/logs/laravel.log`
2. Les logs Nginx : `/var/log/nginx/error.log`
3. Les logs PHP-FPM : `/var/log/php8.1-fpm.log`
4. Les logs Ollama : `journalctl -u ollama`
