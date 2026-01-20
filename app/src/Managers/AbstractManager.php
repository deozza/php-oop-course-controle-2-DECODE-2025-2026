<?php

namespace App\Managers;

abstract class AbstractManager
{
    function isLoggedIn(): bool
    {
        return isset($_SESSION['user_id']);
    }
}
