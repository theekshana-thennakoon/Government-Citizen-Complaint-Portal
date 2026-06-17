<?php
/**
 * Government Citizen Complaint Management System (GCCMS) - Sri Lanka
 * Database Model: Users
 */

require_once __DIR__ . '/../core/Model.php';

class UserModel extends Model {
    
    public function getUserById($id) {
        return $this->db->fetch(
            "SELECT u.*, d.department_name 
             FROM users u 
             LEFT JOIN departments d ON u.department_id = d.id 
             WHERE u.id = ?", 
            [$id]
        );
    }

    public function getUserByEmail($email) {
        return $this->db->fetch("SELECT * FROM users WHERE email = ? AND status = 'active'", [$email]);
    }

    public function registerUser($nic, $full_name, $email, $mobile, $address, $province, $district, $ds_division, $password_hash) {
        $this->db->execute(
            "INSERT INTO users (nic, full_name, email, mobile, address, province, district, ds_division, password, role, status) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'citizen', 'active')",
            [$nic, $full_name, $email, $mobile, $address, $province, $district, $ds_division, $password_hash]
        );
        return $this->db->lastInsertId();
    }

    public function createStaffUser($nic, $full_name, $email, $mobile, $password_hash, $role, $department_id) {
        $this->db->execute(
            "INSERT INTO users (nic, full_name, email, mobile, password, role, department_id, status) 
             VALUES (?, ?, ?, ?, ?, ?, ?, 'active')",
            [$nic, $full_name, $email, $mobile, $password_hash, $role, $department_id]
        );
        return $this->db->lastInsertId();
    }

    public function getStaffUsers() {
        return $this->db->fetchAll(
            "SELECT u.*, d.department_name 
             FROM users u 
             LEFT JOIN departments d ON u.department_id = d.id 
             WHERE u.role IN ('admin', 'dept_head', 'officer') 
             ORDER BY u.role, u.full_name ASC"
        );
    }

    public function toggleStatus($id, $new_status) {
        return $this->db->execute("UPDATE users SET status = ? WHERE id = ?", [$new_status, $id]);
    }

    public function getOfficersByDept($dept_id) {
        return $this->db->fetchAll("SELECT id, full_name FROM users WHERE role = 'officer' AND department_id = ? AND status = 'active' ORDER BY full_name ASC", [$dept_id]);
    }

    public function getOfficerWorkload($dept_id) {
        return $this->db->fetchAll(
            "SELECT u.full_name, u.email,
                    (SELECT COUNT(*) FROM complaint_assignments ca WHERE ca.officer_id = u.id AND ca.status = 'active') as active_count,
                    (SELECT COUNT(DISTINCT ca.complaint_id) FROM complaint_assignments ca 
                     JOIN complaints comp ON ca.complaint_id = comp.id 
                     WHERE ca.officer_id = u.id AND comp.status IN ('resolved', 'closed')) as resolved_count
             FROM users u
             WHERE u.role = 'officer' AND u.department_id = ? AND u.status = 'active'",
            [$dept_id]
        );
    }

    public function getOfficersByDeptAll($dept_id) {
        return $this->db->fetchAll(
            "SELECT * FROM users 
             WHERE role = 'officer' AND department_id = ? 
             ORDER BY full_name ASC", 
            [$dept_id]
        );
    }
}
