<?php
// Configuration de la base de données

class Database {
    private $host = 'localhost:3307';
    private $db_name = 'gestion_employes';
    private $user = 'root';
    private $password = '';
    private $conn;

    public function connect() {
        $this->conn = new mysqli(
            $this->host,
            $this->user,
            $this->password,
            $this->db_name
        );

        if ($this->conn->connect_error) {
            die('Erreur de connexion: ' . $this->conn->connect_error);
        }

        $this->conn->set_charset('utf8mb4');
        return $this->conn;
    }

    public function getConnection() {
        return $this->conn;
    }
}
?>
