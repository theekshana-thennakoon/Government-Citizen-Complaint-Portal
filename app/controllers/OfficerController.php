<?php
/**
 * Government Citizen Complaint Management System (GCCMS) - Sri Lanka
 * MVC Controller: Officer Case Processing
 */

require_once __DIR__ . '/../core/Controller.php';

class OfficerController extends Controller {
    
    public function dashboard() {
        $this->requireRole(['officer']);

        $complaintModel = $this->model('ComplaintModel');
        $officer_id = $_SESSION['user_id'];

        $db = Database::getInstance();
        $total_assigned = $db->fetchColumn(
            "SELECT COUNT(*) FROM complaint_assignments ca 
             JOIN complaints c ON ca.complaint_id = c.id 
             WHERE ca.officer_id = ? AND ca.status = 'active'", 
            [$officer_id]
        );
        $investigating = $db->fetchColumn(
            "SELECT COUNT(*) FROM complaint_assignments ca 
             JOIN complaints c ON ca.complaint_id = c.id 
             WHERE ca.officer_id = ? AND ca.status = 'active' AND c.status = 'investigating'", 
            [$officer_id]
        );
        $info_requested = $db->fetchColumn(
            "SELECT COUNT(*) FROM complaint_assignments ca 
             JOIN complaints c ON ca.complaint_id = c.id 
             WHERE ca.officer_id = ? AND ca.status = 'active' AND c.status = 'info_requested'", 
            [$officer_id]
        );
        $resolved = $db->fetchColumn(
            "SELECT COUNT(*) FROM complaint_assignments ca 
             JOIN complaints c ON ca.complaint_id = c.id 
             WHERE ca.officer_id = ? AND c.status = 'resolved'", 
            [$officer_id]
        );

        $assigned_queue = $complaintModel->getAssignedQueue($officer_id);

        $userModel = $this->model('UserModel');
        $user_info = $userModel->getUserById($officer_id);

        $this->view('officer/dashboard', [
            'total_assigned' => $total_assigned,
            'investigating' => $investigating,
            'info_requested' => $info_requested,
            'resolved' => $resolved,
            'assigned_queue' => $assigned_queue,
            'user_dept_name' => $user_info['department_name'] ?? 'Agency Staff'
        ]);
    }

    public function process($id = null) {
        $this->requireRole(['officer']);

        $complaint_id = intval($id ?? $_GET['id'] ?? 0);
        if ($complaint_id <= 0) {
            $this->redirect('officer/dashboard');
        }

        $complaintModel = $this->model('ComplaintModel');
        $departmentModel = $this->model('DepartmentModel');
        $userModel = $this->model('UserModel');

        $officer_id = $_SESSION['user_id'];
        $dept_id = $_SESSION['department_id'];

        $complaint = $complaintModel->getComplaintById($complaint_id);
        
        if (!$complaint) {
            die("Complaint record not found.");
        }
        if ($complaint['department_id'] != $dept_id) {
            die("Access Denied: Complaint belongs to another department.");
        }

        $forward_error = '';
        $forward_success = '';

        // Handle Department Forwarding
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_forward'])) {
            $target_dept_id = intval($_POST['target_dept_id'] ?? 0);

            if ($target_dept_id > 0) {
                $db = Database::getInstance();
                $db->beginTransaction();
                try {
                    $target_dept_name = $departmentModel->getDepartmentName($target_dept_id);

                    // 1. Update department and status
                    $db->execute("UPDATE complaints SET department_id = ?, status = 'pending' WHERE id = ?", [$target_dept_id, $complaint_id]);
                    
                    // 2. Clear current assignment
                    $complaintModel->clearActiveAssignments($complaint_id);

                    // 3. Status History
                    $remarks = "Forwarded to department: " . $target_dept_name . " by officer: " . $_SESSION['user_name'];
                    $complaintModel->addStatusHistory($complaint_id, $complaint['status'], 'pending', $officer_id, $remarks);

                    // 4. Log Audit
                    $auditLogModel = $this->model('AuditLogModel');
                    $auditLogModel->log($officer_id, 'FORWARD_COMPLAINT', "Forwarded complaint {$complaint['complaint_no']} to {$target_dept_name}");

                    $db->commit();
                    $forward_success = "Complaint forwarded successfully to " . $target_dept_name;
                    header("Refresh: 1.5; URL=" . BASE_URL . "?route=officer/dashboard");
                } catch (Exception $e) {
                    $db->rollBack();
                    $forward_error = "Forwarding failed: " . $e->getMessage();
                }
            }
        }

        $attachments = $complaintModel->getAttachments($complaint_id);
        $comments = $complaintModel->getComments($complaint_id, true); // Internal + public comments
        $history = $complaintModel->getStatusHistory($complaint_id);
        $all_departments = $departmentModel->getDepartments();

        $user_info = $userModel->getUserById($officer_id);

        $this->view('officer/process', [
            'complaint' => $complaint,
            'attachments' => $attachments,
            'comments' => $comments,
            'history' => $history,
            'all_departments' => $all_departments,
            'forward_success' => $forward_success,
            'forward_error' => $forward_error,
            'user_dept_name' => $user_info['department_name'] ?? 'Agency Staff'
        ]);
    }
}
