<?php

namespace App\Controller;

use App\Core\Abstract\Ab            // Traiter l'achat avec seulement le numéro de compteur et le montant
            $result = $this->achatService->processAchat(
                $input['numero_compteur'],
                (float) $input['montant']
            );

            // Réponse en cas de succèsuse App\Service\AchatService;
use App\Core\Validator;
use Exception;

class AchatController extends AbstractController
{
    private AchatService $achatService;

    public function __construct(AchatService $achatService = null)
    {
        parent::__construct();
        $this->achatService = $achatService ?? new AchatService();
    }

    /**
     * Endpoint principal pour l'achat de crédit Woyofal
     * POST /api/achat
     */
    public function create(): void
    {
        // Récupérer les données JSON de la requête
        $input = json_decode(file_get_contents('php://input'), true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->renderJson([
                'data' => null,
                'statut' => 'error',
                'code' => 400,
                'message' => 'Format JSON invalide'
            ], 400);
            return;
        }

        // Validation des données obligatoires
        $rules = [
            'numero_compteur' => ['required'],
            'montant' => ['required', 'numeric', 'min:100'] // Montant minimum de 100 FCFA
        ];

        Validator::validate($input, $rules);

        if (!Validator::isValid()) {
            $this->renderJson([
                'data' => null,
                'statut' => 'error',
                'code' => 422,
                'message' => 'Données invalides',
                'erreurs' => Validator::getErrors()
            ], 422);
            return;
        }

        try {
            // Traiter l'achat avec seulement le numéro de compteur et le montant
            $result = $this->achatService->processAchat(
                $input['numero_compteur'],
                (float) $input['montant']
            );

            // Réponse en cas de succès
            $this->achatService->logAchat([
                'ip' => $this->getClientIp(),
                'localisation' => $this->getGeolocation(),
                'statut' => 'Success',
                'numero_compteur' => $input['numero_compteur'],
                'code_recharge' => $result['code_rechargement'] ?? '',
                'nbre_kw' => $result['kwh_achete'] ?? 0,
                'date_heure' => date('Y-m-d H:i:s')
            ]);

            // Réponse de succès selon les spécifications
            $this->renderJson([
                'data' => [
                    'compteur' => $input['numero_compteur'],
                    'reference' => $result['reference'],
                    'code' => $result['code'],
                    'date' => $result['date'],
                    'tranche' => $result['tranche'],
                    'prix' => $result['prix'],
                    'nbreKwt' => $result['nbreKwt'],
                    'client' => $result['client']
                ],
                'statut' => 'success',
                'code' => 200,
                'message' => 'Achat effectué avec succès'
            ], 200);
        } catch (Exception $e) {
            // Journaliser l'échec
            $this->achatService->logAchat([
                'ip' => $this->getClientIp(),
                'localisation' => $this->getGeolocation(),
                'statut' => 'Échec',
                'numero_compteur' => $input['numeroCompteur'] ?? 'unknown',
                'code_recharge' => null,
                'nbre_kw' => 0,
                'date_heure' => date('Y-m-d H:i:s')
            ]);

            // Déterminer le code d'erreur selon le type d'exception
            $errorCode = $this->getErrorCode($e->getMessage());

            $this->renderJson([
                'data' => null,
                'statut' => 'error',
                'code' => $errorCode,
                'message' => $e->getMessage()
            ], $errorCode);
        }
    }

    /**
     * Vérifier l'existence d'un compteur
     * GET /api/compteur/{numero}
     */
    public function verifyCompteur(array $params): void
    {
        try {
            $numeroCompteur = $params['numeroCompteur'] ?? '';

            if (empty($numeroCompteur)) {
                throw new Exception("Numéro de compteur requis");
            }

            $compteur = $this->achatService->verifyCompteur($numeroCompteur);

            $this->renderJson([
                'data' => [
                    'compteur' => $numeroCompteur,
                    'client' => $compteur['client'],
                    'existe' => true
                ],
                'statut' => 'success',
                'code' => 200,
                'message' => 'Compteur trouvé'
            ], 200);
        } catch (Exception $e) {
            $this->renderJson([
                'data' => null,
                'statut' => 'error',
                'code' => 404,
                'message' => 'Le numéro de compteur non retrouvé'
            ], 404);
        }
    }

    /**
     * Obtenir l'historique des achats d'un compteur
     * GET /api/achat/historique/{numeroCompteur}
     */
    public function getHistorique(string $numeroCompteur): void
    {
        try {
            $historique = $this->achatService->getHistoriqueAchats($numeroCompteur);

            $this->renderJson([
                'data' => $historique,
                'statut' => 'success',
                'code' => 200,
                'message' => 'Historique récupéré avec succès'
            ], 200);
        } catch (Exception $e) {
            $this->renderJson([
                'data' => null,
                'statut' => 'error',
                'code' => 404,
                'message' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Obtenir les tranches tarifaires actuelles
     * GET /api/tranches
     */
    public function getTranches(array $params = []): void
    {
        try {
            $tranches = $this->achatService->getTranches();

            $this->renderJson([
                'data' => $tranches,
                'statut' => 'success',
                'code' => 200,
                'message' => 'Tranches récupérées avec succès'
            ], 200);
        } catch (Exception $e) {
            $this->renderJson([
                'data' => null,
                'statut' => 'error',
                'code' => 500,
                'message' => 'Erreur lors de la récupération des tranches'
            ], 500);
        }
    }

    /**
     * Déterminer le code d'erreur selon le message d'exception
     */
    private function getErrorCode(string $message): int
    {
        if (strpos($message, 'compteur') !== false) {
            return 404;
        }
        if (strpos($message, 'montant') !== false || strpos($message, 'invalide') !== false) {
            return 422;
        }
        return 500;
    }

    /**
     * Obtenir la géolocalisation approximative (optionnel)
     */
    private function getGeolocation(): ?string
    {
        // Ici vous pourriez intégrer un service de géolocalisation par IP
        // Pour l'instant, on retourne une valeur par défaut
        return 'Sénégal'; // ou utiliser l'IP pour déterminer la localisation
    }

    /**
     * Implémentation de l'interface IAchatService
     */
    public function createAchat(array $data): int
    {
        return $this->achatService->createAchat($data);
    }

    /**
     * Implémentation de l'interface IAchatService
     */
    public function getAchatById(int $id): ?array
    {
        return $this->achatService->getAchatById($id);
    }
}
