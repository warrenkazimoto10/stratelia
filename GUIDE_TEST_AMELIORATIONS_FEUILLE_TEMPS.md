# Guide de Test - Améliorations Module Feuille de Temps

Ce guide couvre toutes les nouvelles fonctionnalités ajoutées au module feuille de temps.

## 📋 Prérequis

1. **Base de données** : Assurez-vous que la migration a été exécutée :
   ```bash
   php artisan migrate
   ```

2. **Cache** : Videz les caches si nécessaire :
   ```bash
   php artisan optimize:clear
   ```

3. **Utilisateurs** : Ayez au moins 2 utilisateurs dans la base :
   - 1 utilisateur normal
   - 1 administrateur général (pour tester les fonctionnalités admin)

---

## 🎯 1. Templates d'Activités Personnels

### 1.1 Créer un template depuis une activité existante

1. **Créer une activité normale** :
   - Aller sur `/time-entries/create`
   - Remplir : Date, Heure début (09:00), Heure fin (10:00), Description "Réunion quotidienne"
   - Enregistrer

2. **Créer un template depuis cette activité** :
   - Sur la page de liste des activités (`/time-entries`), cliquer sur "Modifier" pour l'activité créée
   - Chercher un bouton "Créer template depuis cette activité" (ou aller directement sur `/activity-templates/create?from_entry={id}`)
   - OU aller sur `/activity-templates/create` et remplir manuellement

### 1.2 Créer un template manuellement

1. Aller sur `/activity-templates` (ou cliquer sur "Templates" dans le menu)
2. Cliquer sur "Nouveau template"
3. Remplir le formulaire :
   - **Nom** : "Réunion équipe"
   - **Description** : "Réunion hebdomadaire avec l'équipe"
   - **Heure début** : 14:00
   - **Heure fin** : 15:00
   - **Élément** (optionnel) : Lier à un pilier/OS/OSP
4. Cliquer sur "Enregistrer"
5. **Vérifier** : Le template apparaît dans la liste avec compteur d'utilisation à 0

### 1.3 Utiliser un template

**Méthode 1 - Depuis la page templates** :
1. Aller sur `/activity-templates`
2. Cliquer sur "Utiliser" sur un template
3. **Vérifier** : Une nouvelle activité est créée avec la date du jour

**Méthode 2 - Depuis le formulaire de création** :
1. Aller sur `/time-entries/create`
2. Dans la colonne de droite, voir la section "Templates rapides"
3. Cliquer sur un template
4. **Vérifier** : Le formulaire est pré-rempli avec les données du template

### 1.4 Modifier un template

1. Aller sur `/activity-templates`
2. Cliquer sur l'icône "Modifier" (crayon)
3. Modifier le nom ou la description
4. Cocher "Template par défaut" si souhaité
5. Enregistrer
6. **Vérifier** : Les modifications sont sauvegardées

### 1.5 Supprimer un template

1. Aller sur `/activity-templates`
2. Cliquer sur l'icône "Supprimer" (poubelle)
3. Confirmer la suppression
4. **Vérifier** : Le template disparaît de la liste

---

## ⚡ 2. Création Rapide depuis Calendrier (Quick Add)

### 2.1 Ouvrir le modal depuis le calendrier mensuel

1. Aller sur `/time-entries/calendar`
2. Cliquer sur une cellule de jour vide
3. **Vérifier** : Un modal s'ouvre avec :
   - Date pré-remplie
   - Champs Heure début, Heure fin, Description
   - Bouton "Plus d'options" pour formulaire complet

### 2.2 Créer une activité rapide

1. Dans le modal quick-add :
   - Vérifier que la date est correcte
   - Remplir Heure début : 10:00
   - Remplir Heure fin : 11:00
   - Remplir Description : "Appel client"
2. Cliquer sur "Enregistrer"
3. **Vérifier** :
   - Le modal se ferme
   - Un toast de succès s'affiche
   - La page se rafraîchit et l'activité apparaît dans le calendrier

### 2.3 Ouvrir le modal depuis le calendrier hebdomadaire

