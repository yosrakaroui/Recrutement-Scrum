<?php
// Repository pour les candidats

class CandidateRepository {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function save($candidate) {
        $query = "INSERT INTO candidates (name, email, phone, cv_path, status, created_by) 
                  VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        
        $name = $candidate->getName();
        $email = $candidate->getEmail();
        $phone = $candidate->getPhone();
        $cv_path = $candidate->getCvPath();
        $status = $candidate->getStatus();
        $created_by = $candidate->getCreatedBy();

        $stmt->bind_param("sssssi", $name, $email, $phone, $cv_path, $status, $created_by);
        
        if ($stmt->execute()) {
            $candidate->setId($this->conn->insert_id);
            return true;
        }
        return false;
    }

    public function findById($id) {
        $query = "SELECT * FROM candidates WHERE id = ? AND archived = FALSE";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            return $this->mapRowToCandidate($row);
        }

        return null;
    }

    public function findAll($archived = false) {
        $query = "SELECT * FROM candidates WHERE archived = ? ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $archived);
        $stmt->execute();
        $result = $stmt->get_result();
        $candidates = [];

        while ($row = $result->fetch_assoc()) {
            $candidates[] = $this->mapRowToCandidate($row);
        }

        return $candidates;
    }

    public function findByCreatedBy($user_id, $archived = false) {
        $query = "SELECT * FROM candidates WHERE created_by = ? AND archived = ? ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ii", $user_id, $archived);
        $stmt->execute();
        $result = $stmt->get_result();
        $candidates = [];

        while ($row = $result->fetch_assoc()) {
            $candidates[] = $this->mapRowToCandidate($row);
        }

        return $candidates;
    }

    public function update($candidate) {
        $query = "UPDATE candidates SET name = ?, email = ?, phone = ?, status = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        
        $id = $candidate->getId();
        $name = $candidate->getName();
        $email = $candidate->getEmail();
        $phone = $candidate->getPhone();
        $status = $candidate->getStatus();

        $stmt->bind_param("ssssi", $name, $email, $phone, $status, $id);
        return $stmt->execute();
    }

    public function archive($id) {
        $query = "UPDATE candidates SET archived = TRUE WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function getStatistics($user_id = null) {
        if ($user_id) {
            $query = "SELECT COUNT(*) as total, status FROM candidates 
                      WHERE created_by = ? AND archived = FALSE GROUP BY status";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("i", $user_id);
        } else {
            $query = "SELECT COUNT(*) as total, status FROM candidates 
                      WHERE archived = FALSE GROUP BY status";
            $stmt = $this->conn->prepare($query);
        }

        $stmt->execute();
        $result = $stmt->get_result();
        $stats = [];

        while ($row = $result->fetch_assoc()) {
            $stats[$row['status']] = $row['total'];
        }

        return $stats;
    }

    private function mapRowToCandidate($row) {
        return new Candidate(
            $row['id'],
            $row['name'],
            $row['email'],
            $row['phone'],
            $row['cv_path'],
            $row['status'],
            $row['created_by'],
            $row['created_at'],
            $row['archived']
        );
    }
}
?>
