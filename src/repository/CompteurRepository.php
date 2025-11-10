<?php

namespace App\Repository;

use App\Core\Abstract\AbstractRepository;
use App\Core\Database;
use App\Entity\Compteur;
use App\Entity\Client;
use PDO;

class CompteurRepository extends AbstractRepository
{
    protected string $table = 'compteurs';

    public function __construct()
    {
        parent::__construct(Database::getInstance());
    }

    /**
     * Trouver un compteur par son numéro
     */
    public function findByNumero(string $numeroCompteur): ?Compteur
    {
        if (!$this->pdo) {
            // Mode mock/test - données statiques
            if ($numeroCompteur === 'WOY001234567') {
                $client = new Client(1, 'Amadou', 'Diop', 'Dakar, Plateau');
                $compteur = new Compteur(1, $numeroCompteur);
                $compteur->setClient($client);
                return $compteur;
            }
            return null;
        }

        $sql = "SELECT c.id, c.numero_compteur, 
                       cl.id as client_id, cl.prenom, cl.nom, cl.adresse
                FROM compteurs c 
                INNER JOIN clients cl ON c.client_id = cl.id 
                WHERE c.numero_compteur = :numero";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['numero' => $numeroCompteur]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data) {
            return null;
        }

        // Créer l'objet Client
        $client = new Client($data['client_id'], $data['prenom'], $data['nom'], $data['adresse']);

        // Créer l'objet Compteur
        $compteur = new Compteur($data['id'], $data['numero_compteur']);
        $compteur->setClient($client);

        return $compteur;
    }

    /**
     * Vérifier si un numéro de compteur existe
     */
    public function exists(string $column, $value): bool
    {
        $sql = "SELECT COUNT(*) FROM compteurs WHERE $column = :value";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['value' => $value]);
        return $stmt->fetchColumn() > 0;
    }

    /**
     * Trouver un compteur par ID
     */
    public function findById(int $id): ?array
    {
        $sql = "SELECT c.*, cl.prenom, cl.nom, cl.adresse
                FROM compteurs c
                INNER JOIN clients cl ON c.client_id = cl.id
                WHERE c.id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Trouver un compteur par ID et retourner un objet Compteur
     */
    public function findCompteurById(int $id): ?Compteur
    {
        $sql = "SELECT c.id, c.numero_compteur, 
                       cl.id as client_id, cl.prenom, cl.nom, cl.adresse
                FROM compteurs c 
                INNER JOIN clients cl ON c.client_id = cl.id 
                WHERE c.id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data) {
            return null;
        }

        // Créer l'objet Client
        $client = new Client($data['client_id'], $data['prenom'], $data['nom'], $data['adresse']);

        // Créer l'objet Compteur
        $compteur = new Compteur($data['id'], $data['numero_compteur']);
        $compteur->setClient($client);

        return $compteur;
    }

    /**
     * Récupérer tous les compteurs avec filtres
     */
    public function findAll(array $filters = []): array
    {
        $sql = "SELECT c.*, cl.prenom, cl.nom, cl.adresse
                FROM compteurs c
                INNER JOIN clients cl ON c.client_id = cl.id";

        $where = [];
        $params = [];

        if (!empty($filters['client_id'])) {
            $where[] = "c.client_id = :client_id";
            $params['client_id'] = $filters['client_id'];
        }

        if (!empty($filters['numero'])) {
            $where[] = "c.numero_compteur LIKE :numero";
            $params['numero'] = '%' . $filters['numero'] . '%';
        }

        if (!empty($where)) {
            $sql .= " WHERE " . implode(" AND ", $where);
        }

        $sql .= " ORDER BY c.numero_compteur ASC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Insérer un nouveau compteur
     */
    public function insert($entity): ?int
    {
        if ($entity instanceof Compteur) {
            $sql = "INSERT INTO compteurs (numero_compteur, client_id) VALUES (:numero, :client_id)";
            $stmt = $this->pdo->prepare($sql);
            $success = $stmt->execute([
                'numero' => $entity->getNumeroCompteur(),
                'client_id' => $entity->getClient()->getId()
            ]);

            if ($success) {
                return $this->pdo->lastInsertId();
            }
        }
        return null;
    }
}
