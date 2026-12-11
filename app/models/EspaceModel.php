<?php
namespace App\Models;

use Config\Database;
use PDO;

class EspaceModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
    }

    public function findAll(): array
    {
        return $this->db->query('SELECT * FROM espaces ORDER BY nom ASC')->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM espaces WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function getLimites(): array
    {
        $stmt = $this->db->query(
            'SELECT MAX(capacite) AS capacite_max, MAX(tarif_horaire) AS tarif_max FROM espaces'
        );
        return $stmt->fetch();
    }
}