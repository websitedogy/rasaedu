<?php
/**
 * RASA Admin — Announcement History
 */

session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

define('ADMIN_ACCESS', true);
require_once 'config/db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_announcement') {
    try {
        $pdo = getDatabaseConnection();
        $id = (int)$_POST['id'];

        $stmt = $pdo->prepare("SELECT * FROM announcements WHERE id = ?");
        $stmt->execute([$id]);
        $announcement = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($announcement) {
            $filePath = '../uploads/announcements/' . $announcement['pdf_path'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }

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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit_announcement') {
    try {
        $pdo = getDatabaseConnection();
        $id = (int)$_POST['id'];
        $title = trim($_POST['title']);
        $pdfPath = $_POST['existing_pdf'];

        if (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['pdf_file'];

            $allowedTypes = ['application/pdf'];
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);

            if (!in_array($mimeType, $allowedTypes)) {
                throw new Exception('Only PDF files are allowed');
            }

            if ($file['size'] > 5 * 1024 * 1024) {
                throw new Exception('File size must be less than 5MB');
            }

            $fileName = 'announcement_' . $id . '_' . time() . '.pdf';
            $uploadPath = '../uploads/announcements/' . $fileName;

            $oldFilePath = '../uploads/announcements/' . $_POST['existing_pdf'];
            if (file_exists($oldFilePath)) {
                unlink($oldFilePath);
            }

            if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
                throw new Exception('Failed to upload file');
            }

            $pdfPath = $fileName;
        }

        $stmt = $pdo->prepare("UPDATE announcements SET title = ?, pdf_path = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
        $stmt->execute([$title, $pdfPath, $id]);

        $message = 'Announcement updated successfully!';
        logActivity('Announcement Updated', "ID: $id, Title: $title");
    } catch (Exception $e) {
        $message = 'Error updating announcement: ' . $e->getMessage();
        logActivity('Announcement Update Error', $e->getMessage());
    }
}

if (isset($_GET['uploaded']) && $_GET['uploaded'] === '1') {
    $message = 'Announcement uploaded successfully!';
}

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) {
    $page = 1;
}
$perPage = 5;
$offset = ($page - 1) * $perPage;

