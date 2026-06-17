<?php
/**
 * Government Citizen Complaint Management System (GCCMS) - Sri Lanka
 * MVC Controller: AJAX API Services
 */

require_once __DIR__ . '/../core/Controller.php';

class AjaxController extends Controller {
    
    /**
     * Get Sri Lankan Districts or DS Divisions dynamically
     */
    public function getDivisions() {
        $type = $_GET['type'] ?? '';
        $response = [];

        if ($type === 'districts') {
            $province = $_GET['province'] ?? '';
            if (isset(PROVINCES_DISTRICTS[$province])) {
                $response = PROVINCES_DISTRICTS[$province];
            }
        } elseif ($type === 'divisions') {
            $district = $_GET['district'] ?? '';
            if (isset(DISTRICT_DIVISIONS[$district])) {
                $response = DISTRICT_DIVISIONS[$district];
            } else {
                $response = [$district . ' Division 1', $district . ' Division 2'];
            }
        }

        $this->json($response);
    }

    /**
     * Auto-categorize complaint descriptions using keywords matching
     */
    public function suggestCategory() {
        $description = $_POST['description'] ?? '';
        $response = [
            'success' => false,
            'category_id' => 9, // Other
            'category_name' => 'Other',
            'department_id' => null,
            'department_name' => 'Pending Allocation',
            'priority' => 'medium'
        ];

        if (strlen($description) >= 15) {
            $desc_lower = strtolower($description);

            if (preg_match('/\b(water|leak|pipe|burst|drainage|sewer|tap|pressure|nwsdb)\b/', $desc_lower)) {
                $response = [
                    'success' => true,
                    'category_id' => 2,
                    'category_name' => 'Water Supply',
                    'department_id' => 2,
                    'department_name' => 'National Water Supply and Drainage Board (NWSDB)',
                    'priority' => 'high'
                ];
            } elseif (preg_match('/\b(electricity|power|outage|blackout|transformer|wire|voltage|meter|current|ceb|leco)\b/', $desc_lower)) {
                $response = [
                    'success' => true,
                    'category_id' => 3,
                    'category_name' => 'Electricity',
                    'department_id' => 3,
                    'department_name' => 'Ceylon Electricity Board (CEB)',
                    'priority' => 'high'
                ];
            } elseif (preg_match('/\b(road|pothole|highway|streetlight|tar|asphalt|rda|bridge|pavement)\b/', $desc_lower)) {
                $response = [
                    'success' => true,
                    'category_id' => 1,
                    'category_name' => 'Roads & Highways',
                    'department_id' => 1,
                    'department_name' => 'Road Development Authority (RDA)',
                    'priority' => 'medium'
                ];
            } elseif (preg_match('/\b(garbage|trash|waste|dump|pollution|noise|smoke|chemical|factory|river|lake|canal|dumping)\b/', $desc_lower)) {
                $response = [
                    'success' => true,
                    'category_id' => 4,
                    'category_name' => 'Environment',
                    'department_id' => 4,
                    'department_name' => 'Central Environmental Authority (CEA)',
                    'priority' => 'medium'
                ];
            } elseif (preg_match('/\b(mosquito|dengue|restaurant|food|clinic|hospital|sanitation|phi|health|hygiene|medical|doctor)\b/', $desc_lower)) {
                $response = [
                    'success' => true,
                    'category_id' => 5,
                    'category_name' => 'Public Health',
                    'department_id' => 5,
                    'department_name' => 'Ministry of Health (MOH)',
                    'priority' => 'urgent'
                ];
            } elseif (preg_match('/\b(school|teacher|admission|education|exam|syllabus|principal|tuition|moe|university)\b/', $desc_lower)) {
                $response = [
                    'success' => true,
                    'category_id' => 6,
                    'category_name' => 'Education',
                    'department_id' => 6,
                    'department_name' => 'Ministry of Education (MOE)',
                    'priority' => 'low'
                ];
            } elseif (preg_match('/\b(bribe|corruption|money|extort|fraud|kickback|underhand|bribery|corrupt|ciaboc)\b/', $desc_lower)) {
                $response = [
                    'success' => true,
                    'category_id' => 7,
                    'category_name' => 'Corruption & Bribery',
                    'department_id' => 7,
                    'department_name' => 'Commission to Investigate Allegations of Bribery or Corruption (CIABOC)',
                    'priority' => 'urgent'
                ];
            } elseif (preg_match('/\b(robbery|theft|crime|assault|harass|police|threat|fight|safety|violence|stealing|illegal|gang)\b/', $desc_lower)) {
                $response = [
                    'success' => true,
                    'category_id' => 8,
                    'category_name' => 'Public Safety',
                    'department_id' => 8,
                    'department_name' => 'Sri Lanka Police',
                    'priority' => 'high'
                ];
            }
        }

        $this->json($response);
    }

