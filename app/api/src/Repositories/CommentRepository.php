<?php

namespace App\Repositories;
use App\Lib\Repositories\AbstractRepository;

class CommentRepository extends AbstractRepository
{
    public function findByBlogId(int $blogId): array
    {
        return $this->findOneBy(['blog_id' => $blogId]);
        
    }
}
