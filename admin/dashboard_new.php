<?php
/**
 * RASA Admin Dashboard
 */

session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'rasa_contact');
define('DB_USER', 'root');
define('DB_PASS', '');

// Fetch all submissions for overview stats
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $stmt = $pdo->prepare("
        SELECT 'contact' as type, s.*, 
               GROUP_CONCAT(ss.service_name SEPARATOR ', ') as services
        FROM contact_submissions s
        LEFT JOIN submission_services ss ON s.id = ss.submission_id
        GROUP BY s.id
        
        UNION ALL
        
        SELECT 'consultation' as type, c.*, 
               '' as services
        FROM consultation_requests c
        
        ORDER BY submission_date DESC
    ");
    $stmt->execute();
    $submissions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (Exception $e) {
    $submissions = [];
    $message = 'Database error: ' . $e->getMessage();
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
            <div class="dashboard-header">
                <h1 class="dashboard-title">Dashboard Overview</h1>
                <p class="dashboard-subtitle">Manage and track all submissions</p>
            </div>
            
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
                            <div class="stat-number"><?php echo count(array_filter($submissions, fn($s) => $s['type'] === 'contact')); ?></div>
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
                            <div class="stat-number"><?php echo count(array_filter($submissions, fn($s) => $s['type'] === 'consultation')); ?></div>
                            <div class="stat-label">Consultation Requests</div>
                        </div>
                    </div>
                </a>
                <a href="dashboard.php" class="stat-card-link">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-number"><?php echo count(array_filter($submissions, fn($s) => $s['status'] === 'new')); ?></div>
                            <div class="stat-label">Pending Responses</div>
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
    </script>
</body>
</html>