$announcements = [];
$total = 0;
$totalPages = 0;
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

    $countStmt = $pdo->prepare("SELECT COUNT(*) as total FROM announcements");
    $countStmt->execute();
    $total = (int)$countStmt->fetch(PDO::FETCH_ASSOC)['total'];
    $totalPages = (int)ceil($total / $perPage);

    $stmt = $pdo->prepare("SELECT * FROM announcements ORDER BY created_at DESC LIMIT ? OFFSET ?");
    $stmt->execute([$perPage, $offset]);
    $announcements = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    logActivity('Database Error', $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Announcement History - RASA Admin</title>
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
        .btn-new {
            display: inline-block;
            background: #667eea;
            color: white;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 5px;
            font-weight: 500;
        }
        .announcements-history {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .history-header {
            background: #f8f9fa;
            padding: 20px 25px;
            border-bottom: 1px solid #e0e0e0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .history-header h2 { margin: 0; color: #333; font-size: 1.3rem; font-weight: 600; }
        .announcement-count {
            background: #667eea;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .announcements-table { width: 100%; border-collapse: collapse; }
        .announcements-table th {
            background: #f8f9fa;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #e0e0e0;
        }
        .announcements-table td {
            padding: 15px;
            border-bottom: 1px solid #e0e0e0;
            vertical-align: middle;
        }
        .announcements-table tr:hover { background: #f8f9fa; }
        .announcement-title { font-weight: 600; color: #333; margin-bottom: 5px; }
        .announcement-date { color: #666; font-size: 12px; }
        .action-buttons { display: flex; gap: 8px; }
        .btn-view, .btn-delete, .btn-edit {
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            text-decoration: none;
        }
        .btn-view { background: #28a745; }
        .btn-delete { background: #dc3545; }
        .btn-edit { background: #17a2b8; }
        .no-announcements { text-align: center; padding: 60px 20px; color: #666; }
        .no-announcements i { font-size: 4rem; color: #ddd; margin-bottom: 20px; }
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            padding: 20px;
        }
        .pagination-btn {
            padding: 8px 12px;
            border: 1px solid #ddd;
            background: white;
            color: #333;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
        }
        .pagination-btn.active { background: #007bff; color: white; border-color: #007bff; }
        .pagination-pages { display: flex; gap: 5px; }
        .modal {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        .modal.show { display: flex; }
        .modal-content {
            background: white;
            border-radius: 8px;
            width: 90%;
            max-width: 500px;
            max-height: 90vh;
            overflow-y: auto;
        }
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            border-bottom: 1px solid #e0e0e0;
            background: #f8f9fa;
        }
        .modal-close { background: none; border: none; font-size: 18px; cursor: pointer; }
        .modal-body { padding: 20px; }
        .modal-body .form-group { margin-bottom: 20px; }
        .modal-body label { display: block; margin-bottom: 5px; font-weight: 600; }
        .modal-body input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .modal-body .form-actions { display: flex; gap: 10px; justify-content: flex-end; }
        .btn-reset, .btn-submit {
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            color: white;
        }
        .btn-reset { background: #6c757d; }
        .btn-submit { background: #007bff; }
        @media (max-width: 768px) {
            .table-responsive { overflow-x: auto; }
            .announcements-table { min-width: 600px; }
        }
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
                    <h1><i class="fas fa-history"></i> Announcement History</h1>
                    <p>View, edit, and delete uploaded announcements</p>
                    <div class="page-header-actions">
                        <a href="announcements.php" class="btn-new"><i class="fas fa-plus"></i> New Announcement</a>
                    </div>
                </div>
            </div>

            <div class="announcements-history">
                <div class="history-header">
                    <h2><i class="fas fa-list"></i> All Announcements</h2>
                    <div class="announcement-count"><?php echo $total; ?> Announcements</div>
                </div>

                <?php if (!empty($announcements)): ?>
                    <div class="table-responsive">
                        <table class="announcements-table">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Upload Date</th>
                                    <th>File Size</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($announcements as $announcement): ?>
                                    <tr>
                                        <td>
                                            <div class="announcement-title"><?php echo htmlspecialchars($announcement['title']); ?></div>
                                            <div class="announcement-date">ID: #<?php echo (int)$announcement['id']; ?></div>
                                        </td>
                                        <td><?php echo date('M j, Y \a\t g:i A', strtotime($announcement['created_at'])); ?></td>
                                        <td>
                                            <?php
                                            $filePath = '../uploads/announcements/' . $announcement['pdf_path'];
                                            if (file_exists($filePath)) {
                                                echo number_format(filesize($filePath) / 1024, 2) . ' KB';
                                            } else {
                                                echo 'File not found';
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-edit" onclick="openEditModal(<?php echo (int)$announcement['id']; ?>, <?php echo htmlspecialchars(json_encode($announcement['title']), ENT_QUOTES); ?>, <?php echo htmlspecialchars(json_encode($announcement['pdf_path']), ENT_QUOTES); ?>)">
                                                    <i class="fas fa-edit"></i> Edit
                                                </button>
                                                <a href="../uploads/announcements/<?php echo htmlspecialchars($announcement['pdf_path']); ?>" target="_blank" class="btn-view">
                                                    <i class="fas fa-eye"></i> View
                                                </a>
                                                <button class="btn-delete" onclick="deleteAnnouncement(<?php echo (int)$announcement['id']; ?>)">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if ($totalPages > 1): ?>
                        <div class="pagination">
                            <?php if ($page > 1): ?>
                                <a href="?page=<?php echo $page - 1; ?>" class="pagination-btn"><i class="fas fa-chevron-left"></i> Previous</a>
                            <?php endif; ?>
                            <div class="pagination-pages">
                                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                    <?php if ($i == $page): ?>
                                        <span class="pagination-btn active"><?php echo $i; ?></span>
                                    <?php else: ?>
                                        <a href="?page=<?php echo $i; ?>" class="pagination-btn"><?php echo $i; ?></a>
                                    <?php endif; ?>
                                <?php endfor; ?>
                            </div>
                            <?php if ($page < $totalPages): ?>
                                <a href="?page=<?php echo $page + 1; ?>" class="pagination-btn">Next <i class="fas fa-chevron-right"></i></a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="no-announcements">
                        <i class="fas fa-bullhorn"></i>
                        <h3>No Announcements Yet</h3>
                        <p><a href="announcements.php">Upload your first announcement</a></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-edit"></i> Edit Announcement</h3>
                <button type="button" class="modal-close" onclick="closeEditModal()"><i class="fas fa-times"></i></button>
            </div>
            <div class="modal-body">
                <form method="POST" enctype="multipart/form-data" onsubmit="return validateEditForm()">
                    <input type="hidden" name="action" value="edit_announcement">
                    <input type="hidden" id="editId" name="id">
                    <input type="hidden" id="existingPdf" name="existing_pdf">
                    <div class="form-group">
                        <label for="editTitle">Announcement Title *</label>
                        <input type="text" id="editTitle" name="title" required>
                    </div>
                    <div class="form-group">
                        <label for="editPdfFile">PDF File (Optional)</label>
                        <input type="file" id="editPdfFile" name="pdf_file" accept=".pdf">
                    </div>
                    <div class="form-actions">
                        <button type="button" class="btn-reset" onclick="closeEditModal()">Cancel</button>
                        <button type="submit" class="btn-submit">Update Announcement</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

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
        function deleteAnnouncement(id) {
            if (!confirm('Are you sure you want to delete this announcement? This action cannot be undone.')) return;
            const form = document.createElement('form');
            form.method = 'POST';
            form.innerHTML = '<input type="hidden" name="action" value="delete_announcement"><input type="hidden" name="id" value="' + id + '">';
            document.body.appendChild(form);
            form.submit();
        }
        function openEditModal(id, title, pdfPath) {
            document.getElementById('editId').value = id;
            document.getElementById('editTitle').value = title;
            document.getElementById('existingPdf').value = pdfPath;
            document.getElementById('editModal').classList.add('show');
        }
        function closeEditModal() {
            document.getElementById('editModal').classList.remove('show');
        }
        function validateEditForm() {
            const title = document.getElementById('editTitle').value.trim();
            const file = document.getElementById('editPdfFile').files[0];
            if (!title) { alert('Please enter an announcement title'); return false; }
            if (file && file.type !== 'application/pdf') { alert('Only PDF files are allowed'); return false; }
            if (file && file.size > 5 * 1024 * 1024) { alert('File size must be less than 5MB'); return false; }
            return true;
        }
    </script>
</body>
</html>
