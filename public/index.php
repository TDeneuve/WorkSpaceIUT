<?php

require_once __DIR__ . '/../vendor/autoload.php';

session_start();

$controllerParam = $_GET['c'] ?? 'Espace';
$action = $_GET['a'] ?? 'index';

$controllerName = 'App\\Controllers\\' . ucfirst(preg_replace('/[^a-zA-Z]/', '', $controllerParam)) . 'Controller';

try {
    if (!class_exists($controllerName)) {
        http_response_code(404);
        exit('<h1>404 - Contrôleur introuvable</h1>');
    }

    $controller = new $controllerName();

    if (!method_exists($controller, $action)) {
        http_response_code(404);
        exit('<h1>404 - Action introuvable</h1>');
    }

    $controller->$action();
} catch (Throwable $e) {
    http_response_code(500);
    echo '<h1>Erreur serveur</h1><p>' . htmlspecialchars($e->getMessage()) . '</p>';
}