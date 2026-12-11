<?php
namespace App\Models;

use PDO;
use PDOException;
use Config\Database;

class ReservationModel
{
    public const PRIX_OPTION_ECRAN     = 5.00; // forfait
    public const PRIX_OPTION_CAFE_HEURE = 3.00; // par heure

    private PDO $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
    }

    public function isAvailable(int $espaceId, string $date): bool
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM reservations
             WHERE espace_id = :espace_id AND date_reservation = :date'
        );
        $stmt->execute([':espace_id' => $espaceId, ':date' => $date]);
        return (int) $stmt->fetchColumn() === 0;
    }

    public static function calculerPrix(float $tarifHoraire, int $duree, array $options): float
    {
        $total = $tarifHoraire * $duree;
        if (in_array('ecran', $options, true)) {
            $total += self::PRIX_OPTION_ECRAN;
        }
        if (in_array('cafe', $options, true)) {
            $total += self::PRIX_OPTION_CAFE_HEURE * $duree;
        }
        return round($total, 2);
    }

    public function create(int $espaceId, int $userId, string $date, int $duree, array $options, float $prixTotal): ?int
    {
        if (!$this->isAvailable($espaceId, $date)) {
            return null;
        }

        try {
            $stmt = $this->db->prepare(
                'INSERT INTO reservations (espace_id, utilisateur_id, date_reservation, duree, options, prix_total)
                 VALUES (:espace_id, :user_id, :date, :duree, :options, :prix)'
            );
            $stmt->execute([
                ':espace_id' => $espaceId,
                ':user_id'   => $userId,
                ':date'      => $date,
                ':duree'     => $duree,
                ':options'   => implode(',', $options),
                ':prix'      => $prixTotal,
            ]);
            return (int) $this->db->lastInsertId();
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                return null;
            }
            throw $e;
        }
    }

    public function findByUser(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT r.id, r.date_reservation, r.duree, r.options, r.prix_total,
                    e.nom AS espace_nom, e.tarif_horaire
             FROM reservations r
             INNER JOIN espaces e ON e.id = r.espace_id
             WHERE r.utilisateur_id = :user_id
             ORDER BY r.date_reservation DESC'
        );
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM reservations WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function delete(int $reservationId, int $userId): bool
    {
        $stmt = $this->db->prepare(
            'DELETE FROM reservations WHERE id = :id AND utilisateur_id = :user_id'
        );
        $stmt->execute([':id' => $reservationId, ':user_id' => $userId]);
        return $stmt->rowCount() === 1;
    }
}