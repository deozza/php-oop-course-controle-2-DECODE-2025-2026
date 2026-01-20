<?php

use App\Lib\Http\Request;
use App\Lib\Http\Router;
use App\Lib\Http\Response;

require_once __DIR__ . '/../vendor/autoload.php';

try {
    $request = new Request();
    $response = Router::route($request);

    header($response->getHeadersAsString());
    http_response_code($response->getStatus());
    echo $response->getContent();
    exit();
} catch(\Exception $e) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(['error' => $e->getMessage()]);
    exit();
}
