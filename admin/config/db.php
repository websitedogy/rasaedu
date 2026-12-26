<?php
/**
 * RASA Admin Configuration File
 * Contains all database and system configuration
 */

// Prevent direct access
if (!defined('ADMIN_ACCESS')) {
    header('Location: index.php');
    exit;
}

// Database Configuration (local XAMPP vs live Hostinger)
require_once dirname(__DIR__, 2) . '/config/credentials.php';
define('DB_CHARSET', 'utf8mb4');

// Application Configuration
define('APP_NAME', 'RASA Admin');
define('APP_VERSION', '1.0.0');
define('ADMIN_EMAIL', 'contact@rasa-academic.in');

// Session Configuration
define('SESSION_LIFETIME', 86400); // 24 hours in seconds
define('SESSION_NAME', 'rasa_admin_session');

// File Upload Configuration
define('UPLOAD_DIR', '../uploads/');
define('MAX_FILE_SIZE', 10 * 1024 * 1024); // 10MB
define('ALLOWED_EXTENSIONS', ['pdf', 'docx', 'doc', 'txt']);

// Pagination Configuration
define('ITEMS_PER_PAGE', 20);

// Email Configuration
define('SMTP_HOST', 'localhost');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', getenv('RASA_SMTP_USERNAME') ?: '');
define('SMTP_PASSWORD', getenv('RASA_SMTP_PASSWORD') ?: '');
define('SMTP_FROM_EMAIL', 'contact@rasa-academic.in');
define('SMTP_FROM_NAME', 'RASA Academic Support');

// Security Configuration
define('HASH_ALGO', PASSWORD_DEFAULT);
define('MIN_PASSWORD_LENGTH', 8);
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_TIME', 900); // 15 minutes

// API Configuration
define('API_VERSION', 'v1');
define('API_TIMEOUT', 30);

// Debug Configuration
define('DEBUG_MODE', false);
define('ERROR_LOG_FILE', '../logs/admin_errors.log');

// Date/Time Configuration
define('DATE_FORMAT', 'Y-m-d H:i:s');
define('TIMEZONE', 'Asia/Kolkata');

// Set timezone
date_default_timezone_set(TIMEZONE);

// Error Reporting
if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    ini_set('error_log', ERROR_LOG_FILE);
}

// Session Configuration
ini_set('session.cookie_lifetime', SESSION_LIFETIME);
ini_set('session.gc_maxlifetime', SESSION_LIFETIME);
ini_set('session.name', SESSION_NAME);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', isset($_SERVER['HTTPS']));

// Database Connection Helper
function getDatabaseConnection() {
    try {
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET,
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_PERSISTENT => true
            ]
        );
        return $pdo;
    } catch (PDOException $e) {
        if (DEBUG_MODE) {
            die('Database connection failed: ' . $e->getMessage());
        } else {
            error_log('Database connection failed: ' . $e->getMessage());
            die('Database connection error. Please try again later.');
        }
    }
}

// Email Helper Function
function sendEmail($to, $subject, $message, $from = null) {
    $headers = [];
    $headers[] = 'From: ' . ($from ?: SMTP_FROM_EMAIL);
    $headers[] = 'Reply-To: ' . SMTP_FROM_EMAIL;
    $headers[] = 'X-Mailer: PHP/' . phpversion();
    $headers[] = 'Content-Type: text/html; charset=UTF-8';
    
    return mail($to, $subject, $message, implode("\r\n", $headers));
}

// File Upload Helper
function handleFileUpload($fileInputName, $allowedTypes = null) {
    if (!isset($_FILES[$fileInputName]) || $_FILES[$fileInputName]['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'No file uploaded or upload error'];
    }
    
    $file = $_FILES[$fileInputName];
    $fileName = $file['name'];
    $fileSize = $file['size'];
    $fileTmpName = $file['tmp_name'];
    $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    
    // Check file size
    if ($fileSize > MAX_FILE_SIZE) {
        return ['success' => false, 'message' => 'File size exceeds maximum limit'];
    }
    
    // Check file extension
    $allowedTypes = $allowedTypes ?: ALLOWED_EXTENSIONS;
    if (!in_array($fileType, $allowedTypes)) {
        return ['success' => false, 'message' => 'File type not allowed'];
    }
    
    // Generate unique filename
    $newFileName = uniqid('upload_', true) . '.' . $fileType;
    $uploadPath = UPLOAD_DIR . $newFileName;
    
    // Create upload directory if it doesn't exist
    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }
    
    // Move uploaded file
    if (move_uploaded_file($fileTmpName, $uploadPath)) {
        return ['success' => true, 'filename' => $newFileName, 'original_name' => $fileName];
    } else {
        return ['success' => false, 'message' => 'Failed to move uploaded file'];
    }
}

// Security Helper Functions
function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Logging Helper
function logActivity($action, $details = '') {
    $logEntry = date(DATE_FORMAT) . " - " . $_SESSION['admin_username'] . " - " . $action;
    if ($details) {
        $logEntry .= " - " . $details;
    }
    $logEntry .= "\n";
    
    $logFile = '../logs/admin_activity.log';
    $logDir = dirname($logFile);
    
    if (!is_dir($logDir)) {
        mkdir($logDir, 0755, true);
    }
    
    file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
}

// Pagination Helper
function getPaginationData($totalItems, $currentPage = 1, $itemsPerPage = null) {
    $itemsPerPage = $itemsPerPage ?: ITEMS_PER_PAGE;
    $totalPages = ceil($totalItems / $itemsPerPage);
    $currentPage = max(1, min($currentPage, $totalPages));
    $offset = ($currentPage - 1) * $itemsPerPage;
    
    return [
        'current_page' => $currentPage,
        'total_pages' => $totalPages,
        'items_per_page' => $itemsPerPage,
        'offset' => $offset,
        'total_items' => $totalItems
    ];
}

// Status Helper
function getStatusBadgeClass($status) {
    $statusClasses = [
        'new' => 'status-new',
        'contacted' => 'status-contacted',
        'quoted' => 'status-quoted',
        'completed' => 'status-completed',
        'pending' => 'status-new',
        'approved' => 'status-completed',
        'rejected' => 'status-contacted'
    ];
    
    return $statusClasses[$status] ?? 'status-new';
}

// Date Helper
function formatDateTime($datetime, $format = null) {
    $format = $format ?: 'M j, Y H:i';
    $date = new DateTime($datetime);
    return $date->format($format);
}

// Initialize session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
