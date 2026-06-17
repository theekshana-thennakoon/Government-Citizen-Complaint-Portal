<?php
/**
 * Government Citizen Complaint Management System (GCCMS) - Sri Lanka
 * MVC Controller: Department Head Portal
 */

require_once __DIR__ . '/../core/Controller.php';

class DeptHeadController extends Controller {
    
    public function dashboard() {
        $this->requireRole(['dept_head']);

        $head_id = $_SESSION['user_id'];
        $dept_id = $_SESSION['department_id'];

        $complaintModel = $this->model('ComplaintModel');
        $userModel = $this->model('UserModel');
        $notificationModel = $this->model('NotificationModel');

        $assign_success = '';
        $assign_error = '';

        // Handle Complaint Assignment
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['assign_officer'])) {
            $complaint_id = intval($_POST['complaint_id'] ?? 0);
            $officer_id = intval($_POST['officer_id'] ?? 0);

            if ($complaint_id > 0 && $officer_id > 0) {
                $db = Database::getInstance();
                $db->beginTransaction();
                try {
                    // 1. Verify officer belongs to this department
                    $officer = $db->fetch("SELECT full_name, email FROM users WHERE id = ? AND role = 'officer' AND department_id = ? AND status = 'active'", [$officer_id, $dept_id]);
                    if (!$officer) {
                        throw new Exception("Invalid officer allocation.");
                    }

                    // 2. Clear current assignments
                    $complaintModel->clearActiveAssignments($complaint_id);

                    // 3. Create new assignment
                    $complaintModel->addAssignment($complaint_id, $officer_id, $head_id);

                    // 4. Update status to 'assigned'
                    $complaintModel->updateStatus($complaint_id, 'assigned');

                    // 5. Add status history log
                    $remarks = "Assigned to officer " . $officer['full_name'] . " by Department Head " . $_SESSION['user_name'];
                    $complaintModel->addStatusHistory($complaint_id, 'pending', 'assigned', $head_id, $remarks);

                    // 6. Log audit
                    $auditLogModel = $this->model('AuditLogModel');
                    $auditLogModel->log($head_id, 'ASSIGN_COMPLAINT', "Assigned complaint ID {$complaint_id} to officer {$officer['full_name']}.");

                    // 7. Simulated alerts to officer
                    $notificationModel->logNotification(
                        $complaint_id,
                        'officer',
                        $officer['email'],
                        'email',
                        "New Investigation Assigned",
                        "Hello {$officer['full_name']},\n\nYou have been assigned to investigate a new complaint by your Department Head. Review your active queue."
                    );

                    $db->commit();
                    $assign_success = "Complaint successfully assigned to " . $officer['full_name'];
                } catch (Exception $e) {
                    $db->rollBack();
                    $assign_error = "Assignment failed: " . $e->getMessage();
                }
            }
        }

        // Fetch department data
        $stats = $complaintModel->getDeptStats($dept_id);
        $complaints = $complaintModel->getComplaintsByDept($dept_id);
        $officers = $userModel->getOfficersByDept($dept_id);
        $officer_performance = $userModel->getOfficerWorkload($dept_id);

        $user_info = $userModel->getUserById($head_id);

        $this->view('dept-head/dashboard', [
            'total' => $stats['total'],
            'pending' => $stats['pending'],
            'active' => $stats['active'],
            'resolved' => $stats['resolved'],
            'complaints' => $complaints,
            'officers' => $officers,
            'officer_performance' => $officer_performance,
            'assign_success' => $assign_success,
            'assign_error' => $assign_error,
            'user_dept_name' => $user_info['department_name'] ?? 'Agency Staff'
        ]);
     }

    public function officers() {
        $this->requireRole(['dept_head']);

        $head_id = $_SESSION['user_id'];
        $dept_id = $_SESSION['department_id'];

        $userModel = $this->model('UserModel');
        $auditLogModel = $this->model('AuditLogModel');

        $error = '';
        $success = '';

        $db = Database::getInstance();

        // Handle Officer Creation
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register_officer'])) {
            $full_name = sanitize($_POST['full_name'] ?? '');
            $email = sanitize($_POST['email'] ?? '');
            $mobile = sanitize($_POST['mobile'] ?? '');
            $nic = sanitize($_POST['nic'] ?? '');
            $password = $_POST['password'] ?? '';

            if (empty($full_name) || empty($email) || empty($mobile) || empty($password)) {
                $error = 'Please fill in all mandatory fields.';
            } else {
                // Check email/nic unique
                $existing = $db->fetch("SELECT id FROM users WHERE email = ? OR (nic IS NOT NULL AND nic = ?)", [$email, $nic]);
                if ($existing) {
                    $error = 'Email or NIC already exists.';
                } else {
                    $hashed = password_hash($password, PASSWORD_BCRYPT);
                    try {
                        $userModel->createStaffUser($nic, $full_name, $email, $mobile, $hashed, 'officer', $dept_id);
                        $auditLogModel->log($head_id, 'CREATE_OFFICER', "Created officer account: {$full_name} for department {$dept_id}");
                        $success = 'Officer account successfully created.';
                    } catch (Exception $e) {
                        $error = 'Failed to create officer: ' . $e->getMessage();
                    }
                }
            }
        }

        // Handle Status Toggle
        if (isset($_GET['toggle_status'])) {
            $target_id = intval($_GET['toggle_status']);
            $target_user = $db->fetch("SELECT status, full_name, role, department_id FROM users WHERE id = ?", [$target_id]);
            
            if ($target_user && $target_user['role'] === 'officer' && intval($target_user['department_id']) === intval($dept_id)) {
                $new_status = $target_user['status'] === 'active' ? 'inactive' : 'active';
                $userModel->toggleStatus($target_id, $new_status);
                
                $auditLogModel->log($head_id, 'TOGGLE_USER_STATUS', "Toggled status of officer {$target_user['full_name']} to {$new_status}");
                $success = "Officer status updated to " . $new_status;
            } else {
                $error = "Unauthorized action or invalid officer.";
            }
        }

        $officers = $userModel->getOfficersByDeptAll($dept_id);
        $user_info = $userModel->getUserById($head_id);

        $this->view('dept-head/officers', [
            'officers' => $officers,
            'success' => $success,
            'error' => $error,
            'user_dept_name' => $user_info['department_name'] ?? 'Agency Staff'
        ]);
    }
}
