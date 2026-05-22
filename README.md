# Projet Rent a Car - A2 LYON 2026

## Langages et technos utilisés

- **PHP** - Framework MVC
- **MySQL** - Base de données
- **JavaScript** - Interactivité front-end
- **CSS** - Styling et responsive design
- **Composer** - Gestionnaire de dépendances
- **PHPUnit** - Tests unitaires
- **Playwright** - Tests end-to-end
- **Calendly** - Reservations

[## User Stories réalisées](https://persowebdev.atlassian.net/?continue=https%3A%2F%2Fpersowebdev.atlassian.net%2Fwelcome%2Fsoftware%3FprojectId%3D10075&atlOrigin=eyJpIjoiYTFiZTNjMDg3M2YwNGQ2NmE4ZjBkN2E4NzFiMzM0YzgiLCJwIjoiamlyYS1zb2Z0d2FyZSJ9)

## Fonctionnalités non réalisées

- Historique des réservations utilisateur

## Structure du projet

```
.
├── public/
│   ├── index.php
│   ├── api/
│   │   └── reserved-dates.php
│   ├── images/
│   └── style/
│       ├── layout.css
│       ├── homepage.css
│       ├── vehicule.css
│       ├── vehicules.css
│       ├── reservation.css
│       ├── detail.css
│       └── style.css
├── src/
│   ├── Controllers/
│   │   └── HomeController.php
│   ├── Models/
│   │   └── Vehicule.php
│   ├── Views/
│   │   ├── layout.php
│   │   ├── 404.php
│   │   └── App/
│   │       ├── homepage.php
│   │       ├── vehicule.php
│   │       ├── detail.php
│   │       └── reservation.php
│   ├── config/
│   │   └── config.php
│   ├── Route.php
│   ├── Router.php
│   ├── Helper.php
│   └── Validator.php
├── test/
│   └── testTest.php
├── vendor/
├── data/
│   ├── data-structure.sql
│   ├── data-fixtures.sql
│   └── rentacar.sql
├── composer.json
└── README.md
```

## Installation et démarrage

### Installation

1. Cloner le projet

```bash
git clone https://github.com/EdenSchoolFrance/Rent_a_car_A2_2026
cd Rent_a_car_A2_2026/code
```

2. Installer les dépendances

```bash
composer install
```

3. Lancer le serveur

```bash
php -S localhost:8000 -t public/
```

4. Accéder à l'application

```
http://localhost:8000
```

## Tests

### Tests unitaires

```bash
composer require --dev phpunit/phpunit
./vendor/bin/phpunit test/
```

## Ressources

Liens des users stories : https://github.com/orgs/EdenSchoolFrance/projects/49

Jira: https://persowebdev.atlassian.net/?continue=https%3A%2F%2Fpersowebdev.atlassian.net%2Fwelcome%2Fsoftware%3FprojectId%3D10075&atlOrigin=eyJpIjoiYTFiZTNjMDg3M2YwNGQ2NmE4ZjBkN2E4NzFiMzM0YzgiLCJwIjoiamlyYS1zb2Z0d2FyZSJ9
