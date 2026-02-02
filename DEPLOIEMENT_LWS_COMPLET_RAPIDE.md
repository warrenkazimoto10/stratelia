# ⚡ Déploiement Rapide - Les deux projets sur LWS

## 🎯 Vue d'ensemble

Déployer **stratelia-main** et **stratelia-ai-assistant** sur le même serveur LWS.

## 📋 Prérequis

- Compte LWS avec accès SSH/FTP
- PHP 8.1+ avec extensions requises
- MySQL/MariaDB
- Composer installé
- **Ollama installé sur LWS** (ou accessible)

## 🚀 Déploiement Express

### 1. Installer Ollama (si nécessaire)

```bash
curl -fsSL https://ollama.com/install.sh | sh
ollama serve
ollama pull mistral
```

### 2. stratelia-main

```bash
cd /chemin/vers/stratelia-main
composer install --optimize-autoloader --no-dev
cp .env.example .env
nano .env  # Configurer
php artisan key:generate
chmod -R 755 storage bootstrap/cache
php artisan migrate --force
php artisan optimize
```

**.env important :**
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://votre-domaine.com
AI_ASSISTANT_URL=https://votre-doma ine.com:8001
# Ou si sous-domaine :
# AI_ASSISTANT_URL=https://ai.votre-domaine.com
```

### 3. stratelia-ai-assistant

```bash
cd /chemin/vers/stratelia-ai-assistant
composer install --optimize-autoloader --no-dev
cp .env.example .env
nano .env  # Configurer
php artisan key:generate
chmod -R 755 storage bootstrap/cache
php artisan optimize
```

**.env important :**
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://votre-domaine.com:8001
# Ou si sous-domaine :
# APP_URL=https://ai.votre-domaine.com
STRATELIA_URL=https://votre-domaine.com
OLLAMA_URL=http://localhost:11434
CORS_ALLOWED_ORIGINS=https://votre-domaine.com
```

### 4. Configuration serveur web

**Option A : Sous-domaine (recommandé)**
- Créer `ai.votre-domaine.com` dans le panneau LWS
- Pointer vers `/chemin/vers/stratelia-ai-assistant/public`
- Activer SSL

**Option B : Port 8001**
- Configurer un VirtualHost sur le port 8001 (si LWS le permet)
- Ou utiliser le panneau LWS pour configurer un port personnalisé

### 5. Tests

```bash
# Ollama
curl http://localhost:11434/api/tags

# stratelia-main
curl https://votre-domaine.com

# stratelia-ai-assistant
curl https://votre-domaine.com:8001/up
# Ou
curl https://ai.votre-domaine.com/up
```

## ✅ Checklist rapide

- [ ] Ollama installé et fonctionnel
- [ ] stratelia-main déployé et accessible
- [ ] stratelia-ai-assistant déployé et accessible
- [ ] Configuration serveur web (sous-domaine ou port)
- [ ] SSL activé
- [ ] Test de communication entre les deux

## 📚 Documentation complète

Voir `DEPLOIEMENT_LWS_COMPLET.md` pour le guide détaillé.
