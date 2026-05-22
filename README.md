# 🚗 RentCar — Car Rental Web Application

Application web de location de véhicules développée en PHP (architecture MVC maison), avec une base de données MySQL.

---

## 📋 Table des matières

- [Aperçu du projet](#aperçu-du-projet)
- [Stack technique](#stack-technique)
- [Structure du projet](#structure-du-projet)
- [Installation](#installation)
- [Fonctionnalités](#fonctionnalités)
- [Routes](#routes)
- [Base de données](#base-de-données)
- [Véhicules disponibles](#véhicules-disponibles)

---

## Aperçu du projet

RentCar est un site de location de voitures permettant aux utilisateurs de parcourir un catalogue de véhicules, d'appliquer des filtres, de consulter les fiches détaillées et de réserver un véhicule pour une période donnée.

---

## Stack technique

- **Back-end** : PHP 8+ (MVC sans framework)
- **Base de données** : MySQL / MariaDB
- **Front-end** : HTML, CSS natif, JavaScript vanilla
- **Calendrier** : [Flatpickr](https://flatpickr.js.org/) (sélection de plages de dates)
- **Serveur** : Apache (`.htaccess` avec `mod_rewrite`)

---

## Structure du projet

```
/
├── public/                  # Racine web (point d'entrée)
│   ├── index.php            # Front controller
│   ├── .htaccess            # Réécriture d'URL
│   ├── style.css / menu.css / ...
│   └── assets/              # Images, icônes SVG, photos des véhicules
│
├── src/
│   ├── config/
│   │   ├── config.php       # Constantes (chemins, DB)
│   │   ├── database.php     # Connexion PDO
│   │   └── db.sql           # Schéma + données de démo
│   ├── Controllers/
│   │   └── VehicleController.php
│   ├── Models/
│   │   ├── VehicleModel.php
│   │   └── ReservationModel.php
│   ├── Views/
│   │   ├── Layout.php       # Template principal (header/footer)
│   │   ├── Homepage.php
│   │   ├── Vehicles.php
│   │   ├── detail.php
│   │   ├── Booking.php
│   │   └── 404.php
│   ├── Router.php
│   ├── Route.php
│   ├── Validator.php
│   └── helper.php
│
└── tests/
    └── VehicleModelTest.php
```

---

## Installation

### Prérequis

- PHP 8.0 ou supérieur
- MySQL 5.7+ ou MariaDB 10+
- Apache avec `mod_rewrite` activé

### Étapes

1. **Cloner le dépôt** et placer les fichiers sur votre serveur web (la racine doit pointer vers `/public`).

2. **Créer la base de données** :
   ```bash
   mysql -u root -p < src/config/db.sql
   ```

3. **Configurer la connexion** dans `src/config/config.php` :
   ```php
   define('HOST',     'localhost');
   define('DATABASE', 'rentcar');
   define('USER',     'root');
   define('PASSWORD', '');
   ```

4. **Activer `mod_rewrite`** sur Apache et s'assurer que le `.htaccess` est pris en compte (`AllowOverride All`).

5. Accéder à l'application via `http://localhost/`.

---

## Fonctionnalités

### 🏠 Page d'accueil (`/`)

- **Hero section** avec accroche et bouton "View all cars".
- **Formulaire de recherche rapide** permettant de filtrer par :
  - Type de véhicule (Sedan, SUV, Minivan…)
  - Type d'énergie (essence, diesel, hybride, électrique)
  - Type de boîte de vitesses (manuelle, automatique)
- Redirection directe vers la page catalogue avec les filtres appliqués dans l'URL.
- **Grille de véhicules** affichant les modèles disponibles avec photo, prix par jour, boîte, carburant et climatisation.
- **Section "À propos"** mettant en avant trois arguments : Disponibilité, Confort, Économies.

---

### 🚘 Catalogue de véhicules (`/vehicles`)

- **Filtres dynamiques** organisés en trois rangées de boutons :
  - Par **type de véhicule** (All / Sedan / SUV / Minivan…)
  - Par **type d'énergie** (All / essence / diesel…)
  - Par **boîte de vitesses** (All / manuelle / automatique)
- Les filtres sont combinables et se reflètent dans l'URL (`/vehicles/:type/:fuel/:transmission`), rendant les résultats partageables.
- Affichage d'un message si aucun véhicule ne correspond aux critères.
- **Bande de logos** des marques partenaires : Toyota, Ford, Mercedes, Jeep, BMW, Audi.

---

### 🔍 Fiche détaillée d'un véhicule (`/detail/:id`)

- **Galerie photo interactive** : une image principale et jusqu'à 2 miniatures cliquables (JavaScript natif). La miniature active est mise en surbrillance.
- **Spécifications techniques** présentées en grille :
  - Boîte de vitesses
  - Type d'énergie
  - Type de véhicule
  - Nombre de portes
  - Climatisation (Oui / Non)
  - Nombre de places
- **Liste des équipements** (GPS, Bluetooth, Sièges chauffants, Caméra de recul, Toit ouvrant) récupérée dynamiquement depuis la table de liaison `vehicle_equipment`.
- **Bouton "Rent this car"** renvoyant vers le formulaire de réservation.
- **Section "Other cars you may like"** affichant 4 autres véhicules du catalogue (hors véhicule courant).

---

### 📅 Réservation (`/booking/:id`)

- **Récapitulatif du véhicule** avec galerie photo cliquable (même comportement que la page détail).
- **Calendrier inline** (Flatpickr en mode `range`) pour sélectionner les dates de début et de fin :
  - Dates passées désactivées (`minDate: today`).
  - Plages déjà réservées (`pending` ou `confirmed`) automatiquement bloquées et non sélectionnables.
- **Calcul automatique du prix total** dès que la plage est sélectionnée (nombre de jours × prix journalier), affiché en temps réel.
- **Champ e-mail** pour identifier le locataire.
- **Validation côté serveur** (POST) :
  - Champs obligatoires
  - Format e-mail
  - Date de retour postérieure à la date de départ
  - Vérification d'absence de chevauchement avec les réservations existantes
- En cas d'erreur, le message est affiché en haut du formulaire (bannière rouge).
- En cas de succès, l'utilisateur est redirigé vers l'accueil avec un message de confirmation en session.

---

### ❌ Page 404

Page d'erreur personnalisée servie pour toute route inconnue.

---

## Routes

| Méthode | URL | Description |
|---------|-----|-------------|
| GET | `/` | Page d'accueil |
| GET | `/vehicles` | Catalogue sans filtre |
| GET | `/vehicles/:type/:fuel/:transmission` | Catalogue filtré |
| GET | `/detail/:id` | Fiche détail d'un véhicule |
| GET | `/booking/:id` | Formulaire de réservation |
| POST | `/booking/:id` | Soumission de la réservation |

---

## Base de données

### Schéma

```
vehicle_type       vehicle            vehicle_photo
────────────       ───────            ─────────────
id (PK)     ◄──── vehicle_type_id    vehicle_id (FK)
name               id (PK)            image_url
                   brand              display_order
                   model
                   year               equipment        vehicle_equipment
                   price_per_day      ─────────        ─────────────────
                   image_url          id (PK)    ◄──── equipment_id (FK)
                   doors              name             vehicle_id (FK)
                   fuel_type
                   air_conditioning   users            reservation
                   seats              ─────            ───────────
                   transmission       id (PK)    ◄──── user_id (FK)
                                      name             vehicle_id (FK)
                                      email            start_date
                                      password         end_date
                                      phone            total_price
                                      is_admin         status
```

### Statuts de réservation

| Statut | Description |
|--------|-------------|
| `pending` | Réservation soumise, en attente de confirmation |
| `confirmed` | Réservation confirmée |
| `cancelled` | Réservation annulée |
| `completed` | Location terminée |

---

## Véhicules disponibles (données de démo)

| Marque | Modèle | Année | Prix/jour | Type | Carburant | Boîte |
|--------|--------|-------|-----------|------|-----------|-------|
| Toyota | Corolla | 2021 | 40 € | Sedan | Essence | Auto |
| Honda | Odyssey | 2022 | 65 € | Minivan | Essence | Auto |
| Jeep | Wrangler | 2023 | 80 € | SUV | Diesel | Manuelle |
| Mazda | CX-5 | 2022 | 55 € | Crossover | Essence | Auto |
| Ford | F-150 | 2021 | 75 € | Pickup | Diesel | Auto |
| BMW | 4 Series Cabriolet | 2023 | 95 € | Cabriolet | Essence | Auto |
| Hyundai | Tucson | 2022 | 50 € | Crossover | Hybride | Auto |
| Mercedes | E-Class | 2023 | 90 € | Sedan | Diesel | Auto |
| Volkswagen | Multivan | 2021 | 70 € | Minivan | Essence | Auto |

---

## Tests

```bash
php tests/VehicleModelTest.php
```

Le fichier `VehicleModelTest.php` contient des tests unitaires sur `VehicleModel`.