<?php
/**
 * RASA Admin Announcements — Create
 */

session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

define('ADMIN_ACCESS', true);
require_once 'config/db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_announcement') {
    try {
        $pdo = getDatabaseConnection();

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

        if (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['pdf_file'];
            $allowedTypes = ['application/pdf'];
            $maxSize = 5 * 1024 * 1024;

            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);

            if (!in_array($mimeType, $allowedTypes)) {
                throw new Exception('Only PDF files are allowed');
            }

            if ($file['size'] > $maxSize) {
                throw new Exception('File size must be less than 5MB');
            }

            $uploadDir = '../uploads/announcements/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $filename = 'announcement_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $file['name']);
            $uploadPath = $uploadDir . $filename;

            if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                $stmt = $pdo->prepare("INSERT INTO announcements (title, pdf_path) VALUES (?, ?)");
                $stmt->execute([$title, $filename]);
                logActivity('Announcement Added', "Title: $title, File: $filename");
                header('Location: announcement_history.php?uploaded=1');
                exit;
            }

            throw new Exception('Failed to upload file');
        }

        throw new Exception('Please select a PDF file to upload');
    } catch (Exception $e) {
        $message = 'Error uploading announcement: ' . $e->getMessage();
        logActivity('Announcement Upload Error', $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Announcements Management - RASA Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="includes/admin_styles.css">
    <style>
        .page-header {
            background: #0d1f3c;
            color: white;
            padding: 30px 0;
            margin-bottom: 30px;
        }
        .page-header h1 { margin: 0; font-size: 2rem; font-weight: 600; }
        .page-header p { margin: 10px 0 0 0; opacity: 0.9; }
        .page-header-actions { margin-top: 16px; }
        .btn-history {
            display: inline-block;
            background: #667eea;
            color: white;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 5px;
            font-weight: 500;
        }
        .announcement-form-section {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .form-header {
            background: #f8f9fa;
            padding: 20px 25px;
            border-bottom: 1px solid #e0e0e0;
        }
        .form-header h2 { margin: 0; color: #333; font-size: 1.3rem; font-weight: 600; }
        .form-content { padding: 25px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #333; }
        .form-group input[type="text"],
        .form-group input[type="file"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 14px;
        }
        .form-group .help-text { color: #666; font-size: 12px; margin-top: 5px; display: block; }
        .form-actions { display: flex; gap: 10px; justify-content: flex-end; }
        .btn-submit, .btn-reset {
            border: none;
            padding: 12px 24px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            color: white;
        }
        .btn-submit { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .btn-reset { background: #6c757d; }
    </style>
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

    <main class="main-content">
        <?php include 'includes/header.php'; ?>

        <div class="container">
            <?php if ($message): ?>
                <div class="message"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <div class="page-header">
                <div class="container">
                    <h1><i class="fas fa-bullhorn"></i> Announcements Management</h1>
                    <p>Upload PDF announcements for your users</p>
                    <div class="page-header-actions">
                        <a href="announcement_history.php" class="btn-history"><i class="fas fa-history"></i> View History</a>
                    </div>
                </div>
            </div>

            <div class="announcement-form-section">
                <div class="form-header">
                    <h2><i class="fas fa-plus-circle"></i> New Announcement</h2>
                </div>
                <div class="form-content">
                    <form method="POST" enctype="multipart/form-data" onsubmit="return validateAnnouncementForm()">
                        <input type="hidden" name="action" value="add_announcement">
                        <div class="form-group">
                            <label for="title">Announcement Title *</label>
                            <input type="text" id="title" name="title" required placeholder="Enter announcement title">
                        </div>
                        <div class="form-group">
                            <label for="pdf_file">PDF File *</label>
                            <input type="file" id="pdf_file" name="pdf_file" accept=".pdf" required>
                            <span class="help-text">Only PDF files are allowed. Maximum file size: 5MB</span>
                        </div>
                        <div class="form-actions">
                            <button type="reset" class="btn-reset"><i class="fas fa-redo"></i> Reset</button>
                            <button type="submit" class="btn-submit"><i class="fas fa-upload"></i> Upload Announcement</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('open');
            overlay.classList.toggle('show');
        }
        function closeSidebar() {
            document.getElementById('sidebar').classList.remove('open');
            document.getElementById('sidebarOverlay').classList.remove('show');
        }
        function validateAnnouncementForm() {
            const title = document.getElementById('title').value.trim();
            const file = document.getElementById('pdf_file').files[0];
            if (!title) { alert('Please enter an announcement title'); return false; }
            if (!file) { alert('Please select a PDF file to upload'); return false; }
            if (file.type !== 'application/pdf') { alert('Only PDF files are allowed'); return false; }
            if (file.size > 5 * 1024 * 1024) { alert('File size must be less than 5MB'); return false; }
            return true;
        }
    </script>
</body>
</html>
