<?php
/**
 * Government Citizen Complaint Management System (GCCMS) - Sri Lanka
 * MVC Controller: Home/Landing Page
 */

require_once __DIR__ . '/../core/Controller.php';

class HomeController extends Controller {
    
    public function setLang() {
        $lang = $_GET['lang'] ?? 'en';
        if (in_array($lang, ['en', 'si', 'ta'])) {
            $_SESSION['lang'] = $lang;
        }
        $referer = $_SERVER['HTTP_REFERER'] ?? BASE_URL;
        header("Location: " . $referer);
        exit;
    }

    public function index() {
        // Trigger auto-escalation simulator on landing page load (simulates CRON task)
        $complaintModel = $this->model('ComplaintModel');
        $notificationModel = $this->model('NotificationModel');
        $userModel = $this->model('UserModel');
        $auditLogModel = $this->model('AuditLogModel');
        
        $escalated_count = $this->runSlaEscalation($complaintModel, $notificationModel, $userModel, $auditLogModel);
        
        // Load landing stats
        $stats = $complaintModel->getSystemStats();
        $stats['escalated_count'] = $escalated_count;
        
        $this->view('home/index', $stats);
    }

    /**
     * SLA Auto-Escalation Engine Check
     */
    private function runSlaEscalation($complaintModel, $notificationModel, $userModel, $auditLogModel) {
        $complaints = $complaintModel->getUnescalatedUnresolvedComplaints();
        $now = time();
        $escalated_count = 0;

        foreach ($complaints as $c) {
            $created_time = strtotime($c['created_at']);
            $days_passed = ($now - $created_time) / (60 * 60 * 24);
            
            $sla_days = 30; // Default Low priority SLA
            switch ($c['priority']) {
                case 'urgent':
                    $sla_days = 3;
                    break;
                case 'high':
                    $sla_days = 7;
                    break;
                case 'medium':
                    $sla_days = 14;
                    break;
                case 'low':
                default:
                    $sla_days = 30;
                    break;
            }

            if ($days_passed > $sla_days) {
                Database::getInstance()->beginTransaction();
                try {
                    // 1. Mark escalated
                    $complaintModel->setEscalated($c['id']);
                    
                    // 2. Add history record
                    $remarks = "System Auto-Escalation: Priority is '" . ucfirst($c['priority']) . "' and complaint remained unresolved past the SLA threshold of " . $sla_days . " days.";
                    $complaintModel->addStatusHistory($c['id'], $c['status'], $c['status'], null, $remarks);
                    
                    // 3. Log to audit trail
                    $auditLogModel->log(null, 'SYSTEM_ESCALATION', "Complaint {$c['complaint_no']} was auto-escalated due to SLA breach.");
                    
                    // 4. Notification triggers
                    if ($c['department_id']) {
                        // Notify Head
                        $dept_head = Database::getInstance()->fetch("SELECT email FROM users WHERE role = 'dept_head' AND department_id = ? LIMIT 1", [$c['department_id']]);
                        if ($dept_head) {
                            $notificationModel->logNotification(
                                $c['id'],
                                'admin',
                                $dept_head['email'],
                                'email',
                                "ESCALATED: Complaint {$c['complaint_no']}",
                                "Dear Department Head, complaint {$c['complaint_no']} titled '{$c['title']}' has breached its SLA and is escalated for immediate review."
                            );
                        }
                    }
                    
                    Database::getInstance()->commit();
                    $escalated_count++;
                } catch (Exception $e) {
                    Database::getInstance()->rollBack();
                    error_log("Error escalating complaint {$c['id']}: " . $e->getMessage());
                }
            }
        }
        return $escalated_count;
    }
}
