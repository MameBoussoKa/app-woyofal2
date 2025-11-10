<?php

namespace App\Service;

use App\Entity\Achat;
use App\Entity\Client;
use App\Entity\Compteur;
use App\Entity\Tranche;
use App\Repository\AchatRepository;
use App\Repository\CompteurRepository;
use App\Repository\TrancheRepository;
use App\Repository\LogRepository;
use Exception;
use DateTime;

class AchatService implements IAchatService
{
    private AchatRepository $achatRepository;
    private CompteurRepository $compteurRepository;
    private TrancheRepository $trancheRepository;
    private LogRepository $logRepository;

    public function __construct(
        AchatRepository $achatRepository = null,
        CompteurRepository $compteurRepository = null,
        TrancheRepository $trancheRepository = null,
        LogRepository $logRepository = null
    ) {
        $this->achatRepository = $achatRepository ?? new AchatRepository();
        $this->compteurRepository = $compteurRepository ?? new CompteurRepository();
        $this->trancheRepository = $trancheRepository ?? new TrancheRepository();
        $this->logRepository = $logRepository ?? new LogRepository();
    }

    /**
     * Traite un achat de crédit électrique
     * 
     * @param string $numeroCompteur Numéro du compteur
     * @param float $montant Montant de l'achat
     * @return array Résultat de l'achat avec référence et kWh
     * @throws Exception
     */
    public function processAchat(string $numeroCompteur, float $montant): array
    {
        // Validation des paramètres
        $this->validateAchatParameters($numeroCompteur, $montant);

        // Vérifier l'existence du compteur
        $compteur = $this->compteurRepository->findByNumero($numeroCompteur);
        if (!$compteur) {
            throw new Exception("Compteur non trouvé : $numeroCompteur");
        }

        // Vérifier le statut du compteur
        if (!$this->isCompteurActive($compteur)) {
            throw new Exception("Compteur inactif ou suspendu");
        }

        // Calculer les kWh selon les tranches tarifaires
        $resultCalcul = $this->calculateKwhFromMontant($montant);

        // Créer l'entité Achat
        $achat = new Achat();
        $achat->setCompteur($compteur);
        $achat->setMontant($montant);
        $achat->setNbreKw($resultCalcul['kwh_total']);
        $achat->setReference($this->generateUniqueReference());
        $achat->setDateAchat(new DateTime());

        // Assigner la première tranche utilisée (simplification pour le mode test)
        if (!empty($resultCalcul['details_tranches'])) {
            $premiereTrancheId = $resultCalcul['details_tranches'][0]['tranche_id'];
            $tranche = new \App\Entity\Tranche($premiereTrancheId);
            $achat->setTranche($tranche);
        } else {
            // Tranche par défaut
            $achat->setTranche(new \App\Entity\Tranche(1));
        }

        // Générer le code de rechargement
        $codeRechargement = $this->generateRechargeCode($achat);
        $achat->setCodeRecharge($codeRechargement);

        // Sauvegarder l'achat
        $success = $this->achatRepository->save($achat);
        if ($success) {
            $achat->setId(1); // ID simulé en mode mock
        }

        // Générer le code de rechargement (simulé)
        $codeRechargement = $this->generateRechargeCode($achat);

        return [
            'success' => true,
            'reference' => $achat->getReference(),
            'kwh_achete' => $resultCalcul['kwh_total'],
            'montant' => $montant,
            'code_rechargement' => $codeRechargement,
            'details_tranches' => $resultCalcul['details_tranches'],
            'compteur' => [
                'numero' => $compteur->getNumeroCompteur(),
                'client' => $compteur->getClient()->getPrenom() . ' ' . $compteur->getClient()->getNom()
            ],
            'date_achat' => $achat->getDateAchat()->format('Y-m-d H:i:s')
        ];
    }

    /**
     * Calcule les kWh obtenus pour un montant donné selon les tranches
     */
    private function calculateKwhFromMontant(float $montant): array
    {
        $tranches = $this->trancheRepository->getAllTranches();

        if (empty($tranches)) {
            throw new Exception("Aucune tranche tarifaire configurée");
        }

        $montantRestant = $montant;
        $kwhTotal = 0;
        $detailsTranches = [];

        foreach ($tranches as $tranche) {
            if ($montantRestant <= 0) {
                break;
            }

            $prixParKwh = $tranche->getPrixKw();

            // Calculer la limite de la tranche
            $limiteTrancheKwh = $tranche->getMaxKw() - $tranche->getMinKw();
            $limiteTrancheMontant = $limiteTrancheKwh * $prixParKwh;

            if ($montantRestant >= $limiteTrancheMontant) {
                // Utiliser toute la tranche
                $kwhTranche = $limiteTrancheKwh;
                $montantTranche = $limiteTrancheMontant;
            } else {
                // Utiliser partiellement la tranche
                $kwhTranche = $montantRestant / $prixParKwh;
                $montantTranche = $montantRestant;
            }

            $detailsTranches[] = [
                'tranche_id' => $tranche->getId(),
                'nom' => $tranche->getLibelle(),
                'prix_par_kwh' => $prixParKwh,
                'kwh_achete' => round($kwhTranche, 2),
                'montant_utilise' => round($montantTranche, 2)
            ];

            $kwhTotal += $kwhTranche;
            $montantRestant -= $montantTranche;
        }

        return [
            'kwh_total' => round($kwhTotal, 2),
            'details_tranches' => $detailsTranches
        ];
    }

