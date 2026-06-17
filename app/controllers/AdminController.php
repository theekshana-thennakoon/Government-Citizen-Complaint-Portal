<?php
/**
 * Government Citizen Complaint Management System (GCCMS) - Sri Lanka
 * MVC Controller: System Administrator Operations
 */

require_once __DIR__ . '/../core/Controller.php';

class AdminController extends Controller {
    
    public function dashboard() {
        $this->requireRole(['admin']);

        $complaintModel = $this->model('ComplaintModel');

        // Load stats
        $stats = $complaintModel->getSystemStats();
        
        // Fetch chart datasets
        $district_stats = $complaintModel->getDistrictStats();
        $dept_stats = $complaintModel->getDepartmentStats();
        $monthly_trend = $complaintModel->getMonthlyTrend();
        $recent_complaints = $complaintModel->getRecentComplaints(5);

        // Prep chart labels/values
        $district_labels = [];
        $district_values = [];
        foreach ($district_stats as $d) {
            $district_labels[] = $d['district'];
            $district_values[] = $d['count'];
        }

        $dept_labels = [];
        $dept_values = [];
        foreach ($dept_stats as $d) {
            $name = $d['department_name'];
            if (strpos($name, '(') !== false) {
                preg_match('/\((.*?)\)/', $name, $matches);
                $name = $matches[1] ?? $name;
            }
            $dept_labels[] = $name;
            $dept_values[] = $d['count'];
        }

        $trend_labels = [];
        $trend_values = [];
        foreach ($monthly_trend as $m) {
            $trend_labels[] = date('F Y', strtotime($m['month'] . '-01'));
            $trend_values[] = $m['count'];
        }

        $this->view('admin/dashboard', [
            'total' => $stats['total'],
            'pending' => $stats['pending'],
            'active' => $stats['active'],
            'resolved' => $stats['resolved'],
            'district_labels' => $district_labels,
            'district_values' => $district_values,
            'dept_labels' => $dept_labels,
            'dept_values' => $dept_values,
            'trend_labels' => $trend_labels,
            'trend_values' => $trend_values,
            'recent_complaints' => $recent_complaints,
            'user_dept_name' => 'System Control'
        ]);
    }

    public function users() {
        $this->requireRole(['admin']);

        $userModel = $this->model('UserModel');
        $departmentModel = $this->model('DepartmentModel');
        $auditLogModel = $this->model('AuditLogModel');

        $error = '';
        $success = '';

        // Handle Staff Creation
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register_staff'])) {
            $full_name = sanitize($_POST['full_name'] ?? '');
            $email = sanitize($_POST['email'] ?? '');
            $mobile = sanitize($_POST['mobile'] ?? '');
            $nic = sanitize($_POST['nic'] ?? '');
            $role = sanitize($_POST['role'] ?? '');
            $dept_id = !empty($_POST['department_id']) ? intval($_POST['department_id']) : null;
            $password = $_POST['password'] ?? '';

            if (empty($full_name) || empty($email) || empty($mobile) || empty($password) || empty($role)) {
                $error = 'Please fill in all mandatory fields.';
            } elseif (!in_array($role, ['officer', 'dept_head', 'admin'])) {
                $error = 'Invalid role selected.';
            } else {
                // Check email/nic unique
                $db = Database::getInstance();
                $existing = $db->fetch("SELECT id FROM users WHERE email = ? OR (nic IS NOT NULL AND nic = ?)", [$email, $nic]);
                if ($existing) {
                    $error = 'Email or NIC already exists.';
                } else {
                    $hashed = password_hash($password, PASSWORD_BCRYPT);
                    try {
                        $userModel->createStaffUser($nic, $full_name, $email, $mobile, $hashed, $role, $dept_id);
                        $auditLogModel->log($_SESSION['user_id'], 'CREATE_STAFF', "Created staff account: {$full_name} ({$role})");
                        $success = 'Staff account successfully created.';
                    } catch (Exception $e) {
                        $error = 'Failed to create user: ' . $e->getMessage();
                    }
                }
            }
        }

