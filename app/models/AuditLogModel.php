<?php
/**
 * Government Citizen Complaint Management System (GCCMS) - Sri Lanka
 * Database Model: Audit Logs
 */

require_once __DIR__ . '/../core/Model.php';

class AuditLogModel extends Model {
    
    public function log($user_id, $action, $description) {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        return $this->db->execute(
            "INSERT INTO audit_logs (user_id, action, description, ip_address) VALUES (?, ?, ?, ?)",
            [$user_id, $action, $description, $ip]
        );
    }

    public function getLogs($search = '') {
        $params = [];
        $sql = "SELECT al.*, u.full_name, u.role 
                FROM audit_logs al 
                LEFT JOIN users u ON al.user_id = u.id";

        if (!empty($search)) {
            $sql .= " WHERE al.action LIKE ? OR al.description LIKE ? OR u.full_name LIKE ?";
            $params = ["%{$search}%", "%{$search}%", "%{$search}%"];
        }

        $sql .= " ORDER BY al.created_at DESC LIMIT 100";
        return $this->db->fetchAll($sql, $params);
    }
}
