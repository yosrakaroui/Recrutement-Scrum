<?php
// Service de permissions (Chain of Responsibility Pattern)

abstract class PermissionHandler {
    protected $nextHandler;

    public function setNext(PermissionHandler $handler) {
        $this->nextHandler = $handler;
        return $this;
    }

    abstract public function handle($user, $action, $resource = null);
}

class AdminPermissionHandler extends PermissionHandler {
    public function handle($user, $action, $resource = null) {
        if ($user->getRole()->getName() === ROLE_ADMIN) {
            return true; // Admin a accès à tout
        }

        if ($this->nextHandler) {
            return $this->nextHandler->handle($user, $action, $resource);
        }

        return false;
    }
}

class RHPermissionHandler extends PermissionHandler {
    public function handle($user, $action, $resource = null) {
        if ($user->getRole()->getName() === ROLE_RH) {
            $allowedActions = ['create_candidate', 'read_candidate', 'update_candidate', 'archive_candidate'];
            return in_array($action, $allowedActions);
        }

        if ($this->nextHandler) {
            return $this->nextHandler->handle($user, $action, $resource);
        }

        return false;
    }
}

class PermissionService {
    private $handler;

    public function __construct() {
        $adminHandler = new AdminPermissionHandler();
        $rhHandler = new RHPermissionHandler();
        
        $adminHandler->setNext($rhHandler);
        $this->handler = $adminHandler;
    }

    public function canAccess($user, $action, $resource = null) {
        return $this->handler->handle($user, $action, $resource);
    }
}
?>
