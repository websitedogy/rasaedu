<?php
/**
 * Admin Header Component
 * Reusable header for all admin pages
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get admin username with fallback
$admin_username = $_SESSION['admin_username'] ?? 'Admin';

// Get page title and breadcrumb based on current file
$current_page = basename($_SERVER['PHP_SELF']);

if (!isset($page_title) || !isset($breadcrumb)) {
switch ($current_page) {
    case 'dashboard.php':
        $page_title = 'Dashboard Overview';
        $breadcrumb = 'Home / Dashboard';
        break;
    case 'contact_submissions.php':
        $page_title = 'Contact Submissions';
        $breadcrumb = 'Home / Contact Submissions';
        break;
    case 'consultation_requests.php':
        $page_title = 'Consultation Requests';
        $breadcrumb = 'Home / Consultation Requests';
        break;
    case 'announcements.php':
        $page_title = 'Announcements';
        $breadcrumb = 'Home / Announcements';
        break;
    case 'announcement_history.php':
        $page_title = 'Announcement History';
        $breadcrumb = 'Home / Announcement History';
        break;
    case 'invoices.php':
        $page_title = 'Create Invoice';
        $breadcrumb = 'Home / Invoices';
        break;
    case 'invoice_history.php':
        $page_title = 'Invoice History';
        $breadcrumb = 'Home / Invoice History';
        break;
    case 'invoice_view.php':
        $page_title = 'Invoice';
        $breadcrumb = 'Home / Invoice';
        break;
    case 'profile.php':
        $page_title = 'Profile';
        $breadcrumb = 'Home / Profile';
        break;
    default:
        $page_title = $page_title ?? 'Admin Dashboard';
        $breadcrumb = $breadcrumb ?? 'Home / Dashboard';
}
}
?>
<header class="header">
    <div class="header-content">
        <div>
            <h1 class="page-title"><?php echo $page_title; ?></h1>
            <div class="breadcrumb"><?php echo $breadcrumb; ?></div>
        </div>
        <div class="header-actions">
            <div class="user-profile">
                <div class="profile-trigger" id="profileTrigger" onclick="toggleProfileDropdown(event)">
                    <div class="user-avatar"><?php echo strtoupper(substr($admin_username, 0, 1)); ?></div>
                    <div class="user-info">
                        <div class="user-name"><?php echo htmlspecialchars($admin_username); ?></div>
                        <div class="user-role">Administrator</div>
                    </div>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="profile-dropdown" id="profileDropdown">
                    <div class="dropdown-header">
                        <div class="dropdown-avatar"><?php echo strtoupper(substr($admin_username, 0, 1)); ?></div>
                        <div class="dropdown-user-info">
                            <div class="dropdown-name"><?php echo htmlspecialchars($admin_username); ?></div>
                        </div>
                    </div>
                    <div class="dropdown-divider"></div>

                    <!-- FIX: Use navigateTo() to explicitly navigate before dropdown logic runs -->
                    <!--<a href="profile.php" class="dropdown-item" onclick="navigateTo('#')">-->
                    <!--    <i class="fas fa-user"></i>-->
                    <!--    Profile-->
                    <!--</a>-->
                    <a href="#" class="dropdown-item" onclick="openChangePasswordModal(); return false;">
                        <i class="fas fa-key"></i>
                        Change Password
                    </a>
                    <a href="#" class="dropdown-item" onclick="openSettingsModal(); return false;">
                        <i class="fas fa-cog"></i>
                        Settings
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="?action=logout" class="dropdown-item logout">
                        <i class="fas fa-sign-out-alt"></i>
                        Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Change Password Modal -->
<div class="modal" id="changePasswordModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Change Password</h3>
            <button class="modal-close" onclick="closeChangePasswordModal()">&times;</button>
        </div>
        <div class="modal-body">
            <form id="changePasswordForm" onsubmit="handlePasswordChange(event)">
                <div class="form-group">
                    <label for="currentPassword">Current Password</label>
                    <div class="password-input-wrapper">
                        <input type="password" id="currentPassword" name="currentPassword" required>
                        <button type="button" class="password-toggle" onclick="togglePasswordVisibility('currentPassword')">
                            <i class="fas fa-eye" id="currentPassword-eye"></i>
                        </button>
                    </div>
                </div>
                <div class="form-group">
                    <label for="newPassword">New Password</label>
                    <div class="password-input-wrapper">
                        <input type="password" id="newPassword" name="newPassword" required>
                        <button type="button" class="password-toggle" onclick="togglePasswordVisibility('newPassword')">
                            <i class="fas fa-eye" id="newPassword-eye"></i>
                        </button>
                    </div>
                </div>
                <div class="form-group">
                    <label for="confirmPassword">Confirm New Password</label>
                    <div class="password-input-wrapper">
                        <input type="password" id="confirmPassword" name="confirmPassword" required>
                        <button type="button" class="password-toggle" onclick="togglePasswordVisibility('confirmPassword')">
                            <i class="fas fa-eye" id="confirmPassword-eye"></i>
                        </button>
                    </div>
                </div>
                <div class="password-requirements">
                    <p>Password must contain:</p>
                    <ul>
                        <li>At least 8 characters</li>
                        <li>One uppercase letter</li>
                        <li>One lowercase letter</li>
                        <li>One number</li>
                    </ul>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="closeChangePasswordModal()">Cancel</button>
                    <button type="submit" class="btn-primary">Change Password</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Settings Modal -->
<div class="modal" id="settingsModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Settings</h3>
            <button class="modal-close" onclick="closeSettingsModal()">&times;</button>
        </div>
        <div class="modal-body">
            <form id="settingsForm" onsubmit="handleSettingsUpdate(event)">
                <div class="settings-section">
                    <h4>Account Settings</h4>
                    <div class="setting-item">
                        <label>Username</label>
                        <input type="text" value="<?php echo htmlspecialchars($_SESSION['admin_username']); ?>" disabled>
                    </div>
                    <div class="setting-item">
                        <label>Email Notifications</label>
                        <label class="switch">
                            <input type="checkbox" name="email_notifications" checked>
                            <span class="slider"></span>
                        </label>
                    </div>
                </div>
                <div class="settings-section">
                    <h4>Display Settings</h4>
                    <div class="setting-item">
                        <label>Theme</label>
                        <select name="theme">
                            <option value="light" selected>Light</option>
                            <option value="dark">Dark</option>
                        </select>
                    </div>
                    <div class="setting-item">
                        <label>Language</label>
                        <select name="language">
                            <option value="english" selected>English</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="closeSettingsModal()">Cancel</button>
                    <button type="submit" class="btn-primary">Save Settings</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// ── KEY FIX: Navigate immediately, bypass all dropdown logic ──────────
function navigateTo(url) {
    window.location.href = url;
    return false; // prevent any default/bubbling
}

// ── Dropdown toggle ───────────────────────────────────────────────────
function toggleProfileDropdown(event) {
    event.stopPropagation(); // prevent document click from firing immediately
    const dropdown = document.getElementById('profileDropdown');
    const trigger  = document.getElementById('profileTrigger');

    const isOpen = dropdown.classList.contains('show');

    if (isOpen) {
        closeDropdown();
    } else {
        dropdown.classList.add('show');
        trigger.classList.add('active');
    }
}

function closeDropdown() {
    const dropdown = document.getElementById('profileDropdown');
    const trigger  = document.getElementById('profileTrigger');
    if (dropdown) dropdown.classList.remove('show');
    if (trigger)  trigger.classList.remove('active');
}

// Close dropdown when clicking OUTSIDE (not on dropdown items)
document.addEventListener('click', function(event) {
    const dropdown = document.getElementById('profileDropdown');
    const trigger  = document.getElementById('profileTrigger');

    if (!dropdown || !trigger) return;

    // If dropdown is not open, do nothing
    if (!dropdown.classList.contains('show')) return;

    // If click is on trigger — handled by toggleProfileDropdown()
    if (trigger.contains(event.target)) return;

    // If click is on a dropdown-item LINK — let it navigate, don't close first
    if (event.target.closest('a.dropdown-item[href]')) {
        const href = event.target.closest('a').getAttribute('href');
        if (href && href !== '#') {
            // It's a real link — let navigateTo() handle it
            return;
        }
    }

    // Otherwise close the dropdown
    closeDropdown();
});

// ── Modal Functions ───────────────────────────────────────────────────
function openChangePasswordModal() {
    closeDropdown();
    document.getElementById('changePasswordModal').classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closeChangePasswordModal() {
    document.getElementById('changePasswordModal').classList.remove('show');
    document.body.style.overflow = '';
}

function openSettingsModal() {
    closeDropdown();
    document.getElementById('settingsModal').classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closeSettingsModal() {
    document.getElementById('settingsModal').classList.remove('show');
    document.body.style.overflow = '';
}

// ── Form Handlers ─────────────────────────────────────────────────────
function handlePasswordChange(event) {
    event.preventDefault();
    alert('Password change functionality would be implemented here');
    closeChangePasswordModal();
}

function handleSettingsUpdate(event) {
    event.preventDefault();
    alert('Settings update functionality would be implemented here');
    closeSettingsModal();
}
</script>