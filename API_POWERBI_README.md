# 📊 API Power BI - Stratelia

## 🎯 Vue d'ensemble

Cette API a été conçue spécifiquement pour l'intégration Power BI du système de pilotage stratégique Stratelia. Elle fournit des endpoints optimisés pour la récupération de données hiérarchiques, de métriques et d'analytics avec une documentation Swagger interactive.

## 🚀 Démarrage Rapide

### 1. Accéder à la Documentation Swagger
```
http://localhost:8083/api/documentation
```

### 2. Tester l'API
Ouvrez le fichier `test_api_powerbi.html` dans votre navigateur pour tester tous les endpoints.

### 3. Clés API disponibles
- **Development** : `powerbi_dev_2024_abc12345` (read, write)
- **Production** : `powerbi_prod_2024_def67890` (read)
- **Testing** : `powerbi_test_2024_ghi09876` (read, write)

## 🔗 Endpoints Disponibles

### Santé de l'API
- `GET /api/powerbi/health` - Vérifier la connectivité et statistiques

### Clés API
- `GET /api/powerbi/api-keys` - Obtenir les clés API disponibles

### Piliers
- `GET /api/powerbi/piliers` - Liste des piliers
- `GET /api/powerbi/piliers/{code}` - Détails d'un pilier
- `GET /api/powerbi/piliers/{code}/hierarchy` - Hiérarchie complète d'un pilier

### Objectifs Stratégiques
- `GET /api/powerbi/objectifs-strategiques` - Liste des objectifs stratégiques
- `GET /api/powerbi/objectifs-strategiques/{code}` - Détails d'un objectif stratégique
- `GET /api/powerbi/objectifs-strategiques/{code}/hierarchy` - Hiérarchie d'un objectif stratégique

### Objectifs Spécifiques
- `GET /api/powerbi/objectifs-specifiques` - Liste des objectifs spécifiques
- `GET /api/powerbi/objectifs-specifiques/{code}` - Détails d'un objectif spécifique
- `GET /api/powerbi/objectifs-specifiques/{code}/hierarchy` - Hiérarchie d'un objectif spécifique

### Actions
- `GET /api/powerbi/actions` - Liste des actions
- `GET /api/powerbi/actions/{code}` - Détails d'une action
- `GET /api/powerbi/actions/{code}/hierarchy` - Hiérarchie d'une action

### Sous-actions
- `GET /api/powerbi/sous-actions` - Liste des sous-actions
- `GET /api/powerbi/sous-actions/{code}` - Détails d'une sous-action
- `GET /api/powerbi/sous-actions/{code}/hierarchy` - Hiérarchie d'une sous-action
- `GET /api/powerbi/sous-actions/{code}/activities` - Activités d'une sous-action

### Activités
- `GET /api/powerbi/activities` - Liste des activités
- `GET /api/powerbi/activities/{id}` - Détails d'une activité

## 🔐 Authentification

L'API utilise un système de clés API pour l'authentification :

### Header (Recommandé)
```http
X-API-Key: powerbi_dev_2024_abc12345
```

### Paramètre de requête
```http
GET /api/powerbi/piliers?api_key=powerbi_dev_2024_abc12345
```

## 📊 Structure des Données

### Format de Réponse Standard
```json
{
    "success": true,
    "data": [...],
    "metadata": {
        "total": 150,
        "generated_at": "2024-01-15T10:30:00Z",
        "cache_ttl": 300
    }
}
```

### Format d'Erreur
```json
{
    "success": false,
    "error": "Description de l'erreur",
    "message": "Message détaillé",
    "code": "ERROR_CODE"
}
```

## 🔧 Exemples d'Utilisation

### 1. Requête Basique avec cURL
```bash
curl -H "X-API-Key: powerbi_dev_2024_abc12345" \
     http://localhost:8083/api/powerbi/piliers
```

### 2. Requête avec Filtres
```bash
curl -H "X-API-Key: powerbi_dev_2024_abc12345" \
     "http://localhost:8083/api/powerbi/sous-actions?owner_id=1&en_retard=true"
```

### 3. Test de Santé
```bash
curl -H "X-API-Key: powerbi_dev_2024_abc12345" \
     http://localhost:8083/api/powerbi/health
```

## 📈 Intégration Power BI

### 1. Configuration de la Source de Données
1. Ouvrir Power BI Desktop
2. Obtenir des données → Web
3. URL de base : `http://localhost:8083/api/powerbi/`
4. Méthode d'authentification : Clé API
5. Clé API : `powerbi_prod_2024_def67890`

### 2. Endpoints Recommandés pour Power BI

#### Table de Faits Principale
- `/sous-actions` : Données détaillées des sous-actions
- `/activities` : Données des activités

#### Tables de Dimensions
- `/piliers` : Dimension Piliers
- `/objectifs-strategiques` : Dimension Objectifs Stratégiques
- `/objectifs-specifiques` : Dimension Objectifs Spécifiques
- `/actions` : Dimension Actions

## 🚨 Gestion des Erreurs

### Codes d'Erreur HTTP
- `200` : Succès
- `401` : Non autorisé (clé API invalide ou manquante)
- `404` : Ressource non trouvée
- `429` : Rate limit dépassé
- `500` : Erreur serveur

## 📝 Cache et Performance

- **Cache TTL** : 5 minutes (300 secondes) pour la plupart des endpoints
- **Optimisations** : Requêtes optimisées avec relations pré-chargées
- **Rate Limiting** : 100 requêtes par minute par clé API

## 🔄 Mise à Jour et Maintenance

### Versioning
- Version actuelle : 2.0.0
- Compatibilité ascendante maintenue

### Maintenance
- Redémarrages programmés : Dimanche 2h-4h
- Mises à jour de sécurité : Immédiates
- Nouvelles fonctionnalités : Mensuelles

## 📞 Support

### Informations de Contact
- Documentation Swagger : `http://localhost:8083/api/documentation`
- Clés API : `http://localhost:8083/api/powerbi/api-keys`

### Dépannage
1. Vérifier la clé API avec `/api/powerbi/api-keys`
2. Contrôler le rate limiting
3. Consulter les logs
4. Tester avec `/health`
5. Utiliser la documentation Swagger interactive

## 🎉 Fonctionnalités Implémentées

✅ **Contrôleurs API complets** pour tous les modèles
✅ **Système d'authentification par clé API** avec middleware
✅ **Documentation Swagger interactive** complète
✅ **Cache optimisé** pour les performances
✅ **Gestion d'erreurs robuste** avec codes personnalisés
✅ **Routes API structurées** avec groupes de middleware
✅ **Schémas OpenAPI** détaillés pour tous les modèles
✅ **Tests intégrés** avec interface web
✅ **Support Power BI** avec endpoints optimisés

## 🚀 Prochaines Étapes

1. **Tester l'API** avec le fichier `test_api_powerbi.html`
2. **Accéder à Swagger** sur `http://localhost:8083/api/documentation`
3. **Intégrer avec Power BI** en utilisant les endpoints recommandés
4. **Configurer la production** avec les clés API appropriées

---

**L'API Power BI Stratelia est maintenant prête pour l'intégration ! 🎉**


