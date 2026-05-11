<?php

namespace MVC\Controllers;

use MVC\Models\Vehicule;

class HomeController
{
    public function __construct() {}

    public function index()
    {
        $vehicules = Vehicule::getAllVehicles();
        
        require VIEWS . 'App/homepage.php';
    }

    public function vehiculePage()
    {
        require VIEWS . 'App/vehicule.php';
    }

    public function reservationPage()
    {
        require VIEWS . 'App/reservation.php';
    }
}
