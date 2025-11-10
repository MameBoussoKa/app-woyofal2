<?php

declare(strict_types=1);

namespace App\Core;

class Router
{
    private array $routes = [];
    private array $middlewares = [];

    /**
     * Ajouter une route
     */
    public function addRoute(string $method, string $path, string $handler): void
    {
        $this->routes[strtoupper($method)][$path] = $handler;
    }

    /**
     * Ajouter un middleware global
     */
    public function addMiddleware(callable $middleware): void
    {
        $this->middlewares[] = $middleware;
    }

    /**
     * Dispatcher une requête
     */
    public function dispatch(string $method, string $uri): void
    {
        $method = strtoupper($method);

        // Exécuter les middlewares
        foreach ($this->middlewares as $middleware) {
            $middleware();
        }

        // Chercher une route exacte
        if (isset($this->routes[$method][$uri])) {
            $this->executeHandler($this->routes[$method][$uri], []);
            return;
        }

        // Chercher une route avec paramètres
        foreach ($this->routes[$method] ?? [] as $pattern => $handler) {
            $params = $this->matchRoute($pattern, $uri);
            if ($params !== false) {
                $this->executeHandler($handler, $params);
                return;
            }
        }

        // Route non trouvée
        $this->sendNotFound();
    }

    /**
     * Matcher une route avec paramètres
     */
    private function matchRoute(string $pattern, string $uri): array|false
    {
        // Convertir le pattern en regex
        $regex = preg_replace('/\{([^}]+)\}/', '([^/]+)', $pattern);
        $regex = '#^' . $regex . '$#';

        if (preg_match($regex, $uri, $matches)) {
            array_shift($matches); // Enlever le match complet

            // Extraire les noms des paramètres
            preg_match_all('/\{([^}]+)\}/', $pattern, $paramNames);
            $paramNames = $paramNames[1];

            // Créer un tableau associatif
            $params = [];
            foreach ($paramNames as $index => $name) {
                $params[$name] = $matches[$index] ?? null;
            }

            return $params;
        }

        return false;
    }

    /**
     * Exécuter un handler
     */
    private function executeHandler(string $handler, array $params): void
    {
        [$controllerClass, $method] = explode('@', $handler);

        // Vérifier que la classe existe
        if (!class_exists($controllerClass)) {
            $this->sendError(500, "Contrôleur non trouvé: {$controllerClass}");
            return;
        }

        // Instancier le contrôleur
        $controller = new $controllerClass();

        // Vérifier que la méthode existe
        if (!method_exists($controller, $method)) {
            $this->sendError(500, "Méthode non trouvée: {$method}");
            return;
        }

        // Récupérer les données de la requête
        $requestData = $this->getRequestData();

        // Merger les paramètres de route avec les données de requête
        $allParams = array_merge($params, $requestData);

        // Exécuter la méthode du contrôleur
        try {
            $controller->$method($allParams);
        } catch (\Exception $e) {
            $this->sendError(500, $e->getMessage());
        }
    }

    /**
     * Récupérer les données de la requête
     */
    private function getRequestData(): array
    {
        $data = [];

        // GET parameters
        $data = array_merge($data, $_GET);

        // POST/PUT/PATCH data
        if (in_array($_SERVER['REQUEST_METHOD'], ['POST', 'PUT', 'PATCH'])) {
            $contentType = $_SERVER['CONTENT_TYPE'] ?? '';

            if (strpos($contentType, 'application/json') !== false) {
                $json = file_get_contents('php://input');
                $jsonData = json_decode($json, true);
                if ($jsonData) {
                    $data = array_merge($data, $jsonData);
                }
            } else {
                $data = array_merge($data, $_POST);
            }
        }

        return $data;
    }

    /**
     * Envoyer une réponse 404
     */
    private function sendNotFound(): void
    {
        http_response_code(404);
        echo json_encode([
            'data' => null,
            'statut' => 'error',
            'code' => 404,
            'message' => 'Route non trouvée'
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }

    /**
     * Envoyer une erreur
     */
    private function sendError(int $code, string $message): void
    {
        http_response_code($code);
        echo json_encode([
            'data' => null,
            'statut' => 'error',
            'code' => $code,
            'message' => $message
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }
}
