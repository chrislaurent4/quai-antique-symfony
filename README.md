# 🍽️ Quai Antique — Application de gestion de restaurant

![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?logo=php&logoColor=white)
![Symfony](https://img.shields.io/badge/Symfony-5.4-000000?logo=symfony)
![MySQL](https://img.shields.io/badge/MySQL-8.4-4479A1?logo=mysql&logoColor=white)
![Doctrine](https://img.shields.io/badge/Doctrine-ORM-FC6A31)
![Statut](https://img.shields.io/badge/Statut-En%20d%C3%A9veloppement-orange)

## Présentation

Quai Antique est une application web en développement pour gérer un restaurant, ses menus, ses plats et ses réservations. Je réalise ce projet dans le cadre de ma formation Développeur Web et Web Mobile (DWWM) chez Studi.

Le back-end expose **12 routes HTTP** pour créer, consulter, modifier et supprimer des restaurants, des plats et des catégories. Les contrôleurs Symfony renvoient du JSON et utilisent Doctrine ORM pour lire et écrire les données dans MySQL.

[Routes de l’API](#routes-de-lapi) · [Installation locale](#installation-locale) · [Validation technique](#validation-technique)

## Routes de l’API

Chaque ligne correspond à une opération CRUD. Le paramètre `{id}` désigne l’identifiant numérique de la ressource.

| Opération | Méthode | Restaurant | Plat | Catégorie | Succès |
|---|---|---|---|---|---|
| Créer | POST | `/api/restaurant` | `/api/food` | `/api/category` | 201 |
| Consulter | GET | `/api/restaurant/{id}` | `/api/food/{id}` | `/api/category/{id}` | 200 |
| Modifier | PUT | `/api/restaurant/{id}` | `/api/food/{id}` | `/api/category/{id}` | 200 |
| Supprimer | DELETE | `/api/restaurant/{id}` | `/api/food/{id}` | `/api/category/{id}` | 200 |

> **Périmètre de l’exercice**  
> Les routes POST et PUT utilisent des valeurs définies dans les contrôleurs. Elles ne lisent pas encore de corps JSON. Les opérations d’écriture modifient réellement la base locale. L’authentification reste à développer.

Les contrôleurs renvoient `404 Not Found` si la ressource demandée est absente et prévoient une réponse `409 Conflict` en cas de violation d’une contrainte d’unicité lors d’une création ou d’une modification.

### Exemple de lecture

Après le démarrage du serveur, adapter l’adresse et l’identifiant à l’environnement local. Cette requête lit une catégorie existante.

```bash
curl -i http://127.0.0.1:8000/api/category/1
```

Exemple de réponse après modification du titre de la catégorie

```json
{
  "id": 1,
  "uuid": "72ed0b5f-0de9-49d0-a7fe-21e5a0f8ee80",
  "title": "Plats de résistance",
  "createdAt": "2026-12-31 13:46:00",
  "updatedAt": "2026-12-31 13:57:52"
}
```

À la création, `updatedAt` vaut `null`. La modification renseigne cette date et conserve l’identifiant, l’UUID et la date de création.

## Technologies utilisées

| Technologie | Utilisation |
|---|---|
| PHP 8.4 et Symfony 5.4 | Contrôleurs, routage HTTP et réponses JSON |
| Doctrine ORM | Mapping objet-relationnel, requêtes et persistance |
| Doctrine Migrations | Versionnement du schéma SQL |
| Symfony MakerBundle | Génération des entités et des contrôleurs |
| Symfony UID | Génération des UUID v4 |
| MySQL 8.4 | Stockage relationnel et contraintes d’intégrité |
| Composer | Gestion des dépendances |
| Symfony CLI, curl et Firefox | Serveur local et tests manuels de l’API |
| Git et GitHub | Gestion de versions et publication du code |

## Architecture de la base de données

### Entités principales

| Entité | Responsabilité |
|---|---|
| Restaurant | Informations et horaires du restaurant |
| Picture | Photographies du restaurant |
| Booking | Réservations des clients |
| Menu | Menus proposés |
| Category | Catégories de plats et de menus |
| Food | Plats disponibles |

### Diagramme relationnel

```mermaid
erDiagram
    RESTAURANT ||--o{ PICTURE : possede
    RESTAURANT ||--o{ BOOKING : accueille
    RESTAURANT ||--o{ MENU : propose
    MENU ||--o{ MENU_CATEGORY : contient
    CATEGORY ||--o{ MENU_CATEGORY : regroupe
    FOOD ||--o{ FOOD_CATEGORY : appartient
    CATEGORY ||--o{ FOOD_CATEGORY : classe
```

### Relations Doctrine

| Entités | Relation |
|---|---|
| Restaurant / Picture | OneToMany |
| Restaurant / Booking | OneToMany |
| Restaurant / Menu | OneToMany |
| Menu / Category | ManyToMany |
| Food / Category | ManyToMany |

Doctrine génère deux tables de jointure pour les relations ManyToMany, `menu_category` et `food_category`. Une clé primaire composite empêche de créer deux fois la même association dans chaque table.

## État actuel du développement

- [x] Initialiser Symfony et configurer MySQL
- [x] Créer six entités et leurs repositories
- [x] Définir les relations, les contraintes d’unicité et les tables de jointure
- [x] Exécuter les migrations et vérifier l’intégrité référentielle
- [x] Valider le schéma Doctrine
- [x] Implémenter les CRUD Restaurant, Food et Category
- [x] Tester manuellement les 12 routes et vérifier les données dans MySQL
- [ ] Créer l’entité User
- [ ] Mettre en place l’authentification et la gestion des utilisateurs
- [ ] Développer les fonctionnalités de réservation
- [ ] Développer l’interface utilisateur

## Installation locale

### Prérequis

- PHP 8.4 avec l’extension PDO MySQL
- Composer et Symfony CLI
- MySQL 8.4
- Git

### 1. Cloner le dépôt

```bash
git clone https://github.com/chrislaurent4/quai-antique-symfony.git
cd quai-antique-symfony
```

### 2. Configurer l’environnement

Sur un nouveau clone, créer les fichiers de configuration. Si ces fichiers existent déjà, conserver les réglages locaux.

```bash
cp -n .env.example .env
cp -n .env.example .env.local
```

Dans `.env.local`, renseigner les identifiants MySQL et remplacer la valeur de `APP_SECRET` par une clé aléatoire personnelle.

### 3. Installer les dépendances

```bash
symfony composer install
```

### 4. Créer la base de données

```bash
symfony console doctrine:database:create
```

### 5. Exécuter les migrations

```bash
symfony console doctrine:migrations:migrate
```

### 6. Vérifier la cohérence du schéma

```bash
symfony console doctrine:schema:validate
```

### 7. Démarrer le serveur de développement

```bash
symfony server:start
```

Utiliser l’adresse affichée par Symfony CLI. Dans un second terminal, à la racine du projet, afficher les routes disponibles.

```bash
symfony console debug:router
```

## Sécurité et configuration

Le fichier `.gitignore` exclut les fichiers de configuration locale du dépôt. Le modèle `.env.example` contient des identifiants fictifs. L’API est destinée aux exercices en environnement local.

## Compétences mobilisées

- Traduire un modèle physique de données en entités PHP et définir leurs relations.
- Injecter les repositories et l’EntityManager dans les contrôleurs Symfony.
- Associer une méthode HTTP à une route et construire une réponse JSON.
- Gérer les ressources absentes et les conflits d’unicité.
- Vérifier les effets d’une requête HTTP à l’aide de SQL.
- Versionner le schéma avec Doctrine Migrations et le code avec Git.

## Validation technique

Les quatre migrations exécutées ont produit huit tables applicatives et sept clés étrangères. La commande `doctrine:schema:validate` a confirmé la cohérence du mapping et sa synchronisation avec MySQL.

J’ai testé manuellement les quatre opérations sur chacune des trois ressources avec curl et Firefox. Pour tester la suppression, j’ai créé un deuxième enregistrement, puis vérifié en SQL que le premier était toujours présent.

| Test manuel | Résultat observé |
|---|---|
| POST | Création avec un identifiant et un UUID |
| GET sur un identifiant existant | Données de la ressource au format JSON |
| GET sur un identifiant absent | Message indiquant que la ressource est introuvable |
| PUT suivi d’un GET | Nouvelles valeurs enregistrées et date de création conservée |
| DELETE suivi d’un SELECT | Seul l’enregistrement de test a été supprimé |

## Auteur

**Christophe Laurent** · [Mon profil GitHub](https://github.com/chrislaurent4)

Développeur Web et Web Mobile en formation chez Studi, en préparation du titre professionnel DWWM.
