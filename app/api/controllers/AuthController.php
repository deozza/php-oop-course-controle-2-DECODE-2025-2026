<?php
namespace App\Controllers;

class AuthController {
    public function register() {
        echo json_encode(['message' => 'Inscription OK']);
    }

    public function login() {
        echo json_encode(['message' => 'Connexion OK']);
    }
}
