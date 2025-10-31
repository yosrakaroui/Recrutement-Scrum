<?php
// Modèle Utilisateur

class User {
    private $id;
    private $username;
    private $email;
    private $password;
    private $role;

    public function __construct($id = null, $username = null, $email = null, $password = null, $role = null) {
        $this->id = $id;
        $this->username = $username;
        $this->email = $email;
        $this->password = $password;
        $this->role = $role;
    }

    public function getId() { return $this->id; }
    public function getUsername() { return $this->username; }
    public function getEmail() { return $this->email; }
    public function getPassword() { return $this->password; }
    public function getRole() { return $this->role; }

    public function setId($id) { $this->id = $id; }
    public function setUsername($username) { $this->username = $username; }
    public function setEmail($email) { $this->email = $email; }
    public function setPassword($password) { $this->password = password_hash($password, PASSWORD_BCRYPT); }
    public function setRole($role) { $this->role = $role; }

    public function verifyPassword($password) {
        return password_verify($password, $this->password);
    }
}
?>
