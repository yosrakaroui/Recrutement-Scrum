<?php
// Modèle Rôle (Flyweight Pattern)

class Role {
    private $id;
    private $name;
    private $permissions;

    public function __construct($id, $name, $permissions) {
        $this->id = $id;
        $this->name = $name;
        $this->permissions = is_string($permissions) 
            ? json_decode($permissions, true) 
            : $permissions;
    }

    public function getId() {
        return $this->id;
    }

    public function getName() {
        return $this->name;
    }

    public function getPermissions() {
        return $this->permissions;
    }

    public function hasPermission($permission) {
        return in_array($permission, $this->permissions);
    }
}
?>
