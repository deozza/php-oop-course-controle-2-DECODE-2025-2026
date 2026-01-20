<?php

namespace App\Controllers\Api;

use App\Lib\Http\Request;
use App\Lib\Http\Response;
use App\Lib\Controllers\AbstractController;
use App\Lib\Auth\AuthService;
use App\Repositories\UserRepository;

class ProfileController extends AbstractController
{
    public function process(Request $request): Response
    {
        $path = $request->getPath();
        $method = $request->getMethod();
        
        if ($path === '/api/profile' && $method === 'GET') {
            return $this->getProfile($request);
        }
        
        if ($path === '/api/profile' && $method === 'PUT') {
            return $this->updateProfile($request);
        }
        
        return Response::error('Route not found', 404);
    }

    private function getProfile(Request $request): Response
    {
        $authService = new AuthService();
        $user = $authService->getCurrentUser();

        if (!$user) {
            return Response::error('Authentication required', 401);
        }

        $userRepository = new UserRepository();
        $posts = $userRepository->getPosts($user->id, 1, 100);

        return Response::success([
            'user' => [
                'id' => $user->id,
                'email' => $user->email,
                'username' => $user->name
            ],
            'posts' => $posts
        ]);
    }

    private function updateProfile(Request $request): Response
    {
        $authService = new AuthService();
        $user = $authService->getCurrentUser();

        if (!$user) {
            return Response::error('Authentication required', 401);
        }

        $data = json_decode($request->getPayload(), true);
        
        if (!isset($data['username']) || !isset($data['email'])) {
            return Response::error('Username and email required', 400);
        }

        $userRepository = new UserRepository();
        
        $existingUser = $userRepository->findByEmail($data['email']);
        if ($existingUser && $existingUser->id !== $user->id) {
            return Response::error('Email already exists', 400);
        }

        $user->name = $data['username'];
        $user->email = $data['email'];
        
        if (isset($data['password']) && !empty($data['password'])) {
            $user->hashPassword($data['password']);
        }
        
        $user->updated_at = date('Y-m-d H:i:s');

        $userRepository->update($user);

        return Response::success([
            'message' => 'Profile updated successfully',
            'user' => [
                'id' => $user->id,
                'email' => $user->email,
                'username' => $user->name
            ]
        ]);
    }
}
