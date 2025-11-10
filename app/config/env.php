<?php

use Dotenv\Dotenv;

// Charger le fichier .env seulement s'il existe (développement local)
if (file_exists(__DIR__ . '/../../.env')) {
    $dotenv = Dotenv::createImmutable(__DIR__ . '/../../');
    $dotenv->load();
}

define('DATABASE_URL', $_ENV['DATABASE_URL'] ?? 'postgres://postgres:password123@localhost:5432/app_woyofal_db');

define('DB_DRIVER', $_ENV['DB_DRIVER'] ?? 'postgres');
define('DB_HOST', $_ENV['DB_HOST'] ?? 'localhost');
define('DB_PORT', $_ENV['DB_PORT'] ?? '5432');
define('DB_NAME', $_ENV['DB_NAME'] ?? 'app_woyofal_db');
define('DB_USER', $_ENV['DB_USER'] ?? 'postgres');
define('DB_PASSWORD', $_ENV['DB_PASSWORD'] ?? 'password123');

$dsn = sprintf(
    'pgsql:host=%s;port=%s;dbname=%s',
    DB_HOST,
    DB_PORT,
    DB_NAME
);
define('DB_DSN', $dsn);
define('DB_DSN_POSTGRES', $dsn);
define('DB_USER_POSTGRES', DB_USER);
define('DB_PASS_POSTGRES', DB_PASSWORD);

# Define MySQL constants if needed
define('DB_DSN_MYSQL', $_ENV['DB_DSN_MYSQL'] ?? '');
define('BASE_DSN_MYSQL', $_ENV['BASE_DSN_MYSQL'] ?? '');
define('DB_USER_MYSQL', $_ENV['DB_USER_MYSQL'] ?? '');
define('DB_PASS_MYSQL', $_ENV['DB_PASS_MYSQL'] ?? '');

define('UPLOAD_DIR', $_ENV['UPLOAD_DIR'] ?? 'images/uploads/');






// return [
//     'database' => [
//         'host' => $_ENV['DB_HOST'] ?? 'localhost',
//         'name' => $_ENV['DB_NAME'] ?? 'api_db',
//         'user' => $_ENV['DB_USER'] ?? 'root',
//         'password' => $_ENV['DB_PASSWORD'] ?? '',
//         'charset' => 'utf8mb4',
//         'options' => [
//             PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
//             PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
//             PDO::ATTR_EMULATE_PREPARES => false,
//         ]
//     ],
//     'app' => [
//         'debug' => filter_var($_ENV['APP_DEBUG'] ?? true, FILTER_VALIDATE_BOOLEAN),
//         'timezone' => $_ENV['APP_TIMEZONE'] ?? 'Europe/Paris',
//         'locale' => $_ENV['APP_LOCALE'] ?? 'fr',
//         'url' => $_ENV['APP_URL'] ?? 'http://localhost:8000',
//     ],
//     'security' => [
//         'jwt_secret' => $_ENV['JWT_SECRET'] ?? 'your-super-secret-key-change-in-production',
//         'jwt_expiry' => $_ENV['JWT_EXPIRY'] ?? 3600, // 1 hour
//         'cors_origins' => explode(',', $_ENV['CORS_ORIGINS'] ?? '*'),
//     ]
// ];
