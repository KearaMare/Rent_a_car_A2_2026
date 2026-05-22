# RentCar — Car Rental Web Application

Application web de location de véhicules développée en PHP (architecture MVC maison), avec une base de données MySQL.

---

## Aperçu du projet

RentCar est un site de location de voitures permettant aux utilisateurs de parcourir un catalogue de véhicules, d'appliquer des filtres, de consulter les fiches détaillées et de réserver un véhicule pour une période donnée.
---

## Fonctionnalités

### Page d'accueil (`/`)

- **Hero section** avec accroche et bouton "View all cars".
- **Formulaire de recherche rapide** permettant de filtrer par :
  - Type de véhicule (Sedan, SUV, Minivan…)
  - Type d'énergie (essence, diesel, hybride, électrique)
  - Type de boîte de vitesses (manuelle, automatique)
- Redirection directe vers la page catalogue avec les filtres appliqués dans l'URL.
- **Grille de véhicules** affichant les modèles disponibles avec photo, prix par jour, boîte, carburant et climatisation.
- **Section "À propos"** mettant en avant trois arguments : Disponibilité, Confort, Économies.

---

### Catalogue de véhicules (`/vehicles`)

- **Filtres dynamiques** organisés en trois rangées de boutons :
  - Par **type de véhicule** (All / Sedan / SUV / Minivan…)
  - Par **type d'énergie** (All / essence / diesel…)
  - Par **boîte de vitesses** (All / manuelle / automatique)
- Les filtres sont combinables et se reflètent dans l'URL (`/vehicles/:type/:fuel/:transmission`), rendant les résultats partageables.
- Affichage d'un message si aucun véhicule ne correspond aux critères.
- **Bande de logos** des marques partenaires : Toyota, Ford, Mercedes, Jeep, BMW, Audi.

---

### Fiche détaillée d'un véhicule (`/detail/:id`)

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

### Réservation (`/booking/:id`)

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

### Page 404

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

## Tests

```bash
php tests/VehicleModelTest.php
```

Le fichier `VehicleModelTest.php` contient des tests unitaires sur `VehicleModel`.