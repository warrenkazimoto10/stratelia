# 🔐 AUDIT COMPLET - PERMISSIONS, NOTIFICATIONS ET VALIDATIONS

# Vue Hiérarchique V2 - Piliers → Sous-Actions

## 🎯 **VUE D'ENSEMBLE DU SYSTÈME**

### **🏗️ Architecture Hiérarchique**

```
PILIER (P1)
├── OBJECTIF STRATÉGIQUE (P1.OS1)
│   ├── OBJECTIF SPÉCIFIQUE (P1.OS1.OSP1)
│   │   ├── ACTION (P1.OS1.OSP1.A1)
│   │   │   └── SOUS-ACTION (P1.OS1.OSP1.A1.SA1)
│   │   └── ACTION (P1.OS1.OSP1.A2)
│   └── OBJECTIF SPÉCIFIQUE (P1.OS1.OSP2)
└── OBJECTIF STRATÉGIQUE (P1.OS2)
```

### **👥 Rôles et Permissions**

-   **Admin Général** : Accès total à tous les niveaux
-   **Owner OS** : Propriétaire d'un Objectif Stratégique
-   **Owner OSP** : Propriétaire d'un Objectif Spécifique
-   **Owner Action** : Propriétaire d'une Action
-   **Owner SA** : Propriétaire d'une Sous-Action

---

## 🔐 **NIVEAU 1 : PILIER**

### **Permissions de Création**

```php
// Seul l'Admin Général peut créer des piliers
public function canCreatePilier(): bool
{
    return $this->isAdminGeneral();
}
```

### **Permissions de Modification**

```php
// Seul l'Admin Général peut modifier des piliers
public function canUpdatePilier(): bool
{
    return $this->isAdminGeneral();
}
```

### **Notifications**

-   ❌ **Aucune notification automatique** lors de la création/modification
-   ❌ **Pas de système de validation** pour les piliers

### **Statut** : 🟡 **PARTIELLEMENT IMPLÉMENTÉ**

-   ✅ Permissions de base
-   ❌ Pas de notifications
-   ❌ Pas de validations

---

## 🔐 **NIVEAU 2 : OBJECTIF STRATÉGIQUE (OS)**

### **Permissions de Création**

```php
public function canCreateObjectifStrategique()
{
    $user = Auth::user();
    $isAdmin = method_exists($user, 'isAdminGeneral') && $user->isAdminGeneral();
    return $isAdmin;
}
```

### **Permissions de Modification**

```php
public function canEditObjectifStrategique($objectifStrategique)
{
    $user = Auth::user();
    return (method_exists($user, 'isAdminGeneral') && $user->isAdminGeneral()) ||
           $user->id == $objectifStrategique->owner_id;
}
```

### **Permissions de Suppression**

```php
public function canDeleteObjectifStrategique($objectifStrategique)
{
    $user = Auth::user();
    $isAdmin = method_exists($user, 'isAdminGeneral') && $user->isAdminGeneral();
    $isOwner = $user->id == $objectifStrategique->owner_id;

    // L'admin peut toujours supprimer
    if ($isAdmin) return true;

    // Le propriétaire peut supprimer s'il n'y a pas d'enfants
    if ($isOwner) {
        $hasChildren = $objectifStrategique->objectifsSpecifiques()->count() > 0;
        return !$hasChildren;
    }

    return false;
}
```

### **Notifications**

-   ❌ **Aucune notification automatique** lors de la création/modification
-   ❌ **Pas de système de validation** pour les OS

### **Statut** : 🟡 **PARTIELLEMENT IMPLÉMENTÉ**

-   ✅ Permissions de base (Admin + Owner)
-   ✅ Vérification des enfants avant suppression
-   ❌ Pas de notifications
-   ❌ Pas de validations

---

## 🔐 **NIVEAU 3 : OBJECTIF SPÉCIFIQUE (OSP)**

### **Permissions de Création**

```php
public function canCreateObjectifSpecifique()
{
    $user = Auth::user();
    return (method_exists($user, 'isAdminGeneral') && $user->isAdminGeneral()) ||
           ($this->selectedObjectifStrategique && $user->id == $this->selectedObjectifStrategique->owner_id);
}
```

