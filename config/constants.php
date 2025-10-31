<?php
// Constantes globales

define('BASE_URL', 'http://localhost:8085/?page=');
define('UPLOAD_DIR', __DIR__ . '/../public/uploads/');

// Rôles
define('ROLE_ADMIN', 'admin');
define('ROLE_RH', 'rh');

// Statuts des candidats
define('STATUS_PENDING', 'pending');
define('STATUS_REVIEWED', 'reviewed');
define('STATUS_ACCEPTED', 'accepted');
define('STATUS_REJECTED', 'rejected');

// Messages
define('MSG_SUCCESS', 'Opération réussie');
define('MSG_ERROR', 'Une erreur est survenue');
define('MSG_UNAUTHORIZED', 'Accès non autorisé');
?>
