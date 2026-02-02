# 📚 Documentation API PHP Pure - Stratelia

## 🚀 Introduction

Cette API PHP pure permet de récupérer les informations hiérarchiques des sous-actions dans le système Stratelia. Elle remonte toute la chaîne parentale depuis une sous-action jusqu'au pilier parent.

## ⚡ Démarrage Rapide

### Installation

1. **Cloner le repository**
```bash
git clone https://github.com/votre-username/stratelia-api-php-pure.git
cd stratelia-api-php-pure
```

2. **Configuration de la base de données**
```bash
cp config/database.example.php config/database.php
# Modifiez config/database.php avec vos paramètres
```

3. **Test de l'API**
Ouvrez `test_api_php_pure.html` dans votre navigateur

## 📋 Endpoints

### Liste des Sous-Actions
```
GET /api/sous-actions?per_page=10&page=1
```

### Hiérarchie d'une Sous-Action
```
GET /api/sous-actions/hierarchy?code=SA001
GET /api/sous-actions/hierarchy?id=1
```

## 💡 Exemples d'Utilisation

### JavaScript
```javascript
// Récupérer la hiérarchie
fetch('/api/sous-actions/hierarchy?code=SA001')
  .then(response => response.json())
  .then(data => console.log(data));
```

### cURL
```bash
curl -X GET "http://votre-domaine.com/api/sous-actions/hierarchy?code=SA001"
```

## 🛠️ Configuration

### Base de Données
Modifiez `config/database.php` :
```php
return [
    'host' => 'localhost',
    'database' => 'votre_base',
    'username' => 'votre_user',
    'password' => 'votre_pass',
    // ...
];
```

### Serveur Web
- **Apache** : Le fichier `.htaccess` gère les redirections
- **Nginx** : Configuration disponible dans le README

## 📊 Structure des Données

L'API retourne une hiérarchie complète :
```
Pilier → Objectif Stratégique → Objectif Spécifique → Action → Sous-Action
```

## 🔧 Développement

### Prérequis
- PHP 7.4+
- PDO MySQL
- Serveur web

### Structure
```
api/           # Endpoints API
config/        # Configuration
includes/      # Classes utilitaires
docs/          # Documentation
```

## 📞 Support

- 📧 Issues : [GitHub Issues](https://github.com/votre-username/stratelia-api-php-pure/issues)
- 📖 Documentation : [GitHub Wiki](https://github.com/votre-username/stratelia-api-php-pure/wiki)
- 🐛 Bugs : [Rapporter un bug](https://github.com/votre-username/stratelia-api-php-pure/issues/new?template=bug_report.md)

## 📄 Licence

MIT License - Voir [LICENSE](LICENSE) pour plus de détails.

---

**Développé avec ❤️ pour Stratelia**
