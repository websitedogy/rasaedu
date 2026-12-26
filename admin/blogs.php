<?php
/**
 * RASA Admin Blogs Management
 * Complete blog management system with CRUD operations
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

// Handle form submissions
$action = $_POST['action'] ?? $_GET['action'] ?? '';
$blog_id = $_GET['id'] ?? $_POST['blog_id'] ?? null;

// Handle blog operations
// Form submissions (POST requests)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    switch ($action) {
        case 'add':
            handleAddBlog();
            break;
        case 'edit':
            handleEditBlog();
            break;
        case 'delete':
            handleDeleteBlog($blog_id);
            break;
    }
}

// Toggle status can be triggered by GET request (eye icon click)
if ($action === 'toggle_status' && $blog_id) {
    handleToggleStatus($blog_id);
}

// Delete can be triggered by GET request (trash icon click)
if ($action === 'delete' && $blog_id) {
    handleDeleteBlog($blog_id);
}

function handleAddBlog() {
    try {
        $pdo = getDatabaseConnection();
        
        $title = sanitizeInput($_POST['title']);
        $slug = createSlug($title);
        $content = $_POST['content'];
        $excerpt = sanitizeInput($_POST['excerpt']);
        $meta_title = sanitizeInput($_POST['meta_title']);
        $meta_description = sanitizeInput($_POST['meta_description']);
        $meta_keywords = sanitizeInput($_POST['meta_keywords']);
        $status = $_POST['status'] ?? 'draft';
        
        // Handle featured image upload
        $featured_image = null;
        if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = handleBlogImageUpload('featured_image');
            if ($uploadResult['success']) {
                $featured_image = $uploadResult['filename'];
            }
        }
        
        $stmt = $pdo->prepare("
            INSERT INTO blogs (title, slug, content, excerpt, featured_image, meta_title, meta_description, meta_keywords, status, author_id, published_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $published_at = ($status === 'published') ? date('Y-m-d H:i:s') : null;
        
        $stmt->execute([$title, $slug, $content, $excerpt, $featured_image, $meta_title, $meta_description, $meta_keywords, $status, 1, $published_at]);
        
        logActivity('Created blog', "Title: $title");
        $_SESSION['success'] = "Blog created successfully!";
        
        header('Location: blogs.php');
        exit;
        
    } catch (PDOException $e) {
        $_SESSION['error'] = "Error creating blog: " . $e->getMessage();
        header('Location: blogs.php?action=new');
        exit;
    }
}

function handleEditBlog() {
    try {
        $pdo = getDatabaseConnection();
        $blog_id = $_POST['blog_id'];
        
        $title = sanitizeInput($_POST['title']);
        $slug = createSlug($title, $blog_id);
        $content = $_POST['content'];
        $excerpt = sanitizeInput($_POST['excerpt']);
        $meta_title = sanitizeInput($_POST['meta_title']);
        $meta_description = sanitizeInput($_POST['meta_description']);
        $meta_keywords = sanitizeInput($_POST['meta_keywords']);
        $status = $_POST['status'] ?? 'draft';
        
        // Handle featured image upload
        $featured_image = $_POST['current_featured_image'] ?? null;
        if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = handleBlogImageUpload('featured_image');
            if ($uploadResult['success']) {
                // Delete old image if exists
                if ($featured_image && file_exists('../uploads/' . $featured_image)) {
                    unlink('../uploads/' . $featured_image);
                }
                $featured_image = $uploadResult['filename'];
            }
        }
        
        $stmt = $pdo->prepare("
            UPDATE blogs SET 
                title = ?, slug = ?, content = ?, excerpt = ?, featured_image = ?, 
                meta_title = ?, meta_description = ?, meta_keywords = ?, status = ?, 
                published_at = CASE WHEN ? = 'published' AND published_at IS NULL THEN NOW() ELSE published_at END
            WHERE id = ?
        ");
        
        $stmt->execute([$title, $slug, $content, $excerpt, $featured_image, $meta_title, $meta_description, $meta_keywords, $status, $status, $blog_id]);
        
        logActivity('Updated blog', "ID: $blog_id, Title: $title");
        $_SESSION['success'] = "Blog updated successfully!";
        
        header('Location: blogs.php');
        exit;
        
    } catch (PDOException $e) {
        $_SESSION['error'] = "Error updating blog: " . $e->getMessage();
        header('Location: blogs.php?action=edit&id=' . $blog_id);
        exit;
    }
}

function handleDeleteBlog($blog_id) {
    try {
        $pdo = getDatabaseConnection();
        
        // Get blog info for logging and image cleanup
        $stmt = $pdo->prepare("SELECT title, featured_image FROM blogs WHERE id = ?");
        $stmt->execute([$blog_id]);
        $blog = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($blog) {
            // Delete featured image if exists
            if ($blog['featured_image'] && file_exists('../uploads/' . $blog['featured_image'])) {
                unlink('../uploads/' . $blog['featured_image']);
            }
            
            // Delete blog
            $stmt = $pdo->prepare("DELETE FROM blogs WHERE id = ?");
            $stmt->execute([$blog_id]);
            
            logActivity('Deleted blog', "ID: $blog_id, Title: " . $blog['title']);
            $_SESSION['success'] = "Blog deleted successfully!";
        }
        
    } catch (PDOException $e) {
        $_SESSION['error'] = "Error deleting blog: " . $e->getMessage();
    }
    
    header('Location: blogs.php');
    exit;
}

function handleToggleStatus($blog_id) {
    try {
        $pdo = getDatabaseConnection();
        
        $stmt = $pdo->prepare("SELECT status FROM blogs WHERE id = ?");
        $stmt->execute([$blog_id]);
        $blog = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($blog) {
            $new_status = ($blog['status'] === 'published') ? 'draft' : 'published';
            $published_at = ($new_status === 'published') ? date('Y-m-d H:i:s') : null;
            
            $stmt = $pdo->prepare("UPDATE blogs SET status = ?, published_at = ? WHERE id = ?");
            $stmt->execute([$new_status, $published_at, $blog_id]);
            
            logActivity('Toggled blog status', "ID: $blog_id, New status: $new_status");
            $_SESSION['success'] = "Blog status updated to $new_status!";
        }
        
    } catch (PDOException $e) {
        $_SESSION['error'] = "Error updating status: " . $e->getMessage();
    }
    
    header('Location: blogs.php');
    exit;
}

function createSlug($title, $exclude_id = null) {
    $slug = strtolower($title);
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    $slug = trim($slug, '-');
    
    $pdo = getDatabaseConnection();
    
    // Check for uniqueness
    $original_slug = $slug;
    $counter = 1;
    
    while (true) {
        $query = "SELECT id FROM blogs WHERE slug = ?";
        $params = [$slug];
        
        if ($exclude_id) {
            $query .= " AND id != ?";
            $params[] = $exclude_id;
        }
        
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        
        if (!$stmt->fetch()) {
            break;
        }
        
        $slug = $original_slug . '-' . $counter;
        $counter++;
    }
    
    return $slug;
}

function handleBlogImageUpload($fileInputName) {
    if (!isset($_FILES[$fileInputName]) || $_FILES[$fileInputName]['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'No file uploaded or upload error'];
    }
    
    $file = $_FILES[$fileInputName];
    $fileName = $file['name'];
    $fileSize = $file['size'];
    $fileTmpName = $file['tmp_name'];
    $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    
    // Allowed image types
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    
    // Check file size (5MB max)
    if ($fileSize > 5 * 1024 * 1024) {
        return ['success' => false, 'message' => 'File size exceeds maximum limit (5MB)'];
    }
    
    // Check file extension
    if (!in_array($fileType, $allowedTypes)) {
        return ['success' => false, 'message' => 'File type not allowed. Allowed: ' . implode(', ', $allowedTypes)];
    }
    
    // Generate unique filename
    $newFileName = 'blog_' . uniqid() . '.' . $fileType;
    $uploadPath = '../uploads/' . $newFileName;
    
    // Create upload directory if it doesn't exist
    if (!is_dir('../uploads')) {
        mkdir('../uploads', 0755, true);
    }
    
    // Move uploaded file
    if (move_uploaded_file($fileTmpName, $uploadPath)) {
        return ['success' => true, 'filename' => $newFileName, 'original_name' => $fileName];
    } else {
        return ['success' => false, 'message' => 'Failed to move uploaded file'];
    }
}

// Get current blog data for editing
$current_blog = null;
if ($action === 'edit' && $blog_id) {
    try {
        $pdo = getDatabaseConnection();
        $stmt = $pdo->prepare("SELECT * FROM blogs WHERE id = ?");
        $stmt->execute([$blog_id]);
        $current_blog = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $_SESSION['error'] = "Error loading blog data";
    }
}

// Get all blogs for listing
$blogs = [];
try {
    $pdo = getDatabaseConnection();
    $stmt = $pdo->prepare("
        SELECT id, title, slug, excerpt, status, view_count, created_at, updated_at, published_at 
        FROM blogs 
        ORDER BY created_at DESC
    ");
    $stmt->execute();
    $blogs = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error_msg = "Error loading blogs: " . $e->getMessage();
    $_SESSION['error'] = $error_msg;
    error_log($error_msg);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blogs Management - <?php echo APP_NAME; ?></title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Admin Styles -->
    <link rel="stylesheet" href="includes/admin_styles.css">
    
    <!-- TinyMCE Editor (self-hosted, no Cloud/API key) -->
    <script src="assets/tinymce/tinymce.min.js"></script>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
            color: #333;
        }

        .admin-container {
            display: flex;
            min-height: 100vh;
        }

        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 20px;
        }

        .content-header {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 25px;
        }

        .content-title {
            font-size: 28px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 8px;
        }

        .content-subtitle {
            color: #6c757d;
            font-size: 16px;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        .btn-success {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
        }

        .btn-warning {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
        }

        .btn-danger {
            background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%);
            color: white;
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
        }

        /* Blog Form Styles */
        .blog-form-container {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #2c3e50;
        }

        .form-control {
            width: 100%;
            padding: 12px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: #667eea;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        /* Blog List Styles */
        .blog-list-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .blog-list-header {
            padding: 20px 25px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .blog-list-title {
            font-size: 20px;
            font-weight: 600;
        }

        .blog-table {
            width: 100%;
            border-collapse: collapse;
        }

        .blog-table th {
            background: #f8f9fa;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #2c3e50;
            border-bottom: 2px solid #e9ecef;
        }

        .blog-table td {
            padding: 15px;
            border-bottom: 1px solid #e9ecef;
        }

        .blog-table tr:hover {
            background: #f8f9fa;
        }

        .blog-title {
            font-weight: 500;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .blog-excerpt {
            color: #6c757d;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .blog-meta {
            font-size: 12px;
            color: #6c757d;
        }

        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-published {
            background: #d4edda;
            color: #155724;
        }

        .status-draft {
            background: #fff3cd;
            color: #856404;
        }

        .status-archived {
            background: #f8d7da;
            color: #721c24;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        /* Alert Styles */
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* Image Upload Styles */
        .image-upload-area {
            border: 2px dashed #e9ecef;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            transition: border-color 0.3s ease;
        }

        .image-upload-area:hover {
            border-color: #667eea;
        }

        .current-image {
            margin-top: 10px;
            max-width: 200px;
            border-radius: 8px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
                padding: 15px;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .blog-table {
                font-size: 14px;
            }

            .blog-table th,
            .blog-table td {
                padding: 10px;
            }

            .action-buttons {
                flex-direction: column;
            }
        }

        /* Mobile Menu Toggle */
        .mobile-menu-toggle {
            display: none;
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 1001;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 10px;
            border-radius: 8px;
            cursor: pointer;
        }

        @media (max-width: 768px) {
            .mobile-menu-toggle {
                display: block;
            }
        }

        /* Sidebar Overlay */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }

        .sidebar-overlay.active {
            display: block;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <?php include 'includes/sidebar.php'; ?>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <div class="content-header">
                <h1 class="content-title">Blogs Management</h1>
                <p class="content-subtitle">Create and manage your blog posts</p>
                <?php if ($action !== 'new' && $action !== 'edit'): ?>
                    <a href="?action=new" class="btn btn-primary" style="margin-top: 15px;">
                        <i class="fas fa-plus"></i> Create New Blog
                    </a>
                <?php endif; ?>
            </div>

            <!-- Alerts -->
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <!-- Blog Form (for new/edit) -->
            <?php if ($action === 'new' || $action === 'edit'): ?>
                <div class="blog-form-container">
                    <h2 style="margin-bottom: 25px; color: #2c3e50;">
                        <?php echo $action === 'edit' ? 'Edit Blog' : 'Create New Blog'; ?>
                    </h2>

                    <form method="POST" enctype="multipart/form-data" id="blogForm">
                        <input type="hidden" name="action" value="<?php echo $action === 'new' ? 'add' : $action; ?>">
                        <input type="hidden" name="blog_id" value="<?php echo $current_blog['id'] ?? ''; ?>">
                        <input type="hidden" name="current_featured_image" value="<?php echo $current_blog['featured_image'] ?? ''; ?>">

                        <div class="form-group">
                            <label class="form-label">Blog Title *</label>
                            <input type="text" name="title" class="form-control" required
                                   value="<?php echo $current_blog['title'] ?? ''; ?>"
                                   placeholder="Enter blog title">
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-control">
                                    <option value="draft" <?php echo ($current_blog['status'] ?? '') === 'draft' ? 'selected' : ''; ?>>Draft</option>
                                    <option value="published" <?php echo ($current_blog['status'] ?? '') === 'published' ? 'selected' : ''; ?>>Published</option>
                                    <option value="archived" <?php echo ($current_blog['status'] ?? '') === 'archived' ? 'selected' : ''; ?>>Archived</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Excerpt</label>
                                <input type="text" name="excerpt" class="form-control"
                                       value="<?php echo $current_blog['excerpt'] ?? ''; ?>"
                                       placeholder="Brief description (optional)">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Content *</label>
                            <textarea name="content" id="blogContent" class="form-control" rows="15"
                                      placeholder="Write your blog content here..."><?php echo $current_blog['content'] ?? ''; ?></textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Featured Image</label>
                            <div class="image-upload-area">
                                <input type="file" name="featured_image" id="featuredImage" accept="image/*" style="display: none;">
                                <label for="featuredImage" style="cursor: pointer;">
                                    <i class="fas fa-cloud-upload-alt" style="font-size: 24px; color: #667eea;"></i>
                                    <p style="margin: 10px 0 5px 0; color: #6c757d;">Click to upload featured image</p>
                                    <small style="color: #6c757d;">Allowed: JPG, PNG, GIF, WebP (Max: 5MB)</small>
                                </label>
                            </div>
                            <?php if ($current_blog['featured_image'] ?? ''): ?>
                                <div style="margin-top: 10px;">
                                    <small style="color: #6c757d;">Current image:</small><br>
                                    <img src="../uploads/<?php echo $current_blog['featured_image']; ?>" alt="Current featured image" class="current-image">
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Meta Title</label>
                                <input type="text" name="meta_title" class="form-control"
                                       value="<?php echo $current_blog['meta_title'] ?? ''; ?>"
                                       placeholder="SEO meta title (optional)">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Meta Keywords</label>
                                <input type="text" name="meta_keywords" class="form-control"
                                       value="<?php echo $current_blog['meta_keywords'] ?? ''; ?>"
                                       placeholder="SEO keywords (optional)">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Meta Description</label>
                            <textarea name="meta_description" class="form-control" rows="3"
                                      placeholder="SEO meta description (optional)"><?php echo $current_blog['meta_description'] ?? ''; ?></textarea>
                        </div>

                        <div style="display: flex; gap: 10px; margin-top: 25px;">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i>
                                <?php echo $action === 'edit' ? 'Update Blog' : 'Create Blog'; ?>
                            </button>
                            <a href="blogs.php" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            <?php endif; ?>

            <!-- Blog List -->
            <?php if ($action !== 'new' && $action !== 'edit'): ?>
                <div class="blog-list-container">
                    <div class="blog-list-header">
                        <h2 class="blog-list-title">All Blogs</h2>
                        <span style="background: rgba(255,255,255,0.2); padding: 5px 15px; border-radius: 20px; font-size: 14px;">
                            <?php echo count($blogs); ?> blogs
                        </span>
                    </div>

                    <?php if (empty($blogs)): ?>
                        <div style="padding: 40px; text-align: center; color: #6c757d;">
                            <i class="fas fa-blog" style="font-size: 48px; margin-bottom: 15px; opacity: 0.5;"></i>
                            <p>No blogs found. <a href="?action=new">Create your first blog</a></p>
                        </div>
                    <?php else: ?>
                        <table class="blog-table">
                            <thead>
                                <tr>
                                    <th>Blog</th>
                                    <th>Status</th>
                                    <th>Views</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($blogs as $blog): ?>
                                    <tr>
                                        <td>
                                            <div class="blog-title"><?php echo htmlspecialchars($blog['title']); ?></div>
                                            <?php if ($blog['excerpt']): ?>
                                                <div class="blog-excerpt"><?php echo htmlspecialchars(substr($blog['excerpt'], 0, 100)) . '...'; ?></div>
                                            <?php endif; ?>
                                            <div class="blog-meta">
                                                Slug: <?php echo htmlspecialchars($blog['slug']); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="status-badge status-<?php echo $blog['status']; ?>">
                                                <?php echo ucfirst($blog['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo number_format($blog['view_count']); ?></td>
                                        <td>
                                            <div class="blog-meta">
                                                <?php echo formatDateTime($blog['created_at'], 'M j, Y'); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="?action=edit&id=<?php echo $blog['id']; ?>" class="btn btn-sm btn-primary">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="?action=toggle_status&id=<?php echo $blog['id']; ?>" 
                                                   class="btn btn-sm btn-<?php echo $blog['status'] === 'published' ? 'warning' : 'success'; ?>"
                                                   onclick="return confirm('Are you sure you want to <?php echo $blog['status'] === 'published' ? 'unpublish' : 'publish'; ?> this blog?')">
                                                    <i class="fas fa-<?php echo $blog['status'] === 'published' ? 'eye-slash' : 'eye'; ?>"></i>
                                                </a>
                                                <a href="?action=delete&id=<?php echo $blog['id']; ?>" 
                                                   class="btn btn-sm btn-danger"
                                                   onclick="return confirm('Are you sure you want to delete this blog? This action cannot be undone.')">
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
            <?php endif; ?>
        </main>
    </div>

    <!-- Scripts -->
    <script>
        // Initialize TinyMCE
        tinymce.init({
            selector: '#blogContent',
            base_url: 'assets/tinymce',
            suffix: '.min',
            height: 400,
            plugins: [
                'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
                'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                'insertdatetime', 'media', 'table', 'help', 'wordcount'
            ],
            toolbar: 'undo redo | blocks | bold italic forecolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image | preview media | help',
            promotion: false,
            branding: false,
            content_style: 'body { font-family: Arial, sans-serif; font-size: 14px; }',
            setup: function(editor) {
                // Add form validation before submission
                editor.on('init', function() {
                    const form = document.getElementById('blogForm');
                    if (form) {
                        form.addEventListener('submit', function(e) {
                            const content = tinymce.get('blogContent').getContent();
                            if (content.trim() === '') {
                                e.preventDefault();
                                alert('Please enter blog content before submitting.');
                                tinymce.get('blogContent').focus();
                                return false;
                            }
                        });
                    }
                });
            }
        });

        // Image upload preview
        document.getElementById('featuredImage').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.createElement('img');
                    preview.src = e.target.result;
                    preview.style.maxWidth = '200px';
                    preview.style.marginTop = '10px';
                    preview.style.borderRadius = '8px';
                    
                    const container = document.querySelector('.image-upload-area');
                    const existingPreview = container.querySelector('img');
                    if (existingPreview) {
                        container.removeChild(existingPreview);
                    }
                    container.appendChild(preview);
                };
                reader.readAsDataURL(file);
            }
        });

        // Sidebar toggle for mobile
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        }

        function closeSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
        }
    </script>
</body>
</html>
