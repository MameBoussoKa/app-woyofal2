<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/app/config/bootstrap.php';

/**
 * Script de test pour l'API Woyofal
 * Teste les principales fonctionnalités de l'API
 */

class ApiTester
{
    private string $baseUrl;

    public function __construct(string $baseUrl = 'http://localhost:8000')
    {
        $this->baseUrl = rtrim($baseUrl, '/');
    }

    /**
     * Effectuer une requête HTTP
     */
    private function makeRequest(string $method, string $endpoint, array $data = []): array
    {
        $url = $this->baseUrl . $endpoint;

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER => false,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Accept: application/json'
            ],
            CURLOPT_TIMEOUT => 30
        ]);

        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            throw new Exception("Erreur cURL: {$error}");
        }

        return [
            'status_code' => $httpCode,
            'body' => json_decode($response, true) ?? [],
            'raw_body' => $response
        ];
    }

    /**
     * Tester la vérification d'un compteur
     */
    public function testVerifyCompteur(): void
    {
        echo "🔍 Test: Vérification compteur WOY001234567...\n";

        try {
            $response = $this->makeRequest('GET', '/api/compteur/WOY001234567');

            if ($response['status_code'] === 200) {
                echo "   ✅ Compteur trouvé: " . json_encode($response['body'], JSON_UNESCAPED_UNICODE) . "\n";
            } else {
                echo "   ❌ Échec ({$response['status_code']}): " . $response['raw_body'] . "\n";
            }
        } catch (Exception $e) {
            echo "   ❌ Erreur: " . $e->getMessage() . "\n";
        }
    }

    /**
     * Tester la récupération des tranches
     */
    public function testGetTranches(): void
    {
        echo "\n💰 Test: Récupération des tranches tarifaires...\n";

        try {
            $response = $this->makeRequest('GET', '/api/tranches');

            if ($response['status_code'] === 200) {
                echo "   ✅ Tranches récupérées:\n";
                foreach ($response['body']['data'] ?? [] as $tranche) {
                    echo "      • {$tranche['nom']}: {$tranche['prix_unitaire']} FCFA/kWh\n";
                }
            } else {
                echo "   ❌ Échec ({$response['status_code']}): " . $response['raw_body'] . "\n";
            }
        } catch (Exception $e) {
            echo "   ❌ Erreur: " . $e->getMessage() . "\n";
        }
    }

    /**
     * Tester l'achat de crédit
     */
    public function testAchatCredit(): void
    {
        echo "\n💳 Test: Achat de crédit (5000 FCFA)...\n";

        $data = [
            'numero_compteur' => 'WOY001234567',
            'montant' => 5000
        ];

        try {
            $response = $this->makeRequest('POST', '/api/achat', $data);

            if ($response['status_code'] === 201) {
                echo "   ✅ Achat réussi:\n";
                $achat = $response['body']['data'] ?? [];
                echo "      • Référence: {$achat['reference']}\n";
                echo "      • kWh achetés: {$achat['kwh_achetes']}\n";
                echo "      • Nouveau solde: {$achat['nouveau_solde']} kWh\n";
            } else {
                echo "   ❌ Échec ({$response['status_code']}): " . $response['raw_body'] . "\n";
            }
        } catch (Exception $e) {
            echo "   ❌ Erreur: " . $e->getMessage() . "\n";
        }
    }

    /**
     * Tester un compteur inexistant
     */
    public function testCompteurInexistant(): void
    {
        echo "\n❓ Test: Compteur inexistant...\n";

        try {
            $response = $this->makeRequest('GET', '/api/compteur/INEXISTANT');

            if ($response['status_code'] === 404) {
                echo "   ✅ Erreur 404 correctement retournée\n";
            } else {
                echo "   ❌ Code de retour inattendu: {$response['status_code']}\n";
            }
        } catch (Exception $e) {
            echo "   ❌ Erreur: " . $e->getMessage() . "\n";
        }
    }

    /**
     * Exécuter tous les tests
     */
    public function runAllTests(): void
    {
        echo "🧪 === Tests API Woyofal ===\n";
        echo "Base URL: {$this->baseUrl}\n\n";

        $this->testVerifyCompteur();
        $this->testGetTranches();
        $this->testAchatCredit();
        $this->testCompteurInexistant();

        echo "\n✅ === Tests terminés ===\n";
    }
}

// Vérifier si un serveur local est disponible
function checkLocalServer(): bool
{
    $ch = curl_init('http://localhost:8000');
    curl_setopt($ch, CURLOPT_NOBODY, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    $result = curl_exec($ch);
    curl_close($ch);
    return $result !== false;
}

// Exécution des tests
if (php_sapi_name() === 'cli') {
    if (isset($argv[1]) && $argv[1] === '--local') {
        if (checkLocalServer()) {
            $tester = new ApiTester('http://localhost:8000');
            $tester->runAllTests();
        } else {
            echo "❌ Serveur local non disponible sur http://localhost:8000\n";
            echo "   Démarrez d'abord le serveur avec: php -S localhost:8000 -t public/\n";
        }
    } else {
        echo "Usage: php test_api.php --local\n";
        echo "   --local  : Tester l'API sur le serveur local (http://localhost:8000)\n";
    }
}
