<?php
/**
 * Government Citizen Complaint Management System (GCCMS) - Sri Lanka
 * MVC Controller: Complaint Intake & Tracking Timeline
 */

require_once __DIR__ . '/../core/Controller.php';

class ComplaintController extends Controller {
    
    public function submit() {
        $categoryModel = $this->model('CategoryModel');
        $departmentModel = $this->model('DepartmentModel');
        $complaintModel = $this->model('ComplaintModel');
        $notificationModel = $this->model('NotificationModel');
        $auditLogModel = $this->model('AuditLogModel');

        $is_anonymous = isset($_GET['anonymous']) && $_GET['anonymous'] === 'true';
        if (!$this->isLoggedIn() && !$is_anonymous) {
            $is_anonymous = true; // Fallback to anonymous for guests
        }

        $categories = $categoryModel->getCategories();
        $departments = $departmentModel->getDepartments();

        $error = '';
        $success = '';
        $complaint_no_created = '';
        $anonymous_pin_created = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = sanitize($_POST['title'] ?? '');
            $category_id = intval($_POST['category_id'] ?? 0);
            $department_id = !empty($_POST['department_id']) ? intval($_POST['department_id']) : null;
            $province = sanitize($_POST['province'] ?? '');
            $district = sanitize($_POST['district'] ?? '');
            $ds_division = sanitize($_POST['ds_division'] ?? '');
            $description = sanitize($_POST['description'] ?? '');
            $priority = sanitize($_POST['priority'] ?? 'medium');
            $location = sanitize($_POST['location'] ?? '');
            $latitude = !empty($_POST['latitude']) ? floatval($_POST['latitude']) : null;
            $longitude = !empty($_POST['longitude']) ? floatval($_POST['longitude']) : null;
            
            $anon_email = sanitize($_POST['anon_email'] ?? '');
            $anon_mobile = sanitize($_POST['anon_mobile'] ?? '');

            if (empty($title) || empty($category_id) || empty($province) || empty($district) || empty($ds_division) || empty($description)) {
                $error = 'Please fill in all mandatory fields.';
            } else {
                $citizen_id = null;
                $anonymous_pin = null;

                if ($this->isLoggedIn() && !$is_anonymous) {
                    $citizen_id = $_SESSION['user_id'];
                } else {
                    $anonymous_pin = strval(mt_rand(100000, 999999));
                }

                $db = Database::getInstance();
                $db->beginTransaction();
                try {
                    $complaint_no = $complaintModel->generateComplaintNo();
                    
                    $complaint_id = $complaintModel->createComplaint(
                        $complaint_no, $citizen_id, $anonymous_pin, $category_id, $department_id, 
                        $title, $description, $priority, $province, $district, $ds_division, 
                        $location, $latitude, $longitude
                    );

                    // 1. Process File Uploads
                    if (isset($_FILES['evidence']) && !empty($_FILES['evidence']['name'][0])) {
                        $allowed_extensions = ['jpg', 'jpeg', 'png', 'pdf', 'docx', 'mp4'];
                        $total_files = count($_FILES['evidence']['name']);

                        for ($i = 0; $i < $total_files; $i++) {
                            if ($_FILES['evidence']['error'][$i] === UPLOAD_ERR_OK) {
                                $original_name = $_FILES['evidence']['name'][$i];
                                $tmp_name = $_FILES['evidence']['tmp_name'][$i];
                                $ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));

                                if (in_array($ext, $allowed_extensions)) {
                                    $new_file_name = 'EVID_' . $complaint_no . '_' . $i . '_' . time() . '.' . $ext;
                                    
                                    if (move_uploaded_file($tmp_name, UPLOAD_DIR . $new_file_name)) {
                                        $complaintModel->addAttachment($complaint_id, $original_name, $new_file_name, $_FILES['evidence']['type'][$i]);
                                    }
                                }
                            }
                        }
                    }

                    // 2. Add Status History
                    $complaintModel->addStatusHistory($complaint_id, 'pending', 'pending', $citizen_id, 'Complaint successfully submitted.');

                    // 3. Log Audit
                    $auditLogModel->log($citizen_id, 'SUBMIT_COMPLAINT', "Submitted complaint {$complaint_no}.");

                    // 4. Alert notifications
                    $contact = '';
                    $user_name = 'Citizen';
                    if ($citizen_id) {
                        $user_data = $db->fetch("SELECT email, mobile, full_name FROM users WHERE id = ?", [$citizen_id]);
                        $contact = $user_data['email'];
                        $mobile_contact = $user_data['mobile'];
                        $user_name = $user_data['full_name'];
                    } else {
                        $contact = !empty($anon_email) ? $anon_email : 'anonymous@gccms.gov.lk';
                        $mobile_contact = !empty($anon_mobile) ? $anon_mobile : '0770000000';
                    }

                    // Simulated Email
                    $notificationModel->logNotification(
                        $complaint_id, 
                        'citizen', 
                        $contact, 
                        'email', 
                        "Complaint Logged: {$complaint_no}", 
                        "Dear {$user_name},\n\nYour complaint has been successfully recorded. ID: {$complaint_no}." . ($anonymous_pin ? "\nTracking PIN: {$anonymous_pin}\nIMPORTANT: Secure this PIN to view timeline updates." : "")
                    );

                    // Simulated SMS
                    $notificationModel->logNotification(
                        $complaint_id, 
                        'citizen', 
                        $mobile_contact, 
                        'sms', 
                        null, 
                        "GCCMS: Complaint {$complaint_no} logged. Track at portal." . ($anonymous_pin ? " PIN: {$anonymous_pin}" : "")
                    );

                    $db->commit();
                    $success = 'Complaint submitted successfully!';
                    $complaint_no_created = $complaint_no;
                    $anonymous_pin_created = $anonymous_pin;
                } catch (Exception $e) {
                    $db->rollBack();
                    $error = 'Submission failed: ' . $e->getMessage();
                }
            }
        }

        $this->view('complaint/submit', [
            'categories' => $categories,
            'departments' => $departments,
            'is_anonymous_submission' => $is_anonymous,
            'error' => $error,
            'success' => $success,
            'complaint_no_created' => $complaint_no_created,
            'anonymous_pin_created' => $anonymous_pin_created
        ]);
    }

    public function track() {
        $complaintModel = $this->model('ComplaintModel');
        $feedbackModel = $this->model('FeedbackModel');
        $auditLogModel = $this->model('AuditLogModel');
        $notificationModel = $this->model('NotificationModel');

        $complaint_no = sanitize($_GET['complaint_no'] ?? $_POST['complaint_no'] ?? '');
        $pin = sanitize($_GET['pin'] ?? $_POST['pin'] ?? '');
        $verification_input = sanitize($_GET['verification_input'] ?? $_POST['verification_input'] ?? '');

        $complaint = null;
        $attachments = [];
        $comments = [];
        $history = [];
        $verification_required = false;
        $verification_type = '';
        $error = '';
        $success = '';

        // Handle Citizen Feedback
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_feedback'])) {
            $complaint_id = intval($_POST['complaint_id']);
            $rating = intval($_POST['rating'] ?? 5);
            $feedback_text = sanitize($_POST['feedback_text'] ?? '');

            $comp = $complaintModel->getComplaintById($complaint_id);
            if ($comp && $comp['status'] === 'resolved') {
                Database::getInstance()->beginTransaction();
                try {
                    $feedbackModel->submitFeedback($complaint_id, $rating, $feedback_text);
                    $complaintModel->updateStatus($complaint_id, 'closed');
                    $complaintModel->addStatusHistory($complaint_id, 'resolved', 'closed', null, 'Citizen submitted feedback and closed complaint.');
                    
                    $auditLogModel->log($this->isLoggedIn() ? $_SESSION['user_id'] : null, 'SUBMIT_FEEDBACK', "Closed complaint ID {$complaint_id} with rating {$rating}.");

                    Database::getInstance()->commit();
                    $success = "Thank you! Your feedback has been recorded and the complaint is closed.";
                    $complaint_no = $comp['complaint_no'];
                } catch (Exception $e) {
                    Database::getInstance()->rollBack();
                    $error = "Feedback failed: " . $e->getMessage();
                }
            }
        }

        // Handle Citizen Reply Info
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_reply'])) {
            $complaint_id = intval($_POST['complaint_id']);
            $reply_comment = sanitize($_POST['reply_comment'] ?? '');

            if (!empty($reply_comment)) {
                $comp = $complaintModel->getComplaintById($complaint_id);
                Database::getInstance()->beginTransaction();
                try {
                    $citizen_id = $this->isLoggedIn() ? $_SESSION['user_id'] : null;
                    $complaintModel->addComment($complaint_id, $citizen_id, 'citizen', $reply_comment, 0);

                    // If status was info_requested, reset to investigating
                    if ($comp['status'] === 'info_requested') {
                        $complaintModel->updateStatus($complaint_id, 'investigating');
                        $complaintModel->addStatusHistory($complaint_id, 'info_requested', 'investigating', $citizen_id, 'Citizen provided requested information.');
                    }

                    // Process files
                    if (isset($_FILES['evidence']) && $_FILES['evidence']['error'] === UPLOAD_ERR_OK) {
                        $original_name = $_FILES['evidence']['name'];
                        $tmp_name = $_FILES['evidence']['tmp_name'];
                        $ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
                        $allowed = ['jpg', 'jpeg', 'png', 'pdf', 'docx', 'mp4'];

                        if (in_array($ext, $allowed)) {
                            $new_file_name = 'EVID_REPLY_' . $comp['complaint_no'] . '_' . time() . '.' . $ext;
                            if (move_uploaded_file($tmp_name, UPLOAD_DIR . $new_file_name)) {
                                $complaintModel->addAttachment($complaint_id, $original_name, $new_file_name, $_FILES['evidence']['type']);
                            }
                        }
                    }

                    $auditLogModel->log($citizen_id, 'COMMENT_COMPLAINT', "Citizen replied to complaint {$comp['complaint_no']}.");

                    Database::getInstance()->commit();
                    $success = "Your response has been posted successfully!";
                    $complaint_no = $comp['complaint_no'];
                } catch (Exception $e) {
                    Database::getInstance()->rollBack();
                    $error = "Reply failed: " . $e->getMessage();
                }
            }
        }

        // Search tracking details
        if (!empty($complaint_no)) {
            $complaint = $complaintModel->getComplaintByNo($complaint_no);
            if (!$complaint) {
                $error = "No complaint found with the ID: " . $complaint_no;
            } else {
                $is_authorized = false;

                // 1. Staff can view automatically
                if ($this->isLoggedIn() && in_array($_SESSION['user_role'], ['admin', 'dept_head', 'officer'])) {
                    $is_authorized = true;
                }
                // 2. Citizen Owner can view automatically
                elseif ($this->isLoggedIn() && $_SESSION['user_id'] == $complaint['citizen_id']) {
                    $is_authorized = true;
                }
                // 3. Anonymous PIN check
                elseif ($complaint['citizen_id'] === null) {
                    $verification_required = true;
                    $verification_type = 'pin';

                    if ($pin === $complaint['anonymous_pin']) {
                        $is_authorized = true;
                        $verification_required = false;
                    } elseif (!empty($pin)) {
                        $error = "Incorrect Tracking PIN. Access denied.";
                    }
                }
                // 4. Guest searching standard profile NIC check
                else {
                    $verification_required = true;
                    $verification_type = 'nic_mobile';

                    if (!empty($verification_input)) {
                        $clean_input = str_replace(['-', ' '], '', $verification_input);
                        $clean_nic = str_replace(['-', ' '], '', $complaint['citizen_nic'] ?? '');
                        $clean_mobile = str_replace(['-', ' '], '', $complaint['citizen_mobile'] ?? '');

                        if ($clean_input === $clean_nic || $clean_input === $clean_mobile) {
                            $is_authorized = true;
                            $verification_required = false;
                        } else {
                            $error = "Verification failed. The NIC or Mobile Number does not match.";
                        }
                    }
                }

                if ($is_authorized) {
                    $attachments = $complaintModel->getAttachments($complaint['id']);
                    $comments = $complaintModel->getComments($complaint['id'], false); // Public comments only
                    $history = $complaintModel->getStatusHistory($complaint['id']);
                } else {
                    $complaint = null; // Hide detail UI
                }
            }
        }

        $this->view('complaint/track', [
            'complaint' => $complaint,
            'attachments' => $attachments,
            'comments' => $comments,
            'history' => $history,
            'verification_required' => $verification_required,
            'verification_type' => $verification_type,
            'complaint_no' => $complaint_no,
            'pin' => $pin,
            'verification_input' => $verification_input,
            'error' => $error,
            'success' => $success
        ]);
    }
}
