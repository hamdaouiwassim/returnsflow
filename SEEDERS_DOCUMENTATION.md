# Documentation des Seeders - ReturnFlow

## Vue d'ensemble
Cette documentation décrit tous les seeders créés pour peupler la base de données de l'application ReturnFlow avec des données de démonstration réalistes.

## Seeders Disponibles

### 1. ProductSeeder
**Fichier**: `database/seeders/ProductSeeder.php`

**Objectif**: Créer une variété de produits dans différentes catégories pour démontrer le système de gestion des retours.

**Produits créés**: 56 produits répartis en 8 catégories principales

#### Catégories de produits :
- **Électronique et Informatique** (8 produits)
  - Smartphones, ordinateurs, tablettes, écrans, casques, claviers, souris, enceintes
- **Vêtements et Accessoires** (8 produits)
  - Jeans, t-shirts, pulls, robes, chaussures, sacs, montres, ceintures
- **Maison et Jardin** (8 produits)
  - Électroménager, cuisine, éclairage, plantes, tondeuses, barbecues
- **Sport et Loisirs** (8 produits)
  - Cyclisme, tennis, football, yoga, musculation, surf, camping, golf
- **Livres et Médias** (8 produits)
  - Littérature, fantasy, science-fiction, films, musique, jeux vidéo, puzzles
- **Beauté et Santé** (8 produits)
  - Soins visage, parfums, coiffure, hygiène, compléments, aromathérapie

#### Exemples de produits :
- Samsung Galaxy S23 (ELEC-001)
- Jean Levi's 501 Original (VET-001)
- Machine à café Nespresso (MAI-001)
- Vélo de route Trek Domane (SPO-001)
- Le Petit Prince (LIV-001)
- Crème hydratante La Roche-Posay (BEA-001)

---

### 2. SavAgentSeeder
**Fichier**: `database/seeders/SavAgentSeeder.php`

**Objectif**: Créer des agents SAV spécialisés pour gérer les retours de produits.

**Agents créés**: 7 agents SAV avec spécialisations

#### Agents SAV :
1. **Marie Dubois** - Électronique et informatique
   - Email: marie.dubois@sav.returnflow.com
   - Spécialisation: Produits électroniques et informatiques

2. **Thomas Martin** - Vêtements et accessoires
   - Email: thomas.martin@sav.returnflow.com
   - Spécialisation: Textile et accessoires

3. **Sophie Bernard** - Maison et jardin
   - Email: sophie.bernard@sav.returnflow.com
   - Spécialisation: Électroménager et jardinage

4. **Lucas Petit** - Sport et loisirs
   - Email: lucas.petit@sav.returnflow.com
   - Spécialisation: Équipements sportifs

5. **Emma Roux** - Livres et médias
   - Email: emma.roux@sav.returnflow.com
   - Spécialisation: Littérature et médias

6. **Antoine Moreau** - Généraliste
   - Email: antoine.moreau@sav.returnflow.com
   - Spécialisation: Tous types de produits

7. **Julie Leroy** - Supervision et formation
   - Email: julie.leroy@sav.returnflow.com
   - Rôle: Superviseur SAV

**Mot de passe par défaut**: `password123`

---

### 3. AdminUserSeeder
**Fichier**: `database/seeders/AdminUserSeeder.php`

**Objectif**: Créer des comptes utilisateurs administrateurs et gestionnaires.

**Utilisateurs créés**: 4 comptes avec différents niveaux d'accès

#### Comptes administrateurs :
1. **Admin Principal**
   - Email: admin@returnflow.com
   - Mot de passe: admin123
   - Rôle: Administrateur système

2. **Gestionnaire SAV**
   - Email: manager@sav.returnflow.com
   - Mot de passe: manager123
   - Rôle: Gestion des équipes SAV

3. **Superviseur Qualité**
   - Email: quality@returnflow.com
   - Mot de passe: quality123
   - Rôle: Contrôle qualité des retours

