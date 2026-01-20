<?php

namespace App\Entities;

use App\Lib\Annotations\ORM\AutoIncrement;
use App\Lib\Annotations\ORM\Column;
use App\Lib\Annotations\ORM\Id;
use App\Lib\Annotations\ORM\ORM;
use App\Lib\Annotations\ORM\ManyToOne;


#[ORM]
class Blog
{

    #[Id]
    #[AutoIncrement]
    #[Column(type: 'int')]
    public int $id;

    #[Column(type: 'varchar', size: 255)]
    public string $title;

    #[Column(type: 'text')]
    public string $content;

    #[Column(type: 'int')]
    #[ManyToOne(class: \App\Entities\User::class, property: 'id')]
    public int $user_id;

    #[Column(type: 'timestamp')]
    public int $created_at;

    function __construct()
    {
        $this->created_at = time();
    }
}
