<?php
/**
 * Government Citizen Complaint Management System (GCCMS) - Sri Lanka
 * MVC Application Configuration File
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set timezone to Sri Lanka
date_default_timezone_set('Asia/Colombo');

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'complain');
define('DB_USER', 'root');
define('DB_PASS', '');

// Application URLs and Paths
define('BASE_URL', '/complain/');
define('UPLOAD_DIR', __DIR__ . '/../../uploads/');
define('UPLOAD_URL', '/complain/uploads/');

// Create uploads directory if it doesn't exist
if (!file_exists(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0777, true);
}

// CSRF Protection Token Initialization
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Function to verify CSRF token
function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Helper to check CSRF token in POST requests
function check_csrf() {
    $token = $_POST['csrf_token'] ?? '';
    if (!verify_csrf_token($token)) {
        die("CSRF Token validation failed. Security block.");
    }
}

// Sri Lankan geographic structure
define('PROVINCES_DISTRICTS', [
    'Western' => ['Colombo', 'Gampaha', 'Kalutara'],
    'Central' => ['Kandy', 'Matale', 'Nuwara Eliya'],
    'Southern' => ['Galle', 'Matara', 'Hambantota'],
    'Northern' => ['Jaffna', 'Kilinochchi', 'Mannar', 'Vavuniya', 'Mullaitivu'],
    'Eastern' => ['Trincomalee', 'Batticaloa', 'Ampara'],
    'North Western' => ['Kurunegala', 'Puttalam'],
    'North Central' => ['Anuradhapura', 'Polonnaruwa'],
    'Uva' => ['Badulla', 'Moneragala'],
    'Sabaragamuwa' => ['Ratnapura', 'Kegalle']
]);

define('DISTRICT_DIVISIONS', [
    'Colombo' => ['Colombo', 'Thimbirigasyaya', 'Kaduwela', 'Kolonnawa', 'Dehiwala', 'Moratuwa', 'Maharagama', 'Sri Jayawardanapura Kotte'],
    'Gampaha' => ['Negombo', 'Wattala', 'Kelaniya', 'Ja-Ela', 'Gampaha', 'Minuwangoda', 'Mirigama', 'Attanagalla'],
    'Kalutara' => ['Kalutara', 'Panadura', 'Horana', 'Beruwala', 'Matugama', 'Bandaragama'],
    'Kandy' => ['Kandy Four Gravets', 'Harispattuwa', 'Kundasale', 'Gampola', 'Yatinuwara', 'Udunuwara'],
    'Matale' => ['Matale', 'Dambulla', 'Galewela', 'Rattota'],
    'Nuwara Eliya' => ['Nuwara Eliya', 'Kotmale', 'Ambagamuwa', 'Walapane'],
    'Galle' => ['Galle Four Gravets', 'Kadawatara', 'Karandeniya', 'Ambalangoda', 'Hikkaduwa', 'Elpitiya', 'Habaraduwa'],
    'Matara' => ['Matara Four Gravets', 'Weligama', 'Akuressa', 'Devinuwara', 'Dickwella'],
    'Hambantota' => ['Hambantota', 'Tangalle', 'Beliatta', 'Ambalantota', 'Tissamaharama']
]);

/**
 * Global helper to sanitize strings for HTML output (prevents XSS)
 * 
 * @param mixed $data The input data to sanitize
 * @return string The sanitized string
 */
function sanitize($data) {
    if ($data === null) {
        return '';
    }
    return htmlspecialchars(trim((string)$data), ENT_QUOTES, 'UTF-8');
}

/**
 * Helper to get the CSS class for complaint status badges
 */
function get_status_class($status) {
    $status = strtolower(trim((string)$status));
    $map = [
        'pending' => 'status-pending',
        'assigned' => 'status-assigned',
        'investigating' => 'status-investigating',
        'info_requested' => 'status-info-requested',
        'resolved' => 'status-resolved',
        'closed' => 'status-closed',
        'rejected' => 'status-rejected'
    ];
    return $map[$status] ?? 'status-pending';
}

/**
 * Helper to get user-friendly label for complaint status
 */
function get_status_text($status) {
    $status = strtolower(trim((string)$status));
    $map = [
        'pending' => 'Pending Review',
        'assigned' => 'Assigned',
        'investigating' => 'Under Investigation',
        'info_requested' => 'Info Requested',
        'resolved' => 'Resolved',
        'closed' => 'Closed',
        'rejected' => 'Rejected'
    ];
    return $map[$status] ?? ucfirst($status);
}

/**
 * Helper to get the CSS class for priority level badges
 */
function get_priority_class($priority) {
    $priority = strtolower(trim((string)$priority));
    $map = [
        'low' => 'priority-low',
        'medium' => 'priority-medium',
        'high' => 'priority-high',
        'urgent' => 'priority-urgent'
    ];
    return $map[$priority] ?? 'priority-medium';
}

// Language initialization
if (empty($_SESSION['lang'])) {
    $_SESSION['lang'] = 'en';
}

// Load translations dictionary
require_once __DIR__ . '/lang.php';

/**
 * Global helper to translate strings with formatting support
 * 
 * @param string $key The translation dictionary key
 * @param mixed ...$args Formatting arguments if any
 * @return string The translated string
 */
function __($key, ...$args) {
    global $lang_dict;
    $lang = $_SESSION['lang'] ?? 'en';
    $text = $lang_dict[$lang][$key] ?? $lang_dict['en'][$key] ?? $key;
    if (!empty($args)) {
        return vsprintf($text, $args);
    }
    return $text;
}



