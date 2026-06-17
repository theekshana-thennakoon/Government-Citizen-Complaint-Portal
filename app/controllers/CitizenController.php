<?php
/**
 * Government Citizen Complaint Management System (GCCMS) - Sri Lanka
 * MVC Controller: Citizen Dashboard
 */

require_once __DIR__ . '/../core/Controller.php';

class CitizenController extends Controller {
    
    public function dashboard() {
        // Enforce citizen login
        $this->requireRole(['citizen']);

        $complaintModel = $this->model('ComplaintModel');
        $citizen_id = $_SESSION['user_id'];

        // Get citizen specific stats
        $stats = $complaintModel->getDeptStats(null); // Just utility template, let's write citizen queries
        
        $db = Database::getInstance();
        $total = $db->fetchColumn("SELECT COUNT(*) FROM complaints WHERE citizen_id = ?", [$citizen_id]);
        $pending = $db->fetchColumn("SELECT COUNT(*) FROM complaints WHERE citizen_id = ? AND status = 'pending'", [$citizen_id]);
        $resolved = $db->fetchColumn("SELECT COUNT(*) FROM complaints WHERE citizen_id = ? AND status = 'resolved'", [$citizen_id]);
        $closed = $db->fetchColumn("SELECT COUNT(*) FROM complaints WHERE citizen_id = ? AND status = 'closed'", [$citizen_id]);
        
        $complaints = $complaintModel->getComplaintsByCitizen($citizen_id);

        $this->view('citizen/dashboard', [
            'total' => $total,
            'pending' => $pending,
            'resolved' => $resolved,
            'closed' => $closed,
            'complaints' => $complaints
        ]);
    }
}