1. Aller sur `/time-entries/calendar?view=week`
2. Cliquer sur une cellule horaire vide (par exemple, 14:00 d'un jour)
3. **Vérifier** : Le modal s'ouvre avec l'heure pré-remplie (14:00 - 15:00)

### 2.4 Tester "Plus d'options"

1. Ouvrir le modal quick-add
2. Cliquer sur "Plus d'options"
3. **Vérifier** : Redirection vers le formulaire complet avec les données pré-remplies

---

## 🖱️ 3. Drag & Drop dans le Calendrier

### 3.1 Déplacer une activité (drag)

**Prérequis** : Avoir au moins une activité dans le calendrier hebdomadaire

1. Aller sur `/time-entries/calendar?view=week`
2. **Glisser** une activité (bloc coloré) vers un autre créneau horaire
3. **Vérifier** :
   - L'activité se déplace visuellement pendant le drag
   - Au relâchement, un appel API est fait
   - Si succès : Toast de confirmation + rafraîchissement
   - Si chevauchement : Message d'avertissement avec option de continuer

### 3.2 Redimensionner une activité (resize)

1. Dans le calendrier hebdomadaire, survoler le bord inférieur d'une activité
2. **Glisser** le bord pour agrandir/rétrécir
3. **Vérifier** :
   - La hauteur change visuellement
   - Au relâchement, l'heure de fin est mise à jour
   - Toast de confirmation

### 3.3 Dupliquer une activité (Ctrl+drag)

1. Maintenir **Ctrl** (ou **Cmd** sur Mac)
2. **Glisser** une activité vers un autre jour
3. **Vérifier** :
   - Une copie est créée avec "(copie)" dans la description
   - L'activité originale reste inchangée

### 3.4 Tester les erreurs de drag & drop

1. Créer deux activités qui se chevauchent manuellement
2. Essayer de déplacer une activité pour qu'elle chevauche l'autre
3. **Vérifier** : Message d'avertissement avec option d'ignorer le chevauchement

---

## 📊 4. Statistiques Avancées

### 4.1 Accéder aux statistiques

1. Aller sur `/time-entries/stats`
2. **Vérifier** : Page avec :
   - Filtres (Période, Date début, Date fin)
   - Cartes de résumé (Total heures, Activités, Moyenne/jour, Taux complétion)
   - Graphique d'évolution (ligne)
   - Graphique de répartition par élément (camembert)

### 4.2 Tester les filtres

1. Changer la période : "30 derniers jours", "12 dernières semaines", "12 derniers mois"
2. Modifier les dates début/fin manuellement
3. Cliquer sur "Appliquer les filtres"
4. **Vérifier** : Les graphiques se mettent à jour

### 4.3 Vérifier les graphiques

1. **Graphique évolution** :
   - Doit afficher une courbe avec les heures par jour
   - Au survol, afficher les détails (heures)

2. **Graphique répartition** :
   - Doit afficher un camembert avec les éléments stratégiques
   - Au survol, afficher le pourcentage

### 4.4 Tester l'API statistiques

1. Ouvrir la console développeur (F12)
2. Aller sur `/api/time-entries/stats/data?period=month`
3. **Vérifier** : Retour JSON avec toutes les données statistiques

---

## 👨‍💼 5. Dashboard Admin

### 5.1 Accéder au dashboard (Admin uniquement)

1. Se connecter en tant qu'administrateur général
2. Aller sur `/admin/time-entries/dashboard`
3. **Vérifier** : Page avec :
   - KPIs (Utilisateurs actifs, Total heures, Total activités, Activités aujourd'hui)
   - Tableau des utilisateurs avec stats
   - Section "Utilisateurs inactifs" (si applicable)

### 5.2 Tester les filtres

1. Modifier les dates début/fin
2. Cliquer sur "Appliquer"
3. **Vérifier** : Les métriques se mettent à jour

### 5.3 Vérifier le tableau utilisateurs

1. **Vérifier** les colonnes :
   - Nom utilisateur
   - Heures totales
   - Nombre d'activités
   - Jours manquants
   - Taux de complétion (barre de progression)
   - Bouton "Voir"

2. Cliquer sur "Voir" pour un utilisateur
3. **Vérifier** : Redirection vers la page détaillée de l'utilisateur

### 5.4 Tester les alertes utilisateurs inactifs

1. Créer un utilisateur qui n'a pas d'activité depuis 7+ jours
2. Aller sur le dashboard admin
3. **Vérifier** : Section "Utilisateurs inactifs" apparaît avec cet utilisateur

---

## 📦 6. Export en Masse (Admin)

### 6.1 Accéder à l'export en masse

1. Se connecter en tant qu'admin
2. Aller sur `/admin/time-entries/batch-export`
3. **Vérifier** : Page avec :
   - Liste des utilisateurs (checkboxes)
   - Sélection de période
   - Choix de format (ZIP ou Excel consolidé)

### 6.2 Exporter en ZIP

1. Sélectionner plusieurs utilisateurs (cocher les cases)
2. Choisir une période (ex: ce mois)
3. Sélectionner "ZIP avec fichiers PDF individuels"
4. Cliquer sur "Exporter"
5. **Vérifier** :
   - Un fichier ZIP est téléchargé
   - Le ZIP contient un PDF par utilisateur sélectionné

### 6.3 Exporter en Excel consolidé

1. Sélectionner plusieurs utilisateurs
2. Choisir une période
3. Sélectionner "Excel consolidé"
4. Cliquer sur "Exporter"
5. **Vérifier** :
   - Un fichier Excel est téléchargé
   - Le fichier contient une feuille par utilisateur
   - Chaque feuille contient les activités de l'utilisateur

### 6.4 Tester la validation

1. Ne sélectionner aucun utilisateur
2. Cliquer sur "Exporter"
3. **Vérifier** : Message d'erreur "Vous devez sélectionner au moins un utilisateur"

---

## 📱 7. Améliorations Mobile

### 7.1 Tester sur mobile/tablette

1. Ouvrir l'application sur un appareil mobile ou utiliser les outils de développement (F12 > Mode responsive)
2. Aller sur `/time-entries/calendar`
3. **Vérifier** :
   - Le calendrier s'adapte à la taille d'écran
   - Les boutons sont assez grands pour le tactile (min 44px)
   - La navigation est simplifiée

### 7.2 Tester les gestes swipe

1. Sur mobile, dans la liste des activités (`/time-entries`)
2. **Swipe vers la gauche** sur une ligne d'activité
3. **Vérifier** : Menu d'actions apparaît (supprimer)
4. **Swipe vers la droite**
5. **Vérifier** : Redirection vers l'édition

### 7.3 Tester les formulaires mobiles

1. Aller sur `/time-entries/create` sur mobile
2. **Vérifier** :
   - Les champs sont empilés verticalement
   - Les inputs sont assez grands
   - Pas de zoom automatique sur iOS (font-size: 16px)

---

## ♿ 8. Accessibilité

### 8.1 Navigation clavier

1. Utiliser **Tab** pour naviguer dans la page
2. **Vérifier** :
   - Le focus est visible (outline coloré)
   - L'ordre de tabulation est logique

### 8.2 Raccourcis clavier

1. **C** : Doit ouvrir le formulaire de création
2. **E** : Sur une ligne de tableau, doit ouvrir l'édition
3. **Escape** : Doit fermer les modals ouverts
4. **Flèches gauche/droite** : Dans le calendrier, doit naviguer entre les mois

### 8.3 Lecteur d'écran

1. Activer un lecteur d'écran (NVDA, JAWS, VoiceOver)
2. Naviguer dans les pages
3. **Vérifier** :
   - Les éléments ont des labels ARIA appropriés
   - Les actions sont annoncées
   - Les formulaires sont accessibles

### 8.4 Contraste et couleurs

1. Vérifier visuellement que le contraste est suffisant
2. Tester avec des outils comme WAVE ou axe DevTools
3. **Vérifier** : Ratio de contraste WCAG AA minimum

---

## 🎨 9. Animations et Feedback Visuel

### 9.1 Tester les animations

1. Créer une nouvelle activité
2. **Vérifier** : Animation d'apparition (fade in + scale)

3. Supprimer une activité
4. **Vérifier** : Animation de disparition (fade out + scale down)

### 9.2 Tester les toasts

1. Créer une activité
2. **Vérifier** : Toast de succès en haut à droite

3. Essayer de créer une activité avec erreur
4. **Vérifier** : Toast d'erreur avec message approprié

### 9.3 Tester les états de chargement

1. Faire une action qui prend du temps (export, statistiques)
2. **Vérifier** : Spinner ou skeleton screen pendant le chargement

---

## 🔍 10. Tests de Régression

### 10.1 Vérifier les fonctionnalités existantes

1. **Création normale** : `/time-entries/create` fonctionne toujours
2. **Édition** : `/time-entries/{id}/edit` fonctionne toujours
3. **Suppression** : La suppression fonctionne toujours
4. **Export individuel** : PDF et Excel fonctionnent toujours
5. **Calendrier** : Les vues mensuelle et hebdomadaire fonctionnent

### 10.2 Vérifier les validations

1. Essayer de créer une activité sans description
2. **Vérifier** : Message d'erreur en français

3. Essayer de créer avec heure fin < heure début
4. **Vérifier** : Message d'erreur approprié

---

## 🐛 11. Tests d'Erreurs

### 11.1 Tester les chevauchements

1. Créer une activité de 9h à 10h
2. Essayer de créer une autre de 9h30 à 10h30
3. **Vérifier** : Avertissement de chevauchement avec option d'ignorer

### 11.2 Tester les permissions

1. Se connecter en tant qu'utilisateur normal
2. Essayer d'accéder à `/admin/time-entries/dashboard`
3. **Vérifier** : Erreur 403 (Accès refusé)

### 11.3 Tester les limites de modification

1. Créer une activité datée d'il y a 8 jours
2. Essayer de la modifier
3. **Vérifier** : Message "Vous ne pouvez modifier que les activités des 7 derniers jours"

---

## ✅ Checklist de Validation

### Fonctionnalités Core
- [ ] Templates : Création, modification, suppression, utilisation
- [ ] Quick Add : Modal s'ouvre, création fonctionne
- [ ] Drag & Drop : Déplacement, redimensionnement, duplication
- [ ] Statistiques : Graphiques s'affichent, filtres fonctionnent
- [ ] Dashboard Admin : Métriques correctes, tableaux affichés
- [ ] Export Batch : ZIP et Excel fonctionnent

### UX/UI
- [ ] Mobile : Responsive, gestes swipe
- [ ] Accessibilité : Navigation clavier, ARIA, contraste
- [ ] Animations : Transitions fluides, feedback visuel
- [ ] Toasts : Messages de succès/erreur s'affichent

### Technique
- [ ] Routes : Toutes les routes sont accessibles
- [ ] API : Endpoints JSON fonctionnent
- [ ] Validation : Messages d'erreur en français
- [ ] Performance : Pas de ralentissement notable

---

## 📝 Notes de Test

**Date du test** : _______________
**Testeur** : _______________
**Version** : _______________

**Problèmes rencontrés** :
1. 
2. 
3. 

**Suggestions d'amélioration** :
1. 
2. 
3. 

---

## 🚀 Commandes Utiles

```bash
# Vider tous les caches
php artisan optimize:clear

# Voir les routes
php artisan route:list --name=time-entries
php artisan route:list --name=activity-templates

# Tester les migrations
php artisan migrate:status

# Lancer les tests (si créés)
php artisan test --filter TimeEntry
```

---

## 📞 Support

En cas de problème :
1. Vérifier les logs : `storage/logs/laravel.log`
2. Vérifier la console navigateur (F12)
3. Vérifier les routes : `php artisan route:list`
4. Vérifier les caches : `php artisan optimize:clear`
