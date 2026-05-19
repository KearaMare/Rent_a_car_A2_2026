<?php

namespace App\Controllers;

use App\Models\VehicleModel;

class VehicleController
{

    /* 1. Homepage */
    public function index(): void
    {
        require SRC . 'config/database.php';
        $vehicleModel = new VehicleModel($pdo);

        $cars = $vehicleModel->getAllCars();
        $types = $vehicleModel->getVehicleTypes();
        $gears = $vehicleModel->getGears();
        $fuels = $vehicleModel->getFuels();

        require VIEWS . 'homepage.php';
    }

    /* 2. Page Véhicules avec filtres */
    public function vehicles($type = null, $fuel = null, $transmission = null): void
    {
        require SRC . 'config/database.php';
        $vehicleModel = new VehicleModel($pdo);

        // Conversion des "All" en null
        if ($type === 'all' || $type === 'All') $type = null;
        if ($fuel === 'all' || $fuel === 'All') $fuel = null;
        if ($transmission === 'all' || $transmission === 'All') $transmission = null;

        $cars = $vehicleModel->getCarBySearch(
            $type ? (int)$type : null,        // vehicle_type_id
            $fuel,                            // fuel_type
            $transmission                     // transmission
        );

        // Données pour les boutons filtres
        $vehicleTypes = $vehicleModel->getVehicleTypes();
        $gears = $vehicleModel->getGears();
        $fuels = $vehicleModel->getFuels();

        require VIEWS . 'vehicles.php';
    }

    /* 3. Détail d'une voiture */
    public function detail($id): void
    {
        require SRC . 'config/database.php';
        $vehicleModel = new VehicleModel($pdo);

        if (!$id || !is_numeric($id)) {
            header('Location: /');
            exit;
        }

        $car = $vehicleModel->getFullCar((int)$id);

        if (!$car) {
            http_response_code(404);
            require VIEWS . '404.php';
            exit;
        }

        // Déclaration de toutes les variables pour la vue
        $otherCars = $vehicleModel->getAllCars();

        require VIEWS . 'detail.php';
    }

    /* 4. Page de réservation */
    public function booking($id): void
    {
        require SRC . 'config/database.php';
        $vehicleModel = new VehicleModel($pdo);

        if (!$id || !is_numeric($id)) {
            header('Location: /');
            exit;
        }

        $car = $vehicleModel->getFullCar((int)$id);

        if (!$car) {
            header('Location: /');
            exit;
        }

        // Dates déjà réservées pour ce véhicule → envoyées au calendrier flatpickr
        $reservedDates = $vehicleModel->getReservedDates((int)$id);

        require VIEWS . 'booking.php';
    }
}
