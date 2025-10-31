<?php
// Service pour les candidats

class CandidateService {
    private $candidateRepository;

    public function __construct($candidateRepository) {
        $this->candidateRepository = $candidateRepository;
    }

    public function createCandidate($name, $email, $phone, $cv_path, $user_id) {
        $candidate = new Candidate(null, $name, $email, $phone, $cv_path, 'pending', $user_id);
        return $this->candidateRepository->save($candidate);
    }

    public function updateCandidate($id, $name, $email, $phone, $status) {
        $candidate = $this->candidateRepository->findById($id);
        
        if (!$candidate) {
            return false;
        }

        $candidate->setName($name);
        $candidate->setEmail($email);
        $candidate->setPhone($phone);
        $candidate->setStatus($status);

        return $this->candidateRepository->update($candidate);
    }

    public function archiveCandidate($id) {
        return $this->candidateRepository->archive($id);
    }

    public function getCandidatesByUser($user_id) {
        return $this->candidateRepository->findByCreatedBy($user_id, false);
    }

    public function getAllCandidates() {
        return $this->candidateRepository->findAll(false);
    }

    public function getStatistics($user_id = null) {
        return $this->candidateRepository->getStatistics($user_id);
    }

    public function uploadCV($file) {
        if (!isset($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) {
            return false;
        }

        $filename = uniqid() . '_' . basename($file['name']);
        $filepath = UPLOAD_DIR . $filename;

        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            return $filename;
        }

        return false;
    }
}
?>
