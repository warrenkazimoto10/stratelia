# API PHP Pure - Sous-Actions Stratelia

## Description
API PHP pure (sans framework) pour récupérer les informations hiérarchiques des sous-actions dans le système Stratelia.

## Structure des Fichiers

```
api/
├── index.php              # Point d'entrée principal
├── sous-actions.php       # Logique de l'API des sous-actions
└── .htaccess             # Configuration Apache

config/
└── database.php          # Configuration de la base de données

includes/
└── Database.php          # Classe de connexion PDO

test_api_php_pure.html    # Interface de test
```

## Installation

### 1. Configuration de la Base de Données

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

### 2. Configuration du Serveur Web

#### Apache
- Placez les fichiers dans votre dossier web
- Assurez-vous que le module `mod_rewrite` est activé
- Le fichier `.htaccess` gère les redirections

#### Nginx
Ajoutez cette configuration à votre fichier de configuration Nginx :

```nginx
location /api/ {
    try_files $uri $uri/ /api/index.php?$query_string;
}
```

### 3. Prérequis PHP

- PHP 7.4 ou supérieur
- Extension PDO MySQL
- Extension JSON

## Endpoints Disponibles

### 1. Page d'Accueil
**GET** `/api/`

Retourne les informations générales de l'API.

### 2. Liste des Sous-Actions
**GET** `/api/sous-actions`

Récupère la liste paginée de toutes les sous-actions.

#### Paramètres de requête (optionnels)
- `per_page` (int) : Nombre d'éléments par page (défaut: 15, max: 100)
- `page` (int) : Numéro de page (défaut: 1)

#### Exemple de requête
```
GET /api/sous-actions?per_page=10&page=1
```

### 3. Hiérarchie d'une Sous-Action
**GET** `/api/sous-actions/hierarchy`

Récupère les informations hiérarchiques complètes d'une sous-action.

#### Paramètres de requête (obligatoire - un des deux)
- `code` (string) : Code de la sous-action
- `id` (int) : ID de la sous-action

#### Exemple de requête
```
GET /api/sous-actions/hierarchy?code=SA001
GET /api/sous-actions/hierarchy?id=1
```

## Exemples de Réponse

### Liste des Sous-Actions
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "code": "SA001",
      "libelle": "Sous-action exemple",
      "description": "Description de la sous-action",
      "type": "normal",
      "taux_avancement": 75.5,
      "date_echeance": "2024-12-31",
      "date_realisation": null,
      "action_id": 1,
      "owner_id": 1,
      "created_at": "2024-01-01T00:00:00.000000Z",
      "updated_at": "2024-01-01T00:00:00.000000Z",
      "owner_name": "John Doe",
      "action_code": "A001",
      "action_libelle": "Action parente"
    }
  ],
  "pagination": {
    "current_page": 1,
    "last_page": 5,
    "per_page": 10,
    "total": 50
  }
}
```

### Hiérarchie d'une Sous-Action
```json
{
  "success": true,
  "data": {
    "sous_action": {
      "id": 1,
      "code": "SA001",
      "libelle": "Sous-action exemple",
      "description": "Description de la sous-action",
      "type": "normal",
      "taux_avancement": 75.5,
      "date_echeance": "2024-12-31",
      "date_realisation": null,
      "owner_id": 1,
      "owner_name": "John Doe",
      "created_at": "2024-01-01T00:00:00.000000Z",
      "updated_at": "2024-01-01T00:00:00.000000Z"
    },
    "action_parente": {
      "id": 1,
      "code": "A001",
      "libelle": "Action parente",
      "description": "Description de l'action",
      "owner_id": 2,
      "owner_name": "Jane Smith"
    },
    "objectif_specifique_parent": {
      "id": 1,
      "code": "OSP001",
      "libelle": "Objectif spécifique",
      "description": "Description de l'objectif spécifique",
      "owner_id": 3,
      "owner_name": "Bob Johnson"
    },
    "objectif_strategique_parent": {
      "id": 1,
      "code": "OS001",
      "libelle": "Objectif stratégique",
      "description": "Description de l'objectif stratégique",
      "owner_id": 4,
      "owner_name": "Alice Brown"
    },
    "pilier_parent": {
      "id": 1,
      "code": "P001",
      "libelle": "Pilier stratégique",
      "description": "Description du pilier",
      "owner_id": 5,
      "owner_name": "Charlie Wilson",
      "color": "#3498db"
    }
  }
}
```

## Codes de Statut HTTP

- `200` : Succès
- `400` : Requête invalide (paramètres manquants)
- `404` : Sous-action non trouvée
- `405` : Méthode non autorisée
- `500` : Erreur serveur

## Gestion des Erreurs

En cas d'erreur, l'API retourne une réponse JSON avec les informations suivantes :

```json
{
  "success": false,
  "message": "Description de l'erreur",
  "error": "Détails techniques (si mode debug activé)"
}
```

## Exemples d'Utilisation

### cURL
```bash
# Test de connexion
curl -X GET "http://votre-domaine.com/api/"

# Récupérer la hiérarchie par code
curl -X GET "http://votre-domaine.com/api/sous-actions/hierarchy?code=SA001"

# Récupérer la hiérarchie par ID
curl -X GET "http://votre-domaine.com/api/sous-actions/hierarchy?id=1"

# Lister les sous-actions
curl -X GET "http://votre-domaine.com/api/sous-actions?per_page=20&page=1"
```

### JavaScript (Fetch)
```javascript
// Récupérer la hiérarchie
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

### PHP (cURL)
```php
<?php
function callAPI($endpoint, $params = []) {
    $url = 'http://votre-domaine.com/api/' . $endpoint;
    if (!empty($params)) {
        $url .= '?' . http_build_query($params);
    }
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json'
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($response === false) {
        return ['success' => false, 'message' => 'Erreur de connexion'];
    }
    
    $data = json_decode($response, true);
    return $data;
}

// Exemple d'utilisation
$result = callAPI('sous-actions/hierarchy', ['code' => 'SA001']);
if ($result['success']) {
    echo "Hiérarchie récupérée avec succès";
    print_r($result['data']);
}
?>
```

## Test de l'API

1. Ouvrez le fichier `test_api_php_pure.html` dans un navigateur
2. Configurez d'abord la base de données dans `config/database.php`
3. Utilisez l'interface pour tester les différents endpoints
4. Vérifiez les réponses JSON

## Avantages de cette API PHP Pure

✅ **Léger** - Pas de framework, juste PHP et PDO  
✅ **Rapide** - Exécution directe sans overhead  
✅ **Portable** - Fonctionne sur n'importe quel serveur PHP  
✅ **Simple** - Code facile à comprendre et modifier  
✅ **Efficace** - Requêtes SQL optimisées  
✅ **Sécurisé** - Utilisation de PDO avec requêtes préparées  

## Structure de la Base de Données

L'API s'attend à avoir ces tables avec ces relations :

```
piliers (id, code, libelle, description, owner_id, color)
└── objectif_strategiques (id, code, libelle, description, pilier_id, owner_id)
    └── objectif_specifiques (id, code, libelle, description, objectif_strategique_id, owner_id)
        └── actions (id, code, libelle, description, objectif_specifique_id, owner_id)
            └── sous_actions (id, code, libelle, description, type, action_id, owner_id, taux_avancement, date_echeance, date_realisation)

users (id, name, email, ...) - pour les owner_id
```

## Support

Pour toute question ou problème :
1. Vérifiez la configuration de la base de données
2. Consultez les logs d'erreur PHP
3. Testez avec l'interface fournie
4. Vérifiez que toutes les tables existent dans la base de données
