<?php

namespace App\Controllers;

use App\Models\UserModel;

class UserController
{
    private $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }

    public function inscription() {
        require __DIR__ . '/../views/user/inscription.php';
    }

    public function enregistrer() {
        $nom = $_POST['nom'];
        $email = $_POST['email'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        if ($this->userModel->findByEmail($email)) {
            echo '<div class="alert alert-danger">Cette adresse email est déjà utilisée.</div>';
            require_once __DIR__ . '/../views/user/inscription.php';
            return;
        }

        $ajoutOk = $this->userModel->create($nom, $email, $password);

        if ($ajoutOk) {
            header('Location: ?c=User&a=connexion');
            exit;
        } else {
            echo 'Erreur lors de l\'enregistrement de l\'utilisateur.';
        }
    }

    public function connexion() {
        require_once __DIR__ . '/../views/user/connexion.php';
    }

    public function verifieConnexion() {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $user = $this->userModel->findByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nom'] = $user['nom'];
            header('Location: ?c=Espace&a=index');
            exit;
        }

        echo '<div class="alert alert-danger">Email ou mot de passe incorrect.</div>';
        require_once __DIR__ . '/../views/user/connexion.php';
    }

    public function deconnexion() {
        session_destroy();
        header('Location: ?c=Espace&a=index');
        exit;
    }
}