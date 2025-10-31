<?php
// Service d'authentification

class AuthService {
    private $userRepository;
    private $roleRepository;

    public function __construct($userRepository, $roleRepository) {
        $this->userRepository = $userRepository;
        $this->roleRepository = $roleRepository;
    }

    public function login($username, $password) {
        $user = $this->userRepository->findByUsername($username);

        if ($user && $user->verifyPassword($password)) {
            $_SESSION['user_id'] = $user->getId();
            $_SESSION['username'] = $user->getUsername();
            $_SESSION['role'] = $user->getRole()->getName();
            return true;
        }

        return false;
    }

    public function register($username, $email, $password, $role_id) {
        $role = $this->roleRepository->findById($role_id);
        
        if (!$role) {
            return false;
        }

        $user = new User(null, $username, $email, $password, $role);
        $user->setPassword($password);

        return $this->userRepository->save($user);
    }

    public function logout() {
        session_destroy();
    }

    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    public function getCurrentUser() {
        if ($this->isLoggedIn()) {
            return $_SESSION;
        }
        return null;
    }
}
?>
