<?php

namespace App\Lib\Entities;

abstract class AbstractEntity
{

    public function toArray(): array
    {
        return get_object_vars($this);
    }

    public function getId()
    {
        return $this->id ?? null;
    }
}
