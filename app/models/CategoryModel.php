<?php
/**
 * Government Citizen Complaint Management System (GCCMS) - Sri Lanka
 * Database Model: Categories
 */

require_once __DIR__ . '/../core/Model.php';

class CategoryModel extends Model {
    
    public function getCategories() {
        return $this->db->fetchAll("SELECT id, category_name FROM categories WHERE status = 'active' ORDER BY category_name ASC");
    }

    public function getAllCategories() {
        return $this->db->fetchAll(
            "SELECT c.*, d.department_name, 
                    (SELECT COUNT(*) FROM complaints comp WHERE comp.category_id = c.id) as complaint_count
             FROM categories c 
             LEFT JOIN departments d ON c.default_department_id = d.id 
             ORDER BY c.category_name ASC"
        );
    }

    public function checkNameExists($name) {
        return $this->db->fetchColumn("SELECT id FROM categories WHERE category_name = ?", [$name]);
    }

    public function createCategory($name, $desc, $default_dept) {
        return $this->db->execute(
            "INSERT INTO categories (category_name, description, default_department_id, status) VALUES (?, ?, ?, 'active')",
            [$name, $desc, $default_dept]
        );
    }
}
