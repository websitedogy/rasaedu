<?php
/**
 * RASA Admin - Contact Submissions Page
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

// Initialize message variable
$message = '';

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submission_id']) && isset($_POST['status'])) {
    try {
        $pdo = getDatabaseConnection();
        
        $stmt = $pdo->prepare("UPDATE contact_submissions SET status = ? WHERE id = ?");
        $stmt->execute([$_POST['status'], $_POST['submission_id']]);
        
        $message = 'Status updated successfully';
        logActivity('Status Updated', "Contact submission ID: " . $_POST['submission_id'] . " -> " . $_POST['status']);
    } catch (Exception $e) {
        $message = 'Error updating status: ' . $e->getMessage();
        logActivity('Status Update Error', $e->getMessage());
    }
}

// Handle delete action
$action = $_GET['action'] ?? '';
$submission_id = $_GET['id'] ?? '';

if ($action === 'delete' && $submission_id) {
    try {
        $pdo = getDatabaseConnection();
        
        // Get submission info for logging and file cleanup
        $stmt = $pdo->prepare("SELECT name, email, file_name FROM contact_submissions WHERE id = ?");
        $stmt->execute([$submission_id]);
        $submission = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($submission) {
            // Delete uploaded file if exists
            if ($submission['file_name'] && file_exists('../uploads/consultations/' . $submission['file_name'])) {
                unlink('../uploads/consultations/' . $submission['file_name']);
            }
            
            // Delete submission services first
            $stmt = $pdo->prepare("DELETE FROM submission_services WHERE submission_id = ?");
            $stmt->execute([$submission_id]);
            
            // Delete the submission
            $stmt = $pdo->prepare("DELETE FROM contact_submissions WHERE id = ?");
            $stmt->execute([$submission_id]);
            
            $message = 'Contact submission deleted successfully';
            logActivity('Deleted Contact Submission', "ID: $submission_id, Name: " . $submission['name'] . ", Email: " . $submission['email']);
        }
    } catch (Exception $e) {
        $message = 'Error deleting submission: ' . $e->getMessage();
        logActivity('Delete Error', $e->getMessage());
    }
}

// Fetch contact submissions
try {
    $pdo = getDatabaseConnection();
    
    $stmt = $pdo->prepare("
        SELECT s.*, 
               GROUP_CONCAT(ss.service_name SEPARATOR ', ') as services
        FROM contact_submissions s
        LEFT JOIN submission_services ss ON s.id = ss.submission_id
        GROUP BY s.id
        ORDER BY s.submission_date DESC
    ");
    $stmt->execute();
    $submissions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (Exception $e) {
    $submissions = [];
    $message = 'Database error: ' . $e->getMessage();
    logActivity('Database Error', $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Submissions - RASA Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="includes/admin_styles.css">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <main class="main-content">
        <?php include 'includes/header.php'; ?>
    
        <div class="container">
            
            <?php if ($message): ?>
                <div class="message"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            
            <div class="submissions-table">
                <div class="table-header">Contact Submissions</div>
                <?php if (empty($submissions)): ?>
                    <div class="empty-state">
                        <h3>No contact submissions yet</h3>
                        <p>When users submit the contact form, they'll appear here.</p>
                    </div>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Service Type</th>
                                <th>Services</th>
                                <th>Status</th>
                                <th>File</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($submissions as $submission): ?>
                                <tr>
                                    <td><?php echo date('M j, Y H:i', strtotime($submission['submission_date'])); ?></td>
                                    <td><?php echo htmlspecialchars($submission['name']); ?></td>
                                    <td><?php echo htmlspecialchars($submission['email']); ?></td>
                                    <td><?php echo htmlspecialchars($submission['phone']); ?></td>
                                    <td><?php echo htmlspecialchars($submission['service_type']); ?></td>
                                    <td><?php echo htmlspecialchars($submission['services'] ?: 'None'); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $submission['status']; ?>">
                                            <?php echo ucfirst($submission['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($submission['file_name']): ?>
                                            <a href="../uploads/<?php echo htmlspecialchars($submission['file_name']); ?>" 
                                               class="file-link" target="_blank">View File</a>
                                        <?php else: ?>
                                            <span style="color: var(--mid);">None</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div style="display: flex; gap: 8px; align-items: center;">
                                            <form method="POST" style="display: flex; gap: 8px; align-items: center;">
                                                <input type="hidden" name="submission_id" value="<?php echo $submission['id']; ?>">
                                                <select name="status" class="status-select">
                                                    <option value="new" <?php echo $submission['status'] === 'new' ? 'selected' : ''; ?>>New</option>
                                                    <option value="contacted" <?php echo $submission['status'] === 'contacted' ? 'selected' : ''; ?>>Contacted</option>
                                                    <option value="completed" <?php echo $submission['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                                </select>
                                                <button type="submit" class="btn-update">Update</button>
                                            </form>
                                            <a href="?action=delete&id=<?php echo $submission['id']; ?>" 
                                               class="btn-delete"
                                               onclick="return confirm('Are you sure you want to delete this contact submission? This action cannot be undone.')"
                                               title="Delete Submission">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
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
        
        // Handle ESC key to close sidebar
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && window.innerWidth <= 768) {
                closeSidebar();
            }
        });
        
        // Profile Dropdown Functions
        function toggleProfileDropdown() {
            const dropdown = document.getElementById('profileDropdown');
            dropdown.classList.toggle('show');
        }
        
        function closeProfileDropdown() {
            const dropdown = document.getElementById('profileDropdown');
            dropdown.classList.remove('show');
        }
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const profile = document.querySelector('.user-profile');
            const dropdown = document.getElementById('profileDropdown');
            
            // Don't close if clicking inside the dropdown (including links)
            if (dropdown.contains(event.target)) {
                return;
            }
            
            if (!profile.contains(event.target) && dropdown.classList.contains('show')) {
                closeProfileDropdown();
            }
        });
        
        // Modal Functions
        function openChangePasswordModal() {
            document.getElementById('changePasswordModal').classList.add('show');
            document.body.style.overflow = 'hidden';
            closeProfileDropdown();
        }
        
        function closeChangePasswordModal() {
            document.getElementById('changePasswordModal').classList.remove('show');
            document.body.style.overflow = '';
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
        
        // Password Change Handler
        function handlePasswordChange(event) {
            event.preventDefault();
            
            const currentPassword = document.getElementById('currentPassword').value;
            const newPassword = document.getElementById('newPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            
            // Validation
            if (newPassword.length < 8) {
                alert('Password must be at least 8 characters long');
                return;
            }
            
            if (!/[A-Z]/.test(newPassword)) {
                alert('Password must contain at least one uppercase letter');
                return;
            }
            
            if (!/[a-z]/.test(newPassword)) {
                alert('Password must contain at least one lowercase letter');
                return;
            }
            
            if (!/[0-9]/.test(newPassword)) {
                alert('Password must contain at least one number');
                return;
            }
            
            if (newPassword !== confirmPassword) {
                alert('New password and confirm password do not match');
                return;
            }
            
            // Here you would normally send the data to server
            alert('Password change functionality would be implemented here');
            closeChangePasswordModal();
        }
        
        // Settings Update Handler
        function handleSettingsUpdate(event) {
            event.preventDefault();
            
            // Here you would normally send the data to server
            alert('Settings update functionality would be implemented here');
            closeSettingsModal();
        }
        
        // Password Visibility Toggle
        function togglePasswordVisibility(fieldId) {
            const field = document.getElementById(fieldId);
            const eye = document.getElementById(fieldId + '-eye');
            
            if (field.type === 'password') {
                field.type = 'text';
                eye.classList.remove('fa-eye');
                eye.classList.add('fa-eye-slash');
            } else {
                field.type = 'password';
                eye.classList.remove('fa-eye-slash');
                eye.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>
