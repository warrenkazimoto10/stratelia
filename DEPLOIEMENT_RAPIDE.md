# 🚀 Guide de Déploiement Rapide

## Vue d'ensemble

### Option 1 : Déploiement séparé
- **stratelia-main** → LWS (hébergeur web)
- **stratelia-ai-assistant** → VPS Plesk (où Ollama est installé)

### Option 2 : Déploiement sur LWS
- **stratelia-main** et **stratelia-ai-assistant** → LWS (même serveur)

> 📚 **Pour le déploiement sur LWS :** Voir `DEPLOIEMENT_LWS_COMPLET.md`

## ⚡ Déploiement Express

### 1. stratelia-main (LWS)

```bash
# Sur le serveur LWS
cd /chemin/vers/stratelia-main
composer install --optimize-autoloader --no-dev
cp .env.example .env
nano .env  # Configurer avec vos paramètres
php artisan key:generate
chmod -R 755 storage bootstrap/cache
php artisan migrate --force
php artisan optimize
```

**Variables .env importantes :**
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://votre-domaine.com
AI_ASSISTANT_URL=https://vps-votre-domaine.com:8001
```

### 2. stratelia-ai-assistant (VPS)

```bash
# Sur le VPS
cd /var/www/stratelia-ai-assistant
composer install --optimize-autoloader --no-dev
cp .env.example .env
nano .env  # Configurer avec vos paramètres
php artisan key:generate
chmod -R 755 storage bootstrap/cache
php artisan optimize
```

**Variables .env importantes :**
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://vps-votre-domaine.com:8001
STRATELIA_URL=https://votre-domaine.com
DB_STRATELIA_HOST=IP_DU_SERVEUR_LWS
CORS_ALLOWED_ORIGINS=https://votre-domaine.com
OLLAMA_URL=http://localhost:11434
```

### 3. Configuration Nginx (VPS)

```bash
sudo cp nginx-config-example.conf /etc/nginx/sites-available/stratelia-ai-assistant
sudo nano /etc/nginx/sites-available/stratelia-ai-assistant  # Adapter
sudo ln -s /etc/nginx/sites-available/stratelia-ai-assistant /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

### 4. Firewall (VPS)

```bash
sudo firewall-cmd --permanent --add-port=8001/tcp
sudo firewall-cmd --reload
```

### 5. Configuration MySQL (LWS)

```sql
CREATE USER 'stratelia_ai'@'IP_DU_VPS' IDENTIFIED BY 'mot_de_passe';
GRANT SELECT, INSERT, UPDATE, DELETE ON nom_base_stratelia.* TO 'stratelia_ai'@'IP_DU_VPS';
FLUSH PRIVILEGES;
```

## ✅ Tests

1. **stratelia-main** : `https://votre-domaine.com` → Vérifier le widget de chat
2. **stratelia-ai-assistant** : `curl https://vps-votre-domaine.com:8001/up`
3. **Ollama** : `curl http://localhost:11434/api/tags`
4. **Communication** : Envoyer un message via le widget

## 📚 Documentation complète

- Guide complet : `DEPLOIEMENT.md`
- Configuration MySQL : `CONFIGURATION_MYSQL_DISTANT.md`
- Guide LWS : `DEPLOIEMENT_LWS.md`
