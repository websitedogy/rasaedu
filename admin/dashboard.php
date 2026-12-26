<?php
/**
 * RASA Admin Dashboard - Responsive Version
 */

// Start session first
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

// Define access constant for config file
define('ADMIN_ACCESS', true);

// Include configuration file
require_once 'config/db.php';

// Handle logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    logActivity('Logout');
    session_destroy();
    header('Location: index.php');
    exit;
}

// Handle announcement upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_announcement') {
    try {
        $pdo = getDatabaseConnection();
        
        // Create announcements table if it doesn't exist
        $createTableSQL = "
            CREATE TABLE IF NOT EXISTS announcements (
                id INT AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(255) NOT NULL,
                pdf_path VARCHAR(255) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )
        ";
        $pdo->exec($createTableSQL);
        
        $title = trim($_POST['title']);
        
        // Handle PDF upload
        if (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['pdf_file'];
            $allowedTypes = ['application/pdf'];
            $maxSize = 5 * 1024 * 1024; // 5MB
            
            // Validate file type
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);
            
            if (!in_array($mimeType, $allowedTypes)) {
                throw new Exception('Only PDF files are allowed');
            }
            
            if ($file['size'] > $maxSize) {
                throw new Exception('File size must be less than 5MB');
            }
            
            // Create upload directory if it doesn't exist
            $uploadDir = '../uploads/announcements/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            // Generate unique filename
            $filename = 'announcement_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $file['name']);
            $uploadPath = $uploadDir . $filename;
            
            if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                // Insert into database
                $stmt = $pdo->prepare("INSERT INTO announcements (title, pdf_path) VALUES (?, ?)");
                $stmt->execute([$title, $filename]);
                
                $message = 'Announcement uploaded successfully!';
                logActivity('Announcement Added', "Title: $title, File: $filename");
            } else {
                throw new Exception('Failed to upload file');
            }
        } else {
            throw new Exception('Please select a PDF file to upload');
        }
        
    } catch (Exception $e) {
        $message = 'Error uploading announcement: ' . $e->getMessage();
        logActivity('Announcement Upload Error', $e->getMessage());
    }
}

// Handle announcement deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_announcement') {
    try {
        $pdo = getDatabaseConnection();
        $id = (int)$_POST['id'];
        
        // Get announcement details before deletion
        $stmt = $pdo->prepare("SELECT * FROM announcements WHERE id = ?");
        $stmt->execute([$id]);
        $announcement = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($announcement) {
            // Delete file from server
            $filePath = '../uploads/announcements/' . $announcement['pdf_path'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            
            // Delete from database
            $stmt = $pdo->prepare("DELETE FROM announcements WHERE id = ?");
            $stmt->execute([$id]);
            
            $message = 'Announcement deleted successfully!';
            logActivity('Announcement Deleted', "ID: $id, Title: {$announcement['title']}");
        } else {
            throw new Exception('Announcement not found');
        }
        
    } catch (Exception $e) {
        $message = 'Error deleting announcement: ' . $e->getMessage();
        logActivity('Announcement Deletion Error', $e->getMessage());
    }
}

// Fetch existing announcements count
$announcements_count = 0;
try {
    $pdo = getDatabaseConnection();
    
    // Create announcements table if it doesn't exist
    $createTableSQL = "
        CREATE TABLE IF NOT EXISTS announcements (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            pdf_path VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )
    ";
    $pdo->exec($createTableSQL);
    
    // Count announcements
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM announcements");
    $stmt->execute();
    $announcements_count = $stmt->fetchColumn();
    
} catch (Exception $e) {
    logActivity('Database Error', $e->getMessage());
}