    /**
     * Add Comment to Complaint
     */
    public function addComment() {
        if (!$this->isLoggedIn()) {
            $this->json(['success' => false, 'error' => 'Unauthorised session.']);
        }

        $complaint_id = intval($_POST['complaint_id'] ?? 0);
        $comment = sanitize($_POST['comment'] ?? '');
        $is_internal = isset($_POST['is_internal']) && $_POST['is_internal'] === '1' ? 1 : 0;
        
        $user_id = $_SESSION['user_id'];
        $user_role = $_SESSION['user_role'];

        if ($complaint_id <= 0 || empty($comment)) {
            $this->json(['success' => false, 'error' => 'Missing parameter inputs.']);
        }

        $complaintModel = $this->model('ComplaintModel');
        $auditLogModel = $this->model('AuditLogModel');

        try {
            // Verify permission (Citizens cannot write internal notes)
            if ($user_role === 'citizen') {
                $complaint = $complaintModel->getComplaintById($complaint_id);
                if (!$complaint || $complaint['citizen_id'] != $user_id) {
                    $this->json(['success' => false, 'error' => 'Permission denied.']);
                }
                $is_internal = 0;
            }

            $complaintModel->addComment($complaint_id, $user_id, $user_role, $comment, $is_internal);
            $auditLogModel->log($user_id, 'ADD_COMMENT', "Added comment to complaint ID {$complaint_id}. Internal: " . ($is_internal ? 'Yes' : 'No'));

            $this->json(['success' => true]);
        } catch (Exception $e) {
            $this->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    /**
     * Update Complaint Status
     */
    public function updateStatus() {
        if (!$this->isLoggedIn() || in_array($_SESSION['user_role'], ['citizen'])) {
            $this->json(['success' => false, 'error' => 'Unauthorised session.']);
        }

        $complaint_id = intval($_POST['complaint_id'] ?? 0);
        $new_status = sanitize($_POST['status'] ?? '');
        $remarks = sanitize($_POST['remarks'] ?? '');
        
        $user_id = $_SESSION['user_id'];
        $user_role = $_SESSION['user_role'];

        if ($complaint_id <= 0 || empty($new_status)) {
            $this->json(['success' => false, 'error' => 'Missing parameter inputs.']);
        }

        $complaintModel = $this->model('ComplaintModel');
        $auditLogModel = $this->model('AuditLogModel');
        $notificationModel = $this->model('NotificationModel');

        Database::getInstance()->beginTransaction();
        try {
            $complaint = $complaintModel->getComplaintById($complaint_id);
            if (!$complaint) {
                $this->json(['success' => false, 'error' => 'Complaint not found.']);
            }

            $old_status = $complaint['status'];
            
            // Update
            $complaintModel->updateStatus($complaint_id, $new_status);
            $complaintModel->addStatusHistory($complaint_id, $old_status, $new_status, $user_id, $remarks);

            // Audit
            $auditLogModel->log($user_id, 'UPDATE_STATUS', "Changed status of complaint {$complaint['complaint_no']} from {$old_status} to {$new_status}.");

            // Dispatch Notifications (SMS & Email)
            $citizen_email = '';
            $citizen_mobile = '';
            $citizen_name = 'Citizen';

            if ($complaint['citizen_id']) {
                $db = Database::getInstance();
                $citizen = $db->fetch("SELECT email, mobile, full_name FROM users WHERE id = ?", [$complaint['citizen_id']]);
                if ($citizen) {
                    $citizen_email = $citizen['email'];
                    $citizen_mobile = $citizen['mobile'];
                    $citizen_name = $citizen['full_name'];
                }
            } else {
                // Recover contacts from alerts outbox
                $db = Database::getInstance();
                $email_record = $db->fetch("SELECT recipient_contact FROM notifications WHERE complaint_id = ? AND type = 'email' LIMIT 1", [$complaint_id]);
                $sms_record = $db->fetch("SELECT recipient_contact FROM notifications WHERE complaint_id = ? AND type = 'sms' LIMIT 1", [$complaint_id]);
                
                $citizen_email = $email_record['recipient_contact'] ?? '';
                $citizen_mobile = $sms_record['recipient_contact'] ?? '';
            }

            $status_text = get_status_text($new_status);

            if (!empty($citizen_email)) {
                $subject = "Complaint Update - {$complaint['complaint_no']}";
                $email_message = "Dear {$citizen_name},\n\nThe status of your complaint '{$complaint['title']}' (No: {$complaint['complaint_no']}) has been updated.\n\n" . 
                                 "New Status: {$status_text}\n" .
                                 "Remarks: " . ($remarks ? $remarks : "None") . "\n\n" . 
                                 "Track it online at the GCCMS portal.";
                $notificationModel->logNotification($complaint_id, 'citizen', $citizen_email, 'email', $subject, $email_message);
            }

            if (!empty($citizen_mobile)) {
                $sms_message = "GCCMS: Complaint {$complaint['complaint_no']} status is: {$status_text}.";
                $notificationModel->logNotification($complaint_id, 'citizen', $citizen_mobile, 'sms', null, $sms_message);
            }

            Database::getInstance()->commit();
            $this->json(['success' => true]);
        } catch (Exception $e) {
            Database::getInstance()->rollBack();
            $this->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }
}
