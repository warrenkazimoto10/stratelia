# 📝 Comment Créer le Fichier .env

## 🎯 Problème
Le fichier `.env` n'existe pas dans votre projet. C'est normal car ce fichier est souvent ignoré par Git pour des raisons de sécurité.

## ✅ Solution

### Option 1 : Copier depuis .env.example (Recommandé)

1. **Copiez le fichier `.env.example`** :
   ```powershell
   Copy-Item .env.example .env
   ```

   Ou manuellement :
   - Copiez le fichier `.env.example`
   - Renommez-le en `.env`

2. **Générez la clé d'application** :
   ```bash
   php artisan key:generate
   ```

3. **Modifiez les paramètres de base de données** dans le fichier `.env` :
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=stratelia        # ← Modifiez avec votre nom de base
   DB_USERNAME=root             # ← Modifiez avec votre utilisateur
   DB_PASSWORD=                 # ← Modifiez avec votre mot de passe
   ```

### Option 2 : Créer manuellement

Créez un fichier `.env` à la racine du projet avec ce contenu :

```env
APP_NAME=Stratelia
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_TIMEZONE=UTC
APP_URL=http://localhost

APP_LOCALE=fr
APP_FALLBACK_LOCALE=fr
APP_FAKER_LOCALE=fr_FR

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=stratelia
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
SESSION_LIFETIME=120

QUEUE_CONNECTION=database
CACHE_STORE=database
```

Puis générez la clé :
```bash
php artisan key:generate
```

## ⚙️ Configuration de la Base de Données

### Pour MySQL/MariaDB
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=stratelia
DB_USERNAME=root
DB_PASSWORD=votre_mot_de_passe
```

### Pour SQLite (si vous préférez)
```env
DB_CONNECTION=sqlite
DB_DATABASE=/chemin/vers/database/database.sqlite
```

## 🔑 Génération de la Clé d'Application

Après avoir créé le fichier `.env`, vous **DEVEZ** générer la clé d'application :

```bash
php artisan key:generate
```

Cette commande va :
- Générer une clé aléatoire
- L'ajouter automatiquement dans votre fichier `.env`

## ✅ Vérification

Après avoir créé le `.env` et généré la clé, vérifiez que tout fonctionne :

```bash
php artisan config:clear
php artisan config:cache
```

## 📋 Checklist

- [ ] Fichier `.env` créé (copié depuis `.env.example`)
- [ ] Paramètres de base de données modifiés
- [ ] Clé d'application générée (`php artisan key:generate`)
- [ ] Configuration mise à jour (`php artisan config:clear`)

## 🚨 Important

- ⚠️ **Ne commitez JAMAIS** le fichier `.env` dans Git
- ⚠️ Le fichier `.env` contient des informations sensibles (mots de passe, clés)
- ✅ Utilisez `.env.example` comme modèle pour les autres développeurs

## 📍 Emplacement

Le fichier `.env` doit être à la **racine du projet** :
```
stratelia-main/
├── .env          ← ICI
├── app/
├── config/
├── database/
└── ...
```

---

**Une fois le fichier `.env` créé, vous pourrez exécuter les migrations et seeders !**
