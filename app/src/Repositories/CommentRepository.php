<?php

namespace App\Repositories;

use App\Entities\Comment;
use App\Lib\Repositories\AbstractRepository;

class CommentRepository extends AbstractRepository
{
    public function findByPostId(int $postId): array
    {
        $pdo = $this->db->getConnexion();
        $sql = "SELECT c.*, u.name as user_name, u.id as user_id 
                FROM comments c 
                INNER JOIN users u ON c.user_id = u.id 
                WHERE c.post_id = :post_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['post_id' => $postId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function findById(int $id): ?Comment
    {
        $result = $this->findOneBy(['id' => $id]);
        return $result instanceof Comment ? $result : null;
    }
}
