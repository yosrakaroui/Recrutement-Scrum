<?php
// Repository pour les utilisateurs

class UserRepository {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function save($user) {
        $query = "INSERT INTO users (username, email, password, role_id) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        
        $username = $user->getUsername();
        $email = $user->getEmail();
        $password = $user->getPassword();
        $role_id = $user->getRole()->getId();

        $stmt->bind_param("sssi", $username, $email, $password, $role_id);
        
        if ($stmt->execute()) {
            $user->setId($this->conn->insert_id);
            return true;
        }
        return false;
    }

    public function findById($id) {
        $query = "SELECT u.*, r.name, r.permissions FROM users u 
                  JOIN roles r ON u.role_id = r.id WHERE u.id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $role = new Role($row['role_id'], $row['name'], $row['permissions']);
            $user = new User($row['id'], $row['username'], $row['email'], $row['password'], $role);
            return $user;
        }

        return null;
    }

    public function findByUsername($username) {
        $query = "SELECT u.*, r.name, r.permissions FROM users u 
                  JOIN roles r ON u.role_id = r.id WHERE u.username = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $role = new Role($row['role_id'], $row['name'], $row['permissions']);
            $user = new User($row['id'], $row['username'], $row['email'], $row['password'], $role);
            return $user;
        }

        return null;
    }

    public function findAll() {
        $query = "SELECT u.*, r.name FROM users u JOIN roles r ON u.role_id = r.id";
        $result = $this->conn->query($query);
        $users = [];

        while ($row = $result->fetch_assoc()) {
            $role = new Role($row['role_id'], $row['name'], []);
            $users[] = new User($row['id'], $row['username'], $row['email'], $row['password'], $role);
        }

        return $users;
    }

    public function update($user) {
        $query = "UPDATE users SET username = ?, email = ?, role_id = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        
        $id = $user->getId();
        $username = $user->getUsername();
        $email = $user->getEmail();
        $role_id = $user->getRole()->getId();

        $stmt->bind_param("ssii", $username, $email, $role_id, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM users WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>
