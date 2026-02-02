# Guide de Test - Améliorations UX Mobile

## 📱 Tests à Effectuer sur Mobile

### Prérequis
1. Ouvrir l'application sur un appareil mobile ou utiliser les outils de développement (F12 > Mode responsive)
2. Sélectionner un appareil mobile (iPhone, Android)
3. Tester en portrait et paysage

---

## ✅ Sprint 1 - Fonctionnalités Prioritaires

### 1. Vue Liste Calendrier Mensuel Mobile

**Test** :
1. Aller sur `/time-entries/calendar` sur mobile (< 768px)
2. **Vérifier** :
   - Le calendrier mensuel s'affiche en **vue liste** (cartes empilées)
   - Chaque jour avec activité = carte avec date, activités, total heures
   - Bouton "+" sur chaque carte pour créer une activité
   - Les jours sans activité n'apparaissent pas (ou apparaissent avec "Aucune activité")
   - Navigation par swipe gauche/droite change de mois

**Résultat attendu** : Vue liste lisible et utilisable, pas de scroll horizontal

---

### 2. Formulaire Wizard Mobile

**Test** :
1. Sur mobile, cliquer sur "Créer une activité" ou un bouton "+"
2. **Vérifier** : Redirection vers `/time-entries/create?wizard=1`
3. **Étape 1 - Date et Heure** :
   - Header compact avec "Étape 1/4" et barre de progression
   - Champs Date, Heure début, Heure fin
   - Presets rapides (1h, 2h, 3h, 4h, Journée) fonctionnent
   - Bouton "Suivant" visible
4. **Étape 2 - Description** :
   - Champ description avec compteur
   - Suggestions fréquentes (si disponibles)
   - Boutons "Précédent" et "Suivant"
5. **Étape 3 - Élément** :
   - Sélection type d'élément
   - Sélection élément (optionnel)
   - Peut être ignorée
6. **Étape 4 - Récurrence** :
   - Switch pour activer récurrence
   - Options de fréquence
   - Jours de la semaine (si hebdomadaire)
   - Bouton "Enregistrer" visible
7. **Soumission** :
   - Cliquer sur "Enregistrer"
   - Vérifier que l'activité est créée

**Résultat attendu** : Formulaire en 4 étapes, navigation fluide, création réussie

---

### 3. Bottom Navigation Bar

**Test** :
1. Sur mobile, vérifier la barre de navigation en bas d'écran
2. **Vérifier** :
   - 5 icônes : Liste, Calendrier, Créer (bouton central plus grand), Stats, Menu
   - Le bouton actif est surligné
   - Le bouton "Créer" est plus grand et centré
   - Cliquer sur chaque icône redirige vers la bonne page
3. **Test Menu** :
   - Cliquer sur "Menu"
   - Menu slide-in depuis la gauche
   - Overlay sombre en arrière-plan
   - Fermeture par clic sur overlay ou swipe gauche

**Résultat attendu** : Navigation accessible, toujours visible, menu fonctionnel

---

### 4. Actions Swipe Améliorées

**Test** :
1. Sur mobile, aller sur `/time-entries` (liste)
2. **Swipe gauche** sur une activité :
   - Menu de suppression apparaît
   - Bouton "Supprimer" visible
   - Auto-fermeture après 5 secondes
3. **Swipe droite** sur une activité :
   - Redirection vers l'édition
4. **Test dans calendrier mobile** :
   - Swipe sur une carte de jour
   - Swipe sur une activité dans la timeline

**Résultat attendu** : Gestes swipe fonctionnels, feedback visuel clair

---

### 5. Timeline Verticale Calendrier Hebdomadaire

**Test** :
1. Aller sur `/time-entries/calendar?view=week` sur mobile
2. **Vérifier** :
   - Affichage en **timeline verticale** (une carte par jour)
   - Chaque jour = carte avec header (date, total heures) et liste d'activités
   - Activités triées par heure
   - Tap sur activité = édition
   - Bouton "+" sur chaque carte pour créer

**Résultat attendu** : Timeline verticale, scroll vertical uniquement, activités cliquables

---

### 6. Liste Activités en Cartes

**Test** :
1. Aller sur `/time-entries` sur mobile
2. **Vérifier** :
   - Affichage en **cartes** (pas de tableau)
   - Groupement par jour
   - Chaque activité = carte avec horaires, description, durée, élément
   - Actions swipe fonctionnent
   - Pull to refresh (tirer vers le bas) rafraîchit

**Résultat attendu** : Cartes lisibles, pas de scroll horizontal, gestes fonctionnels

---

### 7. Header Compact

**Test** :
1. Vérifier tous les headers sur mobile
2. **Vérifier** :
   - Hauteur réduite (padding 1.5rem au lieu de 4rem)
   - Description masquée
   - Icônes masquées
   - Titre plus petit
   - Boutons d'action masqués (remplacés par bottom nav)

**Résultat attendu** : Headers compacts, plus d'espace pour le contenu

---

## 🎯 Tests de Performance Mobile

### Temps de Chargement
1. Ouvrir les outils de développement (F12)
2. Onglet Network > Throttling : "Slow 3G"
3. Charger `/time-entries/calendar`
4. **Vérifier** : Temps de chargement < 3s

### Interactions
1. Tester toutes les interactions (tap, swipe, scroll)
2. **Vérifier** : Latence < 100ms, animations fluides (60 FPS)

---

## 📋 Checklist Complète

### Fonctionnalités Core
- [ ] Calendrier mensuel : Vue liste sur mobile
- [ ] Calendrier hebdomadaire : Timeline verticale sur mobile
- [ ] Formulaire wizard : 4 étapes fonctionnelles
- [ ] Bottom nav : 5 boutons, navigation correcte
- [ ] Swipe actions : Gauche (supprimer), Droite (modifier)
- [ ] Liste activités : Cartes au lieu de tableau
- [ ] Header : Compact sur mobile

### UX Mobile
- [ ] Tous les boutons ≥ 44px (taille tactile)
- [ ] Pas de zoom involontaire (font-size: 16px sur inputs)
- [ ] Navigation one-handed (bottom nav accessible)
- [ ] Feedback visuel immédiat (animations, toasts)
- [ ] Safe area iPhone (pas de contenu masqué par encoche)

### Compatibilité
- [ ] iOS Safari
- [ ] Android Chrome
- [ ] Portrait et paysage
- [ ] Différentes tailles d'écran (320px - 768px)

---

## 🐛 Problèmes Connus à Vérifier

1. **Safe area iPhone** : Vérifier que le bottom nav n'est pas masqué par l'encoche
2. **Pull to refresh** : Vérifier que ça fonctionne sur iOS
3. **Swipe navigation** : Vérifier que le swipe mois/semaine fonctionne
4. **Wizard récurrence** : Vérifier que le format de recurring_pattern est correct

---

## 📝 Notes de Test

**Date** : _______________
**Appareil** : _______________
**Navigateur** : _______________

**Problèmes rencontrés** :
1. 
2. 
3. 

**Suggestions** :
1. 
2. 
3. 
