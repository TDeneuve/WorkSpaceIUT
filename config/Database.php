<?php

namespace Config;

use PDO;
use PDOException;

class Database {

    private $host = 'localhost';
    private $db_name = 'workspace_iut';
    private $username = 'root'; // changez si nécessaire
    private $password = '';     // changez si nécessaire
    private $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4",
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $exception) {
            // On évite d'afficher le détail de l'erreur à l'utilisateur
            error_log($exception->getMessage());
            die("Erreur de connexion à la base de données.");
        }
        return $this->conn;
    }
}