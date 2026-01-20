<?php

namespace App\Controllers;

use App\Lib\Controllers\AbstractController;
use App\Repositories\UserRepository;

class UserController extends AbstractController
{
    public function index()
    {
        $repo = new UserRepository();
        $users = $repo->findAll();

      
        foreach ($users as &$user) {
            unset($user['password']);
        }

        return $this->json($users);
    }


    public function show(int $id)
    {
        $repo = new UserRepository();
        $user = $repo->find($id);

        if (!$user) {
            return $this->json(['error' => 'User not found'], 404);
        }

        unset($user['password']);

        return $this->json($user);
    }
}
