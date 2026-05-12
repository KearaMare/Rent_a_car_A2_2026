<?php

namespace App\Controllers;

use App\Models\VehicleModel;
use PDO;

class VehicleController
{
    private VehicleModel $vehicleModel;

    // public function __construct(PDO $pdo)
    // {
    //     $this->vehicleModel = new VehicleModel($pdo);
    // }

    /**
     * 1. Homepage - Affiche toutes les voitures
     */
    public function home()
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

    /**
     * 2. Page Véhicules avec filtres
     */
    public function vehicles()
    {
        $vehicle_type_id = $_GET['vehicle_type_id'] ?? null;
        $fuel_type       = $_GET['fuel_type'] ?? null;
        $transmission    = $_GET['transmission'] ?? null;

        $cars = $this->vehicleModel->getCarBySearch(
            $vehicle_type_id ? (int)$vehicle_type_id : null,
            $fuel_type,
            $transmission
        );

        include __DIR__ . '/../views/vehicles.php';
    }

    /**
     * 3. Détail complet d'une voiture
     */
    public function carDetail()
    {
        $id = $_GET['id'] ?? null;

        if (!$id || !is_numeric($id)) {
            header('Location: index.php?page=home');
            exit;
        }

        $car = $this->vehicleModel->getFullCar((int)$id);

        if (!$car) {
            http_response_code(404);
            include __DIR__ . '/../views/404.php';
            exit;
        }

        include __DIR__ . '/../views/car-detail.php';
    }

    /**
     * 4. Page de réservation (Booking)
     * Affiche aussi les données de la voiture (comme sur la page détail)
     */
    public function booking()
    {
        $id = $_GET['id'] ?? null;

        if (!$id || !is_numeric($id)) {
            header('Location: index.php?page=home');
            exit;
        }

        $car = $this->vehicleModel->getFullCar((int)$id);

        if (!$car) {
            header('Location: index.php?page=home');
            exit;
        }

        include __DIR__ . '/../views/booking.php';
    }
}
