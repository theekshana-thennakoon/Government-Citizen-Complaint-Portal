<?php
/**
 * Government Citizen Complaint Management System (GCCMS) - Sri Lanka
 * Database Model: Notifications
 */

require_once __DIR__ . '/../core/Model.php';

class NotificationModel extends Model {
    
    public function logNotification($complaint_id, $recipient_type, $recipient_contact, $type, $subject, $message) {
        return $this->db->execute(
            "INSERT INTO notifications (complaint_id, recipient_type, recipient_contact, type, subject, message, status) 
              VALUES (?, ?, ?, ?, ?, ?, 'sent')",
            [$complaint_id, $recipient_type, $recipient_contact, $type, $subject, $message]
        );
    }

    public function getNotifications($search = '') {
        $params = [];
        $sql = "SELECT n.*, c.complaint_no 
                FROM notifications n 
                LEFT JOIN complaints c ON n.complaint_id = c.id";

        if (!empty($search)) {
            $sql .= " WHERE n.recipient_contact LIKE ? OR c.complaint_no LIKE ? OR n.message LIKE ?";
            $params = ["%{$search}%", "%{$search}%", "%{$search}%"];
        }

        $sql .= " ORDER BY n.sent_at DESC LIMIT 100";
        return $this->db->fetchAll($sql, $params);
    }
}
