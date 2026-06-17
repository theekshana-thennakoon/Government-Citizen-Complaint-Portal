<?php
/**
 * Government Citizen Complaint Management System (GCCMS) - Sri Lanka
 * Database Model: Complaints
 */

require_once __DIR__ . '/../core/Model.php';

class ComplaintModel extends Model {
    
    public function getComplaintById($id) {
        return $this->db->fetch(
            "SELECT c.*, cat.category_name, d.department_name, 
                    u.full_name as citizen_name, u.email as citizen_email, u.mobile as citizen_mobile, u.nic as citizen_nic
             FROM complaints c
             LEFT JOIN categories cat ON c.category_id = cat.id
             LEFT JOIN departments d ON c.department_id = d.id
             LEFT JOIN users u ON c.citizen_id = u.id
             WHERE c.id = ?",
            [$id]
        );
    }

    public function getComplaintByNo($no) {
        return $this->db->fetch(
            "SELECT c.*, cat.category_name, d.department_name, 
                    u.full_name as citizen_name, u.email as citizen_email, u.mobile as citizen_mobile, u.nic as citizen_nic
             FROM complaints c 
             LEFT JOIN categories cat ON c.category_id = cat.id 
             LEFT JOIN departments d ON c.department_id = d.id
             LEFT JOIN users u ON c.citizen_id = u.id
             WHERE c.complaint_no = ?", 
            [$no]
        );
    }

    public function createComplaint($no, $citizen_id, $pin, $category_id, $dept_id, $title, $desc, $priority, $province, $district, $division, $location, $lat, $lng) {
        $this->db->execute(
            "INSERT INTO complaints (complaint_no, citizen_id, anonymous_pin, category_id, department_id, title, description, priority, province, district, ds_division, location, latitude, longitude, status) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')",
            [$no, $citizen_id, $pin, $category_id, $dept_id, $title, $desc, $priority, $province, $district, $division, $location, $lat, $lng]
        );
        return $this->db->lastInsertId();
    }

    public function getComplaintsByCitizen($citizen_id) {
        return $this->db->fetchAll(
            "SELECT c.*, cat.category_name, d.department_name 
             FROM complaints c 
             LEFT JOIN categories cat ON c.category_id = cat.id 
             LEFT JOIN departments d ON c.department_id = d.id 
             WHERE c.citizen_id = ? 
             ORDER BY c.created_at DESC", 
            [$citizen_id]
        );
    }

    public function getComplaintsByDept($dept_id) {
        return $this->db->fetchAll(
            "SELECT c.*, cat.category_name, u.full_name as citizen_name, 
                    (SELECT off.full_name FROM complaint_assignments ca 
                     JOIN users off ON ca.officer_id = off.id 
                     WHERE ca.complaint_id = c.id AND ca.status = 'active' LIMIT 1) as assigned_officer
             FROM complaints c
             LEFT JOIN categories cat ON c.category_id = cat.id
             LEFT JOIN users u ON c.citizen_id = u.id
             WHERE c.department_id = ?
             ORDER BY c.created_at DESC",
            [$dept_id]
        );
    }

    public function getAssignedQueue($officer_id) {
        return $this->db->fetchAll(
            "SELECT c.*, cat.category_name, ca.assigned_date, ca.id as assignment_id
             FROM complaints c
             JOIN complaint_assignments ca ON c.id = ca.complaint_id
             LEFT JOIN categories cat ON c.category_id = cat.id
             WHERE ca.officer_id = ? AND ca.status = 'active'
             ORDER BY 
               CASE c.priority 
                 WHEN 'urgent' THEN 1 
                 WHEN 'high' THEN 2 
                 WHEN 'medium' THEN 3 
                 WHEN 'low' THEN 4 
               END ASC, 
               c.created_at ASC",
            [$officer_id]
        );
    }

    public function getRecentComplaints($limit = 5) {
        return $this->db->fetchAll(
            "SELECT c.*, cat.category_name, d.department_name 
             FROM complaints c 
             LEFT JOIN categories cat ON c.category_id = cat.id 
             LEFT JOIN departments d ON c.department_id = d.id 
             ORDER BY c.created_at DESC 
             LIMIT ?",
            [$limit]
        );
    }

    public function getSystemStats() {
        return [
            'total' => $this->db->fetchColumn("SELECT COUNT(*) FROM complaints"),
            'pending' => $this->db->fetchColumn("SELECT COUNT(*) FROM complaints WHERE status = 'pending'"),
            'active' => $this->db->fetchColumn("SELECT COUNT(*) FROM complaints WHERE status IN ('assigned', 'investigating', 'info_requested')"),
            'resolved' => $this->db->fetchColumn("SELECT COUNT(*) FROM complaints WHERE status IN ('resolved', 'closed')")
        ];
    }

