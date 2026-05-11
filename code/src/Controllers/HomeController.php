<?php

namespace MVC\Controllers;

class HomeController
{
    public function __construct() {}

    public function index()
    {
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
