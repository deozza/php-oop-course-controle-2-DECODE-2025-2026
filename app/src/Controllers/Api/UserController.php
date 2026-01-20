<?php

namespace App\Controllers\Api;

use App\Lib\Http\Request;
use App\Lib\Http\Response;
use App\Lib\Controllers\AbstractController;
use App\Repositories\UserRepository;

class UserController extends AbstractController
{
    public function process(Request $request): Response
    {
        if ($request->getMethod() === 'GET' && $request->getSlug('id')) {
            return $this->getPosts($request, (int)$request->getSlug('id'));
        }
        
        return Response::error('Route not found', 404);
    }

    private function getPosts(Request $request, int $userId): Response
    {
        $repo = new UserRepository();
        $user = $repo->findById($userId);

        if (!$user) {
            return Response::error('User not found', 404);
        }

        $page = isset($request->getUrlParams()['page']) ? (int)$request->getUrlParams()['page'] : 1;
        $limit = isset($request->getUrlParams()['limit']) ? (int)$request->getUrlParams()['limit'] : 10;

        $posts = $repo->getPosts($userId, $page, $limit);
        $total = $repo->getPostsCount($userId);
        $pagesCount = (int)ceil($total / $limit);

        return Response::success([
            'user' => [
                'id' => $user->id,
                'email' => $user->email,
                'username' => $user->name
            ],
            'posts' => $posts,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $limit,
                'total' => $total,
                'pages_count' => $pagesCount,
            ],
        ]);
    }
}
