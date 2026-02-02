# API PHP Pure - Sous-Actions Stratelia

## 🚀 Description
API PHP pure (sans framework) pour récupérer les informations hiérarchiques des sous-actions dans le système Stratelia. Cette API permet de remonter toute la chaîne hiérarchique depuis une sous-action jusqu'au pilier parent.

## ✨ Fonctionnalités

- 🔍 **Recherche par code ou ID** - Trouvez une sous-action par son code ou son identifiant
- 📊 **Hiérarchie complète** - Remonte toute la chaîne parentale (Action → Objectif Spécifique → Objectif Stratégique → Pilier)
- 📋 **Liste paginée** - Récupérez toutes les sous-actions avec pagination
- 🛡️ **Sécurisé** - Utilisation de PDO avec requêtes préparées
- ⚡ **Léger** - Pas de framework, juste PHP et PDO
- 🌐 **CORS activé** - Pour les requêtes cross-origin

## 📁 Structure du Projet

```
├── api/
│   ├── index.php              # Point d'entrée principal
│   ├── sous-actions.php       # Logique de l'API des sous-actions
│   └── .htaccess             # Configuration Apache
├── config/
│   └── database.php          # Configuration de la base de données
├── includes/
│   └── Database.php          # Classe de connexion PDO
├── test_api_php_pure.html    # Interface de test
└── README.md                 # Documentation
```

## 🚀 Installation Rapide

### 1. Cloner le Repository
```bash
git clone https://github.com/votre-username/stratelia-api-php-pure.git
cd stratelia-api-php-pure
```

### 2. Configuration de la Base de Données
Modifiez le fichier `config/database.php` avec vos paramètres :

```php
return [
    'host' => 'localhost',
    'port' => '3306',
    'database' => 'votre_base_de_donnees',
    'username' => 'votre_utilisateur',
    'password' => 'votre_mot_de_passe',
    'charset' => 'utf8mb4',
    'options' => [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]
];
```

### 3. Déploiement
- Placez les fichiers dans votre dossier web
- Assurez-vous que l'extension PDO MySQL est activée
- Testez avec `test_api_php_pure.html`

## 📚 Endpoints Disponibles

### Page d'Accueil
```
GET /api/
```
Retourne les informations générales de l'API.

### Liste des Sous-Actions
```
GET /api/sous-actions?per_page=10&page=1
```
Récupère la liste paginée de toutes les sous-actions.

### Hiérarchie d'une Sous-Action
```
GET /api/sous-actions/hierarchy?code=SA001
GET /api/sous-actions/hierarchy?id=1
```
Récupère les informations hiérarchiques complètes d'une sous-action.

## 💡 Exemple d'Utilisation

### JavaScript
```javascript
// Récupérer la hiérarchie d'une sous-action
async function getSousActionHierarchy(code) {
  try {
    const response = await fetch(`/api/sous-actions/hierarchy?code=${code}`);
    const data = await response.json();
    
    if (data.success) {
      console.log('Hiérarchie:', data.data);
      return data.data;
    } else {
      console.error('Erreur:', data.message);
      return null;
    }
  } catch (error) {
    console.error('Erreur de connexion:', error);
    return null;
  }
}

// Utilisation
getSousActionHierarchy('SA001');
```

### cURL
```bash
# Test de connexion
curl -X GET "http://votre-domaine.com/api/"

# Récupérer la hiérarchie par code
curl -X GET "http://votre-domaine.com/api/sous-actions/hierarchy?code=SA001"

# Lister les sous-actions
curl -X GET "http://votre-domaine.com/api/sous-actions?per_page=20&page=1"
```

## 🗄️ Structure de la Base de Données

L'API s'attend à avoir ces tables avec ces relations :

```
piliers (id, code, libelle, description, owner_id, color)
└── objectif_strategiques (id, code, libelle, description, pilier_id, owner_id)
    └── objectif_specifiques (id, code, libelle, description, objectif_strategique_id, owner_id)
        └── actions (id, code, libelle, description, objectif_specifique_id, owner_id)
            └── sous_actions (id, code, libelle, description, type, action_id, owner_id, taux_avancement, date_echeance, date_realisation)

users (id, name, email, ...) - pour les owner_id
```

## 🧪 Test de l'API

1. Ouvrez `test_api_php_pure.html` dans un navigateur
2. Configurez d'abord la base de données dans `config/database.php`
3. Utilisez l'interface pour tester les différents endpoints
4. Vérifiez les réponses JSON

## 📋 Prérequis

- PHP 7.4 ou supérieur
- Extension PDO MySQL
- Extension JSON
- Serveur web (Apache/Nginx)

## 🔧 Configuration Apache

Le fichier `.htaccess` gère les redirections. Assurez-vous que le module `mod_rewrite` est activé.

## 🔧 Configuration Nginx

```nginx
location /api/ {
    try_files $uri $uri/ /api/index.php?$query_string;
}
```

## 📄 Réponse JSON

### Succès
```json
{
  "success": true,
  "data": {
    "sous_action": { ... },
    "action_parente": { ... },
    "objectif_specifique_parent": { ... },
    "objectif_strategique_parent": { ... },
    "pilier_parent": { ... }
  }
}
```

### Erreur
```json
{
  "success": false,
  "message": "Description de l'erreur",
  "error": "Détails techniques (si mode debug activé)"
}
```

## 🤝 Contribution

1. Fork le projet
2. Créez une branche pour votre fonctionnalité (`git checkout -b feature/AmazingFeature`)
3. Committez vos changements (`git commit -m 'Add some AmazingFeature'`)
4. Push vers la branche (`git push origin feature/AmazingFeature`)
5. Ouvrez une Pull Request

## 📝 Licence

Ce projet est sous licence MIT. Voir le fichier `LICENSE` pour plus de détails.

## 📞 Support

Pour toute question ou problème :
1. Vérifiez la configuration de la base de données
2. Consultez les logs d'erreur PHP
3. Testez avec l'interface fournie
4. Ouvrez une issue sur GitHub

## 🏷️ Tags

`php` `api` `pdo` `mysql` `stratelia` `sous-actions` `hierarchy` `rest-api` `json` `cors`