// Fetch statistics for dashboard
try {
    $pdo = getDatabaseConnection();
    
    // Initialize counters
    $contact_submissions_count = 0;
    $consultation_requests_count = 0;
    
    // Check if contact_submissions table exists and count
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM contact_submissions");
        $stmt->execute();
        $contact_submissions_count = $stmt->fetchColumn();
    } catch (Exception $e) {
        // Table doesn't exist, count stays 0
        $contact_submissions_count = 0;
    }
    
    // Count consultation requests
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM consultation_requests");
    $stmt->execute();
    $consultation_requests_count = $stmt->fetchColumn();
    
} catch (Exception $e) {
    $contact_submissions_count = 0;
    $consultation_requests_count = 0;
    $message = 'Database error: ' . $e->getMessage();
    logActivity('Database Error', $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Overview - RASA Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="includes/admin_styles.css">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <main class="main-content">
        <?php include 'includes/header.php'; ?>
    
        <div class="container">
            <?php if (isset($message) && $message): ?>
                <div class="message"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            
            <div class="stats-grid">
                <a href="contact_submissions.php" class="stat-card-link">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-number"><?php echo $contact_submissions_count; ?></div>
                            <div class="stat-label">Contact Submissions</div>
                        </div>
                    </div>
                </a>
                <a href="consultation_requests.php" class="stat-card-link">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-number"><?php echo $consultation_requests_count; ?></div>
                            <div class="stat-label">Consultation Requests</div>
                        </div>
                    </div>
                </a>
                <a href="announcements.php" class="stat-card-link">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-bullhorn"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-number"><?php echo $announcements_count; ?></div>
                            <div class="stat-label">Announcements</div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </main>
    
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            sidebar.classList.toggle('open');
            overlay.classList.toggle('show');
            
            // Prevent body scroll when sidebar is open on mobile
            if (window.innerWidth <= 768) {
                document.body.style.overflow = sidebar.classList.contains('open') ? 'hidden' : '';
            }
        }
        
        function closeSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            sidebar.classList.remove('open');
            overlay.classList.remove('show');
            document.body.style.overflow = '';
        }
        
        // Profile Dropdown Functions
        function toggleProfileDropdown() {
            const dropdown = document.getElementById('profileDropdown');
            const trigger = document.querySelector('.profile-trigger');
            
            dropdown.classList.toggle('show');
            trigger.classList.toggle('active');
            
            // Close dropdown when clicking outside
            if (dropdown.classList.contains('show')) {
                setTimeout(() => {
                    document.addEventListener('click', closeProfileDropdown);
                }, 100);
            }
        }
        
        function closeProfileDropdown(event) {
            const dropdown = document.getElementById('profileDropdown');
            const trigger = document.querySelector('.profile-trigger');
            
            if (!dropdown.contains(event.target) && !trigger.contains(event.target)) {
                dropdown.classList.remove('show');
                trigger.classList.remove('active');
                document.removeEventListener('click', closeProfileDropdown);
            }
        }
        
        // Modal Functions
        function openChangePasswordModal() {
            document.getElementById('changePasswordModal').classList.add('show');
            document.body.style.overflow = 'hidden';
            closeProfileDropdown();
        }
        
        function closeChangePasswordModal() {
            document.getElementById('changePasswordModal').classList.remove('show');
            document.body.style.overflow = '';
            // Reset form
            document.getElementById('changePasswordForm').reset();
        }
        
        function openSettingsModal() {
            document.getElementById('settingsModal').classList.add('show');
            document.body.style.overflow = 'hidden';
            closeProfileDropdown();
        }
        
        function closeSettingsModal() {
            document.getElementById('settingsModal').classList.remove('show');
            document.body.style.overflow = '';
        }
        
        function handleSettingsUpdate(event) {
            event.preventDefault();
            
            const formData = new FormData(document.getElementById('settingsForm'));
            formData.append('action', 'update_settings');
            
            // Handle checkbox
            const emailNotifications = document.querySelector('input[name="email_notifications"]');
            formData.set('email_notifications', emailNotifications.checked ? 'on' : 'off');
            
            // Get theme selection
            const selectedTheme = document.querySelector('select[name="theme"]').value;
            
            fetch('admin_handler.php', {
                method: 'POST',
                body: formData,
                credentials: 'same-origin'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Apply theme immediately
                    applyTheme(selectedTheme);
                    
                    alert('Settings saved successfully!');
                    closeSettingsModal();
                } else {
                    if (data.debug) {
                        console.error('Debug info:', data.debug);
                        alert('Error: ' + data.message + '\n\nDebug info: ' + JSON.stringify(data.debug, null, 2));
                    } else {
                        alert(data.message || 'Failed to save settings. Please try again.');
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while saving settings. Please try again.\n\nError: ' + error.message);
            });
        }
        
        // Theme switching functionality
        function applyTheme(theme) {
            const root = document.documentElement;
            
            if (theme === 'dark') {
                root.classList.add('dark-theme');
                // Update CSS variables for dark theme
                root.style.setProperty('--navy', '#1a1a2e');
                root.style.setProperty('--gold', '#f39c12');
                root.style.setProperty('--gold-l', '#f1c40f');
                root.style.setProperty('--white', '#f0f0f0');
                root.style.setProperty('--light', '#2d2d44');
                root.style.setProperty('--mid', '#b0b0b0');
                root.style.setProperty('--border', '#404040');
                root.style.setProperty('--cream', '#1a1a2e');
                root.style.setProperty('--off', '#2d2d44');
                root.style.setProperty('--dark', '#f0f0f0');
            } else {
                root.classList.remove('dark-theme');
                // Reset to light theme variables
                root.style.setProperty('--navy', '#0d1f3c');
                root.style.setProperty('--gold', '#c8982a');
                root.style.setProperty('--gold-l', '#e8bb5a');
                root.style.setProperty('--white', '#ffffff');
                root.style.setProperty('--light', '#f8f9fa');
                root.style.setProperty('--mid', '#6c757d');
                root.style.setProperty('--border', '#e9ecef');
                root.style.setProperty('--cream', '#faf7f2');
                root.style.setProperty('--off', '#f0ebe1');
                root.style.setProperty('--dark', '#07121f');
            }
            
            // Save theme preference to localStorage
            localStorage.setItem('admin-theme', theme);
        }
        
        // Load saved theme on page load
        function loadSavedTheme() {
            const savedTheme = localStorage.getItem('admin-theme') || 'light';
            const themeSelect = document.querySelector('select[name="theme"]');
            if (themeSelect) {
                themeSelect.value = savedTheme;
            }
            applyTheme(savedTheme);
        }
        
        // Initialize theme on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadSavedTheme();
        });
        
        function handlePasswordChange(event) {
            event.preventDefault();
            
            const currentPassword = document.getElementById('currentPassword').value;
            const newPassword = document.getElementById('newPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            
            // Validate passwords
            if (newPassword !== confirmPassword) {
                alert('New passwords do not match!');
                return;
            }
            
            if (newPassword.length < 8) {
                alert('Password must be at least 8 characters long!');
                return;
            }
            
            // Password strength validation
            const hasUpperCase = /[A-Z]/.test(newPassword);
            const hasLowerCase = /[a-z]/.test(newPassword);
            const hasNumber = /\d/.test(newPassword);
            
            if (!hasUpperCase || !hasLowerCase || !hasNumber) {
                alert('Password must contain at least one uppercase letter, one lowercase letter, and one number!');
                return;
            }
            
            // Send password change request to server
            const formData = new FormData();
            formData.append('action', 'change_password');
            formData.append('current_password', currentPassword);
            formData.append('new_password', newPassword);
            
            console.log('Sending password change request...');
            console.log('Session ID:', document.cookie.match(/PHPSESSID=([^;]+)/)?.[1]);
            
            fetch('admin_handler.php', {
                method: 'POST',
                body: formData,
                credentials: 'same-origin' // Include cookies
            })
            .then(response => {
                console.log('Response status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('Response data:', data);
                if (data.success) {
                    alert('Password changed successfully! You will be redirected to login page.');
                    closeChangePasswordModal();
                    // Redirect to login page after successful password change
                    setTimeout(() => {
                        window.location.href = 'index.php';
                    }, 1500);
                } else {
                    if (data.debug) {
                        console.error('Debug info:', data.debug);
                        alert('Error: ' + data.message + '\n\nDebug info: ' + JSON.stringify(data.debug, null, 2));
                    } else {
                        alert(data.message || 'Failed to change password. Please try again.');
                    }
                }
            })
            .catch(error => {
                console.error('Fetch error:', error);
                alert('An error occurred while changing password. Please try again.\n\nError: ' + error.message);
            });
        }
        
        // Password visibility toggle function
        function togglePasswordVisibility(fieldId) {
            const passwordField = document.getElementById(fieldId);
            const eyeIcon = document.getElementById(fieldId + '-eye');
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passwordField.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }
        
        // Handle window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                closeSidebar();
            }
        });
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const toggle = document.querySelector('.mobile-menu-toggle');
            
            if (window.innerWidth <= 768 && 
                !sidebar.contains(event.target) && 
                !toggle.contains(event.target) &&
                sidebar.classList.contains('open')) {
                closeSidebar();
            }
        });
        
        // Handle ESC key to close modals and sidebar
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                // Close modals
                const openModal = document.querySelector('.modal.show');
                if (openModal) {
                    if (openModal.id === 'changePasswordModal') {
                        closeChangePasswordModal();
                    } else if (openModal.id === 'settingsModal') {
                        closeSettingsModal();
                    }
                }
                
                // Close sidebar on mobile
                if (window.innerWidth <= 768) {
                    closeSidebar();
                }
            }
        });
        
        // Handle swipe gestures for mobile
        let touchStartX = 0;
        let touchEndX = 0;
        
        document.addEventListener('touchstart', function(event) {
            touchStartX = event.changedTouches[0].screenX;
        });
        
        document.addEventListener('touchend', function(event) {
            touchEndX = event.changedTouches[0].screenX;
            handleSwipe();
        });
        
        function handleSwipe() {
            const swipeThreshold = 50;
            const diff = touchStartX - touchEndX;
            
            if (Math.abs(diff) > swipeThreshold) {
                if (diff > 0) {
                    // Swipe left - close sidebar
                    closeSidebar();
                } else {
                    // Swipe right - open sidebar
                    if (window.innerWidth <= 768) {
                        toggleSidebar();
                    }
                }
            }
        }
        
        // Close modals when clicking on overlay
        document.addEventListener('click', function(event) {
            if (event.target.classList.contains('modal')) {
                if (event.target.id === 'changePasswordModal') {
                    closeChangePasswordModal();
                } else if (event.target.id === 'settingsModal') {
                    closeSettingsModal();
                }
            }
        });
    </script>
</body>
</html>
