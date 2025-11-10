<?php

namespace App\Repository;

use App\Core\Abstract\AbstractRepository;
use App\Core\Database;
use App\Entity\Achat;
use App\Entity\Compteur;
use App\Entity\Client;
use App\Entity\Tranche;
use DateTime;
use PDO;

class AchatRepository extends AbstractRepository implements IAchatRepository
{
    protected string $table = 'achats';

    public function __construct()
    {
        parent::__construct(Database::getInstance());
    }

    /**
     * Vérifier l'existence d'un compteur par son numéro
     */
    public function findCompteurByNumero(string $numeroCompteur): ?Compteur
    {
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
     * Récupérer les tranches tarifaires actives
     */
    public function getAllTranches(): array
    {
        $sql = "SELECT id, libelle, min_kw, max_kw, prix_kw 
                FROM tranches 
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
     * Récupérer la consommation mensuelle d'un compteur
     */
    public function getConsoMensuelle(int $compteurId, string $mois): float
    {
        $sql = "SELECT COALESCE(SUM(nbre_kw), 0) as total_kw 
                FROM achats 
                WHERE compteur_id = :compteur_id 
                AND DATE_TRUNC('month', date_achat) = :mois::date";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'compteur_id' => $compteurId,
            'mois' => $mois . '-01'
        ]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (float) $result['total_kw'];
    }

    /**
     * Sauvegarder un achat
     */
    public function save(Achat $achat): bool
    {
        if (!$this->pdo) {
            // Mode mock/test - simuler la sauvegarde
            return true;
        }

        $sql = "INSERT INTO achats (compteur_id, montant, nbre_kw, code_recharge, reference, tranche_id, date_achat) 
                VALUES (:compteur_id, :montant, :nbre_kw, :code_recharge, :reference, :tranche_id, :date_achat)";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'compteur_id' => $achat->getCompteur()->getId(),
            'montant' => $achat->getMontant(),
            'nbre_kw' => $achat->getNbreKw(),
            'code_recharge' => $achat->getCodeRecharge(),
            'reference' => $achat->getReference(),
            'tranche_id' => $achat->getTranche()->getId(),
            'date_achat' => $achat->getDateAchat()->format('Y-m-d H:i:s')
        ]);
    }

    /**
     * Sauvegarder un log d'achat
     */
    public function saveLog(array $logData): bool
    {
        $sql = "INSERT INTO logs (ip, localisation, statut, numero_compteur, code_recharge, nbre_kw, date_heure) 
                VALUES (:ip, :localisation, :statut, :numero_compteur, :code_recharge, :nbre_kw, :date_heure)";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($logData);
    }

    /**
     * Générer une référence unique pour l'achat
     */
    public function generateReference(): string
    {
        return 'WYF' . date('YmdHis') . rand(1000, 9999);
    }

    /**
     * Générer un code de recharge unique
     */
    public function generateCodeRecharge(): string
    {
        $code = '';
        for ($i = 0; $i < 4; $i++) {
            $code .= rand(1000, 9999);
            if ($i < 3) $code .= '-';
        }
        return $code;
    }

    /**
     * Calculer les kWh selon les tranches et le montant
     */
    public function calculerKwAvecTranches(float $montant, array $tranches, float $consoMensuelle = 0): array
    {
        $totalKw = 0;
        $montantRestant = $montant;
        $trancheUtilisee = null;
        $prixMoyen = 0;

        foreach ($tranches as $tranche) {
            if ($montantRestant <= 0) break;

            // Vérifier si cette tranche peut être utilisée
            $kwDejaUtilise = max(0, $consoMensuelle - $tranche->getMinKw());
            $kwDisponibleDansTranche = max(0, $tranche->getMaxKw() - $tranche->getMinKw() - $kwDejaUtilise);

            if ($kwDisponibleDansTranche <= 0) {
                $consoMensuelle = max($consoMensuelle, $tranche->getMaxKw());
                continue;
            }

            // Calculer combien de kW on peut acheter dans cette tranche
            $kwPossibleAvecMontant = $montantRestant / $tranche->getPrixKw();
            $kwAchete = min($kwPossibleAvecMontant, $kwDisponibleDansTranche);

            $totalKw += $kwAchete;
            $montantRestant -= $kwAchete * $tranche->getPrixKw();
            $consoMensuelle += $kwAchete;

            $trancheUtilisee = $tranche;

            // Si le montant n'est pas entièrement utilisé dans cette tranche, on continue
        }

        $prixMoyen = $totalKw > 0 ? ($montant - $montantRestant) / $totalKw : 0;

        return [
            'totalKw' => round($totalKw, 2),
            'tranche' => $trancheUtilisee,
            'prixMoyen' => round($prixMoyen, 2),
            'montantUtilise' => round($montant - $montantRestant, 2)
        ];
    }

    /**
     * Trouver un achat par ID
     */
    public function findById(int $id): ?array
    {
        $sql = "SELECT a.*, c.numero_compteur, cl.prenom, cl.nom, t.libelle as tranche_libelle, t.prix_kw
                FROM achats a
                INNER JOIN compteurs c ON a.compteur_id = c.id
                INNER JOIN clients cl ON c.client_id = cl.id
                INNER JOIN tranches t ON a.tranche_id = t.id
                WHERE a.id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer tous les achats avec filtres
     */
    public function findAll(array $filters = []): array
    {
        $sql = "SELECT a.*, c.numero_compteur, cl.prenom, cl.nom, t.libelle as tranche_libelle, t.prix_kw
                FROM achats a
                INNER JOIN compteurs c ON a.compteur_id = c.id
                INNER JOIN clients cl ON c.client_id = cl.id
                INNER JOIN tranches t ON a.tranche_id = t.id";

        $where = [];
        $params = [];

        if (!empty($filters['compteur'])) {
            $where[] = "c.numero_compteur = :compteur";
            $params['compteur'] = $filters['compteur'];
        }

        if (!empty($filters['date_debut'])) {
            $where[] = "a.date_achat >= :date_debut";
            $params['date_debut'] = $filters['date_debut'];
        }

        if (!empty($filters['date_fin'])) {
            $where[] = "a.date_achat <= :date_fin";
            $params['date_fin'] = $filters['date_fin'];
        }

        if (!empty($where)) {
            $sql .= " WHERE " . implode(" AND ", $where);
        }

        $sql .= " ORDER BY a.date_achat DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Insérer une nouvelle entité (implémentation de l'interface)
     */
    public function insert($entity): ?int
    {
        if ($entity instanceof Achat) {
            $success = $this->save($entity);
            if ($success) {
                return $this->pdo->lastInsertId();
            }
        }
        return null;
    }

    /**
     * Trouver les achats par ID de compteur
     */
    public function findByCompteurId(int $compteurId, int $limit = 10): array
    {
        $sql = "SELECT * FROM achats WHERE compteur_id = :compteur_id 
                ORDER BY date_achat DESC LIMIT :limit";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':compteur_id', $compteurId, PDO::PARAM_INT);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Trouver un achat par référence
     */
    public function findByReference(string $reference): ?array
    {
        $sql = "SELECT * FROM achats WHERE reference = :reference";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['reference' => $reference]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    /**
     * Obtenir les statistiques des achats
     */
    public function getStatistiques(DateTime $dateDebut, DateTime $dateFin): array
    {
        $sql = "SELECT 
                    COUNT(*) as total_achats,
                    SUM(montant) as montant_total,
                    SUM(kwh_achetes) as kwh_total,
                    AVG(montant) as montant_moyen
                FROM achats 
                WHERE date_achat BETWEEN :date_debut AND :date_fin";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'date_debut' => $dateDebut->format('Y-m-d H:i:s'),
            'date_fin' => $dateFin->format('Y-m-d H:i:s')
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    }
}
