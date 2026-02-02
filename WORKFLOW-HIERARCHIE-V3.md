# 📋 WORKFLOW COMPLET - Hiérarchie V3 (Pilier → OS → OSP)

## 🎯 Vue d'ensemble

La nouvelle hiérarchie simplifiée fonctionne sur **3 niveaux uniquement** :
1. **Pilier** (niveau 1)
2. **Objectif Stratégique (OS)** (niveau 2)
3. **Objectif Spécifique (OSP)** (niveau 3)

**⚠️ IMPORTANT** : Les niveaux "Action" et "Sous Action" ont été **complètement supprimés**.

---

## 🔄 WORKFLOW COMPLET DE A À Z

### **PHASE 1 : INITIALISATION ET NAVIGATION**

#### 1.1. Ouverture de la Vue Hiérarchique V3

**Point d'entrée** : 
- Dashboard personnel (`resources/views/dashboard/personal.blade.php`)
- Page des piliers (`resources/views/piliers/index.blade.php`)

**Fonction JavaScript** :
```javascript
openPilierHierarchiqueV3(pilierId, objectifStrategiqueCode, objectifSpecifiqueCode)
```

**Workflow** :
1. L'utilisateur clique sur un bouton "Voir dans la Vue Hiérarchique V3"
2. La fonction JavaScript `openPilierHierarchiqueV3()` est appelée
3. Un événement Livewire `openPilierHierarchique` est dispatché avec :
   - `pilierId` : ID du pilier
   - `navigateTo` : Object contenant les codes de navigation
     - `objectifStrategique` : Code de l'OS (optionnel)
     - `objectifSpecifique` : Code de l'OSP (optionnel)

#### 1.2. Réception de l'événement dans le composant

**Composant** : `app/Livewire/PilierHierarchiqueV3.php`

**Méthode** : `handleOpenPilierHierarchique($pilierId, $navigateTo = null)`

**Workflow** :
1. L'événement `openPilierHierarchique` est capturé par le listener
2. La méthode `handleOpenPilierHierarchique()` est appelée
3. Appel de `openModal()` avec les paramètres
4. Chargement du pilier depuis la base de données
5. Navigation automatique si des codes sont fournis

#### 1.3. Navigation dans la hiérarchie

**Méthodes de navigation** :
- `naviguerVersObjectifStrategique($objectifId)` : Navigue vers un OS
- `naviguerVersObjectifSpecifique($objectifId)` : Navigue vers un OSP
- `retourVersPilier()` : Retour au niveau Pilier
- `retourVersObjectifStrategique()` : Retour au niveau OS
- `retourVersObjectifSpecifique()` : Retour au niveau OSP

**Breadcrumb** : Mis à jour automatiquement à chaque navigation

---

### **PHASE 2 : GESTION DES OBJECTIFS STRATÉGIQUES (OS)**

#### 2.1. Création d'un Objectif Stratégique

**Workflow** :
1. Clic sur "Créer Objectif Stratégique" (visible uniquement pour admin_general)
2. Ouverture du modal `showCreateOSModal = true`
3. Formulaire rempli avec :
   - `code` : Code unique (max 10 caractères)
   - `libelle` : Libellé (max 255 caractères)
   - `description` : Description (optionnel)
   - `owner_id` : ID du propriétaire (required)
4. Validation des données
5. Création de l'OS avec `taux_avancement = 0` (calculé automatiquement)
6. Notification envoyée au propriétaire assigné
7. Propagation du taux d'avancement vers le Pilier parent
8. Fermeture du modal et rafraîchissement

**Méthode** : `createObjectifStrategique()`

#### 2.2. Édition d'un Objectif Stratégique

