<?php

use App\Lib\Http\Request;
use App\Lib\Http\Router;

require_once __DIR__ . '/../vendor/autoload.php';

try {

    $request = new Request();
    // Debug
    error_log("Request Path: " . $request->getPath());
    error_log("Request Method: " . $request->getMethod());
    
    $response = Router::route($request);

    http_response_code($response->getStatus());
    foreach ($response->getHeaders() as $name => $value) {
        header($name . ': ' . $value);
    }
    echo $response->getContent();

} catch (\Exception $e) {
    http_response_code($e->getCode() ?: 500);
    header('Content-Type: application/json');

    echo json_encode([
        'error' => $e->getMessage()
    ]);
}
