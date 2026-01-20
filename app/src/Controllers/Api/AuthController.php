<?php

namespace App\Controllers\Api;

use App\Lib\Http\Request;
use App\Lib\Http\Response;
use App\Lib\Controllers\AbstractController;
use App\Lib\Auth\AuthService;
use App\Repositories\UserRepository;
use App\Entities\User;

class AuthController extends AbstractController
{
    public function process(Request $request): Response
    {
        $path = $request->getPath();
        
        if ($path === '/api/auth/login' && $request->getMethod() === 'POST') {
            return $this->login($request);
        }
        
        if ($path === '/api/auth/register' && $request->getMethod() === 'POST') {
            return $this->register($request);
        }
        
        if ($path === '/api/auth/logout' && $request->getMethod() === 'POST') {
            return $this->logout($request);
        }
        
        return Response::error('Route not found', 404);
    }

    private function login(Request $request): Response
    {
        $data = json_decode($request->getPayload(), true);
        
        if (!isset($data['email']) || !isset($data['password'])) {
            return Response::error('Email and password required', 400);
        }

        $authService = new AuthService();
        $user = $authService->login($data['email'], $data['password']);

        if (!$user) {
            return Response::error('Invalid credentials', 401);
        }

        return Response::success([
            'message' => 'Login successful',
            'user' => [
                'id' => $user->id,
                'email' => $user->email,
                'username' => $user->name
            ]
        ]);
    }

    private function register(Request $request): Response
    {
        $data = json_decode($request->getPayload(), true);
        
        if (!isset($data['username']) || !isset($data['email']) || !isset($data['password'])) {
            return Response::error('Username, email and password required', 400);
        }

        $userRepository = new UserRepository();
        
        if ($userRepository->findByEmail($data['email'])) {
            return Response::error('Email already exists', 400);
        }

        $user = new User();
        $user->name = $data['username'];
        $user->email = $data['email'];
        $user->hashPassword($data['password']);
        $user->created_at = date('Y-m-d H:i:s');
        $user->updated_at = date('Y-m-d H:i:s');

        $userId = $userRepository->save($user);

        $authService = new AuthService();
        $authService->login($data['email'], $data['password']);

        return Response::success([
            'message' => 'Registration successful',
            'user' => [
                'id' => $userId,
                'email' => $user->email,
                'username' => $user->username
            ]
        ], 201);
    }

    private function logout(Request $request): Response
    {
        $authService = new AuthService();
        $authService->logout();

        return Response::success(['message' => 'Logout successful']);
    }
}
