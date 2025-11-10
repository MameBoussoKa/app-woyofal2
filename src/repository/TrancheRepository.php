<?php

namespace App\Repository;

use App\Core\Abstract\AbstractRepository;
use App\Core\Database;
use App\Entity\Tranche;
use PDO;

class TrancheRepository extends AbstractRepository
{
    protected string $table = 'tranches';

    public function __construct()
    {
        parent::__construct(Database::getInstance());
    }

    /**
     * Récupérer toutes les tranches tarifaires actives
     */
    public function getAllTranches(): array
    {
        if (!$this->pdo) {
            // Mode mock/test - retourner des données statiques
            return [
                new Tranche(1, 'Tranche sociale', 0, 50, 79.99),
                new Tranche(2, 'Tranche normale', 50, 150, 89.67),
                new Tranche(3, 'Tranche moyenne tension', 150, 500, 99.24),
                new Tranche(4, 'Tranche haute consommation', 500, 9999999, 109.45)
            ];
        }

        $sql = "SELECT id, libelle, min_kw, max_kw, prix_kw, actif 
                FROM tranches 
                WHERE actif = true
                ORDER BY min_kw ASC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $tranches = [];
        foreach ($results as $data) {
            $tranche = new Tranche(
                $data['id'],
                $data['libelle'],
                $data['min_kw'],
                $data['max_kw'],
                $data['prix_kw']
            );
            $tranches[] = $tranche;
        }

        return $tranches;
    }

    /**
     * Trouver une tranche par ID
     */
    public function findById(int $id): ?array
    {
        if (!$this->pdo) {
            return null;
        }

        $sql = "SELECT * FROM tranches WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    /**
     * Récupérer toutes les tranches avec filtres
     */
    public function findAll(array $filters = []): array
    {
        if (!$this->pdo) {
            return [];
        }

        $sql = "SELECT * FROM tranches";
        $where = [];
        $params = [];

        if (!empty($filters['actif'])) {
            $where[] = "actif = :actif";
            $params['actif'] = $filters['actif'];
        }

        if (!empty($where)) {
            $sql .= " WHERE " . implode(' AND ', $where);
        }

        $sql .= " ORDER BY min_kw ASC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Insérer une nouvelle tranche
     */
    public function insert($entity): ?int
    {
        if (!$this->pdo || !($entity instanceof Tranche)) {
            return null;
        }

        $sql = "INSERT INTO tranches (libelle, min_kw, max_kw, prix_kw, actif) 
                VALUES (:libelle, :min_kw, :max_kw, :prix_kw, :actif)";

        $stmt = $this->pdo->prepare($sql);
        $success = $stmt->execute([
            'libelle' => $entity->getLibelle(),
            'min_kw' => $entity->getMinKw(),
            'max_kw' => $entity->getMaxKw(),
            'prix_kw' => $entity->getPrixKw(),
            'actif' => 1
        ]);

        return $success ? (int)$this->pdo->lastInsertId() : null;
    }

    /**
     * Calculer les kWh obtenus pour un montant donné
     */
    public function calculateKwhFromAmount(float $montant): array
    {
        $tranches = $this->getAllTranches();
        $montantRestant = $montant;
        $kwhTotal = 0;
        $details = [];

        foreach ($tranches as $tranche) {
            if ($montantRestant <= 0) break;

            $limiteTranche = $tranche->getMaxKw() - $tranche->getMinKw();
            $coutTranche = $limiteTranche * $tranche->getPrixKw();

            if ($montantRestant >= $coutTranche) {
                $kwhTranche = $limiteTranche;
                $montantUtilise = $coutTranche;
            } else {
                $kwhTranche = $montantRestant / $tranche->getPrixKw();
                $montantUtilise = $montantRestant;
            }

            $details[] = [
                'tranche' => $tranche->getLibelle(),
                'kwh' => round($kwhTranche, 2),
                'montant' => round($montantUtilise, 2),
                'prix_unitaire' => $tranche->getPrixKw()
            ];

            $kwhTotal += $kwhTranche;
            $montantRestant -= $montantUtilise;
        }

        return [
            'kwh_total' => round($kwhTotal, 2),
            'details' => $details
        ];
    }
}
