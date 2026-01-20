<?php

namespace App\Managers;

use App\Lib\Managers\AbstractManager;


class LoginManager extends AbstractManager
{


    function login(string $email, string $password)
    {
        $sql = "SELECT * FROM users WHERE email = :email";
        $stmt = getDbConnexion()->prepare($sql);
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            return false;
        }

        if (!password_verify($password, $user['password'])) {
            return false;
        }

        $_SESSION['user_id'] = $user['id'];
        header('Location: /profile.php');
        exit;
    }
}
