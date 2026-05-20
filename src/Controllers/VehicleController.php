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
        $cars  = $vehicleModel->getAllCars();
        $types = $vehicleModel->getVehicleTypes();
        $gears = $vehicleModel->getGears();
        $fuels = $vehicleModel->getFuels();
        require VIEWS . 'homepage.php';
    }

    /* 2. Page Vehicules avec filtres */
    public function vehicles($type = null, $fuel = null, $transmission = null): void
    {
        require SRC . 'config/database.php';
        $vehicleModel = new VehicleModel($pdo);
        if ($type === 'all' || $type === 'All') $type = null;
        if ($fuel  === 'all' || $fuel  === 'All') $fuel  = null;
        if ($transmission === 'all' || $transmission === 'All') $transmission = null;
        $cars         = $vehicleModel->getCarBySearch($type ? (int)$type : null, $fuel, $transmission);
        $vehicleTypes = $vehicleModel->getVehicleTypes();
        $gears        = $vehicleModel->getGears();
        $fuels        = $vehicleModel->getFuels();
        require VIEWS . 'vehicles.php';
    }

    /* 3. Detail */
    public function detail($id): void
    {
        require SRC . 'config/database.php';
        $vehicleModel = new VehicleModel($pdo);
        if (!$id || !is_numeric($id)) { header('Location: /'); exit; }
        $car = $vehicleModel->getFullCar((int)$id);
        if (!$car) { http_response_code(404); require VIEWS . '404.php'; exit; }
        $otherCars = $vehicleModel->getAllCars();
        require VIEWS . 'detail.php';
    }

    /* 4. Page reservation (GET) */
    public function booking($id): void
    {
        require SRC . 'config/database.php';
        $vehicleModel = new VehicleModel($pdo);
        if (!$id || !is_numeric($id)) { header('Location: /'); exit; }
        $car = $vehicleModel->getFullCar((int)$id);
        if (!$car) { header('Location: /'); exit; }
        $reservedDates = $vehicleModel->getReservedDates((int)$id);
        $bookingError  = $_SESSION['booking_error'] ?? null;
        unset($_SESSION['booking_error']);
        require VIEWS . 'booking.php';
    }

    /* 5. Soumission reservation (POST) */
    public function bookingStore($id): void
    {
        require SRC . 'config/database.php';
        $vehicleModel = new VehicleModel($pdo);
        if (!$id || !is_numeric($id)) { header('Location: /'); exit; }
        $car = $vehicleModel->getFullCar((int)$id);
        if (!$car) { header('Location: /'); exit; }

        $startDate = $_POST['startDate'] ?? '';
        $endDate   = $_POST['endDate']   ?? '';
        $email     = trim($_POST['email'] ?? '');

        if (!$startDate || !$endDate || !$email) {
            $_SESSION['booking_error'] = "Veuillez remplir tous les champs.";
            header("Location: /booking/$id"); exit;
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['booking_error'] = "Adresse email invalide.";
            header("Location: /booking/$id"); exit;
        }

        $start = new \DateTime($startDate);
        $end   = new \DateTime($endDate);
        if ($end <= $start) {
            $_SESSION['booking_error'] = "La date de retour doit etre apres la date de depart.";
            header("Location: /booking/$id"); exit;
        }

        $stmt = $pdo->prepare("
            SELECT COUNT(*) FROM reservation
            WHERE vehicle_id = :vid
              AND status IN ('pending', 'confirmed')
              AND start_date < :end_date
              AND end_date   > :start_date
        ");
        $stmt->execute(['vid' => (int)$id, 'start_date' => $startDate, 'end_date' => $endDate]);
        if ((int)$stmt->fetchColumn() > 0) {
            $_SESSION['booking_error'] = "Ce vehicule est deja reserve sur cette periode. Choisissez d'autres dates.";
            header("Location: /booking/$id"); exit;
        }

        $days       = $start->diff($end)->days;
        $totalPrice = $days * (float)$car['price_per_day'];
        $userId     = $_SESSION['user_id'] ?? 1;

        $stmt = $pdo->prepare("
            INSERT INTO reservation (user_id, vehicle_id, start_date, end_date, total_price, status)
            VALUES (:user_id, :vehicle_id, :start_date, :end_date, :total_price, 'pending')
        ");
        $stmt->execute([
            'user_id'     => $userId,
            'vehicle_id'  => (int)$id,
            'start_date'  => $startDate,
            'end_date'    => $endDate,
            'total_price' => $totalPrice,
        ]);

        $_SESSION['booking_success'] = "Reservation confirmee du $startDate au $endDate pour {$totalPrice} EUR.";
        header("Location: /"); exit;
    }
}
