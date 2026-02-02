# Guide de Déploiement - Les deux projets sur LWS

Ce guide explique comment déployer **stratelia-main** et **stratelia-ai-assistant** sur le même serveur LWS.

## 📋 Prérequis

- Compte LWS avec accès SSH/FTP
- PHP 8.1+ avec extensions : mbstring, xml, curl, zip, gd, pdo_mysql
- MySQL/MariaDB
- Composer installé
- Accès à la base de données
- **Ollama installé sur LWS** (ou accessible depuis LWS)

## 🏗️ Architecture

```
LWS Serveur
├── stratelia-main/          → https://votre-domaine.com
└── stratelia-ai-assistant/  → https://votre-domaine.com:8001
                                ou
                                https://ai.votre-domaine.com
```

## 🚀 Étapes de déploiement

### 1. Installer Ollama sur LWS (si nécessaire)

Si Ollama n'est pas encore installé :

```bash
# Se connecter au serveur LWS via SSH
ssh utilisateur@lws-ip

# Installer Ollama
curl -fsSL https://ollama.com/install.sh | sh

# Démarrer Ollama
ollama serve

# Télécharger le modèle Mistral
ollama pull mistral

# Vérifier l'installation
curl http://localhost:11434/api/tags
```

> **Note :** Si vous n'avez pas accès SSH root, contactez le support LWS pour installer Ollama.

### 2. Déployer stratelia-main

#### 2.1. Préparer le projet

```bash
cd /chemin/vers/votre/site
# Ou créer un nouveau répertoire
mkdir -p stratelia-main
cd stratelia-main
```

#### 2.2. Transférer les fichiers

**Via FTP/SFTP :**
- Transférer tous les fichiers de `stratelia-main` sauf :
  - `node_modules/`
  - `.git/`
  - `.env.example`
  - `storage/logs/*.log`

**Via Git (si disponible) :**
```bash
git clone https://github.com/votre-repo/stratelia-main.git .
```

#### 2.3. Installer les dépendances

```bash
composer install --optimize-autoloader --no-dev
```

#### 2.4. Configurer .env

```bash
cp .env.example .env
nano .env
```

Configuration :
```env
APP_NAME=Stratelia
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://votre-domaine.com

LOG_CHANNEL=stack
LOG_LEVEL=error

# Base de données principale
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nom_de_votre_base
DB_USERNAME=votre_utilisateur_db
DB_PASSWORD=votre_mot_de_passe_db

# Base de données stratelia (peut être la même)
DB_STRATELIA_HOST=127.0.0.1
DB_STRATELIA_PORT=3306
DB_STRATELIA_DATABASE=nom_base_stratelia
DB_STRATELIA_USERNAME=utilisateur_stratelia
DB_STRATELIA_PASSWORD=mot_de_passe_stratelia

# URL de l'assistant IA (sur le même serveur)
AI_ASSISTANT_URL=https://votre-domaine.com:8001
# Ou si sous-domaine :
# AI_ASSISTANT_URL=https://ai.votre-domaine.com

# Mail
MAIL_MAILER=smtp
MAIL_HOST=smtp.lws.fr
MAIL_PORT=587
MAIL_USERNAME=votre_email@domaine.com
MAIL_PASSWORD=votre_mot_de_passe
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@votre-domaine.com
MAIL_FROM_NAME="${APP_NAME}"

# Cache
CACHE_DRIVER=file
SESSION_DRIVER=file
QUEUE_CONNECTION=sync
```

#### 2.5. Configuration et optimisation

```bash
php artisan key:generate
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
php artisan optimize
```

---

### 3. Déployer stratelia-ai-assistant

#### 3.1. Préparer le projet

```bash
# Créer un répertoire séparé
mkdir -p /chemin/vers/stratelia-ai-assistant
cd /chemin/vers/stratelia-ai-assistant
```

#### 3.2. Transférer les fichiers

**Via FTP/SFTP :**
- Transférer tous les fichiers de `stratelia-ai-assistant`

**Via Git :**
```bash
git clone https://github.com/votre-repo/stratelia-ai-assistant.git .
```

#### 3.3. Installer les dépendances

```bash
composer install --optimize-autoloader --no-dev
```

#### 3.4. Configurer .env

```bash
cp .env.example .env
nano .env
```

