<?php
/**
 * Government Citizen Complaint Management System (GCCMS) - Sri Lanka
 * Core Library: Base Controller
 */

class Controller {
    /**
     * Load a model instance
     */
    protected function model($modelName) {
        if (file_exists(__DIR__ . '/../models/' . $modelName . '.php')) {
            require_once __DIR__ . '/../models/' . $modelName . '.php';
            return new $modelName();
        }
        throw new Exception("Model {$modelName} not found.");
    }

    /**
     * Render a view file
     */
    protected function view($viewPath, $data = []) {
        if (file_exists(__DIR__ . '/../views/' . $viewPath . '.php')) {
            // Extract data array to local variables in template scope
            extract($data);
            require_once __DIR__ . '/../views/' . $viewPath . '.php';
        } else {
            throw new Exception("View {$viewPath} not found.");
        }
    }

    /**
     * Redirect to another route
     */
    protected function redirect($route) {
        header("Location: " . BASE_URL . $route);
        exit;
    }

    /**
     * Output clean JSON response
     */
    protected function json($data) {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    /**
     * Check if user is logged in
     */
    protected function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    /**
     * Enforce login and restrict by roles
     */
    protected function requireRole($allowedRoles = []) {
        if (!$this->isLoggedIn()) {
            $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
            $this->redirect('auth/login');
        }

        if (!empty($allowedRoles)) {
            $role = $_SESSION['user_role'] ?? '';
            if (!in_array($role, $allowedRoles)) {
                // Mismatched role redirect
                if ($role === 'admin') {
                    $this->redirect('admin/dashboard?error=unauthorized');
                } elseif ($role === 'dept_head') {
                    $this->redirect('dept-head/dashboard?error=unauthorized');
                } elseif ($role === 'officer') {
                    $this->redirect('officer/dashboard?error=unauthorized');
                } else {
                    $this->redirect('citizen/dashboard?error=unauthorized');
                }
            }
        }
    }
}
