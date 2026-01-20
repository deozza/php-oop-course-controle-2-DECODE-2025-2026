<?php
namespace App\Controllers;

class BlogController {
    public function list() {
        echo json_encode([
            ['id' => 1, 'title' => 'Premier blog'],
            ['id' => 2, 'title' => 'Deuxième blog']
        ]);
    }

    public function get($id) {
        echo json_encode(['id' => $id, 'title' => "Blog $id"]);
    }

    public function create() {
        echo json_encode(['message' => 'Blog créé']);
    }

    public function update($id) {
        echo json_encode(['message' => "Blog $id mis à jour"]);
    }

    public function delete($id) {
        echo json_encode(['message' => "Blog $id supprimé"]);
    }
}
