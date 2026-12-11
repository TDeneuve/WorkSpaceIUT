<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

session_start();

use App\Controllers\AuthController;
use App\Controllers\EspaceController;
use App\Controllers\ReservationController;

// Récupération de l'action demandée (par défaut : affichage du catalogue)
$action = $_GET['action'] ?? 'home';

try {
    switch ($action) {
        // --- Catalogue & Accueil ---
        case 'home':
            (new EspaceController())->index();
            break;

        // --- Authentification (Utilisateurs) ---
        case 'login':
            (new AuthController())->login();
            break;

        case 'register':
            (new AuthController())->register();
            break;

        case 'logout':
            (new AuthController())->logout();
            break;

        // --- Réservations ---
        case 'reserver':
            (new ReservationController())->create();
            break;

        case 'mes-reservations':
            (new ReservationController())->myReservations();
            break;

        // --- Endpoints Ajax (JSON) ---
        case 'api-check-dispo':
            (new ReservationController())->checkAvailabilityAjax();
            break;

        case 'api-annuler':
            (new ReservationController())->cancelAjax();
            break;

        // --- Page introuvable ---
        default:
            http_response_code(404);
            echo '<h1>404 - Page introuvable</h1><p><a href="index.php">Retour à l\'accueil</a></p>';
            break;
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo '<h1>Erreur serveur</h1><p>' . htmlspecialchars($e->getMessage()) . '</p>';
}