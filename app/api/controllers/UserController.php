<?php
namespace App\Controllers;

class UserController {
    public function list() {
        echo json_encode([
            ['id' => 1, 'name' => 'Alice'],
            ['id' => 2, 'name' => 'Bob']
        ]);
    }

    public function get($id) {
        echo json_encode(['id' => $id, 'name' => "Utilisateur $id"]);
    }
}
