<?php
/**
 * RASA Admin - Consultation Requests Page (Modern & Responsive)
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

// Initialize variables
$message = '';
$search = $_GET['search'] ?? '';
$status_filter = $_GET['status'] ?? '';
$page = max(1, (int)($_GET['page'] ?? 1));
$per_page = 10;
$offset = ($page - 1) * $per_page;

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    try {
        $pdo = getDatabaseConnection();
        
        $stmt = $pdo->prepare("UPDATE consultation_requests SET status = ? WHERE id = ?");
        $stmt->execute([$_POST['status'], $_POST['id']]);
        
        $_SESSION['message'] = 'Status updated successfully';
        logActivity('Status Updated', "Consultation request ID: " . $_POST['id'] . " -> " . $_POST['status']);
        
        header('Location: consultation_requests.php');
        exit;
    } catch (Exception $e) {
        $_SESSION['message'] = 'Error updating status: ' . $e->getMessage();
        logActivity('Status Update Error', $e->getMessage());
    }
}

// Handle bulk actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bulk_action'])) {
    try {
        $pdo = getDatabaseConnection();
        $selected_ids = $_POST['selected_ids'] ?? [];
        
        if (!empty($selected_ids) && is_array($selected_ids)) {
            $placeholders = str_repeat('?,', count($selected_ids));
            
            switch ($_POST['bulk_action']) {
                case 'delete':
                    $stmt = $pdo->prepare("DELETE FROM consultation_requests WHERE id IN ($placeholders)");
                    $stmt->execute($selected_ids);
                    $_SESSION['message'] = count($selected_ids) . ' consultation request(s) deleted successfully';
                    break;
                    
                case 'mark_contacted':
                    $stmt = $pdo->prepare("UPDATE consultation_requests SET status = 'contacted' WHERE id IN ($placeholders)");
                    $stmt->execute($selected_ids);
                    $_SESSION['message'] = count($selected_ids) . ' consultation request(s) marked as contacted';
                    break;
                    
                case 'mark_quoted':
                    $stmt = $pdo->prepare("UPDATE consultation_requests SET status = 'quoted' WHERE id IN ($placeholders)");
                    $stmt->execute($selected_ids);
                    $_SESSION['message'] = count($selected_ids) . ' consultation request(s) marked as quoted';
                    break;
                    
                case 'mark_completed':
                    $stmt = $pdo->prepare("UPDATE consultation_requests SET status = 'completed' WHERE id IN ($placeholders)");
                    $stmt->execute($selected_ids);
                    $_SESSION['message'] = count($selected_ids) . ' consultation request(s) marked as completed';
                    break;
            }
        }
        
        header('Location: consultation_requests.php');
        exit;
    } catch (Exception $e) {
        $_SESSION['message'] = 'Bulk action failed: ' . $e->getMessage();
        logActivity('Bulk Action Error', $e->getMessage());
    }
}

// Fetch consultation requests with pagination and filtering
try {
    $pdo = getDatabaseConnection();
    
    // Build WHERE clause
    $where_conditions = [];
    $params = [];
    
    if (!empty($search)) {
        $where_conditions[] = "(name LIKE ? OR email LIKE ? OR phone LIKE ? OR institution LIKE ? OR services_required LIKE ?)";
        $search_param = '%' . $search . '%';
        $params = array_fill(0, 5, $search_param);
    }
    
    if (!empty($status_filter)) {
        $where_conditions[] = "status = ?";
        $params[] = $status_filter;
    }
    
    $where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';
    
    // Get total count
    $count_sql = "SELECT COUNT(*) as total FROM consultation_requests $where_clause";
    $count_stmt = $pdo->prepare($count_sql);
    $count_stmt->execute($params);
    $total_records = $count_stmt->fetchColumn();
    
    // Get records with pagination
    $sql = "SELECT * FROM consultation_requests $where_clause ORDER BY submission_date DESC LIMIT ? OFFSET ?";
    $params[] = $per_page;
    $params[] = $offset;
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $submissions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Calculate pagination
    $total_pages = ceil($total_records / $per_page);
    
} catch (Exception $e) {
    $submissions = [];
    $message = 'Database error: ' . $e->getMessage();
    logActivity('Database Error', $e->getMessage());
    $total_records = 0;
    $total_pages = 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultation Requests - RASA Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            color: #333;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            background: linear-gradient(135deg, #1a1a2e 0%, #0d1f3c 100%);
            color: white;
            padding: 20px 0;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        
        .header p {
            margin: 8px 0 0;
            opacity: 0.9;
            font-size: 14px;
        }
        
        .controls {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }
        
        .search-box {
            flex: 1;
            min-width: 250px;
        }
        
        .search-input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.3s;
        }
        
        .search-input:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 3px rgba(0,123,255,0.1);
        }
        
        .filter-select {
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            background: white;
            cursor: pointer;
        }
        
        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-primary {
            background: #007bff;
            color: white;
        }
        
        .btn-success {
            background: #28a745;
            color: white;
        }
        
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        
        .stats-row {
            display: flex;
            gap: 20px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            flex: 1;
            min-width: 200px;
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        
        .stat-number {
            font-size: 32px;
            font-weight: 700;
            color: #007bff;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 14px;
            color: #666;
            font-weight: 500;
        }
        
        .table-container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .table-header {
            background: #f8f9fa;
            padding: 15px 20px;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .table-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin: 0;
        }
        
        .bulk-actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        .table-wrapper {
            overflow-x: auto;
            max-height: 600px;
            overflow-y: auto;
        }
        
        .consultation-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        
        .consultation-table th {
            background: #f8f9fa;
            padding: 12px 8px;
            text-align: left;
            font-weight: 600;
            color: #495057;
            border-bottom: 2px solid #dee2e6;
            position: sticky;
            top: 0;
            z-index: 10;
        }
        
        .consultation-table td {
            padding: 12px 8px;
            border-bottom: 1px solid #dee2e6;
            vertical-align: top;
        }
        
        .consultation-table tr:hover {
            background: #f8f9fa;
        }
        
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            white-space: nowrap;
        }
        
        .status-new {
            background: #007bff;
            color: white;
        }
        
        .status-contacted {
            background: #ffc107;
            color: #212529;
        }
        
        .status-quoted {
            background: #28a745;
            color: white;
        }
        
        .status-completed {
            background: #28a745;
            color: white;
        }
        
        .action-btn {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            transition: all 0.3s;
        }
        
        .action-btn:hover {
            background: #0056b3;
            color: white;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        
        .pagination a {
            padding: 8px 16px;
            border: 1px solid #ddd;
            border-radius: 4px;
            text-decoration: none;
            color: #333;
            transition: all 0.3s;
        }
        
        .pagination a:hover {
            background: #007bff;
            color: white;
        }
        
        .pagination .current {
            background: #007bff;
            color: white;
            border-color: #007bff;
        }
        
        .message {
            padding: 15px 20px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-weight: 500;
        }
        
        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }
        
        .empty-state i {
            font-size: 48px;
            color: #ddd;
            margin-bottom: 20px;
        }
        
        .checkbox {
            width: 18px;
            height: 18px;
            margin-right: 8px;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }
            
            .controls {
                flex-direction: column;
                gap: 10px;
            }
            
            .search-box {
                min-width: 100%;
            }
            
            .stats-row {
                flex-direction: column;
                gap: 15px;
            }
            
            .stat-card {
                min-width: 100%;
            }
            
            .table-header {
                flex-direction: column;
                align-items: stretch;
                gap: 15px;
            }
            
            .consultation-table {
                font-size: 12px;
            }
            
            .consultation-table th,
            .consultation-table td {
                padding: 8px 6px;
            }
            
            .action-btn {
                padding: 4px 8px;
                font-size: 11px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Consultation Requests</h1>
            <p>Manage and track all consultation requests from potential clients</p>
        </div>
        
        <?php if (isset($_SESSION['message'])): ?>
            <div class="message <?php echo strpos($_SESSION['message'], 'Error') !== false ? 'error' : 'success'; ?>">
                <?php echo htmlspecialchars($_SESSION['message']); ?>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>
        
        <div class="controls">
            <div class="search-box">
                <form method="GET" action="consultation_requests.php">
                    <input type="text" name="search" placeholder="Search by name, email, phone, institution..." 
                           value="<?php echo htmlspecialchars($search); ?>" 
                           class="search-input">
                </form>
            </div>
            
            <div class="search-box">
                <form method="GET" action="consultation_requests.php">
                    <select name="status" class="filter-select" onchange="this.form.submit()">
                        <option value="">All Status</option>
                        <option value="new" <?php echo $status_filter === 'new' ? 'selected' : ''; ?>>New</option>
                        <option value="contacted" <?php echo $status_filter === 'contacted' ? 'selected' : ''; ?>>Contacted</option>
                        <option value="quoted" <?php echo $status_filter === 'quoted' ? 'selected' : ''; ?>>Quoted</option>
                        <option value="completed" <?php echo $status_filter === 'completed' ? 'selected' : ''; ?>>Completed</option>
                    </select>
                </form>
            </div>
            
            <?php if (!empty($submissions)): ?>
                <a href="consultation_requests.php" class="btn btn-primary">
                    <i class="fas fa-refresh"></i> Refresh
                </a>
            <?php endif; ?>
        </div>
        
        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-number"><?php echo number_format($total_records); ?></div>
                <div class="stat-label">Total Requests</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-number"><?php echo count(array_filter($submissions, fn($s) => $s['status'] === 'new')); ?></div>
                <div class="stat-label">New</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-number"><?php echo count(array_filter($submissions, fn($s) => $s['status'] === 'contacted')); ?></div>
                <div class="stat-label">Contacted</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-number"><?php echo count(array_filter($submissions, fn($s) => $s['status'] === 'quoted')); ?></div>
                <div class="stat-label">Quoted</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-number"><?php echo count(array_filter($submissions, fn($s) => $s['status'] === 'completed')); ?></div>
                <div class="stat-label">Completed</div>
            </div>
        </div>
        
        <div class="table-container">
            <div class="table-header">
                <div class="table-title">Consultation Requests</div>
                <div class="bulk-actions">
                    <button class="btn btn-success" onclick="enableBulkActions()">
                        <i class="fas fa-check-square"></i> Select Multiple
                    </button>
                </div>
            </div>
            
            <?php if (empty($submissions)): ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <h3>No consultation requests found</h3>
                    <p>Consultation requests will appear here when users submit the form on your website.</p>
                </div>
            <?php else: ?>
                <div class="table-wrapper">
                    <form id="bulkForm" method="POST" style="display: none;">
                        <input type="hidden" name="bulk_action" id="bulkAction">
                        <input type="hidden" name="selected_ids" id="selectedIds">
                    </form>
                    
                    <table class="consultation-table">
                        <thead>
                            <tr>
                                <th style="width: 40px;">
                                    <input type="checkbox" id="selectAll" onchange="toggleAllCheckboxes(this)">
                                </th>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Institution</th>
                                <th>Services</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($submissions as $submission): ?>
                                <tr>
                                    <td>
                                        <input type="checkbox" class="checkbox" value="<?php echo $submission['id']; ?>" 
                                               onchange="updateBulkSelection()">
                                    </td>
                                    <td><?php echo htmlspecialchars($submission['name']); ?></td>
                                    <td><?php echo htmlspecialchars($submission['email']); ?></td>
                                    <td><?php echo htmlspecialchars($submission['phone'] ?: 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($submission['institution'] ?: 'N/A'); ?></td>
                                    <td>
                                        <?php 
                                            $services = $submission['services_required'] ?? '';
                                            echo strlen($services) > 50 ? htmlspecialchars(substr($services, 0, 50)) . '...' : htmlspecialchars($services ?: 'N/A');
                                        ?>
                                    </td>
                                    <td>
                                        <span class="status-badge status-<?php echo $submission['status']; ?>">
                                            <?php echo ucfirst($submission['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M j, Y', strtotime($submission['submission_date'])); ?></td>
                                    <td>
                                        <button class="action-btn" onclick="viewDetails(<?php echo $submission['id']; ?>)">
                                            <i class="fas fa-eye"></i> View
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    
                    <?php if ($total_pages > 1): ?>
                        <div class="pagination">
                            <?php if ($page > 1): ?>
                                <a href="?page=<?php echo $page - 1; ?><?php echo !empty($search) ? '' : '&search=' . urlencode($search); ?><?php echo !empty($status_filter) ? '' : '&status=' . urlencode($status_filter); ?>">
                                    <i class="fas fa-chevron-left"></i> Previous
                                </a>
                            <?php endif; ?>
                            
                            <span>Page <?php echo $page; ?> of <?php echo $total_pages; ?></span>
                            
                            <?php if ($page < $total_pages): ?>
                                <a href="?page=<?php echo $page + 1; ?><?php echo !empty($search) ? '' : '&search=' . urlencode($search); ?><?php echo !empty($status_filter) ? '' : '&status=' . urlencode($status_filter); ?>">
                                    <i class="fas fa-chevron-right"></i> Next
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
        function toggleAllCheckboxes(checkbox) {
            const checkboxes = document.querySelectorAll('.checkbox');
            checkboxes.forEach(cb => cb.checked = checkbox.checked);
            updateBulkActionsVisibility();
        }
        
        function updateBulkSelection() {
            const checkboxes = document.querySelectorAll('.checkbox:checked');
            const selectedIds = Array.from(checkboxes).map(cb => cb.value);
            document.getElementById('selectedIds').value = selectedIds.join(',');
            updateBulkActionsVisibility();
        }
        
        function updateBulkActionsVisibility() {
            const checkboxes = document.querySelectorAll('.checkbox:checked');
            const bulkActions = document.querySelector('.bulk-actions');
            const bulkForm = document.getElementById('bulkForm');
            
            if (checkboxes.length > 0) {
                bulkActions.style.display = 'flex';
                bulkForm.style.display = 'block';
            } else {
                bulkActions.style.display = 'none';
                bulkForm.style.display = 'none';
            }
        }
        
        function enableBulkActions() {
            const bulkActions = document.querySelector('.bulk-actions');
            const selectAllCheckbox = document.getElementById('selectAll');
            
            if (bulkActions.innerHTML.includes('Select Multiple')) {
                bulkActions.innerHTML = `
                    <button class="btn btn-danger" onclick="performBulkAction('delete')">
                        <i class="fas fa-trash"></i> Delete Selected
                    </button>
                    <button class="btn btn-success" onclick="performBulkAction('mark_contacted')">
                        <i class="fas fa-phone"></i> Mark Contacted
                    </button>
                    <button class="btn" onclick="performBulkAction('mark_quoted')">
                        <i class="fas fa-file-invoice"></i> Mark Quoted
                    </button>
                    <button class="btn" onclick="performBulkAction('mark_completed')">
                        <i class="fas fa-check"></i> Mark Completed
                    </button>
                    <button class="btn btn-primary" onclick="cancelBulkSelection()">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                `;
                selectAllCheckbox.style.display = 'inline';
            } else {
                bulkActions.innerHTML = `
                    <button class="btn btn-success" onclick="enableBulkActions()">
                        <i class="fas fa-check-square"></i> Select Multiple
                    </button>
                `;
                selectAllCheckbox.style.display = 'none';
                // Uncheck all boxes
                document.querySelectorAll('.checkbox').forEach(cb => cb.checked = false);
            }
        }
        
        function performBulkAction(action) {
            const selectedIds = document.getElementById('selectedIds').value;
            
            if (!selectedIds) {
                alert('Please select at least one consultation request');
                return;
            }
            
            if (confirm('Are you sure you want to perform this action on ' + selectedIds.split(',').length + ' selected request(s)?')) {
                document.getElementById('bulkAction').value = action;
                document.getElementById('bulkForm').submit();
            }
        }
        
        function cancelBulkSelection() {
            enableBulkActions();
            document.querySelectorAll('.checkbox').forEach(cb => cb.checked = false);
        }
        
        function viewDetails(id) {
            // Simple details view - you can enhance this with a modal
            alert('Viewing details for consultation request ID: ' + id);
            // You can implement a modal here to show full details
        }
        
        // Initialize bulk actions visibility
        document.addEventListener('DOMContentLoaded', updateBulkActionsVisibility);
    </script>
</body>
</html>
