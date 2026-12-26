<?php
/**
 * Session Test for Admin Handler
 */

// Start session
session_start();

// Set response headers
header('Content-Type: application/json');

// Debug session state
$sessionDebug = [
    'session_id' => session_id(),
    'session_status' => session_status(),
    'admin_logged_in' => $_SESSION['admin_logged_in'] ?? 'not_set',
    'admin_username' => $_SESSION['admin_username'] ?? 'not_set',
    'all_session_data' => $_SESSION,
    'cookies' => $_COOKIE
];

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode([
        'success' => false, 
        'message' => 'Unauthorized access',
        'debug' => $sessionDebug
    ]);
    exit;
}

echo json_encode([
    'success' => true, 
    'message' => 'Session is valid',
    'debug' => $sessionDebug
]);
?>
