<?php
/**
 * Admin Handler
 * Handles admin actions like password change
 */

// Start session first
session_start();

// Debug session state (remove in production)
$debug = [
    'session_id' => session_id(),
    'session_status' => session_status(),
    'admin_logged_in' => $_SESSION['admin_logged_in'] ?? 'not_set',
    'admin_username' => $_SESSION['admin_username'] ?? 'not_set'
];

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false, 
        'message' => 'Unauthorized access',
        'debug' => $debug
    ]);
    exit;
}

// Define access constant for config file
define('ADMIN_ACCESS', true);

// Include configuration file
require_once 'config/db.php';

// Set response headers
header('Content-Type: application/json');

// Initialize response array
$response = [
    'success' => false,
    'message' => '',
    'data' => null
];

try {
    // Get action from request
    $action = $_POST['action'] ?? '';

    switch ($action) {
        case 'change_password':
            handlePasswordChange();
            break;
        
        case 'update_settings':
            handleSettingsUpdate();
            break;
        
        case 'update_status':
            handleStatusUpdate();
            break;
        
        case 'get_consultation_details':
            handleGetConsultationDetails();
            break;
        
        default:
            $response['message'] = 'Invalid action';
    }

} catch (Exception $e) {
    $response['message'] = 'Error: ' . $e->getMessage();
    logActivity('Admin Handler Error', $e->getMessage());
}

// Send JSON response
echo json_encode($response);

/**
 * Handle password change
 */
function handlePasswordChange() {
    global $response;
    
    $currentPassword = sanitizeInput($_POST['current_password'] ?? '');
    $newPassword = sanitizeInput($_POST['new_password'] ?? '');
    
    // Validate inputs
    if (empty($currentPassword) || empty($newPassword)) {
        $response['message'] = 'Current password and new password are required';
        return;
    }
    
    // Validate new password
    if (strlen($newPassword) < 8) {
        $response['message'] = 'Password must be at least 8 characters long';
        return;
    }
    
    if (!preg_match('/[A-Z]/', $newPassword) || !preg_match('/[a-z]/', $newPassword) || !preg_match('/\d/', $newPassword)) {
        $response['message'] = 'Password must contain at least one uppercase letter, one lowercase letter, and one number';
        return;
    }
    
    try {
        $pdo = getDatabaseConnection();
        
        // Get current user data
        $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ?");
        $stmt->execute([$_SESSION['admin_username']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$user) {
            $response['message'] = 'User not found';
            return;
        }
        
        // Verify the current password against its stored hash.
        if (!password_verify($currentPassword, $user['password'])) {
            $response['message'] = 'Current password is incorrect';
            return;
        }
        
        // Hash the new password
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        
        // Update password in database
        $stmt = $pdo->prepare("UPDATE admin_users SET password = ?, updated_at = NOW() WHERE username = ?");
        $result = $stmt->execute([$hashedPassword, $_SESSION['admin_username']]);
        
        if ($result) {
            // Log the password change
            logActivity('Password Changed', 'User: ' . $_SESSION['admin_username']);
            
            $response['success'] = true;
            $response['message'] = 'Password changed successfully';
        } else {
            $response['message'] = 'Failed to update password';
        }
        
    } catch (Exception $e) {
        throw $e;
    }
}

/**
 * Handle settings update
 */
function handleSettingsUpdate() {
    global $response;
    
    // Get settings from POST data
    $emailNotifications = $_POST['email_notifications'] ?? 'off';
    $theme = sanitizeInput($_POST['theme'] ?? 'light');
    $language = sanitizeInput($_POST['language'] ?? 'english');
    
    // Validate settings
    $allowedThemes = ['light', 'dark'];
    $allowedLanguages = ['english'];
    
    if (!in_array($theme, $allowedThemes) || !in_array($language, $allowedLanguages)) {
        $response['message'] = 'Invalid settings values';
        return;
    }
    
    try {
        $pdo = getDatabaseConnection();
        
        // Update settings in database
        $stmt = $pdo->prepare("UPDATE admin_users SET email_notifications = ?, theme = ?, language = ?, updated_at = NOW() WHERE username = ?");
        $result = $stmt->execute([
            $emailNotifications === 'on' ? 1 : 0,
            $theme,
            $language,
            $_SESSION['admin_username']
        ]);
        
        if ($result) {
            // Log settings update
            logActivity('Settings Updated', 'Theme: ' . $theme . ', Language: ' . $language);
            
            $response['success'] = true;
            $response['message'] = 'Settings updated successfully';
            $response['data'] = [
                'email_notifications' => $emailNotifications,
                'theme' => $theme,
                'language' => $language
            ];
        } else {
            $response['message'] = 'Failed to update settings';
        }
        
    } catch (Exception $e) {
        throw $e;
    }
}

/**
 * Handle status update for consultation requests
 */
function handleStatusUpdate() {
    global $response;
    
    $id = sanitizeInput($_POST['id'] ?? '');
    $status = sanitizeInput($_POST['status'] ?? '');
    
    // Validate inputs
    if (empty($id) || empty($status)) {
        $response['message'] = 'ID and status are required';
        return;
    }
    
    $allowedStatuses = ['new', 'contacted', 'quoted', 'completed'];
    if (!in_array($status, $allowedStatuses)) {
        $response['message'] = 'Invalid status';
        return;
    }
    
    try {
        $pdo = getDatabaseConnection();
        
        // Update status in database
        $stmt = $pdo->prepare("UPDATE consultation_requests SET status = ? WHERE id = ?");
        $result = $stmt->execute([$status, $id]);
        
        if ($result) {
            // Log status update
            logActivity('Status Updated', "Consultation ID: $id, New Status: $status");
            
            $response['success'] = true;
            $response['message'] = 'Status updated successfully';
        } else {
            $response['message'] = 'Failed to update status';
        }
        
    } catch (Exception $e) {
        $response['message'] = 'Database error: ' . $e->getMessage();
    }
}

/**
 * Handle getting consultation details
 */
function handleGetConsultationDetails() {
    global $response;
    
    $id = sanitizeInput($_POST['id'] ?? '');
    
    if (empty($id)) {
        $response['message'] = 'ID is required';
        return;
    }
    
    try {
        $pdo = getDatabaseConnection();
        
        // Get consultation details
        $stmt = $pdo->prepare("SELECT * FROM consultation_requests WHERE id = ?");
        $stmt->execute([$id]);
        $consultation = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($consultation) {
            $response['success'] = true;
            $response['message'] = 'Consultation details retrieved successfully';
            $response['data'] = $consultation;
        } else {
            $response['message'] = 'Consultation request not found';
        }
        
    } catch (Exception $e) {
        $response['message'] = 'Database error: ' . $e->getMessage();
    }
}
?>
