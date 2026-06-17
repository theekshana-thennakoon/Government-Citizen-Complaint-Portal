<?php
/**
 * Government Citizen Complaint Management System (GCCMS) - Sri Lanka
 * Core Library: Base Model
 */

class Model {
    protected $db;

    public function __construct() {
        // Retrieve singleton database helper
        $this->db = Database::getInstance();
    }
}
