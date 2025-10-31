<?php
// Contrôleur pour les candidats

class CandidateController {
    private $candidateService;
    private $permissionService;

    public function __construct($candidateService, $permissionService) {
        $this->candidateService = $candidateService;
        $this->permissionService = $permissionService;
    }

    public function list() {
        $user = $_SESSION;
        $candidates = [];

        if ($user['role'] === ROLE_ADMIN) {
            $candidates = $this->candidateService->getAllCandidates();
        } else if ($user['role'] === ROLE_RH) {
            $candidates = $this->candidateService->getCandidatesByUser($user['user_id']);
        }

        include __DIR__ . '/../../views/candidates/list.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $phone = $_POST['phone'] ?? '';
            $cv_file = $_FILES['cv'] ?? null;

            $cv_path = $this->candidateService->uploadCV($cv_file);

            if ($this->candidateService->createCandidate($name, $email, $phone, $cv_path, $_SESSION['user_id'])) {
                $_SESSION['success'] = 'Candidat ajouté avec succès';
                header('Location: ' . BASE_URL . 'candidates');
                exit;
            } else {
                $_SESSION['error'] = 'Erreur lors de l\'ajout du candidat';
            }
        }

        include __DIR__ . '/../../views/candidates/create.php';
    }

    public function edit($id) {
        $candidate = $this->candidateService->getCandidateById($id);

        if (!$candidate) {
            $_SESSION['error'] = 'Candidat non trouvé';
            header('Location: ' . BASE_URL . 'candidates');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $phone = $_POST['phone'] ?? '';
            $status = $_POST['status'] ?? 'pending';

            if ($this->candidateService->updateCandidate($id, $name, $email, $phone, $status)) {
                $_SESSION['success'] = 'Candidat modifié avec succès';
                header('Location: ' . BASE_URL . 'candidates');
                exit;
            }
        }

        include __DIR__ . '/../../views/candidates/edit.php';
    }

    public function archive($id) {
        if ($this->candidateService->archiveCandidate($id)) {
            $_SESSION['success'] = 'Candidat archivé avec succès';
        } else {
            $_SESSION['error'] = 'Erreur lors de l\'archivage';
        }

        header('Location: ' . BASE_URL . 'candidates');
        exit;
    }
}
?>
