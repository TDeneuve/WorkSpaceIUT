<?php
declare(strict_types=1);

namespace App\Controllers;

class AuthController
{
    public function login(): void
    {
        // Logique de connexion
    }

    public function register(): void
    {
        // Logique d'inscription
    }

    public function logout(): void
    {
        session_destroy();
        header('Location: index.php');
        exit;
    }
}