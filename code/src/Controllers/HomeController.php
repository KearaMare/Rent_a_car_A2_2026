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

    public function vehiculePage()
    {
        require VIEWS . 'App/vehicule.php';
    }

    public function detailPage(string $slug)
    {
        $vehicule = Vehicule::getVehicleBySlug($slug);

        if (!$vehicule) {
            http_response_code(404);
            die('Véhicule introuvable.');
        }

        require VIEWS . 'App/detail.php';
    }

    public function reservationPage()
    {
        require VIEWS . 'App/reservation.php';
    }
}
