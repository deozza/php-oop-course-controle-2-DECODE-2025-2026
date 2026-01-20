<?php

namespace App\Entities;

use App\Lib\Entities\AbstractEntity;
use App\Lib\Annotations\ORM\Id;
use App\Lib\Annotations\ORM\Column;
use App\Lib\Annotations\ORM\AutoIncrement;
use App\Lib\Annotations\ORM\ORM;

#[ORM]
class User extends AbstractEntity
{
    #[Id]
    #[AutoIncrement]
    #[Column(type: 'int')]
    public int $id;

    #[Column(type: 'varchar', size: 255)]
    public string $name;

    #[Column(type: 'varchar', size: 255)]
    public string $email;

    #[Column(type: 'varchar', size: 255)]
    public string $password;

    #[Column(type: 'timestamp')]
    public string $created_at;

    function __construct()
    {
        $this->created_at = date('Y-m-d H:i:s');
    }
}
