<?php

namespace App\Controllers\Api;

use App\Lib\Controllers\AbstractController;
use App\Lib\Http\Response;
use App\Repositories\CommentRepository;

class CommentController extends AbstractController
{
    public function create(): Response
    {
        $blogId = $this->request->getSlug('id');
        $data = $this->request->getJson();

        if (empty($data['content'])) {
            return $this->json(
                ['error' => 'Missing comment content'],
                400
            );
        }
        $repo = new CommentRepository();
        $repo->create([
            'blog_id' => $blogId,
            'content' => $data['content']
        ]);

        return $this->json(
            ['message' => 'Comment created'],
            201
        );
    }
}
