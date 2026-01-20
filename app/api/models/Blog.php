<?php
namespace App\Models;

use PDO;

class Blog {
    private PDO $conn;

    public function __construct() {
        $this->conn = Database::getInstance()->getConnection();
    }

    public function getAll(): array {
        $stmt = $this->conn->query("SELECT * FROM posts ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array {
        $stmt = $this->conn->prepare("SELECT * FROM posts WHERE id = ?");
        $stmt->execute([$id]);
        $blog = $stmt->fetch();
        return $blog ?: null;
    }

    public function create(array $data): int {
        $stmt = $this->conn->prepare("INSERT INTO posts (title, content, user_id) VALUES (?, ?, ?)");
        $stmt->execute([$data['title'], $data['content'], $data['user_id']]);
        return (int)$this->conn->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        $stmt = $this->conn->prepare("UPDATE posts SET title = ?, content = ? WHERE id = ?");
        return $stmt->execute([$data['title'], $data['content'], $id]);
    }

    public function delete(int $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM posts WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
