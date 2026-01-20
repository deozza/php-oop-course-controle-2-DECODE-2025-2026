<?php

namespace App\Controllers\Api;

use App\Lib\Http\Request;
use App\Lib\Http\Response;
use App\Lib\Controllers\AbstractController;
use App\Lib\Auth\AuthService;
use App\Repositories\PostRepository;
use App\Entities\Post;

class PostController extends AbstractController
{
    public function process(Request $request): Response
    {
        $path = $request->getPath();
        $method = $request->getMethod();
        
        if ($path === '/api/posts' && $method === 'GET') {
            return $this->getPosts($request);
        }
        
        if ($method === 'GET' && $request->getSlug('id')) {
            return $this->getPost($request, (int)$request->getSlug('id'));
        }
        
        if ($path === '/api/posts' && $method === 'POST') {
            return $this->createPost($request);
        }
        
        return Response::error('Route not found', 404);
    }

    private function getPosts(Request $request): Response
    {
        $page = isset($request->getUrlParams()['page']) ? (int)$request->getUrlParams()['page'] : 1;
        $limit = isset($request->getUrlParams()['limit']) ? (int)$request->getUrlParams()['limit'] : 10;

        $postRepository = new PostRepository();
        $posts = $postRepository->findAllWithPagination($page, $limit);
        $total = $postRepository->getPostsCount();
        $pagesCount = (int)ceil($total / $limit);

        return Response::success([
            'posts' => $posts,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $limit,
                'total' => $total,
                'pages_count' => $pagesCount
            ]
        ]);
    }

    private function getPost(Request $request, int $id): Response
    {
        $postRepository = new PostRepository();
        $post = $postRepository->findByIdWithAuthor($id);

        if (!$post) {
            return Response::error('Post not found', 404);
        }

        $commentRepository = new \App\Repositories\CommentRepository();
        $comments = $commentRepository->findByPostId($id);

        return Response::success([
            'post' => $post,
            'comments' => $comments
        ]);
    }

    private function createPost(Request $request): Response
    {
        $authService = new AuthService();
        $user = $authService->getCurrentUser();

        if (!$user) {
            return Response::error('Authentication required', 401);
        }

        $data = json_decode($request->getPayload(), true);
        
        if (!isset($data['title']) || !isset($data['content'])) {
            return Response::error('Title and content required', 400);
        }

        $post = new Post();
        $post->title = $data['title'];
        $post->content = $data['content'];
        $post->user_id = $user->id;
        $post->created_at = date('Y-m-d H:i:s');
        $post->updated_at = date('Y-m-d H:i:s');

        $postRepository = new PostRepository();
        $postId = $postRepository->save($post);

        return Response::success([
            'message' => 'Post created successfully',
            'post' => [
                'id' => $postId,
                'title' => $post->title,
                'content' => $post->content
            ]
        ], 201);
    }
}
