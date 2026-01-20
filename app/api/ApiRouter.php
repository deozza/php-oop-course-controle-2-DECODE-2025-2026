<?php
namespace App\Api;

use App\Controllers\BlogController;
use App\Controllers\UserController;
use App\Controllers\AuthController;

class ApiRouter {
    private string $uri;
    private string $method;

    public function __construct(string $route = '') {
        
        $this->uri = $route;
        $this->method = $_SERVER['REQUEST_METHOD'];
    }

    public function dispatch() {
        header('Content-Type: application/json');

        
        if ($this->uri === 'blogs') {
            $controller = new BlogController();
            if ($this->method === 'GET') {
                $controller->list();
            } elseif ($this->method === 'POST') {
                $controller->create();
            } else {
                http_response_code(405);
                echo json_encode(['error' => 'Method not allowed']);
            }
            return;
        }

        // Blogs avec ID
        if (str_starts_with($this->uri, 'blogs/')) {
            $id = (int) explode('/', $this->uri)[1];
            $controller = new BlogController();
            switch ($this->method) {
                case 'GET':
                    $controller->get($id);
                    break;
                case 'PUT':
                    $controller->update($id);
                    break;
                case 'DELETE':
                    $controller->delete($id);
                    break;
                default:
                    http_response_code(405);
                    echo json_encode(['error' => 'Method not allowed']);
            }
            return;
        }

        
        if ($this->uri === 'users') {
            $controller = new UserController();
            if ($this->method === 'GET') {
                $controller->list();
            } else {
                http_response_code(405);
                echo json_encode(['error' => 'Method not allowed']);
            }
            return;
        }

        
        if (str_starts_with($this->uri, 'users/')) {
            $id = (int) explode('/', $this->uri)[1];
            $controller = new UserController();
            if ($this->method === 'GET') {
                $controller->get($id);
            } else {
                http_response_code(405);
                echo json_encode(['error' => 'Method not allowed']);
            }
            return;
        }

       
        if ($this->uri === 'register' && $this->method === 'POST') {
            $controller = new AuthController();
            $controller->register();
            return;
        }

        if ($this->uri === 'login' && $this->method === 'POST') {
            $controller = new AuthController();
            $controller->login();
            return;
        }

        http_response_code(404);
        echo json_encode(['error' => 'Route not found']);
    }
}
