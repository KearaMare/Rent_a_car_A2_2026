<?php

session_start();

require dirname(__DIR__) . '/vendor/autoload.php';
require dirname(__DIR__) . '/src/config/config.php';
require SRC . 'config/database.php';
require SRC . 'helper.php';

use App\Router;

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$router = new Router($path);

$router->get('/', 'VehicleController@index');
$router->get('/vehicles', 'VehicleController@vehicless');


$router->run();
