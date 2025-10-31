<?php
// Modèle Candidat

class Candidate {
    private $id;
    private $name;
    private $email;
    private $phone;
    private $cv_path;
    private $status;
    private $created_by;
    private $created_at;
    private $archived;

    public function __construct($id = null, $name = null, $email = null, $phone = null, 
                               $cv_path = null, $status = 'pending', $created_by = null, 
                               $created_at = null, $archived = false) {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->phone = $phone;
        $this->cv_path = $cv_path;
        $this->status = $status;
        $this->created_by = $created_by;
        $this->created_at = $created_at;
        $this->archived = $archived;
    }

    public function getId() { return $this->id; }
    public function getName() { return $this->name; }
    public function getEmail() { return $this->email; }
    public function getPhone() { return $this->phone; }
    public function getCvPath() { return $this->cv_path; }
    public function getStatus() { return $this->status; }
    public function getCreatedBy() { return $this->created_by; }
    public function getCreatedAt() { return $this->created_at; }
    public function isArchived() { return $this->archived; }

    public function setName($name) { $this->name = $name; }
    public function setEmail($email) { $this->email = $email; }
    public function setPhone($phone) { $this->phone = $phone; }
    public function setCvPath($cv_path) { $this->cv_path = $cv_path; }
    public function setStatus($status) { $this->status = $status; }
    public function setArchived($archived) { $this->archived = $archived; }
}
?>
