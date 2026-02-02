#!/bin/bash

# Script de déploiement pour stratelia-main sur LWS
# Usage: ./deploy.sh

set -e

echo "🚀 Déploiement de stratelia-main..."

# Couleurs pour les messages
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m' # No Color

# Vérifier que nous sommes dans le bon répertoire
if [ ! -f "artisan" ]; then
    echo -e "${RED}❌ Erreur: Ce script doit être exécuté depuis le répertoire racine du projet${NC}"
    exit 1
fi

# Vérifier que .env existe
if [ ! -f ".env" ]; then
    echo -e "${YELLOW}⚠️  Fichier .env non trouvé. Création depuis .env.example...${NC}"
    cp .env.example .env
    echo -e "${YELLOW}⚠️  Veuillez configurer le fichier .env avant de continuer${NC}"
    exit 1
fi

echo -e "${GREEN}📦 Installation des dépendances...${NC}"
composer install --optimize-autoloader --no-dev --no-interaction

echo -e "${GREEN}🔑 Génération de la clé d'application...${NC}"
php artisan key:generate --force

echo -e "${GREEN}📁 Configuration des permissions...${NC}"
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

echo -e "${GREEN}🗄️  Exécution des migrations...${NC}"
php artisan migrate --force

echo -e "${GREEN}⚡ Optimisation de Laravel...${NC}"
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
php artisan optimize

echo -e "${GREEN}✅ Déploiement terminé avec succès!${NC}"
echo -e "${YELLOW}📝 N'oubliez pas de:${NC}"
echo -e "  1. Vérifier la configuration dans .env"
echo -e "  2. Vérifier que AI_ASSISTANT_URL pointe vers le VPS"
echo -e "  3. Tester le widget de chat IA"
