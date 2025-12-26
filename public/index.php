<?php

// Load bootstrap
require_once dirname(__DIR__) . '/bootstrap.php';

// Load routes
$routes = require BASE_PATH . '/config/routes.php';

// Get request method and URI
$method = $_SERVER['REQUEST_METHOD'];
$uri = $_SERVER['REQUEST_URI'];

// Create router and dispatch
$router = new App\Core\Router($routes);
$router->dispatch($method, $uri);

