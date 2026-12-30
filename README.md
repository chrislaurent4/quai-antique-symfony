# 🍽️ Quai Antique — Application de gestion de restaurant

![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?logo=php&logoColor=white)
![Symfony](https://img.shields.io/badge/Symfony-5.4-000000?logo=symfony)
![MySQL](https://img.shields.io/badge/MySQL-8.4-4479A1?logo=mysql&logoColor=white)
![Doctrine](https://img.shields.io/badge/Doctrine-ORM-FC6A31)
![Status](https://img.shields.io/badge/Statut-En%20développement-orange)

## Présentation

Quai Antique est un projet d'application web destiné à la gestion
d'un restaurant, de ses menus, de ses plats et de ses réservations.

Ce projet est réalisé dans le cadre de ma formation
Développeur Web et Web Mobile (DWWM) chez Studi.

Il me permet de mettre en pratique la conception d'une architecture
back-end avec Symfony et la gestion d'une base de données relationnelle
avec Doctrine ORM et MySQL.

## Objectifs du projet

- Concevoir une base de données relationnelle.
- Traduire un modèle physique de données en entités PHP.
- Implémenter les relations entre les entités.
- Garantir l'intégrité référentielle des données.
- Gérer les évolutions du schéma avec les migrations Doctrine.
- Versionner le projet avec Git et GitHub.

## Technologies utilisées

| Technologie | Utilisation |
|---|---|
| PHP 8.4 | Langage back-end |
| Symfony 5.4 | Framework PHP |
| Doctrine ORM | Mapping objet-relationnel |
| Doctrine Migrations | Versionnement du schéma SQL |
| Symfony MakerBundle | Génération des entités |
| MySQL 8.4 | Base de données relationnelle |
| Composer | Gestion des dépendances |
| Git et GitHub | Gestion de versions |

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

Les relations ManyToMany reposent sur deux tables de jointure
générées automatiquement par Doctrine.

- `menu_category`
- `food_category`

Chaque table de jointure utilise une clé primaire composite
afin de garantir l'unicité des associations.

## État actuel du développement

- [x] Initialisation du projet Symfony
- [x] Configuration de MySQL
- [x] Création des six entités principales
- [x] Création des repositories
- [x] Configuration des relations Doctrine
- [x] Mise en place des contraintes d'unicité
- [x] Création des tables de jointure
- [x] Exécution des migrations
- [x] Vérification de l'intégrité référentielle
- [x] Validation du schéma Doctrine
- [ ] Création de l'entité User
- [ ] Authentification et gestion des utilisateurs
- [ ] Développement des fonctionnalités de réservation
- [ ] Développement de l'interface utilisateur

## Installation locale

### Prérequis

- PHP 8.4 avec l'extension PDO MySQL
- Composer
- Symfony CLI
- MySQL 8.4
- Git

### 1. Cloner le dépôt

```bash
git clone https://github.com/chrislaurent4/quai-antique-symfony.git
cd quai-antique-symfony
```

### 2. Configurer l'environnement

```bash
cp .env.example .env
cp .env.example .env.local
```

Renseigner les identifiants MySQL de l'environnement local
dans `.env.local` et remplacer la valeur de `APP_SECRET`
par une clé aléatoire personnelle.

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

## Sécurité et configuration

Les fichiers contenant les paramètres locaux de connexion
sont exclus du dépôt grâce au fichier `.gitignore`.

Le fichier `.env.example` fournit un modèle de configuration
avec des identifiants fictifs.

## Compétences mobilisées

- Programmation orientée objet en PHP
- Conception de bases de données relationnelles
- Utilisation d'un ORM
- Modélisation des relations entre entités
- Manipulation du langage SQL
- Gestion des migrations
- Utilisation du terminal
- Versionnement du code source

## Validation technique

À ce stade du développement, le schéma MySQL comprend
huit tables applicatives et sept clés étrangères.

Quatre migrations ont été exécutées avec succès.

La commande `doctrine:schema:validate` confirme la cohérence
du mapping Doctrine et sa synchronisation avec MySQL.

## Auteur

**Christophe Laurent**

Développeur Web et Web Mobile en formation chez Studi.

Projet réalisé dans le cadre de ma préparation au titre
professionnel Développeur Web et Web Mobile.

[Mon profil GitHub](https://github.com/chrislaurent4)