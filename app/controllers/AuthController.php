<?php
/**
 * Government Citizen Complaint Management System (GCCMS) - Sri Lanka
 * MVC Controller: Authentication & Registrations
 */

require_once __DIR__ . '/../core/Controller.php';

class AuthController extends Controller {
    
    public function login() {
        if ($this->isLoggedIn()) {
            $this->redirectBasedOnRole();
        }

        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = sanitize($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if (empty($email) || empty($password)) {
                $error = 'Please enter both email and password.';
            } else {
                $userModel = $this->model('UserModel');
                $user = $userModel->getUserByEmail($email);

                if ($user && password_verify($password, $user['password'])) {
                    // Start session variables
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['user_name'] = $user['full_name'];
                    $_SESSION['user_role'] = $user['role'];
                    $_SESSION['department_id'] = $user['department_id'];

                    // Audit Log
                    $auditLogModel = $this->model('AuditLogModel');
                    $auditLogModel->log($user['id'], 'USER_LOGIN', 'User logged in successfully.');

                    $success = 'Login successful! Redirecting...';
                    
                    // Delay and redirect
                    header("Refresh: 1; URL=" . BASE_URL . $this->getDashboardRoute($user['role']));
                    $this->view('auth/login', ['success' => $success]);
                    exit;
                } else {
                    $error = 'Invalid email address or password, or account inactive.';
                }
            }
        }

        $this->view('auth/login', ['error' => $error, 'success' => $success]);
    }

    public function register() {
        if ($this->isLoggedIn()) {
            $this->redirectBasedOnRole();
        }

        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nic = sanitize($_POST['nic'] ?? '');
            $full_name = sanitize($_POST['full_name'] ?? '');
            $email = sanitize($_POST['email'] ?? '');
            $mobile = sanitize($_POST['mobile'] ?? '');
            $address = sanitize($_POST['address'] ?? '');
            $province = sanitize($_POST['province'] ?? '');
            $district = sanitize($_POST['district'] ?? '');
            $ds_division = sanitize($_POST['ds_division'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';

            if (empty($nic) || empty($full_name) || empty($email) || empty($mobile) || empty($password)) {
                $error = 'Please fill in all mandatory fields.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Please enter a valid email address.';
            } elseif ($password !== $confirm_password) {
                $error = 'Passwords do not match.';
            } elseif (strlen($password) < 6) {
                $error = 'Password must be at least 6 characters.';
            } else {
                $userModel = $this->model('UserModel');
                
                // Check unique NIC/Email
                $existing = Database::getInstance()->fetch("SELECT id FROM users WHERE nic = ? OR email = ?", [$nic, $email]);
                if ($existing) {
                    $error = 'User with this NIC or Email already exists.';
                } else {
                    $hashed = password_hash($password, PASSWORD_BCRYPT);
                    try {
                        $user_id = $userModel->registerUser($nic, $full_name, $email, $mobile, $address, $province, $district, $ds_division, $hashed);
                        
                        // Log Audit
                        $auditLogModel = $this->model('AuditLogModel');
                        $auditLogModel->log($user_id, 'USER_REGISTER', 'New citizen registered.');

                        // Set Session
                        $_SESSION['user_id'] = $user_id;
                        $_SESSION['user_email'] = $email;
                        $_SESSION['user_name'] = $full_name;
                        $_SESSION['user_role'] = 'citizen';
                        $_SESSION['department_id'] = null;

                        // Simulated Alerts
                        $notificationModel = $this->model('NotificationModel');
                        $notificationModel->logNotification(
                            $user_id,
                            'citizen',
                            $email,
                            'email',
                            'Welcome to GCCMS Sri Lanka',
                            "Dear {$full_name}, thank you for registering with the Government Citizen Complaint Management System (GCCMS)."
                        );

                        $success = 'Registration successful! Redirecting to portal...';
                        header("Refresh: 2; URL=" . BASE_URL . "?route=citizen/dashboard");
                    } catch (Exception $e) {
                        $error = 'Registration failed: ' . $e->getMessage();
                    }
                }
            }
        }

        $this->view('auth/register', ['error' => $error, 'success' => $success]);
    }

    public function logout() {
        if ($this->isLoggedIn()) {
            $auditLogModel = $this->model('AuditLogModel');
            $auditLogModel->log($_SESSION['user_id'], 'USER_LOGOUT', 'User logged out.');
            
            $_SESSION = [];
            
            if (ini_get("session.use_cookies")) {
                $params = session_get_cookie_params();
                setcookie(session_name(), '', time() - 42000,
                    $params["path"], $params["domain"],
                    $params["secure"], $params["httponly"]
                );
            }
            session_destroy();
        }
        $this->redirect('');
    }

    private function redirectBasedOnRole() {
        $role = $_SESSION['user_role'] ?? 'citizen';
        $this->redirect($this->getDashboardRoute($role));
    }

    private function getDashboardRoute($role) {
        switch ($role) {
            case 'admin':
                return '?route=admin/dashboard';
            case 'dept_head':
                return '?route=dept-head/dashboard';
            case 'officer':
                return '?route=officer/dashboard';
            case 'citizen':
            default:
                return '?route=citizen/dashboard';
        }
    }
}
