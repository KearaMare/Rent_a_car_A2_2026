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
    public function vehicles(): void
    {
        require SRC . 'config/database.php';
        $vehicleModel = new VehicleModel($pdo);

        $types = $vehicleModel->getVehicleTypes();
        $gears = $vehicleModel->getGears();
        $fuels = $vehicleModel->getFuels();

        $vehicle_type_id = $_GET['vehicle_type_id'] ?? null;
        $fuel_type       = $_GET['fuel_type'] ?? null;
        $transmission    = $_GET['transmission'] ?? null;

        $cars = $vehicleModel->getCarBySearch(
            $vehicle_type_id ? (int)$vehicle_type_id : null,
            $fuel_type,
            $transmission
        );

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

        require VIEWS . 'booking.php';
    }
}