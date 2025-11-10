<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/config/bootstrap.php';

use App\Core\Database;

class MigrationRunner
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance();
    }

    public function runMigrations(): void
    {
        echo "🚀 Démarrage des migrations...\n\n";

        $migrationPath = __DIR__ . '/migrations/';
        $files = glob($migrationPath . '*.sql');
        sort($files);

        if (empty($files)) {
            echo "❌ Aucun fichier de migration trouvé.\n";
            return;
        }

        $success = 0;
        $errors = 0;

        foreach ($files as $file) {
            $filename = basename($file);
            echo "📄 Exécution de {$filename}... ";

            try {
                $sql = file_get_contents($file);

                // Traiter le PHP dans les commentaires (pour les dates)
                if (strpos($sql, '<?=') !== false) {
                    ob_start();
                    eval('?>' . $sql);
                    $sql = ob_get_clean();
                }

                $this->pdo->exec($sql);
                echo "✅ Succès\n";
                $success++;
            } catch (Exception $e) {
                echo "❌ Erreur: " . $e->getMessage() . "\n";
                $errors++;
            }
        }

        echo "\n📊 Résumé:\n";
        echo "✅ Migrations réussies: {$success}\n";
        echo "❌ Migrations échouées: {$errors}\n";

        if ($errors === 0) {
            echo "\n🎉 Toutes les migrations ont été exécutées avec succès!\n";
            $this->showDatabaseInfo();
        } else {
            echo "\n⚠️ Certaines migrations ont échoué. Vérifiez les erreurs ci-dessus.\n";
        }
    }

    private function showDatabaseInfo(): void
    {
        echo "\n📋 Information sur la base de données:\n";

        try {
            // Compter les enregistrements dans chaque table
            $tables = ['clients', 'compteurs', 'tranches', 'achats', 'logs', 'consommations_mensuelles'];

            foreach ($tables as $table) {
                $stmt = $this->pdo->query("SELECT COUNT(*) FROM {$table}");
                $count = $stmt->fetchColumn();
                echo "   {$table}: {$count} enregistrement(s)\n";
            }

            // Afficher les tranches configurées
            echo "\n💰 Tranches tarifaires configurées:\n";
            $stmt = $this->pdo->query("SELECT nom, limite_kwh, prix_unitaire FROM tranches ORDER BY ordre_priorite");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $limite = $row['limite_kwh'] > 1000000 ? '∞' : $row['limite_kwh'] . ' kWh';
                echo "   • {$row['nom']}: {$limite} - {$row['prix_unitaire']} FCFA/kWh\n";
            }
        } catch (Exception $e) {
            echo "   ❌ Erreur lors de la récupération des informations: " . $e->getMessage() . "\n";
        }
    }

    public function resetDatabase(): void
    {
        echo "🗑️ Suppression de toutes les tables...\n";

        $tables = ['logs', 'achats', 'consommations_mensuelles', 'compteurs', 'clients', 'tranches'];

        try {
            $this->pdo->exec('SET FOREIGN_KEY_CHECKS = 0');

            foreach ($tables as $table) {
                $this->pdo->exec("DROP TABLE IF EXISTS {$table} CASCADE");
                echo "   ✅ Table {$table} supprimée\n";
            }

            // Supprimer la fonction trigger
            $this->pdo->exec("DROP FUNCTION IF EXISTS update_updated_at_column() CASCADE");

            $this->pdo->exec('SET FOREIGN_KEY_CHECKS = 1');

            echo "✅ Base de données réinitialisée avec succès!\n\n";
        } catch (Exception $e) {
            echo "❌ Erreur lors de la réinitialisation: " . $e->getMessage() . "\n";
        }
    }
}

// Interface en ligne de commande
if (isset($argv[1])) {
    $runner = new MigrationRunner();

    switch ($argv[1]) {
        case 'run':
            $runner->runMigrations();
            break;

        case 'reset':
            echo "⚠️ Voulez-vous vraiment supprimer toutes les données? (y/N): ";
            $handle = fopen("php://stdin", "r");
            $line = fgets($handle);
            if (trim(strtolower($line)) === 'y') {
                $runner->resetDatabase();
                $runner->runMigrations();
            } else {
                echo "Opération annulée.\n";
            }
            fclose($handle);
            break;

        default:
            echo "Usage: php migrate.php [run|reset]\n";
            echo "  run   - Exécuter les migrations\n";
            echo "  reset - Réinitialiser et exécuter les migrations\n";
    }
} else {
    echo "Usage: php migrate.php [run|reset]\n";
}