    public function getDeptStats($dept_id) {
        return [
            'total' => $this->db->fetchColumn("SELECT COUNT(*) FROM complaints WHERE department_id = ?", [$dept_id]),
            'pending' => $this->db->fetchColumn("SELECT COUNT(*) FROM complaints WHERE department_id = ? AND status = 'pending'", [$dept_id]),
            'active' => $this->db->fetchColumn("SELECT COUNT(*) FROM complaints WHERE department_id = ? AND status IN ('assigned', 'investigating', 'info_requested')", [$dept_id]),
            'resolved' => $this->db->fetchColumn("SELECT COUNT(*) FROM complaints WHERE department_id = ? AND status IN ('resolved', 'closed')", [$dept_id])
        ];
    }

    public function getDistrictStats() {
        return $this->db->fetchAll("SELECT district, COUNT(*) as count FROM complaints GROUP BY district");
    }

    public function getDepartmentStats() {
        return $this->db->fetchAll(
            "SELECT d.department_name, COUNT(c.id) as count 
             FROM complaints c 
             JOIN departments d ON c.department_id = d.id 
             GROUP BY d.department_name"
        );
    }

    public function getMonthlyTrend() {
        return $this->db->fetchAll(
            "SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as count 
             FROM complaints 
             GROUP BY month 
             ORDER BY month ASC"
        );
    }

    // Attachments
    public function addAttachment($complaint_id, $filename, $filepath, $filetype) {
        return $this->db->execute(
            "INSERT INTO complaint_attachments (complaint_id, file_name, file_path, file_type) 
             VALUES (?, ?, ?, ?)",
            [$complaint_id, $filename, $filepath, $filetype]
        );
    }

    public function getAttachments($complaint_id) {
        return $this->db->fetchAll("SELECT * FROM complaint_attachments WHERE complaint_id = ? ORDER BY uploaded_at ASC", [$complaint_id]);
    }

    // Comments
    public function addComment($complaint_id, $user_id, $user_role, $comment, $is_internal) {
        return $this->db->execute(
            "INSERT INTO complaint_comments (complaint_id, user_id, user_type, comment, is_internal) 
             VALUES (?, ?, ?, ?, ?)",
            [$complaint_id, $user_id, $user_role, $comment, $is_internal]
        );
    }

    public function getComments($complaint_id, $is_staff = false) {
        $sql = "SELECT cc.*, u.full_name, u.role 
                FROM complaint_comments cc 
                LEFT JOIN users u ON cc.user_id = u.id 
                WHERE cc.complaint_id = ?";
        if (!$is_staff) {
            $sql .= " AND cc.is_internal = 0";
        }
        $sql .= " ORDER BY cc.created_at ASC";
        return $this->db->fetchAll($sql, [$complaint_id]);
    }

    // Assignments
    public function clearActiveAssignments($complaint_id) {
        return $this->db->execute("UPDATE complaint_assignments SET status = 'reassigned' WHERE complaint_id = ? AND status = 'active'", [$complaint_id]);
    }

    public function addAssignment($complaint_id, $officer_id, $assigned_by) {
        return $this->db->execute(
            "INSERT INTO complaint_assignments (complaint_id, officer_id, assigned_by, status) 
             VALUES (?, ?, ?, 'active')",
            [$complaint_id, $officer_id, $assigned_by]
        );
    }

    // Status management
    public function updateStatus($complaint_id, $status) {
        return $this->db->execute("UPDATE complaints SET status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?", [$status, $complaint_id]);
    }

    public function addStatusHistory($complaint_id, $old_status, $new_status, $changed_by, $remarks) {
        return $this->db->execute(
            "INSERT INTO complaint_status_history (complaint_id, old_status, new_status, changed_by, remarks) 
             VALUES (?, ?, ?, ?, ?)",
            [$complaint_id, $old_status, $new_status, $changed_by, $remarks]
        );
    }

    public function getStatusHistory($complaint_id) {
        return $this->db->fetchAll(
            "SELECT h.*, u.full_name, u.role 
             FROM complaint_status_history h 
             LEFT JOIN users u ON h.changed_by = u.id 
             WHERE h.complaint_id = ? 
             ORDER BY h.changed_at DESC", 
            [$complaint_id]
        );
    }

    // SLA escalation queries
    public function getUnescalatedUnresolvedComplaints() {
        return $this->db->fetchAll("SELECT * FROM complaints 
                                     WHERE escalated = 0 
                                     AND status NOT IN ('resolved', 'closed', 'rejected')");
    }

    public function setEscalated($id) {
        return $this->db->execute("UPDATE complaints SET escalated = 1, escalated_at = CURRENT_TIMESTAMP WHERE id = ?", [$id]);
    }

    /**
     * Generate sequential complaint number: GCCMS-[Year]-[Four-Digit-Seq]
     */
    public function generateComplaintNo() {
        $year = date('Y');
        $latest = $this->db->fetch("SELECT complaint_no FROM complaints WHERE complaint_no LIKE ? ORDER BY id DESC LIMIT 1", ["GCCMS-{$year}-%"]);
        
        if ($latest) {
            $parts = explode('-', $latest['complaint_no']);
            $seq = intval(end($parts));
            $next_seq = $seq + 1;
        } else {
            $next_seq = 1;
        }
        
        return sprintf("GCCMS-%s-%04d", $year, $next_seq);
    }
}
