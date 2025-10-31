<?php
// Repository pour les rôles (Flyweight Factory)

class RoleRepository {
    private $conn;
    private static $roles = []; // Cache des rôles

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function findById($id) {
        // Vérifier le cache (Flyweight Pattern)
        if (isset(self::$roles[$id])) {
            return self::$roles[$id];
        }

        $query = "SELECT * FROM roles WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $role = new Role($row['id'], $row['name'], $row['permissions']);
            
            // Stocker dans le cache
            self::$roles[$id] = $role;
            
            return $role;
        }

        return null;
    }

    public function findByName($name) {
        $query = "SELECT * FROM roles WHERE name = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $name);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            return new Role($row['id'], $row['name'], $row['permissions']);
        }

        return null;
    }
}
?>
