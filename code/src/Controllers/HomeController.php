<?php

namespace MVC\Controllers;

use MVC\Models\Vehicule;

class HomeController
{
    public function __construct() {}

    public function index()
    {
        $vehicules = Vehicule::getAllVehicles(); // ← pas getVehicleBySlug
        require VIEWS . 'App/homepage.php';
    }


    public function vehiculePage($sort = null)
    {
        // If sort is provided via route, set it in GET for the view
        if ($sort) {
            $_GET['sort'] = $sort;
        }
        require VIEWS . 'App/vehicule.php';
    }

    
    public function detailPage(string $slug)
    {
        $vehicule = Vehicule::getVehicleById((int) $slug);

        if (!$vehicule) {
            http_response_code(404);
            die('Véhicule introuvable.');
        }

        $allVehicules = Vehicule::getAllVehicles();
        $vehicules = array_slice(
            array_filter($allVehicules, fn($v) => $v['id'] !== $vehicule['id']),
            0,
            6
        );

        require VIEWS . 'App/detail.php';
    }

<<<<<<< HEAD
    public function reservationPage(?string $slug = null)
=======
    // Affiche la page de réservation pour un véhicule spécifique
    public function reservationPage(string $slug = null)
>>>>>>> 935fb6e8e71d66c346b8b9745f46e31d45ebf55b
    {
        $vehicule = null;

        if ($slug !== null) {
            $vehicule = Vehicule::getVehicleById((int) $slug);

            if (!$vehicule) {
                http_response_code(404);
                die('Véhicule introuvable.');
            }
        }

        require VIEWS . 'App/reservation.php';
    }

    // Traite la soumission de la réservation pour un véhicule spécifique
    public function reservationSubmit(int $slug)
    {
        $data = json_decode(file_get_contents("php://input"), true);

        $startDate = $data["startDate"] ?? null;
        $endDate = $data["endDate"] ?? null;
        $email = $data["email"] ?? null;

        header('Content-Type: text/plain; charset=utf-8');

        if (!$startDate || !$endDate || !$email) {
            http_response_code(400);
            echo "Champs manquants";
            exit;
        }

        if (!\MVC\Models\Vehicule::isAvailable((int)$slug, $startDate, $endDate)) {
            http_response_code(409);
            echo "Le véhicule n'est pas disponible pour ces dates.";
            exit;
        }

        $success = \MVC\Models\Vehicule::setReservation(
            (int)$slug,
            $startDate,
            $endDate,
            $email
        );

<<<<<<< HEAD
        if (!$success) {
            http_response_code(500);
            echo "Impossible de créer la réservation.";
            exit;
        }

        http_response_code(200);
        echo "Reservation confirmed";
        exit;
=======
        Vehicule::sendReservationMail($email, $startDate, $endDate);

        echo "Your reservation is confirmed";
>>>>>>> 935fb6e8e71d66c346b8b9745f46e31d45ebf55b
    }
}
