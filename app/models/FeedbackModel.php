<?php
/**
 * Government Citizen Complaint Management System (GCCMS) - Sri Lanka
 * Database Model: Feedback
 */

require_once __DIR__ . '/../core/Model.php';

class FeedbackModel extends Model {
    
    public function submitFeedback($complaint_id, $rating, $feedback) {
        return $this->db->execute(
            "INSERT INTO feedback (complaint_id, rating, feedback) VALUES (?, ?, ?)",
            [$complaint_id, $rating, $feedback]
        );
    }
}
