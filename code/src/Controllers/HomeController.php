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
        $vehicules2 = Vehicule::getAllVehicles();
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
            0, 6
        );

        require VIEWS . 'App/detail.php';
    }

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
}
