# 🎯 Optimisation des Emails - Stratelia

## ⚠️ Problème Identifié

Le système actuel peut envoyer **beaucoup trop d'emails** dans certains cas :

### Exemple de Surcharge

**Scénario** : Un utilisateur modifie le taux d'avancement d'un **Objectif spécifique**

**Emails envoyés actuellement** :
1. ✅ Email à l'Owner de l'OSP
2. ✅ Email à l'Owner de l'OS parent
3. ✅ Email à l'Owner du Pilier parent
4. ✅ Email à **TOUS** les admins généraux

**Si on a 5 admins généraux** → **7 emails** pour une seule modification !

**Si plusieurs OSP sont modifiés rapidement** → **Dozaines d'emails** en quelques minutes !

---

## 🔧 Solutions Proposées

### **Solution 1 : Seuil Minimum de Changement**

Ne pas envoyer d'email si le changement est trop petit.

```php
// Dans NotificationService.php
public function notifyAvancementChange(...)
{
    // Calculer la différence
    $difference = abs($newValue - $oldValue);
    
    // Seuil minimum : 5% de changement
    if ($difference < 5.0) {
        // Créer seulement la notification, pas d'email
        // ...
        return;
    }
    
    // Sinon, envoyer l'email normalement
}
```

**Avantages** :
- ✅ Réduit les emails pour les petits ajustements
- ✅ Garde les emails pour les changements significatifs

---

### **Solution 2 : Désactiver les Emails pour les Admins Généraux**

Les admins généraux reçoivent déjà toutes les notifications dans l'interface. Ils n'ont pas besoin d'emails pour chaque changement.

```php
// Dans NotificationService.php -> getUsersForElement()
case 'objectif_specifique':
    // Owner de l'OSpec + owner de l'OS + owner du pilier
    // ❌ SUPPRIMER : Admins généraux
    break;
```

**Avantages** :
- ✅ Réduit drastiquement le nombre d'emails
- ✅ Les admins peuvent toujours voir les changements dans l'interface

---

### **Solution 3 : Digest Quotidien/Hebdomadaire**

Au lieu d'envoyer un email immédiatement, regrouper les notifications dans un digest.

**Option A : Digest Quotidien**
- Tous les changements de la journée regroupés dans un seul email
- Envoyé le soir à 18h

**Option B : Digest Hebdomadaire**
- Tous les changements de la semaine regroupés
- Envoyé le vendredi après-midi

**Avantages** :
- ✅ Réduit le nombre d'emails à 1 par jour/semaine
- ✅ Permet une vue d'ensemble
- ✅ Moins de spam dans la boîte de réception

**Inconvénients** :
- ❌ Moins réactif (pas d'alerte immédiate)
- ❌ Plus complexe à implémenter

---

### **Solution 4 : Rate Limiting par Utilisateur**

Limiter le nombre d'emails qu'un utilisateur peut recevoir dans une période donnée.

```php
// Exemple : Maximum 3 emails de progression par heure
$recentEmails = EmailLog::where('user_id', $user->id)
    ->where('type', 'progression')
    ->where('created_at', '>', now()->subHour())
    ->count();
    
if ($recentEmails >= 3) {
    // Ne pas envoyer, mais créer la notification
    return;
}
```

**Avantages** :
- ✅ Protège contre le spam
- ✅ Garde la réactivité pour les premiers changements

---

### **Solution 5 : Préférences Granulaires**

Permettre aux utilisateurs de choisir la fréquence :

- **Immédiat** : Email à chaque changement
- **Quotidien** : Digest quotidien
- **Hebdomadaire** : Digest hebdomadaire
- **Désactivé** : Pas d'emails, seulement notifications dans l'interface

---

## 🎯 Recommandation : Solution Hybride

### **Implémentation Recommandée**

1. **Seuil minimum de 5%** pour les emails de progression
2. **Exclure les admins généraux** des emails de progression (ils ont déjà l'interface)
3. **Garder les emails immédiats** pour :
   - ✅ Validations (demandes et résultats) - **Important**
   - ✅ Reporting (rappel hebdomadaire) - **Important**
4. **Ajouter une préférence** : "Fréquence des emails de progression"
   - Options : Immédiat / Quotidien / Hebdomadaire / Désactivé

### **Résultat Attendu**

**Avant** :
- Modification de 10 OSP → **70 emails** (10 × 7 destinataires)

**Après** :
- Modification de 10 OSP → **~20-30 emails** (seulement aux owners directs)
- Ou **0 email** si digest quotidien activé → **1 digest le soir**

---

## 📊 Impact Estimé

| Scénario | Avant | Après (Solution 1+2) | Réduction |
|----------|-------|----------------------|-----------|
| 1 OSP modifié | 7 emails | 3 emails | **-57%** |
| 10 OSP modifiés | 70 emails | 30 emails | **-57%** |
| 1 OSP modifié (<5%) | 7 emails | 0 emails | **-100%** |

---

## 🚀 Plan d'Implémentation

### **Phase 1 : Corrections Immédiates** (Rapide)

1. ✅ Ajouter seuil minimum de 5% pour progression
2. ✅ Exclure admins généraux des emails de progression
3. ✅ Ajouter logique de rate limiting basique

### **Phase 2 : Améliorations** (Moyen terme)

1. ✅ Ajouter préférence "Fréquence emails progression"
2. ✅ Implémenter digest quotidien optionnel
3. ✅ Dashboard de statistiques d'emails envoyés

### **Phase 3 : Optimisations Avancées** (Long terme)

1. ✅ Système de digest intelligent (regroupe par type)
2. ✅ Préférences granulaires par type d'élément
3. ✅ Analytics des emails (taux d'ouverture, clics)

---

## 💡 Code d'Exemple

### **Modification de NotificationService.php**

```php
public function notifyAvancementChange($elementType, $elementId, $oldValue, $newValue, $element = null)
{
    try {
        // ✅ Solution 1 : Seuil minimum
        $difference = abs($newValue - $oldValue);
        if ($difference < 5.0) {
            // Créer seulement la notification, pas d'email
            Log::info("Changement trop petit ({$difference}%), pas d'email");
            // ... créer notification seulement
            return;
        }
        
        $users = $this->getUsersForElement($elementType, $elementId, $element);
        $element = $element ?: $this->getElement($elementType, $elementId);
        $elementName = $this->getElementLabel($elementType, $element);
        
        foreach ($users as $user) {
            // ✅ Solution 2 : Exclure admins généraux
            if ($user->isAdminGeneral()) {
                // Les admins ont déjà les notifications dans l'interface
                continue;
            }
            
            // ... reste du code
        }
    } catch (\Exception $e) {
        Log::error("Erreur lors de la création de notification d'avancement: " . $e->getMessage());
    }
}
```

---

## ✅ Actions Immédiates Recommandées

1. **Activer le seuil de 5%** immédiatement
2. **Exclure les admins généraux** des emails de progression
3. **Garder les emails critiques** (validations, reporting) inchangés

**Temps estimé** : 30 minutes
**Impact** : Réduction de 50-70% des emails de progression

---

**Dernière mise à jour** : {{ date('Y-m-d') }}
