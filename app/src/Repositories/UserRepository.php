<?php

namespace App\Repositories;

use App\Entities\User;
use App\Lib\Repositories\AbstractRepository;

class UserRepository extends AbstractRepository
{
    public function getTable(): string
    {
        return 'users';
    }

    public function getOneResult()
    {
        $this->query->setFetchMode(\PDO::FETCH_CLASS, User::class);
        return $this->query->fetch();
    }

    public function getAllResults(): array
    {
        $this->query->setFetchMode(\PDO::FETCH_CLASS, User::class);
        return $this->query->fetchAll();
    }

    public function findById(int $id): ?User
    {
        $result = $this->findOneBy(['id' => $id]);
        return $result instanceof User ? $result : null;
    }

    public function findByEmail(string $email): ?User
    {
        $result = $this->findOneBy(['email' => $email]);
        return $result instanceof User ? $result : null;
    }

    
    public function getPostsCount(int $userId): int
    {
        $pdo = $this->db->getConnexion();
        $sql = "SELECT COUNT(*) as count FROM posts WHERE user_id = :user_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['user_id' => $userId]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $result['count'] ?? 0;
    }

    public function getPagination(int $userId, int $page, int $limit): array {
        $postsCount = $this->getPostsCount($userId);
        $totalPages = (int)ceil($postsCount / $limit);
        return [
            'total_pages' => $totalPages,
            'current_page' => $page
        ];
    }

    public function getPosts(int $userId, int $page = 1, int $limit = 10): array
    {
        $offset = ($page - 1) * $limit;
        $pdo = $this->db->getConnexion();
        $sql = "SELECT p.id, p.title, p.created_at 
                FROM posts p 
                WHERE p.user_id = :user_id 
                ORDER BY p.created_at DESC 
                LIMIT $limit OFFSET $offset";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}