Configuration :
```env
APP_NAME="Stratelia AI Assistant"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://votre-domaine.com:8001
# Ou si sous-domaine :
# APP_URL=https://ai.votre-domaine.com

LOG_CHANNEL=stack
LOG_LEVEL=error

# Base de données stratelia (même base que stratelia-main)
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nom_base_stratelia
DB_USERNAME=utilisateur_stratelia
DB_PASSWORD=mot_de_passe_stratelia

# Connexion spécifique pour la base stratelia
DB_STRATELIA_HOST=127.0.0.1
DB_STRATELIA_PORT=3306
DB_STRATELIA_DATABASE=nom_base_stratelia
DB_STRATELIA_USERNAME=utilisateur_stratelia
DB_STRATELIA_PASSWORD=mot_de_passe_stratelia

# URL de l'application principale
STRATELIA_URL=https://votre-domaine.com

# Configuration Ollama (sur le même serveur)
OLLAMA_URL=http://localhost:11434
OLLAMA_MODEL=mistral
OLLAMA_TIMEOUT=120

# CORS - Autoriser les requêtes depuis stratelia-main
CORS_ALLOWED_ORIGINS=https://votre-domaine.com,http://localhost:8000

# Cache
CACHE_DRIVER=file
SESSION_DRIVER=file
QUEUE_CONNECTION=sync
```

#### 3.5. Configuration et optimisation

```bash
php artisan key:generate
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

---

### 4. Configuration du serveur web

#### Option A : Apache (LWS standard)

**Pour stratelia-main :**
- DocumentRoot doit pointer vers `/chemin/vers/stratelia-main/public`
- Vérifier que `mod_rewrite` est activé
- Le `.htaccess` est déjà présent dans `public/`

**Pour stratelia-ai-assistant :**

Créer un VirtualHost pour le port 8001 ou un sous-domaine.

**Via sous-domaine (recommandé) :**

Créer `ai.votre-domaine.com` dans le panneau LWS et pointer vers `/chemin/vers/stratelia-ai-assistant/public`

**Via port 8001 :**

Si LWS permet la configuration de ports personnalisés, créer un VirtualHost :

```apache
<VirtualHost *:8001>
    ServerName votre-domaine.com
    DocumentRoot /chemin/vers/stratelia-ai-assistant/public

    <Directory /chemin/vers/stratelia-ai-assistant/public>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/stratelia-ai-error.log
    CustomLog ${APACHE_LOG_DIR}/stratelia-ai-access.log combined