### **Permissions de Modification**

```php
public function canEditObjectifSpecifique($objectifSpecifique)
{
    $user = Auth::user();
    return (method_exists($user, 'isAdminGeneral') && $user->isAdminGeneral()) ||
           ($this->selectedObjectifStrategique && $user->id == $this->selectedObjectifStrategique->owner_id) ||
           $user->id == $objectifSpecifique->owner_id;
}
```

### **Permissions de Suppression**

```php
public function canDeleteObjectifSpecifique($objectifSpecifique)
{
    $user = Auth::user();
    $isAdmin = method_exists($user, 'isAdminGeneral') && $user->isAdminGeneral();
    $isOSOwner = $this->selectedObjectifStrategique && $user->id == $this->selectedObjectifStrategique->owner_id;
    $isOSPOwner = $user->id == $objectifSpecifique->owner_id;

    // L'admin peut toujours supprimer
    if ($isAdmin) return true;

    // Le propriétaire de l'OS parent ou de l'OSP peut supprimer
    if ($isOSOwner || $isOSPOwner) {
        $hasChildren = $objectifSpecifique->actions()->count() > 0;
        return !$hasChildren;
    }

    return false;
}
```

### **Notifications**

-   ❌ **Aucune notification automatique** lors de la création/modification
-   ❌ **Pas de système de validation** pour les OSP

### **Statut** : 🟡 **PARTIELLEMENT IMPLÉMENTÉ**

-   ✅ Permissions hiérarchiques (Admin + OS Owner + OSP Owner)
-   ✅ Vérification des enfants avant suppression
-   ❌ Pas de notifications
-   ❌ Pas de validations

---

## 🔐 **NIVEAU 4 : ACTION**

### **Permissions de Création**

```php
public function canCreateAction()
{
    $user = Auth::user();
    return (method_exists($user, 'isAdminGeneral') && $user->isAdminGeneral()) ||
           ($this->selectedObjectifStrategique && $user->id == $this->selectedObjectifStrategique->owner_id) ||
           ($this->selectedObjectifSpecifique && $user->id == $this->selectedObjectifSpecifique->owner_id);
}
```

### **Permissions de Modification**

```php
public function canEditAction($action)
{
    $user = Auth::user();
    return (method_exists($user, 'isAdminGeneral') && $user->isAdminGeneral()) ||
           ($this->selectedObjectifStrategique && $user->id == $this->selectedObjectifStrategique->owner_id) ||
           ($this->selectedObjectifSpecifique && $user->id == $this->selectedObjectifSpecifique->owner_id) ||
           $user->id == $action->owner_id;
}
```

### **Permissions de Suppression**

```php
public function canDeleteAction($action)
{
    $user = Auth::user();
    $isAdmin = method_exists($user, 'isAdminGeneral') && $user->isAdminGeneral();
    $isOSOwner = $this->selectedObjectifStrategique && $user->id == $this->selectedObjectifStrategique->owner_id;
    $isOSPOwner = $this->selectedObjectifSpecifique && $user->id == $this->selectedObjectifSpecifique->owner_id;
    $isActionOwner = $user->id == $action->owner_id;

    // L'admin peut toujours supprimer
    if ($isAdmin) return true;

    // Les propriétaires peuvent supprimer s'il n'y a pas de sous-actions
    if ($isOSOwner || $isOSPOwner || $isActionOwner) {
        $hasChildren = $action->sousActions()->count() > 0;
        return !$hasChildren;
    }

    return false;
}
```

### **Notifications**

-   ❌ **Aucune notification automatique** lors de la création/modification
-   ❌ **Pas de système de validation** pour les actions

### **Statut** : 🟡 **PARTIELLEMENT IMPLÉMENTÉ**

-   ✅ Permissions hiérarchiques (Admin + OS Owner + OSP Owner + Action Owner)
-   ✅ Vérification des enfants avant suppression
-   ❌ Pas de notifications
-   ❌ Pas de validations

