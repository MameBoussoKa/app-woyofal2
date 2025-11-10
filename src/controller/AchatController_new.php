<?php

namespace App\Controller;

use App\Core\Abstract\AbstractController;
use App\Core\Validator;
use App\Service\AchatService;
use Exception;

class AchatController extends AbstractController
{
    private AchatService $achatService;

    public function __construct()
    {
        parent::__construct();
        $this->achatService = new AchatService();
    }

    /**
     * Créer un nouvel achat
     * POST /api/achat
     */
    public function create(array $params = []): void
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

        // Validation des données obligatoires (seulement numero_compteur et montant)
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
            $this->renderJson([
                'data' => [
                    'reference' => $result['reference'],
                    'numero_compteur' => $input['numero_compteur'],
                    'montant' => $input['montant'],
                    'kwh_achete' => $result['kwh_achete'],
                    'code_rechargement' => $result['code_rechargement'],
                    'details_tranches' => $result['details_tranches'],
                    'compteur' => $result['compteur'],
                    'date_achat' => $result['date_achat']
                ],
                'statut' => 'success',
                'code' => 201,
                'message' => 'Achat effectué avec succès'
            ], 201);
        } catch (Exception $e) {
            $this->renderJson([
                'data' => null,
                'statut' => 'error',
                'code' => 400,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Obtenir l'historique des achats d'un compteur
     * GET /api/achat/historique/{numeroCompteur}
     */
    public function getHistorique(array $params): void
    {
        try {
            $numeroCompteur = $params['numeroCompteur'] ?? '';

            if (empty($numeroCompteur)) {
                throw new Exception("Numéro de compteur requis");
            }

            $historique = $this->achatService->getHistoriqueAchats($numeroCompteur);

            $this->renderJson([
                'data' => $historique,
                'statut' => 'success',
                'code' => 200,
                'message' => 'Historique récupéré avec succès'
            ]);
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
            ]);
        } catch (Exception $e) {
            $this->renderJson([
                'data' => [
                    'compteur' => $params['numeroCompteur'] ?? '',
                    'existe' => false
                ],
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
            ]);
        } catch (Exception $e) {
            $this->renderJson([
                'data' => null,
                'statut' => 'error',
                'code' => 500,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtenir un achat par ID
     * GET /api/achat/{id}
     */
    public function getAchatById(array $params): void
    {
        try {
            $id = (int) ($params['id'] ?? 0);

            if ($id <= 0) {
                throw new Exception("ID d'achat invalide");
            }

            $achat = $this->achatService->getAchatById($id);

            if (!$achat) {
                throw new Exception("Achat non trouvé");
            }

            $this->renderJson([
                'data' => $achat,
                'statut' => 'success',
                'code' => 200,
                'message' => 'Achat trouvé'
            ]);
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
     * Obtenir la géolocalisation (simulée)
     */
    private function getGeolocation(): ?string
    {
        return 'Dakar, Sénégal'; // Géolocalisation simulée
    }
}
