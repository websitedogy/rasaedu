<?php
/**
 * Admin Logout Handler
 * Centralized logout functionality for all admin pages
 */

// Start session
session_start();

// Log the logout activity if database connection is available
if (function_exists('logActivity')) {
    logActivity('Logout');
}

// Destroy session
session_destroy();

// Redirect to admin login page
header('Location: index.php');
exit;
?>
