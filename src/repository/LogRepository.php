<?php

namespace App\Repository;

use App\Core\Abstract\AbstractRepository;
use App\Core\Database;
use App\Entity\Log;
use App\Entity\Statut;
use DateTime;
use PDO;

class LogRepository extends AbstractRepository
{
    protected string $table = 'logs';

    public function __construct()
    {
        parent::__construct(Database::getInstance());
    }

    /**
     * Sauvegarder un log d'achat
     */
    public function saveAchatLog(
        string $ip,
        ?string $localisation,
        Statut $statut,
        string $numeroCompteur,
        string $codeRecharge,
        float $nbreKw
    ): bool {
        $sql = "INSERT INTO logs (ip, localisation, statut, numero_compteur, code_recharge, nbre_kw, date_heure) 
                VALUES (:ip, :localisation, :statut, :numero_compteur, :code_recharge, :nbre_kw, :date_heure)";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'ip' => $ip,
            'localisation' => $localisation,
            'statut' => $statut->value,
            'numero_compteur' => $numeroCompteur,
            'code_recharge' => $codeRecharge,
            'nbre_kw' => $nbreKw,
            'date_heure' => (new DateTime())->format('Y-m-d H:i:s')
        ]);
    }

    /**
     * Sauvegarder un log générique
     */
    public function save(array $logData): bool
    {
        $sql = "INSERT INTO logs (ip, localisation, statut, numero_compteur, code_recharge, nbre_kw, date_heure) 
                VALUES (:ip, :localisation, :statut, :numero_compteur, :code_recharge, :nbre_kw, :date_heure)";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'ip' => $logData['ip'] ?? '',
            'localisation' => $logData['localisation'] ?? null,
            'statut' => $logData['statut'] ?? 'Échec',
            'numero_compteur' => $logData['numero_compteur'] ?? '',
            'code_recharge' => $logData['code_recharge'] ?? null,
            'nbre_kw' => $logData['nbre_kw'] ?? 0,
            'date_heure' => $logData['date_heure'] ?? (new DateTime())->format('Y-m-d H:i:s')
        ]);
    }

    /**
     * Trouver un log par ID
     */
    public function findById(int $id): ?array
    {
        $sql = "SELECT * FROM logs WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer tous les logs avec filtres
     */
    public function findAll(array $filters = []): array
    {
        $sql = "SELECT * FROM logs";
        $where = [];
        $params = [];

        if (!empty($filters['statut'])) {
            $where[] = "statut = :statut";
            $params['statut'] = $filters['statut'];
        }

        if (!empty($filters['numero_compteur'])) {
            $where[] = "numero_compteur = :numero_compteur";
            $params['numero_compteur'] = $filters['numero_compteur'];
        }

        if (!empty($filters['ip'])) {
            $where[] = "ip = :ip";
            $params['ip'] = $filters['ip'];
        }

        if (!empty($filters['date_debut'])) {
            $where[] = "date_heure >= :date_debut";
            $params['date_debut'] = $filters['date_debut'];
        }

        if (!empty($filters['date_fin'])) {
            $where[] = "date_heure <= :date_fin";
            $params['date_fin'] = $filters['date_fin'];
        }

        if (!empty($where)) {
            $sql .= " WHERE " . implode(" AND ", $where);
        }

        $sql .= " ORDER BY date_heure DESC";

        // Pagination
        if (!empty($filters['limit'])) {
            $sql .= " LIMIT :limit";
            $params['limit'] = (int) $filters['limit'];
        }

        if (!empty($filters['offset'])) {
            $sql .= " OFFSET :offset";
            $params['offset'] = (int) $filters['offset'];
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Compter les logs avec filtres
     */
    public function count(array $filters = []): int
    {
        $sql = "SELECT COUNT(*) FROM logs";
        $where = [];
        $params = [];

        if (!empty($filters['statut'])) {
            $where[] = "statut = :statut";
            $params['statut'] = $filters['statut'];
        }

        if (!empty($filters['numero_compteur'])) {
            $where[] = "numero_compteur = :numero_compteur";
            $params['numero_compteur'] = $filters['numero_compteur'];
        }

        if (!empty($filters['date_debut'])) {
            $where[] = "date_heure >= :date_debut";
            $params['date_debut'] = $filters['date_debut'];
        }

        if (!empty($filters['date_fin'])) {
            $where[] = "date_heure <= :date_fin";
            $params['date_fin'] = $filters['date_fin'];
        }

        if (!empty($where)) {
            $sql .= " WHERE " . implode(" AND ", $where);
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Récupérer les statistiques des logs
     */
    public function getStatistics(array $filters = []): array
    {
        $sql = "SELECT 
                    statut,
                    COUNT(*) as total,
                    COUNT(CASE WHEN DATE(date_heure) = CURRENT_DATE THEN 1 END) as aujourd_hui,
                    COUNT(CASE WHEN date_heure >= CURRENT_DATE - INTERVAL '7 days' THEN 1 END) as cette_semaine
                FROM logs";

        $where = [];
        $params = [];

        if (!empty($filters['date_debut'])) {
            $where[] = "date_heure >= :date_debut";
            $params['date_debut'] = $filters['date_debut'];
        }

        if (!empty($filters['date_fin'])) {
            $where[] = "date_heure <= :date_fin";
            $params['date_fin'] = $filters['date_fin'];
        }

        if (!empty($where)) {
            $sql .= " WHERE " . implode(" AND ", $where);
        }

        $sql .= " GROUP BY statut";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Insérer un nouveau log
     */
    public function insert($entity): ?int
    {
        if ($entity instanceof Log) {
            $sql = "INSERT INTO logs (ip, localisation, statut, numero_compteur, code_recharge, nbre_kw, date_heure) 
                    VALUES (:ip, :localisation, :statut, :numero_compteur, :code_recharge, :nbre_kw, :date_heure)";

            $stmt = $this->pdo->prepare($sql);
            $success = $stmt->execute([
                'ip' => $entity->getIp(),
                'localisation' => $entity->getLocalisation(),
                'statut' => $entity->getStatut()->value,
                'numero_compteur' => $entity->getNumeroCompteur(),
                'code_recharge' => $entity->getCodeRecharge(),
                'nbre_kw' => $entity->getNbreKw(),
                'date_heure' => $entity->getDateHeure()->format('Y-m-d H:i:s')
            ]);

            if ($success) {
                return $this->pdo->lastInsertId();
            }
        }
        return null;
    }

    /**
     * Nettoyer les anciens logs (plus de X jours)
     */
    public function cleanOldLogs(int $daysToKeep = 365): int
    {
        $sql = "DELETE FROM logs WHERE date_heure < :date_limite";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'date_limite' => (new DateTime())->modify("-{$daysToKeep} days")->format('Y-m-d')
        ]);
        return $stmt->rowCount();
    }
}
