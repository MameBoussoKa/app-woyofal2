<?php

// Script de test de connexion à Railway PostgreSQL

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/app/config/env.php';

use App\Core\Database;

try {
    echo "=== Test de connexion à Neon PostgreSQL ===\n\n";

    echo "Configuration chargée :\n";
    echo "- DB_DRIVER: " . DB_DRIVER . "\n";
    echo "- DATABASE_URL: " . DATABASE_URL . "\n";
    echo "- DB_USER: " . DB_USER . "\n";
    echo "- Mot de passe: " . (DB_PASSWORD ? "***configuré***" : "NON CONFIGURÉ") . "\n\n";
    echo "- DB_DSN: " . DB_DSN . "\n";

    echo "Tentative de connexion...\n";
    // $pdo = Database::getInstance();
    $pdo = new PDO(DB_DSN, DB_USER, DB_PASSWORD, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    if ($pdo) {
        echo "✅ Connexion réussie!\n\n";

        // Test d'une requête simple
        echo "Test d'une requête SELECT...\n";
        $stmt = $pdo->query("SELECT version() as version");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "✅ Version PostgreSQL: " . $result['version'] . "\n\n";

        // Lister les tables existantes
        echo "Tables existantes dans la base :\n";
        $stmt = $pdo->query("SELECT tablename FROM pg_tables WHERE schemaname = 'public'");
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);

        if (empty($tables)) {
            echo "- Aucune table trouvée (base vide)\n";
        } else {
            foreach ($tables as $table) {
                echo "- $table\n";
            }
        }

        echo "\n=== Connexion Neon réussie! ===\n";
    } else {
        echo "❌ Échec de la connexion\n";
    }
} catch (Exception $e) {
    echo "❌ Erreur de connexion: " . $e->getMessage() . "\n";
    echo "Vérifiez vos paramètres de connexion Neon dans le fichier .env\n";
}