        // Handle Status Toggle
        if (isset($_GET['toggle_status'])) {
            $target_id = intval($_GET['toggle_status']);
            if ($target_id !== $_SESSION['user_id']) {
                $target_user = $db = Database::getInstance()->fetch("SELECT status, full_name FROM users WHERE id = ?", [$target_id]);
                if ($target_user) {
                    $new_status = $target_user['status'] === 'active' ? 'inactive' : 'active';
                    $userModel->toggleStatus($target_id, $new_status);
                    
                    $auditLogModel->log($_SESSION['user_id'], 'TOGGLE_USER_STATUS', "Toggled status of {$target_user['full_name']} to {$new_status}");
                    $success = "User status updated to " . $new_status;
                }
            } else {
                $error = "You cannot deactivate your own account.";
            }
        }

        $staff = $userModel->getStaffUsers();
        $departments = $departmentModel->getDepartments();

        $this->view('admin/users', [
            'staff' => $staff,
            'departments' => $departments,
            'success' => $success,
            'error' => $error,
            'user_dept_name' => 'System Control'
        ]);
    }

    public function departments() {
        $this->requireRole(['admin']);

        $departmentModel = $this->model('DepartmentModel');
        $auditLogModel = $this->model('AuditLogModel');

        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_dept'])) {
            $name = sanitize($_POST['department_name'] ?? '');
            $desc = sanitize($_POST['description'] ?? '');

            if (empty($name)) {
                $error = 'Department name is required.';
            } else {
                if ($departmentModel->checkNameExists($name)) {
                    $error = 'A department with this name already exists.';
                } else {
                    try {
                        $departmentModel->createDepartment($name, $desc);
                        $auditLogModel->log($_SESSION['user_id'], 'CREATE_DEPARTMENT', "Created department: {$name}");
                        $success = 'Department successfully registered.';
                    } catch (Exception $e) {
                        $error = 'Failed: ' . $e->getMessage();
                    }
                }
            }
        }

        $depts = $departmentModel->getAllDepartments();

        $this->view('admin/departments', [
            'depts' => $depts,
            'success' => $success,
            'error' => $error,
            'user_dept_name' => 'System Control'
        ]);
    }

    public function categories() {
        $this->requireRole(['admin']);

        $categoryModel = $this->model('CategoryModel');
        $departmentModel = $this->model('DepartmentModel');
        $auditLogModel = $this->model('AuditLogModel');

        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_category'])) {
            $name = sanitize($_POST['category_name'] ?? '');
            $desc = sanitize($_POST['description'] ?? '');
            $default_dept = !empty($_POST['default_department_id']) ? intval($_POST['default_department_id']) : null;

            if (empty($name)) {
                $error = 'Category name is required.';
            } else {
                if ($categoryModel->checkNameExists($name)) {
                    $error = 'Category already exists.';
                } else {
                    try {
                        $categoryModel->createCategory($name, $desc, $default_dept);
                        $auditLogModel->log($_SESSION['user_id'], 'CREATE_CATEGORY', "Created category: {$name}");
                        $success = 'Category successfully registered.';
                    } catch (Exception $e) {
                        $error = 'Failed: ' . $e->getMessage();
                    }
                }
            }
        }

        $categories = $categoryModel->getAllCategories();
        $departments = $departmentModel->getDepartments();

        $this->view('admin/categories', [
            'categories' => $categories,
            'departments' => $departments,
            'success' => $success,
            'error' => $error,
            'user_dept_name' => 'System Control'
        ]);
    }

    public function audit() {
        $this->requireRole(['admin']);

        $auditLogModel = $this->model('AuditLogModel');
        $search = sanitize($_GET['search_action'] ?? '');

        $logs = $auditLogModel->getLogs($search);

        $this->view('admin/audit_logs', [
            'logs' => $logs,
            'search_action' => $search,
            'user_dept_name' => 'System Control'
        ]);
    }

    public function notifications() {
        $this->requireRole(['admin']);

        $notificationModel = $this->model('NotificationModel');
        $search = sanitize($_GET['search_contact'] ?? '');

        $notifications = $notificationModel->getNotifications($search);

        $this->view('admin/notifications', [
            'notifications' => $notifications,
            'search_contact' => $search,
            'user_dept_name' => 'System Control'
        ]);
    }
}
