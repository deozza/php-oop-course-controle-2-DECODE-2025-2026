<?php

namespace App\Managers;

use App\Entities\User;
use App\Repositories\UserRepository;

class UserManager
{
    private UserRepository $repo;

    public function __construct()
    {
        $this->repo = new UserRepository();
    }

    public function createUser(array $data): User
    {
        $user = new User();
        $user->name = $data['name'] ?? '';
        $user->email = $data['email'] ?? '';
        $password = $data['password'] ?? null;
        if ($password !== null) {
            $user->password = password_hash($password, PASSWORD_BCRYPT);
        } else {
            $user->password = '';
        }

        $user->created_at = date('Y-m-d H:i:s');

        $id = $this->repo->save($user);
        $user->id = $id;

        return $user;
    }
}
