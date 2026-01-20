<?php

namespace App\Repositories;

use App\Lib\Repositories\AbstractRepository;

class UserRepository extends AbstractRepository
{
    public function findByEmail(string $email): ?array
    {
        return $this->findOneBy(['email' => $email]);
    }
}
