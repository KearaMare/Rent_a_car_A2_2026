<?php


require '../src/config/config.php';
require '../vendor/autoload.php';
require SRC . 'Helper.php';
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$router = new App\Router(parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH));
$public_routes = [
    "/callregister",
    "/calllogin",
    "/login",
    "/register"
];

if (!in_array($uri, $public_routes) && !isLoggedIn()) {
    header("Location: /calllogin");
    exit();
}
if (in_array($uri, $public_routes) && isLoggedIn()) {
    header("Location: /");
    exit();
}

$router->get('/', "HomeController@index");

$router->get('/questions', "HomeController@questions");