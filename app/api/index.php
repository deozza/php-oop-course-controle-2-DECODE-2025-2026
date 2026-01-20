<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Api\ApiRouter;

// Récupère la route via GET ?route=...
$route = $_GET['route'] ?? '';

$router = new ApiRouter($route);
$router->dispatch();
