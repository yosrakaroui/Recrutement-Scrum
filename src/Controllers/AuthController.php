<?php
// Contrôleur d'authentification

class AuthController {
    private $authService;

    public function __construct($authService) {
        $this->authService = $authService;
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            if ($this->authService->login($username, $password)) {
                header('Location: ' . BASE_URL . 'dashboard');
                exit;
            } else {
                $_SESSION['error'] = 'Identifiants invalides';
            }
        }

        include __DIR__ . '/../../views/auth/login.php';
    }

    public function logout() {
        $this->authService->logout();
        header('Location: ' . BASE_URL . 'login');
        exit;
    }
}
?>
