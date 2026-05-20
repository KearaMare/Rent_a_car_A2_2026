<?php

session_start();

require '../src/config/config.php';
require '../vendor/autoload.php';
require SRC . 'helper.php';

$router = new App\Router($_SERVER["REQUEST_URI"]);

$router->get('/', "VehicleController@index");
$router->get('/vehicles', "VehicleController@vehicles");
$router->get('/vehicles/:type/:fuel/:transmission', "VehicleController@vehicles");
$router->get('/detail/:id', "VehicleController@detail");
$router->get('/booking/:id', "VehicleController@booking");
$router->post('/booking/:id', "VehicleController@bookingStore");

$router->run();