</VirtualHost>
```

#### Option B : Nginx (si disponible)

**Configuration pour stratelia-main :**

```nginx
server {
    listen 80;
    server_name votre-domaine.com;
    root /chemin/vers/stratelia-main/public;

    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

**Configuration pour stratelia-ai-assistant (port 8001) :**

```nginx
server {
    listen 8001;
    server_name votre-domaine.com;
    root /chemin/vers/stratelia-ai-assistant/public;

    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_read_timeout 300;
    }

    client_max_body_size 10M;
}
```

**Ou via sous-domaine :**

```nginx
server {
    listen 80;
    server_name ai.votre-domaine.com;
    root /chemin/vers/stratelia-ai-assistant/public;

    # ... même configuration que ci-dessus
}
```

---

### 5. Configuration PHP-FPM (si nécessaire)

Si les requêtes Ollama prennent du temps, augmenter les timeouts :

```bash
# Trouver le fichier de configuration PHP-FPM
# Généralement dans /etc/php/8.1/fpm/php.ini ou via le panneau LWS

# Modifier dans php.ini
max_execution_time = 300
memory_limit = 512M

# Modifier dans pool.d/www.conf (si accessible)
request_terminate_timeout = 300
```

> **Note :** Sur LWS, ces paramètres peuvent être modifiés via le panneau d'administration.

---

### 6. Configuration du firewall (si accessible)

Si vous avez accès au firewall :

```bash
# Autoriser le port 8001 (si utilisé)
sudo firewall-cmd --permanent --add-port=8001/tcp
sudo firewall-cmd --reload
```

> **Note :** Si vous utilisez un sous-domaine, le port 80/443 suffit.

---

### 7. Vérifications

#### 7.1. Tester Ollama

```bash
curl http://localhost:11434/api/tags
```

#### 7.2. Tester stratelia-main

```bash
curl https://votre-domaine.com
# Vérifier que le widget de chat est visible
```

#### 7.3. Tester stratelia-ai-assistant

```bash
# Si port 8001
curl https://votre-domaine.com:8001/up

# Si sous-domaine
curl https://ai.votre-domaine.com/up
```

#### 7.4. Tester la communication

1. Ouvrir `https://votre-domaine.com`
2. Cliquer sur le widget de chat
3. Envoyer un message : "bonjour"
4. Vérifier la réponse

---

## 🔧 Configuration alternative : Sous-domaine

Si vous préférez utiliser un sous-domaine au lieu d'un port :

### 1. Créer le sous-domaine dans LWS

- Créer `ai.votre-domaine.com` dans le panneau LWS
- Pointer vers `/chemin/vers/stratelia-ai-assistant/public`

### 2. Modifier .env de stratelia-main

```env
AI_ASSISTANT_URL=https://ai.votre-domaine.com
```

### 3. Modifier .env de stratelia-ai-assistant

```env
APP_URL=https://ai.votre-domaine.com
CORS_ALLOWED_ORIGINS=https://votre-domaine.com,https://ai.votre-domaine.com
```

### 4. Configurer SSL

Activer SSL pour le sous-domaine via Let's Encrypt dans le panneau LWS.

---

## ✅ Checklist de déploiement

### Ollama
- [ ] Ollama installé sur LWS
- [ ] Modèle Mistral téléchargé
- [ ] Ollama fonctionne : `curl http://localhost:11434/api/tags`

### stratelia-main
- [ ] Fichiers transférés
- [ ] `.env` configuré
- [ ] `APP_KEY` généré
- [ ] Permissions configurées
- [ ] Migrations exécutées
- [ ] Cache optimisé
- [ ] Application accessible : `https://votre-domaine.com`

### stratelia-ai-assistant
- [ ] Fichiers transférés
- [ ] `.env` configuré
- [ ] `APP_KEY` généré
- [ ] Permissions configurées
- [ ] Cache optimisé
- [ ] Application accessible : `https://votre-domaine.com:8001` ou `https://ai.votre-domaine.com`

### Configuration serveur
- [ ] VirtualHost/sous-domaine configuré pour stratelia-ai-assistant
- [ ] Port 8001 ouvert (si utilisé)
- [ ] SSL activé pour les deux applications
- [ ] PHP-FPM configuré avec timeouts élevés

### Communication
- [ ] Widget de chat visible sur stratelia-main
- [ ] Test d'envoi de message réussi
- [ ] Pas d'erreur CORS
- [ ] Logs vérifiés des deux côtés

---

## 🆘 Dépannage

### Ollama ne répond pas

```bash
# Vérifier qu'Ollama est en cours d'exécution
ps aux | grep ollama

# Redémarrer Ollama
ollama serve

# Vérifier les logs
journalctl -u ollama
```

### Erreur CORS

- Vérifier que `CORS_ALLOWED_ORIGINS` dans `stratelia-ai-assistant/.env` contient l'URL de `stratelia-main`
- Vérifier que les deux applications utilisent le même protocole (http vs https)

### Timeout Ollama

- Augmenter `OLLAMA_TIMEOUT` dans `.env` de `stratelia-ai-assistant`
- Augmenter `max_execution_time` dans PHP-FPM
- Vérifier les ressources serveur (RAM, CPU)

### Port 8001 non accessible

- Vérifier le firewall
- Vérifier que le serveur web écoute sur le port 8001
- Utiliser un sous-domaine à la place

---

## 📝 Notes importantes

1. **Performance :** Les deux applications sur le même serveur partagent les ressources. Surveillez l'utilisation CPU/RAM.

2. **Ollama :** Ollama peut être gourmand en ressources. Assurez-vous que le serveur LWS a suffisamment de RAM (minimum 4GB recommandé).

3. **Sécurité :** Utilisez HTTPS pour les deux applications en production.

4. **Backup :** Configurez des sauvegardes régulières des deux projets et de la base de données.

---

## 🚀 Commandes utiles

### Redémarrer les services

```bash
# Redémarrer Ollama
systemctl restart ollama

# Redémarrer PHP-FPM
systemctl restart php8.1-fpm

# Redémarrer Apache/Nginx
systemctl restart apache2
# ou
systemctl restart nginx
```

### Vérifier les logs

```bash
# stratelia-main
tail -f /chemin/vers/stratelia-main/storage/logs/laravel.log

# stratelia-ai-assistant
tail -f /chemin/vers/stratelia-ai-assistant/storage/logs/laravel.log

# Ollama
journalctl -u ollama -f
```

### Optimiser après mise à jour

```bash
# stratelia-main
cd /chemin/vers/stratelia-main
php artisan optimize

# stratelia-ai-assistant
cd /chemin/vers/stratelia-ai-assistant
php artisan optimize
```
