<?php

namespace App\Controllers;

use App\Models\VehicleModel;

class VehicleController
{

    // public function __construct(PDO $pdo)
    // {
    //     $this->vehicleModel = new VehicleModel($pdo);
    // }

    /* 2. Page Véhicules avec filtres */
    public function vehicles(): void
    {
        $cars = $this->vehicleModel->getAllCars();
        include __DIR__ . '/../views/Homepage.php';
    }

    public function index()
    {
        require VIEWS . '/Homepage.php';
    }
    
        public function vehicless()
    {
        require VIEWS . '/Vehicles.php';
    }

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
