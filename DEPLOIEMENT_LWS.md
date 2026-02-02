# Guide de Déploiement - stratelia-main sur LWS

## 📋 Prérequis

- Compte LWS avec accès SSH/FTP
- PHP 8.1+ avec extensions requises
- MySQL/MariaDB
- Composer installé
- Accès à la base de données

## 🚀 Étapes de déploiement

### 1. Préparer le projet localement

```bash
cd stratelia-main

# Installer les dépendances de production
composer install --optimize-autoloader --no-dev

# Créer .env
cp .env.example .env
```

### 2. Configurer .env

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://votre-domaine.com

# Base de données
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nom_de_votre_base
DB_USERNAME=votre_utilisateur_db
DB_PASSWORD=votre_mot_de_passe_db

# Base de données stratelia
DB_STRATELIA_HOST=127.0.0.1
DB_STRATELIA_PORT=3306
DB_STRATELIA_DATABASE=nom_base_stratelia
DB_STRATELIA_USERNAME=utilisateur_stratelia
DB_STRATELIA_PASSWORD=mot_de_passe_stratelia

# URL de l'assistant IA (sur VPS)
AI_ASSISTANT_URL=https://vps-votre-domaine.com:8001
```

### 3. Transférer les fichiers

**Via FTP/SFTP :**
- Transférer tous les fichiers sauf :
  - `node_modules/`
  - `.git/`
  - `.env.example`
  - `storage/logs/*.log`

**Via Git (si disponible) :**
```bash
# Sur le serveur LWS
git clone https://github.com/votre-repo/stratelia-main.git
cd stratelia-main
composer install --optimize-autoloader --no-dev
```

### 4. Configurer les permissions

```bash
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### 5. Générer la clé

```bash
php artisan key:generate
```

### 6. Exécuter les migrations

```bash
php artisan migrate --force
```

### 7. Optimiser

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
php artisan optimize
```

### 8. Configurer le serveur web

**Apache :** Vérifier que `mod_rewrite` est activé et que DocumentRoot pointe vers `/public`

**Nginx :** Voir la configuration dans `DEPLOIEMENT.md`

## ✅ Vérifications

- [ ] Application accessible : `https://votre-domaine.com`
- [ ] Widget de chat IA visible
- [ ] Test du chat : Envoyer "bonjour"
- [ ] Logs vérifiés : `storage/logs/laravel.log`
