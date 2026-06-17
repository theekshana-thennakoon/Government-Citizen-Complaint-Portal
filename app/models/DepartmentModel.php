<?php
/**
 * Government Citizen Complaint Management System (GCCMS) - Sri Lanka
 * Database Model: Departments
 */

require_once __DIR__ . '/../core/Model.php';

class DepartmentModel extends Model {
    
    public function getDepartments() {
        return $this->db->fetchAll("SELECT id, department_name FROM departments WHERE status = 'active' ORDER BY department_name ASC");
    }

    public function getAllDepartments() {
        return $this->db->fetchAll(
            "SELECT d.*, 
                    (SELECT COUNT(*) FROM users u WHERE u.department_id = d.id AND u.role = 'officer') as officer_count,
                    (SELECT COUNT(*) FROM complaints c WHERE c.department_id = d.id) as complaint_count
             FROM departments d 
             ORDER BY d.department_name ASC"
        );
    }

    public function getDepartmentName($id) {
        return $this->db->fetchColumn("SELECT department_name FROM departments WHERE id = ?", [$id]);
    }

    public function checkNameExists($name) {
        return $this->db->fetchColumn("SELECT id FROM departments WHERE department_name = ?", [$name]);
    }

    public function createDepartment($name, $desc) {
        return $this->db->execute("INSERT INTO departments (department_name, description, status) VALUES (?, ?, 'active')", [$name, $desc]);
    }
}