4. **Responsable Client**
   - Email: customer@returnflow.com
   - Mot de passe: customer123
   - Rôle: Service client et relations

---

### 4. ReturnRequestSeeder
**Fichier**: `database/seeders/ReturnRequestSeeder.php`

**Objectif**: Créer des exemples de retours avec tous les nouveaux champs pour démontrer le système complet.

**Retours créés**: 8 exemples de retours avec différents scénarios

#### Exemples de retours :
1. **Smartphone défectueux** - Écran cassé, en réparation
2. **Jean mauvaise taille** - Erreur de livraison, en attente client
3. **Machine à café défectueuse** - Ne s'allume plus, test en cours
4. **Vélo freins défaillants** - En attente fournisseur
5. **Livre endommagé** - Erreur de livraison, résolu
6. **Crème allergie** - Retour refusé, en attente validation
7. **Casque audio défectueux** - Son déformé, test en cours
8. **Chaussures mauvaise couleur** - Erreur de livraison, en attente client

#### Statuts d'avancement inclus :
- Nouveau
- En attente client
- En attente fournisseur
- En réparation
- Test en cours
- Résolu
- En attente validation

---

## Utilisation des Seeders

### Exécution individuelle
```bash
# Exécuter un seeder spécifique
php artisan db:seed --class=ProductSeeder
php artisan db:seed --class=SavAgentSeeder
php artisan db:seed --class=AdminUserSeeder
php artisan db:seed --class=ReturnRequestSeeder
```

### Exécution complète
```bash
# Exécuter tous les seeders
php artisan db:seed
```

### Ordre d'exécution recommandé
1. **ProductSeeder** - Créer les produits
2. **SavAgentSeeder** - Créer les agents SAV
3. **AdminUserSeeder** - Créer les utilisateurs admin
4. **ReturnRequestSeeder** - Créer les exemples de retours

---

## Données de Démonstration

### Statistiques globales
- **Total produits**: 56 produits
- **Total agents SAV**: 7 agents spécialisés
- **Total utilisateurs admin**: 4 comptes
- **Total retours exemples**: 8 scénarios

### Couverture des fonctionnalités
- ✅ Tous les types de produits couverts
- ✅ Agents SAV spécialisés par catégorie
- ✅ Différents statuts de retours
- ✅ Tous les stades d'avancement SAV
- ✅ Informations client complètes
- ✅ Notes internes détaillées
- ✅ Assignations d'agents réalistes

---

## Maintenance et Mise à Jour

### Ajouter de nouveaux produits
Modifiez le `ProductSeeder` en ajoutant de nouveaux produits dans le tableau `$products`.

### Ajouter de nouveaux agents SAV
Modifiez le `SavAgentSeeder` en ajoutant de nouveaux agents dans le tableau `$agents`.

### Ajouter de nouveaux retours exemples
Modifiez le `ReturnRequestSeeder` en ajoutant de nouveaux scénarios dans le tableau `$returnRequests`.

### Réinitialiser les données
```bash
# Supprimer toutes les données et relancer les seeders
php artisan migrate:fresh --seed
```

---

## Notes importantes

1. **Mots de passe par défaut**: Tous les utilisateurs ont des mots de passe simples pour la démonstration
2. **Données réalistes**: Les données sont conçues pour simuler un environnement de production réel
3. **Relations**: Les seeders gèrent automatiquement les relations entre les modèles
4. **Validation**: Toutes les données respectent les règles de validation des modèles
5. **Performance**: Les seeders sont optimisés pour une exécution rapide

---

## Support et Dépannage

### Problèmes courants
- **Erreur de clés étrangères**: Vérifiez l'ordre d'exécution des seeders
- **Données manquantes**: Assurez-vous que tous les seeders ont été exécutés
- **Conflits de données**: Utilisez `migrate:fresh --seed` pour un démarrage propre

### Logs et débogage
Les seeders affichent des informations détaillées lors de l'exécution pour faciliter le débogage. 