---

## 🔐 **NIVEAU 5 : SOUS-ACTION**

### **Permissions de Création**

```php
public function canCreateSousAction()
{
    $user = Auth::user();
    return (method_exists($user, 'isAdminGeneral') && $user->isAdminGeneral()) ||
           ($this->selectedObjectifStrategique && $user->id == $this->selectedObjectifStrategique->owner_id) ||
           ($this->selectedObjectifSpecifique && $user->id == $this->selectedObjectifSpecifique->owner_id) ||
           ($this->selectedAction && $user->id == $this->selectedAction->owner_id);
}
```

### **Permissions de Modification**

```php
public function canEditSousAction($sousAction)
{
    $user = Auth::user();
    $isAdmin = method_exists($user, 'isAdminGeneral') && $user->isAdminGeneral();
    $isSousActionOwner = $user->id == $sousAction->owner_id;
    $isActionOwner = $this->selectedAction && $user->id == $this->selectedAction->owner_id;

    // Seuls l'admin, le propriétaire de la sous-action et le propriétaire de l'action parent peuvent modifier
    return $isAdmin || $isSousActionOwner || $isActionOwner;
}
```

### **Permissions de Suppression**

```php
public function canDeleteSousAction($sousAction)
{
    $user = Auth::user();
    $isAdmin = method_exists($user, 'isAdminGeneral') && $user->isAdminGeneral();
    $isOSOwner = $this->selectedObjectifStrategique && $user->id == $this->selectedObjectifStrategique->owner_id;
    $isOSPOwner = $this->selectedObjectifSpecifique && $user->id == $this->selectedObjectifSpecifique->owner_id;
    $isActionOwner = $this->selectedAction && $user->id == $this->selectedAction->owner_id;
    $isSousActionOwner = $user->id == $sousAction->owner_id;

    // L'admin peut toujours supprimer
    if ($isAdmin) return true;

    // Les propriétaires peuvent supprimer
    return $isOSOwner || $isOSPOwner || $isActionOwner || $isSousActionOwner;
}
```

### **Permissions de Progression**

```php
// Utilise ProgressionValidationService pour la gestion des permissions
$permissionCheck = $progressionService->canModifyProgression($user, $sousAction, $newProgress);

if (!$permissionCheck['can_modify']) {
    if ($permissionCheck['requires_validation']) {
        // Créer une demande de validation pour diminution
        $validation = $progressionService->createProgressionDecreaseValidation(
            $sousAction, $user, $newProgress, 'Demande de diminution de progression'
        );
    }
}
```

### **Gestion de la Progression à 100%**

```php
// Gestion de la progression à 100% avec figement automatique à 99%
if ($newProgress >= 100) {
    // Utiliser le service pour gérer la progression à 100%
    $wasHandled = $progressionService->handleProgressionCompletion($sousAction, $user);

    if ($wasHandled) {
        // La progression a été figée à 99% et une validation a été créée
        $this->dispatch('toast', [
            'type' => 'warning',
            'message' => 'Progression figée à 99% en attente de validation. Demande de validation envoyée.'
        ]);
    }
}
```

### **Notifications**

-   ✅ **Notification de complétion** : Quand une sous-action passe à 100%
-   ✅ **Notification de validation** : Via ProgressionValidationService
-   ✅ **Notification de progression** : Via le système de validation

### **Validations**

-   ✅ **Validation de diminution** : Pour les diminutions de progression
-   ✅ **Validation de complétion** : Pour passer de 99% à 100%
-   ✅ **Système hiérarchique** : Validation selon la hiérarchie des propriétaires

### **Statut** : 🟢 **COMPLÈTEMENT IMPLÉMENTÉ**

-   ✅ Permissions hiérarchiques complètes
-   ✅ Système de validation sophistiqué
-   ✅ Notifications automatiques
-   ✅ Gestion de la progression bloquée

---

## 📊 **SYSTÈME DE NOTIFICATIONS**

### **Méthode `sendNotification`**

