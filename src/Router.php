<?php

namespace App;

class Router {

    private $url;
    private $routes = [];

    public function __construct($url){
        // Nettoyage : on garde seulement le path sans les ?paramètres (debug ia, je ne comprenais pas trop le probleme de la route qui ne marchait pas)
        $this->url = parse_url($url, PHP_URL_PATH);
        $this->url = trim($this->url, '/');
    }

    public function get($path, $callable) {
        $route = new Route($path, $callable);
        $this->routes["GET"][] = $route;
        return $route;
    }

    public function post($path, $callable) {
        $route = new Route($path, $callable);
        $this->routes["POST"][] = $route;
        return $route;
    }

    public function run() {
        if(!isset($this->routes[$_SERVER['REQUEST_METHOD']])){
            throw new \Exception('REQUEST_METHOD does not exist');
        }

        foreach($this->routes[$_SERVER['REQUEST_METHOD']] as $route){
            if($route->match($this->url)){
                return $route->call();
            }
        }

        // 404
        require VIEWS . '404.php';
    }
}