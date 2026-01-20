<?php

namespace App\Controllers\Api;

use App\Lib\Http\Request;
use App\Lib\Http\Response;
use App\Lib\Controllers\AbstractController;
use App\Lib\Auth\AuthService;
use App\Repositories\CommentRepository;
use App\Repositories\PostRepository;
use App\Entities\Comment;

class CommentController extends AbstractController
{
    public function process(Request $request): Response
    {
        if ($request->getMethod() === 'POST' && $request->getSlug('id')) {
            return $this->createComment($request, (int)$request->getSlug('id'));
        }
        
        return Response::error('Route not found', 404);
    }

    private function createComment(Request $request, int $postId): Response
    {
        $authService = new AuthService();
        $user = $authService->getCurrentUser();

        if (!$user) {
            return Response::error('Authentication required', 401);
        }

        $postRepository = new PostRepository();
        $post = $postRepository->findById($postId);

        if (!$post) {
            return Response::error('Post not found', 404);
        }

        $data = json_decode($request->getPayload(), true);
        
        if (!isset($data['content'])) {
            return Response::error('Content required', 400);
        }

        $comment = new Comment();
        $comment->content = $data['content'];
        $comment->post_id = $postId;
        $comment->user_id = $user->id;
        $comment->created_at = date('Y-m-d H:i:s');
        $comment->updated_at = date('Y-m-d H:i:s');

        $commentRepository = new CommentRepository();
        $commentId = $commentRepository->save($comment);

        return Response::success([
            'message' => 'Comment created successfully',
            'comment' => [
                'id' => $commentId,
                'content' => $comment->content
            ]
        ], 201);
    }
}