**Workflow** :
1. Clic sur "Modifier" (visible pour admin_general ou owner de l'OS)
2. Ouverture du modal `showEditOSModal = true`
3. Chargement des données existantes dans les propriétés d'édition
4. Modification des champs
5. Validation et sauvegarde
6. Propagation du taux d'avancement vers le Pilier parent
7. Fermeture du modal et rafraîchissement

**Méthode** : `updateObjectifStrategique()`

#### 2.3. Suppression d'un Objectif Stratégique

**Workflow** :
1. Clic sur "Supprimer" (visible pour admin_general ou owner si pas d'enfants)
2. Vérification des permissions
3. Vérification qu'il n'y a pas d'Objectifs Spécifiques enfants
4. Suppression de l'OS
5. Propagation du taux d'avancement vers le Pilier parent
6. Rafraîchissement

**Méthode** : `deleteObjectifStrategique($objectifStrategiqueId)`

---

### **PHASE 3 : GESTION DES OBJECTIFS SPÉCIFIQUES (OSP)**

#### 3.1. Création d'un Objectif Spécifique

**Workflow** :
1. Navigation vers un Objectif Stratégique
2. Clic sur "Créer Objectif Spécifique" (visible pour admin_general ou owner de l'OS)
3. Ouverture du modal `showCreateOSPModal = true`
4. Formulaire rempli avec :
   - `code` : Code unique (max 10 caractères)
   - `libelle` : Libellé (max 255 caractères)
   - `description` : Description (optionnel)
   - `owner_id` : ID du propriétaire (required)
5. Validation des données
6. Création de l'OSP avec :
   - `taux_avancement = 0` (par défaut)
   - `date_echeance = null` (optionnel)
   - `date_realisation = null` (optionnel)
7. Notification envoyée au propriétaire assigné
8. Propagation du taux d'avancement vers l'OS parent
9. Fermeture du modal et rafraîchissement

**Méthode** : `createObjectifSpecifique()`

#### 3.2. Édition d'un Objectif Spécifique

**Workflow** :
1. Navigation vers un Objectif Spécifique
2. Clic sur "Modifier" (visible pour admin_general, owner de l'OS parent, ou owner de l'OSP)
3. Ouverture du modal `showEditOSPModal = true`
4. Chargement des données existantes dans les propriétés d'édition :
   - `editOSPCode`
   - `editOSPLibelle`
   - `editOSPDescription`
   - `editOSPOwnerId`
   - `editOSPTauxAvancement`
   - `editOSPDateEcheance`
   - `editOSPDateRealisation`
5. Modification des champs
6. Validation et sauvegarde
7. Si changement de propriétaire → Notification envoyée
8. Propagation du taux d'avancement vers l'OS parent
9. Fermeture du modal et rafraîchissement

**Méthode** : `updateObjectifSpecifique()`

#### 3.3. Suppression d'un Objectif Spécifique

**Workflow** :
1. Clic sur "Supprimer" (visible pour admin_general, owner de l'OS parent, ou owner de l'OSP)
2. Vérification des permissions
3. Suppression de l'OSP
4. Propagation du taux d'avancement vers l'OS parent
5. Rafraîchissement

**Méthode** : `deleteObjectifSpecifique($objectifSpecifiqueId)`

---

### **PHASE 4 : GESTION DE LA PROGRESSION (Taux d'avancement)**

#### 4.1. Modification de la progression d'un Objectif Spécifique

**⚠️ POINT CRITIQUE** : La progression est maintenant modifiée **directement au niveau OSP**.

**Workflow** :
1. Navigation vers un Objectif Spécifique
2. Affichage du slider de progression (0-100%)
3. Modification de la valeur via le slider
4. Appel de la méthode `updateOSPProgress($objectifSpecifiqueId, $newProgress)`
5. Validation de la valeur (0-100)
6. Vérification des permissions
7. Mise à jour de `taux_avancement` dans la base de données
8. **Gestion automatique de `date_realisation`** :
   - Si `taux_avancement >= 100` → `date_realisation = now()`
   - Si `taux_avancement < 100` → `date_realisation = null`
9. **Propagation automatique vers les parents** :
   - Appel de `$objectifSpecifique->updateTauxAvancement()`
   - → Met à jour l'OS parent
   - → Met à jour le Pilier parent
10. Émission de l'événement `progress-updated` pour mise à jour visuelle
11. Rafraîchissement du composant

**Méthode** : `updateOSPProgress($objectifSpecifiqueId, $newProgress)`

#### 4.2. Propagation automatique de la progression

**Chaîne de propagation** : OSP → OS → Pilier

**Modèle ObjectifSpecifique** (`app/Models/ObjectifSpecifique.php`) :
```php
public function updateTauxAvancement(): void
{
    // Propager vers l'objectif stratégique parent
    if ($this->objectifStrategique) {
        $this->objectifStrategique->updateTauxAvancement();
    }
}
```

**Modèle ObjectifStrategique** (`app/Models/ObjectifStrategique.php`) :
```php
public function getTauxAvancementAttribute()
{
    // Calcul automatique : moyenne des taux d'avancement des OSP
    $objectifsSpecifiques = $this->objectifsSpecifiques;
    if ($objectifsSpecifiques->isEmpty()) {
        return 0;
    }
    
    $totalTaux = 0;
    $count = 0;
    
    foreach ($objectifsSpecifiques as $objectifSpecifique) {
        $taux = $objectifSpecifique->getCalculatedTauxAvancement();
        if ($taux !== null) {
            $totalTaux += $taux;
            $count++;
        }
    }
    
    return $count > 0 ? round($totalTaux / $count, 2) : 0;
}

public function updateTauxAvancement(): void
{
    // Propager vers le pilier parent
    if ($this->pilier) {
        $this->pilier->updateTauxAvancement();
    }
}
```

**Modèle Pilier** (`app/Models/Pilier.php`) :
```php
public function getTauxAvancementAttribute()
{
    // Calcul automatique : moyenne des taux d'avancement des OS
    $objectifsStrategiques = $this->objectifsStrategiques;
    if ($objectifsStrategiques->isEmpty()) {
        return 0;
    }
    
    $totalTaux = 0;
    $count = 0;
    
    foreach ($objectifsStrategiques as $objectifStrategique) {
        $taux = $objectifStrategique->getCalculatedTauxAvancement();
        if ($taux !== null) {
            $totalTaux += $taux;
            $count++;
        }
    }
    
    return $count > 0 ? round($totalTaux / $count, 2) : 0;
}
```

**⚠️ IMPORTANT** : Les taux d'avancement sont **calculés automatiquement** via les accesseurs `getTauxAvancementAttribute()`. Ils ne sont **PAS stockés** dans la base de données pour les OS et Piliers, seulement pour les OSP.

---

### **PHASE 5 : PERMISSIONS ET SÉCURITÉ**

#### 5.1. Permissions de création

**Objectif Stratégique** :
- ✅ `admin_general` : Peut créer
- ❌ Autres : Ne peuvent pas créer

**Objectif Spécifique** :
- ✅ `admin_general` : Peut créer
- ✅ Owner de l'OS parent : Peut créer
- ❌ Autres : Ne peuvent pas créer

#### 5.2. Permissions d'édition

**Objectif Stratégique** :
- ✅ `admin_general` : Peut éditer
- ✅ Owner de l'OS : Peut éditer
- ❌ Autres : Ne peuvent pas éditer

**Objectif Spécifique** :
- ✅ `admin_general` : Peut éditer
- ✅ Owner de l'OS parent : Peut éditer
- ✅ Owner de l'OSP : Peut éditer
- ❌ Autres : Ne peuvent pas éditer

#### 5.3. Permissions de suppression

**Objectif Stratégique** :
- ✅ `admin_general` : Peut supprimer (toujours)
- ✅ Owner de l'OS : Peut supprimer **SEULEMENT** s'il n'y a pas d'OSP enfants
- ❌ Autres : Ne peuvent pas supprimer

**Objectif Spécifique** :
- ✅ `admin_general` : Peut supprimer (toujours)
- ✅ Owner de l'OS parent : Peut supprimer
- ✅ Owner de l'OSP : Peut supprimer
- ❌ Autres : Ne peuvent pas supprimer

---

### **PHASE 6 : NOTIFICATIONS**

#### 6.1. Types de notifications

**Création** :
- Notification envoyée au propriétaire assigné lors de la création d'un OS ou OSP

**Assignation** :
- Notification envoyée au nouveau propriétaire lors d'un changement de propriétaire

**Modification** :
- (Optionnel) Notification peut être ajoutée pour les modifications importantes

**Suppression** :
- (Optionnel) Notification peut être ajoutée pour les suppressions

#### 6.2. Format des notifications

**Message détaillé** créé via `createDetailedNotificationMessage()` avec :
- Nom de l'utilisateur qui effectue l'action
- Type d'action (created, assigned, updated, deleted)
- Nom de l'élément (OS ou OSP)
- Contexte (nom du pilier, nom de l'OS parent)

---

### **PHASE 7 : RECHERCHE ET FILTRAGE**

#### 7.1. Recherche textuelle

**Champ** : `searchTerm`
**Workflow** :
1. Saisie dans le champ de recherche
2. Recherche dans :
   - `code`
   - `libelle`
   - `description`
3. Filtrage en temps réel des résultats

**Méthode** : `getFilteredObjectifsStrategiques()`

#### 7.2. Filtres disponibles

**Filtre par propriétaire** :
- `filterOwner` : ID du propriétaire
- Filtre les OS par propriétaire

**Filtre par progression** :
- `filterProgress` : Plage de progression (ex: "0-50", "50-100")
- Filtre les OS par taux d'avancement

**Réinitialisation** :
- `resetSearch()` : Réinitialise tous les filtres

---

## 🔍 POINTS CRITIQUES À VÉRIFIER AVANT TEST

### ✅ 1. Migrations
**Action requise** : Exécuter les migrations
```bash
php artisan migrate
```

**Migrations à vérifier** :
- ✅ `2026_01_15_000001_add_progression_fields_to_objectif_specifiques_table.php`
- ✅ `2026_01_15_000002_remove_action_references_from_budgets_table.php`
- ✅ `2026_01_15_000003_remove_actions_sous_actions_activities_tables.php`

### ✅ 2. Composant Livewire
**Fichier** : `app/Livewire/PilierHierarchiqueV3.php`
- ✅ Class name : `PilierHierarchiqueV3`
- ✅ Listener : `openPilierHierarchique`
- ✅ View : `livewire.pilier-hierarchique-v3.index`

### ✅ 3. Vues
**Dossier** : `resources/views/livewire/pilier-hierarchique-v3/`
- ✅ `index.blade.php` : Modal ID = `pilier-hierarchique-v3-modal`
- ✅ Tous les includes pointent vers `pilier-hierarchique-v3`
- ✅ Suppression des références aux Actions

### ✅ 4. Routes
**Fichier** : `routes/web.php`
- ✅ Route pour `updateTauxAvancement` : 
  ```php
  Route::patch('/objectifs-specifiques/{objectifSpecifique}/taux-avancement', 
      [ObjectifSpecifiqueController::class, 'updateTauxAvancement'])
  ```

### ✅ 5. Modèles
**ObjectifSpecifique** :
- ✅ `taux_avancement`, `date_echeance`, `date_realisation` dans `$fillable`
- ✅ Méthode `updateTauxAvancement()` qui propage vers OS parent

**ObjectifStrategique** :
- ✅ `getTauxAvancementAttribute()` calcule depuis les OSP uniquement
- ✅ Méthode `updateTauxAvancement()` qui propage vers Pilier parent

**Pilier** :
- ✅ `getTauxAvancementAttribute()` calcule depuis les OS uniquement

### ✅ 6. Contrôleur
**ObjectifSpecifiqueController** :
- ✅ Méthode `updateTauxAvancement()` existe
- ✅ Validation des permissions

### ✅ 7. JavaScript
**Fichiers** :
- ✅ `resources/views/dashboard/personal.blade.php` : `openPilierHierarchiqueV3()`
- ✅ `resources/views/piliers/index.blade.php` : `openPilierHierarchiqueV3()`
- ✅ Paramètres corrects (suppression de `actionCode` et `sousActionCode`)

### ✅ 8. Composant Livewire dans les vues
**Fichiers** :
- ✅ `resources/views/dashboard/personal.blade.php` : `<livewire:pilier-hierarchique-v3>`
- ✅ `resources/views/piliers/index.blade.php` : `<livewire:pilier-hierarchique-v3>`

---

## 🐛 CHECKLIST AVANT TEST

### ✅ Checklist technique
- [ ] Migrations exécutées
- [ ] Cache Laravel vidé (`php artisan cache:clear`)
- [ ] Cache des vues vidé (`php artisan view:clear`)
- [ ] Cache de configuration vidé (`php artisan config:clear`)
- [ ] Routes vérifiées (`php artisan route:list | grep objectif`)
- [ ] Composant Livewire enregistré (auto-découverte)

### ✅ Checklist fonctionnelle
- [ ] Ouverture de la Vue Hiérarchique V3 depuis le dashboard
- [ ] Ouverture de la Vue Hiérarchique V3 depuis la page des piliers
- [ ] Navigation entre les niveaux (Pilier → OS → OSP)
- [ ] Création d'un Objectif Stratégique
- [ ] Création d'un Objectif Spécifique
- [ ] Édition d'un Objectif Stratégique
- [ ] Édition d'un Objectif Spécifique
- [ ] Modification de la progression d'un OSP
- [ ] Vérification de la propagation OSP → OS → Pilier
- [ ] Suppression d'un Objectif Stratégique (sans enfants)
- [ ] Suppression d'un Objectif Spécifique
- [ ] Permissions respectées (admin vs owner)
- [ ] Notifications envoyées correctement
- [ ] Recherche et filtrage fonctionnels

---

## 🚨 PROBLÈMES POTENTIELS ET SOLUTIONS

### ❌ Problème 1 : "Class PilierHierarchiqueV3 not found"
**Solution** :
```bash
php artisan optimize:clear
composer dump-autoload
```

### ❌ Problème 2 : "View [livewire.pilier-hierarchique-v3.index] not found"
**Solution** : Vérifier que le dossier `resources/views/livewire/pilier-hierarchique-v3/` existe

### ❌ Problème 3 : "Event openPilierHierarchique not received"
**Solution** : Vérifier que le composant `<livewire:pilier-hierarchique-v3>` est présent dans la page

### ❌ Problème 4 : "Column taux_avancement doesn't exist"
**Solution** : Exécuter les migrations
```bash
php artisan migrate
```

### ❌ Problème 5 : "Progression not propagating"
**Solution** : Vérifier que les méthodes `updateTauxAvancement()` existent dans les modèles

---

## 📊 DIAGRAMME DE FLUX

```
┌─────────────────────────────────────────────────────────────┐
│                    UTILISATEUR                              │
│              (Dashboard ou Page Piliers)                    │
└──────────────────────┬──────────────────────────────────────┘
                       │
                       │ Clic sur "Voir Vue Hiérarchique V3"
                       ▼
┌─────────────────────────────────────────────────────────────┐
│              openPilierHierarchiqueV3()                     │
│                  (JavaScript)                               │
└──────────────────────┬──────────────────────────────────────┘
                       │
                       │ Livewire.dispatch('openPilierHierarchique')
                       ▼
┌─────────────────────────────────────────────────────────────┐
│         PilierHierarchiqueV3::handleOpenPilierHierarchique()│
│                  (Livewire Component)                       │
└──────────────────────┬──────────────────────────────────────┘
                       │
                       │ openModal()
                       ▼
┌─────────────────────────────────────────────────────────────┐
│              Chargement du Pilier                           │
│         Pilier::with(['owner', 'objectifsStrategiques'])   │
└──────────────────────┬──────────────────────────────────────┘
                       │
                       │ Navigation automatique (optionnelle)
                       ▼
┌─────────────────────────────────────────────────────────────┐
│              AFFICHAGE DE LA VUE                            │
│                                                             │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐   │
│  │    PILIER    │→ │      OS      │→ │     OSP      │   │
│  │              │  │              │  │              │   │
│  │ [Actions]    │  │ [Actions]    │  │ [Progression]│   │
│  │ - Créer OS   │  │ - Créer OSP  │  │ - Slider     │   │
│  │ - Modifier   │  │ - Modifier   │  │ - Dates      │   │
│  │ - Supprimer  │  │ - Supprimer  │  │ - Modifier   │   │
│  └──────────────┘  └──────────────┘  └──────────────┘   │
└─────────────────────────────────────────────────────────────┘
                       │
                       │ Modification progression OSP
                       ▼
┌─────────────────────────────────────────────────────────────┐
│         updateOSPProgress($ospId, $newProgress)             │
└──────────────────────┬──────────────────────────────────────┘
                       │
                       │ $osp->updateTauxAvancement()
                       ▼
┌─────────────────────────────────────────────────────────────┐
│              PROPAGATION AUTOMATIQUE                         │
│                                                             │
│  OSP (taux modifié)                                         │
│    │                                                        │
│    ├─→ OS (recalcul automatique)                           │
│    │     │                                                  │
│    │     └─→ Pilier (recalcul automatique)                 │
│    │                                                         │
│    └─→ Event 'progress-updated'                              │
│          │                                                    │
│          └─→ Mise à jour visuelle (cercles de progression)  │
└─────────────────────────────────────────────────────────────┘
```

---

## 🎯 RÉSUMÉ DU WORKFLOW

1. **Ouverture** : Utilisateur → JavaScript → Livewire Event → Composant
2. **Navigation** : Pilier → OS → OSP (3 niveaux uniquement)
3. **CRUD** : Création, Édition, Suppression avec permissions
4. **Progression** : Modification au niveau OSP → Propagation automatique vers OS → Pilier
5. **Calcul** : Taux d'avancement calculé automatiquement (moyenne des enfants)
6. **Notifications** : Envoi automatique lors des assignations
7. **Recherche** : Filtrage par texte, propriétaire, progression

---

## ✅ PRÊT POUR TEST

**Tous les éléments sont en place !** Vous pouvez maintenant tester l'application.

**Commandes à exécuter avant le test** :
```bash
php artisan migrate          # Exécuter les migrations
php artisan optimize:clear   # Vider tous les caches
composer dump-autoload       # Régénérer l'autoload
```

**Points à tester en priorité** :
1. ✅ Ouverture de la Vue Hiérarchique V3
2. ✅ Navigation entre les niveaux
3. ✅ Modification de la progression d'un OSP
4. ✅ Vérification de la propagation OSP → OS → Pilier
