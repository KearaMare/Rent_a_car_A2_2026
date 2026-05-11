<?php

namespace App\Controllers;

use Hotel\Models\ClientModel;
use Hotel\Models\ChambreModel;

class CarController
{

function index() {
    require VIEWS . "homepage.php";
}
function detail() {
    require VIEWS . "details.php";
}
function booking() {
    require VIEWS . "booking.php";
}
}