```php
private function sendNotification($userId, $type, $title, $message, $data = [])
{
    try {
        $notificationId = DB::table('notifications')->insertGetId([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'data' => json_encode($data),
            'read_at' => null,
            'priority' => 'normal',
            'channel' => 'database',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return true;
    } catch (\Exception $e) {
        Log::error('❌ Erreur envoi notification', [...]);
        return false;
    }
}
```

### **Types de Notifications Implémentés**

1. **`sous_action_completed`** : Sous-action terminée
2. **`validation_required`** : Demande de validation
3. **`progression_updated`** : Mise à jour de progression

---

## 🔄 **SYSTÈME DE VALIDATION**

### **ProgressionValidationService**

-   ✅ **Validation hiérarchique** : Selon les propriétaires
-   ✅ **Gestion de la progression à 100%** : Figement à 99%
-   ✅ **Validation de diminution** : Pour les diminutions
-   ✅ **Notifications automatiques** : Aux validateurs appropriés

### **Types de Validation**

1. **`progression_decrease`** : Diminution de progression
2. **`progression_completion`** : Passage à 100%

---

## 📋 **RÉSUMÉ DES IMPLÉMENTATIONS**

### **🟢 NIVEAUX COMPLÈTEMENT IMPLÉMENTÉS**

-   **Sous-Actions** : Permissions, notifications, validations, progression bloquée

### **🟡 NIVEAUX PARTIELLEMENT IMPLÉMENTÉS**

-   **Piliers** : Permissions de base uniquement
-   **Objectifs Stratégiques** : Permissions de base uniquement
-   **Objectifs Spécifiques** : Permissions de base uniquement
-   **Actions** : Permissions de base uniquement

### **❌ FONCTIONNALITÉS MANQUANTES**

-   **Notifications automatiques** pour les niveaux 1-4
-   **Système de validation** pour les niveaux 1-4
-   **Gestion des permissions avancées** pour les niveaux 1-4

---

## 🎯 **RECOMMANDATIONS D'AMÉLIORATION**

### **1. Implémenter les Notifications pour Tous les Niveaux**

```php
// Exemple pour la création d'un OS
if ($this->canCreateObjectifStrategique()) {
    // Créer l'OS
    $os = ObjectifStrategique::create($this->newOS);

    // Notifier le propriétaire du pilier
    if ($this->pilier->owner_id) {
        $this->sendNotification(
            $this->pilier->owner_id,
            'os_created',
            'Nouvel Objectif Stratégique créé',
            "Un nouvel objectif stratégique '{$os->libelle}' a été créé dans votre pilier."
        );
    }
}
```

### **2. Implémenter le Système de Validation pour Tous les Niveaux**

```php
// Exemple pour la suppression d'un OS
if ($this->canDeleteObjectifStrategique($objectifStrategique)) {
    // Créer une demande de validation
    $validation = Validation::create([
        'type' => 'os_deletion',
        'element_type' => 'objectif_strategique',
        'element_id' => $objectifStrategique->id,
        'requested_by' => Auth::id(),
        'validated_by' => $objectifStrategique->pilier->owner_id,
        'status' => 'pending'
    ]);
}
```

### **3. Améliorer la Gestion des Permissions Hiérarchiques**

```php
// Exemple de permission hiérarchique améliorée
public function canCreateObjectifStrategique()
{
    $user = Auth::user();

    // Admin peut tout faire
    if ($user->isAdminGeneral()) return true;

    // Propriétaire de pilier peut créer des OS dans son pilier
    if ($this->pilier && $user->id == $this->pilier->owner_id) return true;

    return false;
}
```

---

## 🎉 **CONCLUSION**

La Vue Hiérarchique V2 a un **système de permissions solide** mais **inégalement implémenté** :

-   ✅ **Sous-Actions** : Système complet et sophistiqué
-   🟡 **Niveaux 1-4** : Permissions de base uniquement
-   ❌ **Notifications et validations** : Manquantes pour la plupart des niveaux

**Recommandation** : Étendre le système de notifications et de validations des sous-actions aux autres niveaux pour une cohérence complète.



