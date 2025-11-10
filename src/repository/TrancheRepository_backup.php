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

        $sql = "SELECT id, libelle, min_kw, max_kw, prix_kw, actif 
                FROM tranches 
                WHERE actif = true
                ORDER BY min_kw ASC";

        $stmt = $this->pdo->prepare($sql);ry;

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
     * Récupérer toutes les tranches actives ordonnées par minKw
     */
    public function getAllTranches(): array
    {
        $sql = "SELECT id, libelle, min_kw, max_kw, prix_kw 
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
        $sql = "SELECT * FROM tranches WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Trouver la tranche appropriée pour un niveau de kW
     */
    public function findTrancheForKw(float $kwLevel): ?Tranche
    {
        $sql = "SELECT id, libelle, min_kw, max_kw, prix_kw 
                FROM tranches 
                WHERE :kw_level >= min_kw AND :kw_level <= max_kw 
                AND actif = true 
                LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['kw_level' => $kwLevel]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data) {
            return null;
        }

        return new Tranche(
            $data['id'],
            $data['libelle'],
            $data['min_kw'],
            $data['max_kw'],
            $data['prix_kw']
        );
    }

    /**
     * Récupérer toutes les tranches avec filtres
     */
    public function findAll(array $filters = []): array
    {
        $sql = "SELECT * FROM tranches";
        $where = [];
        $params = [];

        if (isset($filters['actif'])) {
            $where[] = "actif = :actif";
            $params['actif'] = $filters['actif'];
        }

        if (!empty($filters['prix_max'])) {
            $where[] = "prix_kw <= :prix_max";
            $params['prix_max'] = $filters['prix_max'];
        }

        if (!empty($where)) {
            $sql .= " WHERE " . implode(" AND ", $where);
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
        if ($entity instanceof Tranche) {
            $sql = "INSERT INTO tranches (libelle, min_kw, max_kw, prix_kw, actif) 
                    VALUES (:libelle, :min_kw, :max_kw, :prix_kw, true)";

            $stmt = $this->pdo->prepare($sql);
            $success = $stmt->execute([
                'libelle' => $entity->getLibelle(),
                'min_kw' => $entity->getMinKw(),
                'max_kw' => $entity->getMaxKw(),
                'prix_kw' => $entity->getPrixKw()
            ]);

            if ($success) {
                return $this->pdo->lastInsertId();
            }
        }
        return null;
    }

    /**
     * Mettre à jour une tranche
     */
    public function update(int $id, array $data): bool
    {
        $fields = [];
        $params = ['id' => $id];

        $allowedFields = ['libelle', 'min_kw', 'max_kw', 'prix_kw', 'actif'];

        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $fields[] = "$field = :$field";
                $params[$field] = $data[$field];
            }
        }

        if (empty($fields)) {
            return false;
        }

        $sql = "UPDATE tranches SET " . implode(", ", $fields) . " WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Désactiver une tranche
     */
    public function deactivate(int $id): bool
    {
        return $this->update($id, ['actif' => false]);
    }
}
