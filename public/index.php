<?php
// Point d'entrée de l'application

session_start();

// Charger les configurations
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/constants.php';

// Charger les modèles
require_once __DIR__ . '/../src/Models/Role.php';
require_once __DIR__ . '/../src/Models/User.php';
require_once __DIR__ . '/../src/Models/Candidate.php';

// Charger les repositories
require_once __DIR__ . '/../src/Repositories/RoleRepository.php';
require_once __DIR__ . '/../src/Repositories/UserRepository.php';
require_once __DIR__ . '/../src/Repositories/CandidateRepository.php';

// Charger les services
require_once __DIR__ . '/../src/Services/PermissionService.php';
require_once __DIR__ . '/../src/Services/AuthService.php';
require_once __DIR__ . '/../src/Services/CandidateService.php';

// Charger les contrôleurs
require_once __DIR__ . '/../src/Controllers/AuthController.php';
require_once __DIR__ . '/../src/Controllers/CandidateController.php';

// Initialiser la base de données
$db = new Database();
$conn = $db->connect();
$GLOBALS['conn'] = $conn;

// Routage simple
$page = $_GET['page'] ?? 'login';

if (!isset($_SESSION['user_id']) && $page !== 'login') {
    header('Location: ' . BASE_URL . '?page=login');
    exit;
}

switch ($page) {
    case 'login':
        $authService = new AuthService(new UserRepository($conn), new RoleRepository($conn));
        $controller = new AuthController($authService);
        $controller->login();
        break;

    case 'logout':
        $authService = new AuthService(new UserRepository($conn), new RoleRepository($conn));
        $controller = new AuthController($authService);
        $controller->logout();
        break;

    case 'candidates':
        $candidateService = new CandidateService(new CandidateRepository($conn));
        $permissionService = new PermissionService();
        $controller = new CandidateController($candidateService, $permissionService);
        $controller->list();
        break;

    case 'candidate_create':
        $candidateService = new CandidateService(new CandidateRepository($conn));
        $permissionService = new PermissionService();
        $controller = new CandidateController($candidateService, $permissionService);
        $controller->create();
        break;

    case 'candidate_edit':
        $id = $_GET['id'] ?? null;
        $candidateService = new CandidateService(new CandidateRepository($conn));
        $permissionService = new PermissionService();
        $controller = new CandidateController($candidateService, $permissionService);
        $controller->edit($id);
        break;

    case 'candidate_archive':
        $id = $_GET['id'] ?? null;
        $candidateService = new CandidateService(new CandidateRepository($conn));
        $permissionService = new PermissionService();
        $controller = new CandidateController($candidateService, $permissionService);
        $controller->archive($id);
        break;

    default:
        echo '404 - Page non trouvée';
        break;
}
?>
