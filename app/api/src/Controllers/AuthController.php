<?php
namespace App\Controllers;

use App\Lib\Http\Response;
use App\Lib\Controllers\AbstractController;
use App\Repositories\UserRepository;

class AuthController extends AbstractController
{
    public function login(): Response
    {
        $data = $this->request->getJson();

        if (empty($data['email']) || empty($data['password'])) {
            return $this->json([
                'error' => 'Missing credentials'
            ], 400);
        }

        $repo = new UserRepository();
        $user = $repo->findOneBy(['email' => $data['email']]);

        if (!$user || !password_verify($data['password'], $user['password'])) {
            return $this->json([
                'error' => 'Invalid credentials'
            ], 401);
        }

        return $this->json([
            'message' => 'Login successful',
            'user_id' => $user['id']
        ]);
    }

    public function register(): Response
    {
        $data = $this->request->getJson();

        if (empty($data['email']) || empty($data['password'])) {
            return $this->json([
                'error' => 'Missing fields'
            ], 400);
        }

        $repo = new UserRepository();

        if ($repo->findOneBy(['email' => $data['email']])) {
            return $this->json([
                'error' => 'Email already exists'
            ], 409);
        }

        $repo->create([
            'email' => $data['email'],
            'password' => password_hash($data['password'], PASSWORD_DEFAULT)
        ]);

        return $this->json([
            'message' => 'User created'
        ], 201);
    }

    public function logout(): Response
    {
        return $this->json([
            'message' => 'Logout endpoint (stateless API)'
        ]);
    }
}
