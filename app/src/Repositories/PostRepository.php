<?php

namespace App\Repositories;

use App\Entities\Post;
use App\Lib\Repositories\AbstractRepository;

class PostRepository extends AbstractRepository
{
    public function findById(int $id): ?Post
    {
        $result = $this->findOneBy(['id' => $id]);
        return $result instanceof Post ? $result : null;
    }

    public function findAllWithPagination(int $page = 1, int $limit = 10): array
    {
        $offset = ($page - 1) * $limit;
        $pdo = $this->db->getConnexion();
        $sql = "SELECT p.id, p.title, p.created_at, u.name, u.id as user_id 
                FROM posts p 
                INNER JOIN users u ON p.user_id = u.id 
                ORDER BY p.created_at DESC 
                LIMIT $limit OFFSET $offset";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getPostsCount(): int
    {
        $pdo = $this->db->getConnexion();
        $sql = "SELECT COUNT(*) as count FROM posts";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $result['count'] ?? 0;
    }

    public function findByIdWithAuthor(int $id): ?array
    {
        $pdo = $this->db->getConnexion();
        $sql = "SELECT p.*, u.name, u.id as user_id 
                FROM posts p 
                INNER JOIN users u ON p.user_id = u.id 
                WHERE p.id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    public function getPagination(int $page, int $limit): array
    {
        $postsCount = $this->getPostsCount();
        $totalPages = (int)ceil($postsCount / $limit);
        return [
            'total_pages' => $totalPages,
            'current_page' => $page
        ];
    }
}