    /**
     * Validation des paramètres d'achat
     */
    private function validateAchatParameters(string $numeroCompteur, float $montant): void
    {
        if (empty($numeroCompteur)) {
            throw new Exception("Numéro de compteur requis");
        }

        if ($montant <= 0) {
            throw new Exception("Le montant doit être supérieur à 0");
        }

        if ($montant > 500000) { // Limite max 500 000 FCFA
            throw new Exception("Montant maximum autorisé : 500 000 FCFA");
        }
    }

    /**
     * Vérifie si le compteur est actif
     */
    private function isCompteurActive(Compteur $compteur): bool
    {
        // Assumons que tous les compteurs sont actifs par défaut
        // Dans une vraie application, il y aurait un champ statut
        return true;
    }

    /**
     * Génère une référence unique pour l'achat
     */
    private function generateUniqueReference(): string
    {
        $prefix = 'WOY';
        $timestamp = date('YmdHis');
        $random = str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);

        return $prefix . $timestamp . $random;
    }

    /**
     * Génère un code de rechargement (simulé)
     */
    private function generateRechargeCode(Achat $achat): string
    {
        // Format: 20 digits séparés par des tirets
        $code = '';
        for ($i = 0; $i < 20; $i++) {
            $code .= mt_rand(0, 9);
            if (($i + 1) % 4 === 0 && $i < 19) {
                $code .= '-';
            }
        }

        return $code;
    }

    /**
     * Récupère l'historique des achats pour un compteur
     */
    public function getHistoriqueAchats(string $numeroCompteur, int $limit = 10): array
    {
        $compteur = $this->compteurRepository->findByNumero($numeroCompteur);
        if (!$compteur) {
            throw new Exception("Compteur non trouvé : $numeroCompteur");
        }

        return $this->achatRepository->findByCompteurId($compteur->getId(), $limit);
    }

    /**
     * Vérifie le statut d'un achat par référence
     */
    public function verifierStatutAchat(string $reference): array
    {
        $achatData = $this->achatRepository->findByReference($reference);

        if (!$achatData) {
            throw new Exception("Achat non trouvé avec la référence : $reference");
        }

        $compteur = $this->compteurRepository->findCompteurById($achatData['compteur_id']);

        return [
            'reference' => $achatData['reference'],
            'montant' => $achatData['montant'],
            'kwh_achete' => $achatData['kwh_achetes'],
            'date_achat' => $achatData['date_achat'],
            'compteur' => [
                'numero' => $compteur ? $compteur->getNumeroCompteur() : 'Inconnu',
                'client' => $compteur ? $compteur->getClient()->getPrenom() . ' ' . $compteur->getClient()->getNom() : 'Inconnu'
            ]
        ];
    }

    /**
     * Statistiques des achats
     */
    public function getStatistiquesAchats(DateTime $dateDebut = null, DateTime $dateFin = null): array
    {
        $dateDebut = $dateDebut ?? new DateTime('-30 days');
        $dateFin = $dateFin ?? new DateTime();

        return $this->achatRepository->getStatistiques($dateDebut, $dateFin);
    }

    /**
     * Enregistrer un log d'achat
     */
    public function logAchat(array $logData): bool
    {
        return $this->logRepository->save($logData);
    }

    /**
     * Vérifier l'existence d'un compteur
     */
    public function verifyCompteur(string $numeroCompteur): array
    {
        $compteur = $this->compteurRepository->findByNumero($numeroCompteur);

        if (!$compteur) {
            throw new Exception("Le numéro de compteur non retrouvé");
        }

        return [
            'compteur' => $numeroCompteur,
            'client' => $compteur->getClient()->getPrenom() . ' ' . $compteur->getClient()->getNom()
        ];
    }

    /**
     * Récupérer toutes les tranches tarifaires
     */
    public function getTranches(): array
    {
        $tranches = $this->trancheRepository->getAllTranches();
        $result = [];

        foreach ($tranches as $tranche) {
            $result[] = [
                'id' => $tranche->getId(),
                'libelle' => $tranche->getLibelle(),
                'min_kw' => $tranche->getMinKw(),
                'max_kw' => $tranche->getMaxKw(),
                'prix_kw' => $tranche->getPrixKw()
            ];
        }

        return $result;
    }

    /**
     * Créer un achat (implémentation interface)
     */
    public function createAchat(array $data): int
    {
        $result = $this->processAchat(
            $data['numero_compteur'],
            $data['montant']
        );

        return $result['success'] ? 1 : 0;
    }

    /**
     * Récupérer un achat par ID (implémentation interface)
     */
    public function getAchatById(int $id): ?array
    {
        // Cette méthode nécessiterait une méthode findById dans AchatRepository
        // Pour l'instant on retourne null
        return null;
    }
}
