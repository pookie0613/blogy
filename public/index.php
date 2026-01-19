<?php

// Load environment variables first
require_once __DIR__ . '/../app/Helpers/Env.php';
\App\Helpers\Env::load();

require_once __DIR__ . '/../vendor/autoload.php';

use App\Router\Router;
use App\Controllers\HomeController;
use App\Controllers\CategoryController;
use App\Controllers\PostController;

$router = new Router();

// Routes
$router->get('/', HomeController::class, 'index');
$router->get('/category/{id}', CategoryController::class, 'show');
$router->get('/post/{id}', PostController::class, 'show');

// Dispatch
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// Remove query string from URI for routing
$requestUri = parse_url($requestUri, PHP_URL_PATH);

$router->dispatch($requestUri, $requestMethod);

