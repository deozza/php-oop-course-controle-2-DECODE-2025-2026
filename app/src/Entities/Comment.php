<?php

namespace App\Entities;

use App\Lib\Entities\AbstractEntity;
use App\Lib\Annotations\ORM\Id;
use App\Lib\Annotations\ORM\Column;
use App\Lib\Annotations\ORM\AutoIncrement;
use App\Lib\Annotations\ORM\ManyToOne;
use App\Lib\Annotations\ORM\ORM;

#[ORM]
class Comment extends AbstractEntity
{
    #[Id]
    #[AutoIncrement]
    #[Column(type: 'int')]
    public int $id;

    #[Column(type: 'text')]
    public string $content;

    #[Column(type: 'int')]
    #[ManyToOne(class: User::class, property: 'id')]
    public int $user_id;

    #[Column(type: 'int')]
    #[ManyToOne(class: Blog::class, property: 'id')]
    public int $blog_id;

    #[Column(type: 'timestamp')]
    public string $created_at;

    function __construct()
    {
        $this->created_at = date('Y-m-d H:i:s');
    }
}
