<?php
/**
 * Admin Sidebar Component
 * Reusable sidebar for all admin pages
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$admin_username = $_SESSION['admin_username'] ?? 'Admin';
$current_page = basename($_SERVER['PHP_SELF']);
$scriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? $_SERVER['PHP_SELF'] ?? '');
$inAccounting = (bool) preg_match('#/admin/accounting/#', $scriptPath);
$adminBase = $inAccounting ? '../' : '';
$siteBase = $inAccounting ? '../../' : '../';
?>
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <a href="<?php echo $adminBase; ?>dashboard.php" class="sidebar-logo">
            <div class="sidebar-logo-text">RASA Admin</div>
        </a>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section">
            <div class="nav-section-title">Main</div>
            <a href="<?php echo $adminBase; ?>dashboard.php" class="nav-item <?php echo $current_page === 'dashboard.php' ? 'active' : ''; ?>">
                <span class="nav-icon"><i class="fas fa-chart-line"></i></span>
                Dashboard
            </a>
            <a href="<?php echo $adminBase; ?>contact_submissions.php" class="nav-item <?php echo $current_page === 'contact_submissions.php' ? 'active' : ''; ?>">
                <span class="nav-icon"><i class="fas fa-file-alt"></i></span>
                Contact Submissions
            </a>
            <a href="<?php echo $adminBase; ?>consultation_requests.php" class="nav-item <?php echo $current_page === 'consultation_requests.php' ? 'active' : ''; ?>">
                <span class="nav-icon"><i class="fas fa-graduation-cap"></i></span>
                Consultation Requests
            </a>
            <a href="<?php echo $adminBase; ?>blogs.php" class="nav-item <?php echo $current_page === 'blogs.php' ? 'active' : ''; ?>">
                <span class="nav-icon"><i class="fas fa-blog"></i></span>
                Blogs
            </a>
            <a href="<?php echo $adminBase; ?>announcements.php" class="nav-item <?php echo $current_page === 'announcements.php' ? 'active' : ''; ?>">
                <span class="nav-icon"><i class="fas fa-bullhorn"></i></span>
                Announcements
            </a>
            <a href="<?php echo $adminBase; ?>announcement_history.php" class="nav-item <?php echo $current_page === 'announcement_history.php' ? 'active' : ''; ?>">
                <span class="nav-icon"><i class="fas fa-history"></i></span>
                Announcement History
            </a>
            <a href="<?php echo $adminBase; ?>invoices.php" class="nav-item <?php echo in_array($current_page, ['invoices.php', 'invoice_view.php'], true) ? 'active' : ''; ?>">
                <span class="nav-icon"><i class="fas fa-file-invoice"></i></span>
                Invoices
            </a>
            <a href="<?php echo $adminBase; ?>invoice_history.php" class="nav-item <?php echo $current_page === 'invoice_history.php' ? 'active' : ''; ?>">
                <span class="nav-icon"><i class="fas fa-file-invoice-dollar"></i></span>
                Invoice History
            </a>
            <a href="<?php echo $adminBase; ?>accounting/index.php" class="nav-item <?php echo $inAccounting ? 'active' : ''; ?>">
                <span class="nav-icon"><i class="fas fa-book"></i></span>
                Accounting
            </a>
        </div>
        <div class="nav-section">
            <div class="nav-section-title">System</div>
            <a href="<?php echo $siteBase; ?>index.php" class="nav-item">
                <span class="nav-icon"><i class="fas fa-globe"></i></span>
                Visit Website
            </a>
        </div>
    </nav>

    <div class="sidebar-footer">
        <div class="user-info">
            <div class="user-avatar"><?php echo strtoupper(substr($admin_username, 0, 1)); ?></div>
            <div class="user-details">
                <div class="user-name"><?php echo htmlspecialchars($admin_username); ?></div>
                <div class="user-role">Administrator</div>
            </div>
        </div>
        <a href="<?php echo $adminBase; ?>logout.php" class="btn-logout-sidebar">Logout</a>
    </div>
</aside>

<button class="mobile-menu-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>
