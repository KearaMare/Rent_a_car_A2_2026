<?php

session_start();

require '../src/config/config.php';
require '../vendor/autoload.php';
require SRC . 'helper.php';

// routes get
$router = new MVC\Router($_SERVER["REQUEST_URI"]);
$router->get('/', "HomeController@index");
$router->get('/vehicules', "HomeController@vehiculePage");
$router->get('/vehicules/:slug', "HomeController@detailPage");
$router->get('/vehicules/:slug/reservation', "HomeController@reservationPage");
$router->post('/vehicules/:slug/reservation', "HomeController@reservationSubmit");
$router->get('/rechercher', "HomeController@searchPage");
$router->get('/reservation', "HomeController@reservationPage");

// routes post
$router->post('/vehicules/:slug/reservation', "HomeController@reservationSubmit");

$router->run();
