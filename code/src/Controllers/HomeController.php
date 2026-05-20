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

    // Affiche la page de réservation pour un véhicule spécifique
    public function reservationPage(string $slug = null)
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

        if (!$startDate || !$endDate || !$email) {
            echo "Champs manquants";
            return;
        }

        \MVC\Models\Vehicule::setReservation(
            (int)$slug,
            $startDate,
            $endDate,
            $email
        );

        Vehicule::sendReservationMail($email, $startDate, $endDate);

        echo "Your reservation is confirmed";
    }
}
