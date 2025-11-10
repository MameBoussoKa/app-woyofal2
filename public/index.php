<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/config/bootstrap.php';

use App\Core\Router;
use App\Core\Database;

try {
    // Headers CORS globaux
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
    header('Content-Type: application/json; charset=utf-8');

    // Gérer les requêtes OPTIONS (preflight CORS)
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit;
    }

    // Initialiser la base de données
    $database = Database::getInstance();

    // Initialiser le routeur
    $router = new Router();

    // Charger les routes API
    $routes = require_once __DIR__ . '/../routes/route.json.php';

    foreach ($routes as $route => $handler) {
        [$method, $path] = explode(' ', $route, 2);
        $router->addRoute($method, $path, $handler);
    }

    // Obtenir la méthode HTTP et l'URI
    $method = $_SERVER['REQUEST_METHOD'];
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

    // Nettoyer l'URI (enlever les slashes en trop)
    $uri = rtrim($uri, '/');
    if (empty($uri)) {
        $uri = '/';
    }

    // Dispatcher la route
    $router->dispatch($method, $uri);
} catch (Exception $e) {
    // Gestion globale des erreurs
    http_response_code(500);
    echo json_encode([
        'data' => null,
        'statut' => 'error',
        'code' => 500,
        'message' => 'Erreur interne du serveur',
        'debug' => $_ENV['APP_DEBUG'] ?? false ? $e->getMessage() : null
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}
