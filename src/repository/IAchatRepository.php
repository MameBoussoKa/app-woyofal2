<?php

namespace App\Repository;

use App\Entity\Achat;
use App\Entity\Compteur;

interface IAchatRepository
{
    /**
     * Vérifier l'existence d'un compteur par son numéro
     */
    public function findCompteurByNumero(string $numeroCompteur): ?Compteur;

    /**
     * Récupérer les tranches tarifaires actives
     */
    public function getAllTranches(): array;

    /**
     * Récupérer la consommation mensuelle d'un compteur
     */
    public function getConsoMensuelle(int $compteurId, string $mois): float;

    /**
     * Sauvegarder un achat
     */
    public function save(Achat $achat): bool;

    /**
     * Calculer les kWh selon les tranches et le montant
     */
    public function calculerKwAvecTranches(float $montant, array $tranches, float $consoMensuelle = 0): array;

    /**
     * Générer une référence unique pour l'achat
     */
    public function generateReference(): string;

    /**
     * Générer un code de recharge unique
     */
    public function generateCodeRecharge(): string;

    /**
     * Sauvegarder un log d'achat
     */
    public function saveLog(array $logData): bool;

    /**
     * Trouver un achat par ID
     */
    public function findById(int $id): ?array;

    /**
     * Récupérer tous les achats avec filtres
     */
    public function findAll(array $filters = []): array;
}
