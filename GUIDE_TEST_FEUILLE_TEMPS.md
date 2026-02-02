# Guide de Test - Feuille de Temps Quotidienne

## 📋 Préparation

### 1. Exécuter les migrations
```bash
php artisan migrate
```
Vérifiez que les tables `time_entries` et `recurring_time_entries` sont créées.

### 2. Vérifier les routes
```bash
php artisan route:list | grep time-entries
```
Vous devriez voir toutes les routes pour time-entries.

---

## 🧪 Tests Fonctionnels

### Test 1 : Navigation et Accès

1. **Connexion**
   - Connectez-vous à l'application
   - Vérifiez que le lien "Feuille de temps" apparaît dans la sidebar (icône horloge)

2. **Accès à la page principale**
   - Cliquez sur "Feuille de temps"
   - Vérifiez que la page index s'affiche avec :
     - Header avec titre "Ma Feuille de Temps"
     - 3 cartes de statistiques (Aujourd'hui, Cette semaine, Ce mois)
     - Barre de filtres
     - Tableau des entrées (vide au début)

---

### Test 2 : Création d'une Activité (Mode Plage Horaire)

1. **Accéder au formulaire**
   - Cliquez sur "Nouvelle activité"
   - Vérifiez que le formulaire s'ouvre

2. **Remplir le formulaire - Mode Plage Horaire**
   - Date : Sélectionnez aujourd'hui (ou une date récente)
   - Mode : Sélectionnez "Plage horaire" (par défaut)
   - Heure début : `08:00`
   - Heure fin : `10:00`
   - Vérifiez que la durée calculée s'affiche automatiquement (2h)
   - Description : `Réunion avec les agents de AFG pour planification`
   - Élément : Laissez vide pour l'instant
   - Récurrence : Non coché

3. **Sauvegarder**
   - Cliquez sur "Enregistrer"
   - Vérifiez le message de succès
   - Vérifiez que l'entrée apparaît dans la liste

4. **Vérifier l'affichage**
   - Dans la liste, vérifiez :
     - Date correcte
     - Heures correctes
     - Durée affichée (badge coloré)
     - Description complète

---

### Test 3 : Création d'une Activité (Mode Durée)

1. **Nouvelle activité**
   - Cliquez sur "Nouvelle activité"

2. **Remplir le formulaire - Mode Durée**
   - Date : Aujourd'hui
   - Mode : Sélectionnez "Durée"
   - Durée : `2.5` (pour 2h30)
   - Heure début (optionnel) : `14:00`
   - Description : `Assistance utilisateur - résolution problèmes`
   - Sauvegarder

3. **Vérifier**
   - L'entrée apparaît avec la durée de 2h30
   - Si heure début fournie, vérifiez qu'elle est enregistrée

---

### Test 4 : Création avec Lien à un Élément

1. **Nouvelle activité**
   - Créez une nouvelle activité

2. **Lier à un élément**
   - Type d'élément : Sélectionnez "Pilier" (ou OS/OSP selon vos données)
   - Élément : Utilisez Select2 pour rechercher et sélectionner un élément
   - Vérifiez que le badge de prévisualisation apparaît
   - Sauvegarder

3. **Vérifier**
   - Dans la liste, vérifiez que le badge de l'élément apparaît
   - Le code de l'élément doit être visible

---

### Test 5 : Activité Récurrente

1. **Créer une activité récurrente**
   - Nouvelle activité
   - Remplissez date, heures, description
   - Cochez "Créer une activité récurrente"

2. **Configurer la récurrence**
   - Fréquence : Sélectionnez "Hebdomadaire"
   - Jours : Cochez "Lun", "Mer", "Ven"
   - Date de fin : Sélectionnez une date dans 1 mois
   - Vérifiez la prévisualisation : "Cette activité sera créée tous les Lun, Mer, Ven."
   - Sauvegarder

3. **Vérifier**
   - L'activité apparaît dans la liste avec l'indicateur de récurrence
   - Note : Les entrées récurrentes seront générées automatiquement par la commande scheduled

---

### Test 6 : Détection de Chevauchement

1. **Créer une première activité**
   - Date : Aujourd'hui
   - Heure : `09:00 - 11:00`
   - Sauvegarder

2. **Créer une activité qui chevauche**
   - Nouvelle activité
   - Date : Aujourd'hui
   - Heure : `10:00 - 12:00` (chevauche avec la première)
   - Sauvegarder

3. **Vérifier l'avertissement**
   - Un modal d'avertissement doit apparaître
   - Message : "Cette activité chevauche avec X autre(s) activité(s)"
   - Options : "Annuler" ou "Continuer quand même"

4. **Continuer quand même**
   - Cliquez sur "Continuer quand même"
   - Vérifiez que l'activité est créée malgré le chevauchement
   - Dans la liste, les deux activités doivent apparaître

---

### Test 7 : Modification d'une Activité

1. **Modifier une activité récente**
   - Dans la liste, cliquez sur l'icône "Modifier" (crayon) d'une activité créée aujourd'hui
   - Vérifiez que le formulaire s'ouvre avec les données pré-remplies

2. **Modifier les données**
   - Changez l'heure de fin : `11:30` au lieu de `11:00`
   - Modifiez la description
   - Sauvegarder

3. **Vérifier**
   - Message de succès
   - Les modifications apparaissent dans la liste

4. **Tester la limite de 7 jours**
   - Essayez de modifier une activité de plus de 7 jours
   - Vérifiez que le message d'erreur apparaît : "Vous ne pouvez modifier que les activités des 7 derniers jours"

---

### Test 8 : Suppression d'une Activité

1. **Supprimer une activité récente**
   - Cliquez sur l'icône "Supprimer" (poubelle)
   - Confirmez la suppression
   - Vérifiez le message de succès
   - Vérifiez que l'activité disparaît de la liste

2. **Tester la limite**
   - Essayez de supprimer une activité de plus de 7 jours
   - Vérifiez que c'est impossible

---

### Test 9 : Filtres de Recherche

1. **Filtre par date**
   - Dans les filtres, sélectionnez :
     - Date début : Il y a 7 jours
     - Date fin : Aujourd'hui
   - Cliquez sur "Rechercher"
   - Vérifiez que seules les activités de cette période s'affichent

2. **Filtre par description**
   - Dans "Recherche", tapez un mot-clé de votre description
   - Vérifiez que seules les activités contenant ce mot s'affichent

3. **Filtre par élément**
   - Sélectionnez un type d'élément (Pilier/OS/OSP)
   - Vérifiez que seules les activités liées à ce type s'affichent

4. **Réinitialiser**
   - Cliquez sur "Réinitialiser"
   - Vérifiez que tous les filtres sont effacés et toutes les activités s'affichent

---

### Test 10 : Vue Calendrier Mensuel

1. **Accéder au calendrier**
   - Cliquez sur "Vue Calendrier" dans la page index
   - Vérifiez que le calendrier mensuel s'affiche par défaut

2. **Navigation**
   - Cliquez sur la flèche gauche : Le mois précédent s'affiche
   - Cliquez sur la flèche droite : Le mois suivant s'affiche
   - Cliquez sur "Aujourd'hui" : Retour au mois actuel

3. **Affichage des activités**
   - Vérifiez que vos activités apparaissent dans les cellules des jours correspondants
   - Vérifiez que :
     - Les heures sont affichées
     - La description est tronquée
     - Le badge de l'élément apparaît si présent
     - Le total d'heures du jour apparaît en bas de la cellule

4. **Créer depuis le calendrier**
   - Cliquez sur une cellule de jour vide
   - Vérifiez que le formulaire de création s'ouvre avec la date pré-remplie

5. **Modifier depuis le calendrier**
   - Cliquez sur une activité dans le calendrier
   - Vérifiez que le formulaire d'édition s'ouvre

---

### Test 11 : Vue Calendrier Hebdomadaire

1. **Basculer en vue hebdomadaire**
   - Dans le calendrier, activez le toggle "Hebdomadaire"
   - Vérifiez que la vue timeline s'affiche

2. **Navigation**
   - Utilisez les flèches pour naviguer entre les semaines
   - Vérifiez que la semaine affichée change

3. **Affichage**
   - Vérifiez que :
     - Les colonnes représentent les jours de la semaine
     - Les lignes représentent les heures (8h-18h)
     - Les activités apparaissent aux bonnes heures
     - Les totaux par jour apparaissent en bas

4. **Créer depuis la timeline**
   - Cliquez sur une cellule horaire vide
   - Vérifiez que le formulaire s'ouvre avec date et heure pré-remplies

---

### Test 12 : Statistiques et Totaux

1. **Vérifier les cartes de statistiques**
   - Dans la page index, vérifiez les 3 cartes :
     - Total aujourd'hui : Doit afficher les heures d'aujourd'hui
     - Total cette semaine : Doit afficher les heures de la semaine
     - Total ce mois : Doit afficher les heures du mois

2. **Vérifier les totaux dans le calendrier**
   - Dans le calendrier mensuel, vérifiez les badges de totaux sous chaque jour
   - Dans le calendrier hebdomadaire, vérifiez les totaux en bas de chaque colonne

3. **Ajouter des activités et vérifier**
   - Créez plusieurs activités sur différents jours
   - Vérifiez que les totaux se mettent à jour automatiquement

---

### Test 13 : Export PDF

1. **Exporter en PDF**
   - Dans la page index, cliquez sur "Exporter" > "PDF"
   - Vérifiez que le PDF se télécharge

2. **Vérifier le contenu du PDF**
   - Ouvrez le PDF téléchargé
   - Vérifiez que :
     - Le header contient le nom de l'utilisateur et la date d'export
     - Toutes les activités sont listées
     - Les totaux sont affichés
     - Le format est correct et lisible

3. **Exporter avec filtres**
   - Appliquez des filtres (par exemple, dernière semaine)
   - Exportez en PDF
   - Vérifiez que seules les activités filtrées sont dans le PDF

---

### Test 14 : Export Excel

1. **Exporter en Excel**
   - Cliquez sur "Exporter" > "Excel"
   - Vérifiez que le fichier .xlsx se télécharge

2. **Vérifier le contenu Excel**
   - Ouvrez le fichier Excel
   - Vérifiez que :
     - Les colonnes sont : Date, Heure début, Heure fin, Durée, Description, Élément
     - Toutes les activités sont présentes
     - La ligne de totaux est en bas
     - Le formatage est correct (en-têtes colorés, bordures)

---

### Test 15 : Vue Admin - Liste Toutes les Feuilles de Temps

1. **Accéder en tant qu'admin**
   - Connectez-vous avec un compte admin_general
   - Allez dans Admin > Feuilles de temps (ou directement `/admin/time-entries`)

2. **Vérifier l'affichage**
   - Vérifiez les statistiques globales :
     - Total entrées
     - Utilisateurs actifs
     - Entrées aujourd'hui

3. **Filtres admin**
   - Filtrez par utilisateur : Sélectionnez un utilisateur
   - Filtrez par période : Sélectionnez une plage de dates
   - Vérifiez que les résultats se filtrent correctement

4. **Voir les détails d'un utilisateur**
   - Cliquez sur "Voir détails" pour un utilisateur
   - Vérifiez que la page de détails s'affiche avec toutes ses activités

---

### Test 16 : Vue Admin - Statistiques

1. **Accéder aux statistiques**
   - Allez dans Admin > Feuilles de temps > Statistiques
   - Ou directement `/admin/time-entries/stats`

2. **Vérifier l'affichage**
   - Vérifiez que le tableau affiche :
     - Tous les utilisateurs
     - Total heures par utilisateur
     - Nombre d'entrées
     - Jours manquants (badge rouge si > 0)

3. **Filtres de période**
   - Changez la période (début/fin)
   - Vérifiez que les statistiques se recalculent

---

### Test 17 : Activités Récurrentes (Commande)

1. **Créer une activité récurrente**
   - Créez une activité avec récurrence quotidienne
   - Notez la date de création

2. **Exécuter la commande manuellement**
   ```bash
   php artisan time-entries:generate-recurring
   ```
   - Vérifiez que les entrées récurrentes sont générées pour aujourd'hui

3. **Vérifier dans la base de données**
   ```bash
   php artisan tinker
   ```
   ```php
   \App\Models\TimeEntry::where('is_recurring', false)->where('date', today())->get();
   ```
   - Vérifiez que les entrées générées sont présentes

---

### Test 18 : Rappels Quotidiens (Commande)

1. **Préparer un utilisateur sans activité hier**
   - Créez un utilisateur de test
   - Assurez-vous qu'il n'a pas d'activité pour hier

2. **Exécuter la commande manuellement**
   ```bash
   php artisan time-entries:send-reminders
   ```
   - Vérifiez dans les logs que l'email est envoyé
   - Vérifiez votre boîte mail (si configurée)

3. **Vérifier le contenu de l'email**
   - L'email doit contenir :
     - Le nom de l'utilisateur
     - La date manquante
     - Un lien vers le formulaire de création

---

### Test 19 : Responsive Design

1. **Test Mobile (< 768px)**
   - Ouvrez les outils de développement (F12)
   - Activez le mode responsive
   - Sélectionnez un appareil mobile (ex: iPhone)
   - Testez :
     - La sidebar se masque automatiquement
     - Le calendrier mensuel devient une liste verticale
     - Le calendrier hebdomadaire a un scroll horizontal
     - Les formulaires s'empilent verticalement

2. **Test Tablette (768px - 992px)**
   - Testez avec une résolution tablette
   - Vérifiez que l'affichage s'adapte correctement

3. **Test Desktop (> 992px)**
   - Vérifiez que tout s'affiche correctement en grand écran

---

### Test 20 : Validation et Erreurs

1. **Test validation formulaire**
   - Essayez de créer une activité sans description
   - Vérifiez que le message d'erreur apparaît
   - Essayez avec une heure de fin avant l'heure de début
   - Vérifiez que l'erreur est détectée

2. **Test limites**
   - Essayez de modifier une activité de plus de 7 jours
   - Vérifiez le message d'erreur
   - Essayez de supprimer une activité de plus de 7 jours
   - Vérifiez le message d'erreur

3. **Test permissions**
   - Connectez-vous avec un utilisateur normal
   - Essayez d'accéder à `/admin/time-entries`
   - Vérifiez que l'accès est refusé (403)

---

## 🔍 Vérifications Techniques

### Vérifier les logs
```bash
tail -f storage/logs/laravel.log
```
Surveillez les erreurs pendant vos tests.

### Vérifier la base de données
```bash
php artisan tinker
```
```php
// Vérifier les entrées
\App\Models\TimeEntry::count();

// Vérifier les récurrences
\App\Models\TimeEntry::where('is_recurring', true)->count();

// Vérifier les relations
$user = \App\Models\User::first();
$user->timeEntries()->count();
```

### Vérifier les commandes scheduled
```bash
php artisan schedule:list
```
Vérifiez que les commandes `time-entries:generate-recurring` et `time-entries:send-reminders` sont planifiées.

---

## ✅ Checklist de Validation

- [ ] Migrations exécutées sans erreur
- [ ] Navigation accessible depuis la sidebar
- [ ] Création d'activité (plage horaire) fonctionne
- [ ] Création d'activité (durée) fonctionne
- [ ] Lien à un élément fonctionne
- [ ] Activités récurrentes créées
- [ ] Détection de chevauchement fonctionne
- [ ] Modification d'activité fonctionne
- [ ] Suppression d'activité fonctionne
- [ ] Limite de 7 jours respectée
- [ ] Filtres de recherche fonctionnent
- [ ] Calendrier mensuel affiche correctement
- [ ] Calendrier hebdomadaire affiche correctement
- [ ] Statistiques et totaux corrects
- [ ] Export PDF fonctionne
- [ ] Export Excel fonctionne
- [ ] Vue admin accessible (admin uniquement)
- [ ] Statistiques admin fonctionnent
- [ ] Commande récurrence fonctionne
- [ ] Commande rappels fonctionne
- [ ] Responsive design fonctionne
- [ ] Validations fonctionnent
- [ ] Permissions respectées

---

## 🐛 Dépannage

### Problème : Les migrations ne passent pas
```bash
php artisan migrate:fresh
php artisan migrate
```

### Problème : Les routes ne fonctionnent pas
```bash
php artisan route:clear
php artisan cache:clear
```

### Problème : Les styles ne s'appliquent pas
```bash
php artisan view:clear
php artisan cache:clear
```

### Problème : Les commandes scheduled ne s'exécutent pas
Vérifiez que le cron est configuré :
```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

---

## 📝 Notes

- Les activités récurrentes sont générées automatiquement chaque jour à 00:00
- Les rappels sont envoyés chaque jour à 09:00
- Pour tester les commandes immédiatement, exécutez-les manuellement
- Les totaux se calculent automatiquement à chaque affichage
- Les chevauchements sont détectés mais autorisés (avec avertissement)
