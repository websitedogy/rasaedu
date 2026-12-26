<?php
/**
 * RASA Admin - Consultation Requests Page
 * Fixed Version:
 * - View modal shows all details correctly
 * - File link uses download.php?id= (no more 404)
 * - Status update uses correct POST fields
 * - Pagination preserves search/filter params
 * - Bulk actions working
 */

session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

define('ADMIN_ACCESS', true);
require_once 'config/db.php';

// ─── Handle Status Update (AJAX) ─────────────────────────────────────────────
// Handled by admin_handler.php — see updateStatus() JS below

// ─── Handle Delete ────────────────────────────────────────────────────────────
$action        = $_GET['action'] ?? '';
$submission_id = (int)($_GET['id'] ?? 0);

if ($action === 'delete' && $submission_id > 0) {
    try {
        $pdo  = getDatabaseConnection();
        $stmt = $pdo->prepare("SELECT name, email, file_name FROM consultation_requests WHERE id = ?");
        $stmt->execute([$submission_id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            // Delete file from disk if present
            if (!empty($row['file_name'])) {
                $diskPath = dirname(__DIR__) . '/uploads/consultations/' . basename($row['file_name']);
                if (file_exists($diskPath)) {
                    unlink($diskPath);
                }
            }

            $pdo->prepare("DELETE FROM consultation_requests WHERE id = ?")->execute([$submission_id]);
            logActivity('Deleted Consultation Request', "ID: $submission_id, Name: {$row['name']}");
            $_SESSION['message'] = 'Consultation request deleted successfully.';
        }
    } catch (Exception $e) {
        $_SESSION['message'] = 'Error deleting: ' . $e->getMessage();
        logActivity('Delete Error', $e->getMessage());
    }
    header('Location: consultation_requests.php');
    exit;
}


// ─── Handle Bulk Actions ──────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bulk_action'])) {
    try {
        $pdo          = getDatabaseConnection();
        $selected_ids = array_filter(array_map('intval', (array)($_POST['selected_ids'] ?? [])));

        if (!empty($selected_ids)) {
            $placeholders = implode(',', array_fill(0, count($selected_ids), '?'));

            switch ($_POST['bulk_action']) {
                case 'delete':
                    // Delete files first
                    $rows = $pdo->prepare("SELECT file_name FROM consultation_requests WHERE id IN ($placeholders)");
                    $rows->execute($selected_ids);
                    foreach ($rows->fetchAll(PDO::FETCH_ASSOC) as $r) {
                        if (!empty($r['file_name'])) {
                            $dp = dirname(__DIR__) . '/uploads/consultations/' . basename($r['file_name']);
                            if (file_exists($dp)) unlink($dp);
                        }
                    }
                    $pdo->prepare("DELETE FROM consultation_requests WHERE id IN ($placeholders)")->execute($selected_ids);
                    $_SESSION['message'] = count($selected_ids) . ' request(s) deleted.';
                    break;

                case 'mark_contacted':
                    $pdo->prepare("UPDATE consultation_requests SET status = 'contacted' WHERE id IN ($placeholders)")->execute($selected_ids);
                    $_SESSION['message'] = count($selected_ids) . ' request(s) marked as Contacted.';
                    break;

                case 'mark_quoted':
                    $pdo->prepare("UPDATE consultation_requests SET status = 'quoted' WHERE id IN ($placeholders)")->execute($selected_ids);
                    $_SESSION['message'] = count($selected_ids) . ' request(s) marked as Quoted.';
                    break;

                case 'mark_completed':
                    $pdo->prepare("UPDATE consultation_requests SET status = 'completed' WHERE id IN ($placeholders)")->execute($selected_ids);
                    $_SESSION['message'] = count($selected_ids) . ' request(s) marked as Completed.';
                    break;
            }
        } else {
            $_SESSION['message'] = 'No requests selected.';
        }
    } catch (Exception $e) {
        $_SESSION['message'] = 'Bulk action failed: ' . $e->getMessage();
        logActivity('Bulk Action Error', $e->getMessage());
    }
    header('Location: consultation_requests.php');
    exit;
}

// ─── Fetch Data ───────────────────────────────────────────────────────────────
$search        = trim($_GET['search'] ?? '');
$status_filter = trim($_GET['status'] ?? '');
$page          = max(1, (int)($_GET['page'] ?? 1));
$per_page      = 10;
$offset        = ($page - 1) * $per_page;

$submissions   = [];
$total_records = 0;
$total_pages   = 0;
$db_error      = '';

try {
    $pdo    = getDatabaseConnection();
    $where  = [];
    $params = [];

    if (!empty($search)) {
        $where[]  = "(name LIKE ? OR email LIKE ? OR phone LIKE ? OR institution LIKE ? OR services_required LIKE ?)";
        $sp       = '%' . $search . '%';
        $params   = array_merge($params, [$sp, $sp, $sp, $sp, $sp]);
    }

    if (!empty($status_filter)) {
        $where[]  = "status = ?";
        $params[] = $status_filter;
    }

    $where_sql = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

    // Count
    $count_stmt = $pdo->prepare("SELECT COUNT(*) FROM consultation_requests $where_sql");
    $count_stmt->execute($params);
    $total_records = (int)$count_stmt->fetchColumn();
    $total_pages   = (int)ceil($total_records / $per_page);

    // Records
    $data_params   = array_merge($params, [$per_page, $offset]);
    $stmt          = $pdo->prepare("SELECT * FROM consultation_requests $where_sql ORDER BY submission_date DESC LIMIT ? OFFSET ?");
    $stmt->execute($data_params);
    $submissions   = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Status counts (all records, no filter)
    $status_counts = $pdo->query("
        SELECT status, COUNT(*) as cnt FROM consultation_requests GROUP BY status
    ")->fetchAll(PDO::FETCH_KEY_PAIR);

} catch (Exception $e) {
    $db_error = 'Database error: ' . $e->getMessage();
    logActivity('Database Error', $e->getMessage());
}

// Build pagination URL
function paginateUrl($page, $search, $status) {
    $params = ['page' => $page];
    if (!empty($search))  $params['search'] = $search;
    if (!empty($status))  $params['status'] = $status;
    return 'consultation_requests.php?' . http_build_query($params);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultation Requests - RASA Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="includes/admin_styles.css">
    <style>
        /* ── Layout ── */
        .page-header {
            background: linear-gradient(135deg, #1a1a2e 0%, #0d1f3c 100%);
            color: white;
            padding: 24px 28px;
            border-radius: 12px;
            margin-bottom: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }
        .page-header h1 { font-size: 22px; font-weight: 700; margin: 0; }
        .page-header p  { margin: 4px 0 0; opacity: 0.85; font-size: 13px; }

        /* ── Flash message ── */
        .flash {
            padding: 14px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
            font-size: 14px;
        }
        .flash.success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .flash.error   { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

        /* ── Controls bar ── */
        .controls {
            display: flex;
            gap: 12px;
            margin-bottom: 22px;
            flex-wrap: wrap;
            align-items: center;
        }
        .controls input[type="text"],
        .controls select {
            padding: 10px 14px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            background: white;
            outline: none;
            transition: border-color .2s;
        }
        .controls input[type="text"]:focus,
        .controls select:focus { border-color: #007bff; box-shadow: 0 0 0 3px rgba(0,123,255,.12); }
        .controls input[type="text"] { flex: 1; min-width: 220px; }
        .btn {
            padding: 10px 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            transition: all .2s;
            white-space: nowrap;
        }
        .btn:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(0,0,0,.15); }
        .btn-primary { background: #007bff; color: white; }
        .btn-danger  { background: #dc3545; color: white; }
        .btn-success { background: #28a745; color: white; }
        .btn-warning { background: #ffc107; color: #212529; }
        .btn-secondary { background: #6c757d; color: white; }
        .btn-sm { padding: 6px 12px; font-size: 12px; }

        /* ── Stat cards ── */
        .stats-row {
            display: flex;
            gap: 16px;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 18px 22px;
            flex: 1;
            min-width: 130px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
            border-left: 4px solid #007bff;
        }
        .stat-card.new-card      { border-color: #007bff; }
        .stat-card.contacted-card{ border-color: #ffc107; }
        .stat-card.quoted-card   { border-color: #17a2b8; }
        .stat-card.completed-card{ border-color: #28a745; }
        .stat-number { font-size: 28px; font-weight: 700; color: #1a1a2e; }
        .stat-label  { font-size: 12px; color: #6c757d; font-weight: 600; text-transform: uppercase; letter-spacing: .5px; margin-top: 4px; }

        /* ── Table ── */
        .table-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,.08);
            overflow: hidden;
        }
        .table-toolbar {
            padding: 16px 20px;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            background: #f8f9fa;
        }
        .table-toolbar-title { font-size: 16px; font-weight: 700; color: #1a1a2e; }
        .bulk-bar { display: none; gap: 8px; flex-wrap: wrap; }
        .bulk-bar.visible { display: flex; }

        .table-wrapper { overflow-x: auto; max-height: 62vh; overflow-y: auto; }
        table.cr-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13.5px;
            min-width: 1000px;
        }
        table.cr-table thead {
            position: sticky;
            top: 0;
            z-index: 10;
            background: #f8f9fa;
        }
        table.cr-table th {
            padding: 12px 10px;
            text-align: left;
            font-weight: 700;
            color: #495057;
            border-bottom: 2px solid #dee2e6;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .4px;
        }
        table.cr-table td {
            padding: 12px 10px;
            border-bottom: 1px solid #e9ecef;
            vertical-align: middle;
            color: #333;
        }
        table.cr-table tbody tr:hover { background: #f8f9fa; }

        /* Status badge */
        .badge {
            padding: 4px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .4px;
            display: inline-block;
        }
        .badge-new       { background: #cce5ff; color: #004085; }
        .badge-contacted { background: #fff3cd; color: #856404; }
        .badge-quoted    { background: #d1ecf1; color: #0c5460; }
        .badge-completed { background: #d4edda; color: #155724; }

        /* Status dropdown */
        .status-select {
            padding: 5px 8px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 12px;
            cursor: pointer;
            background: white;
        }
        .status-select:focus { outline: none; border-color: #007bff; }

        /* Action buttons */
        .action-group { display: flex; gap: 6px; align-items: center; flex-wrap: nowrap; }
        .btn-icon {
            width: 30px; height: 30px;
            border: none; border-radius: 6px;
            cursor: pointer; font-size: 13px;
            display: inline-flex; align-items: center; justify-content: center;
            transition: all .2s;
            text-decoration: none;
        }
        .btn-icon:hover { transform: translateY(-1px); }
        .btn-icon.view   { background: #e3f2fd; color: #1565c0; }
        .btn-icon.delete { background: #fdecea; color: #c62828; }

        /* Ellipsis text */
        .ellipsis { max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; display: block; }

        /* Empty state */
        .empty-state { text-align: center; padding: 60px 20px; color: #6c757d; }
        .empty-state i { font-size: 52px; color: #dee2e6; display: block; margin-bottom: 16px; }

        /* Pagination */
        .pagination-wrapper { padding: 18px 20px; border-top: 1px solid #e9ecef; background: #f8f9fa; }
        .pagination { display: flex; gap: 8px; justify-content: center; align-items: center; flex-wrap: wrap; }
        .page-link {
            padding: 7px 14px;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            text-decoration: none;
            color: #495057;
            font-size: 13px;
            font-weight: 500;
            transition: all .2s;
        }
        .page-link:hover, .page-link.active { background: #007bff; color: white; border-color: #007bff; }
        .page-info { font-size: 13px; color: #6c757d; }

        /* ── Modal ── */
        .modal-overlay {
            display: none;
            position: fixed; inset: 0;
            background: rgba(0,0,0,.55);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .modal-overlay.show { display: flex; }
        .modal-box {
            background: white;
            border-radius: 14px;
            width: 100%;
            max-width: 680px;
            max-height: 88vh;
            display: flex;
            flex-direction: column;
            box-shadow: 0 20px 60px rgba(0,0,0,.3);
            animation: slideIn .2s ease;
        }
        @keyframes slideIn { from { transform: translateY(-20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        .modal-head {
            padding: 20px 24px;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(135deg, #1a1a2e, #0d1f3c);
            color: white;
            border-radius: 14px 14px 0 0;
        }
        .modal-head h3 { margin: 0; font-size: 17px; }
        .modal-close-btn {
            background: rgba(255,255,255,.15);
            border: none; border-radius: 50%;
            width: 32px; height: 32px; cursor: pointer;
            font-size: 18px; color: white; line-height: 1;
            display: flex; align-items: center; justify-content: center;
            transition: background .2s;
        }
        .modal-close-btn:hover { background: rgba(255,255,255,.3); }
        .modal-body { padding: 24px; overflow-y: auto; flex: 1; }
        .modal-foot {
            padding: 14px 24px;
            border-top: 1px solid #e9ecef;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            background: #f8f9fa;
            border-radius: 0 0 14px 14px;
        }

        /* Detail grid inside modal */
        .detail-grid { display: grid; gap: 14px; }
        .detail-item { display: grid; grid-template-columns: 150px 1fr; gap: 8px; font-size: 14px; align-items: start; }
        .detail-label { font-weight: 700; color: #495057; }
        .detail-value { color: #212529; word-break: break-word; }
        .detail-value a { color: #007bff; text-decoration: none; font-weight: 500; }
        .detail-value a:hover { text-decoration: underline; }
        .detail-section-title {
            font-weight: 700; font-size: 12px; text-transform: uppercase;
            letter-spacing: .5px; color: #6c757d;
            padding-bottom: 6px; border-bottom: 1px solid #e9ecef;
            margin-top: 8px;
        }

        /* Toast */
        #toast {
            position: fixed; top: 22px; right: 22px;
            padding: 13px 20px; border-radius: 8px;
            font-size: 14px; font-weight: 600;
            color: white; z-index: 9999;
            display: none;
            box-shadow: 0 4px 20px rgba(0,0,0,.2);
        }
        #toast.success { background: #28a745; }
        #toast.error   { background: #dc3545; }

        /* Responsive */
        @media (max-width: 768px) {
            .stats-row { gap: 10px; }
            .stat-card  { min-width: 45%; }
            .detail-item { grid-template-columns: 1fr; gap: 2px; }
        }
    </style>
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>

    <main class="main-content">
        <?php include 'includes/header.php'; ?>

        <div class="container" style="padding: 24px;">

            <div class="page-header">
                <div>
                    <h1><i class="fas fa-clipboard-list" style="margin-right:10px;"></i>Consultation Requests</h1>
                    <p>Manage and respond to all consultation requests from clients</p>
                </div>
                <span style="opacity:.8; font-size:13px;"><?php echo number_format($total_records); ?> total records</span>
            </div>

            <?php
            // Flash message
            $flash = $_SESSION['message'] ?? '';
            if (!empty($flash)) {
                unset($_SESSION['message']);
                $ftype = (stripos($flash, 'error') !== false || stripos($flash, 'fail') !== false) ? 'error' : 'success';
                echo "<div class='flash $ftype'>" . htmlspecialchars($flash) . "</div>";
            }
            if (!empty($db_error)) {
                echo "<div class='flash error'>" . htmlspecialchars($db_error) . "</div>";
            }
            ?>

            <!-- Stats -->
            <div class="stats-row">
                <div class="stat-card">
                    <div class="stat-number"><?php echo number_format($total_records); ?></div>
                    <div class="stat-label">Total</div>
                </div>
                <div class="stat-card new-card">
                    <div class="stat-number"><?php echo $status_counts['new'] ?? 0; ?></div>
                    <div class="stat-label">New</div>
                </div>
                <div class="stat-card contacted-card">
                    <div class="stat-number"><?php echo $status_counts['contacted'] ?? 0; ?></div>
                    <div class="stat-label">Contacted</div>
                </div>
                <div class="stat-card quoted-card">
                    <div class="stat-number"><?php echo $status_counts['quoted'] ?? 0; ?></div>
                    <div class="stat-label">Quoted</div>
                </div>
                <div class="stat-card completed-card">
                    <div class="stat-number"><?php echo $status_counts['completed'] ?? 0; ?></div>
                    <div class="stat-label">Completed</div>
                </div>
            </div>

            <!-- Controls -->
            <form method="GET" action="consultation_requests.php" class="controls" id="filterForm">
                <input type="text" name="search" placeholder="Search name, email, phone, institution…"
                       value="<?php echo htmlspecialchars($search); ?>">

                <select name="status" onchange="document.getElementById('filterForm').submit()">
                    <option value="">All Status</option>
                    <?php foreach (['new'=>'New','contacted'=>'Contacted','quoted'=>'Quoted','completed'=>'Completed'] as $v => $l): ?>
                        <option value="<?php echo $v; ?>" <?php echo $status_filter === $v ? 'selected' : ''; ?>>
                            <?php echo $l; ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Search</button>

                <?php if (!empty($search) || !empty($status_filter)): ?>
                    <a href="consultation_requests.php" class="btn btn-secondary"><i class="fas fa-times"></i> Clear</a>
                <?php endif; ?>
            </form>

            <!-- Table Card -->
            <div class="table-card">
                <div class="table-toolbar">
                    <span class="table-toolbar-title">
                        <?php echo empty($submissions) ? 'No requests found' : 'Showing ' . count($submissions) . ' of ' . number_format($total_records) . ' requests'; ?>
                    </span>
                    <div style="display:flex; gap:8px;">
                        <button class="btn btn-warning btn-sm" onclick="toggleBulkMode()">
                            <i class="fas fa-check-square"></i> Bulk Actions
                        </button>
                    </div>
                </div>

                <!-- Bulk action bar (hidden by default) -->
                <div class="bulk-bar" id="bulkBar" style="padding: 12px 20px; background:#fff3cd; border-bottom:1px solid #ffc107;">
                    <span style="font-size:13px; font-weight:600; color:#856404; margin-right:8px;" id="selectedCount">0 selected</span>
                    <button class="btn btn-success btn-sm" onclick="bulkAction('mark_contacted')"><i class="fas fa-phone"></i> Mark Contacted</button>
                    <button class="btn btn-primary btn-sm" onclick="bulkAction('mark_quoted')"><i class="fas fa-file-invoice"></i> Mark Quoted</button>
                    <button class="btn btn-secondary btn-sm" onclick="bulkAction('mark_completed')"><i class="fas fa-check"></i> Mark Completed</button>
                    <button class="btn btn-danger btn-sm" onclick="bulkAction('delete')"><i class="fas fa-trash"></i> Delete</button>
                    <button class="btn btn-secondary btn-sm" onclick="toggleBulkMode()"><i class="fas fa-times"></i> Cancel</button>
                </div>

                <?php if (empty($submissions)): ?>
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <h3 style="margin:0 0 8px;">No consultation requests found</h3>
                        <p>They'll appear here when clients submit the form.</p>
                    </div>
                <?php else: ?>
                    <!-- Bulk form (hidden) -->
                    <form id="bulkForm" method="POST" style="display:none;">
                        <input type="hidden" name="bulk_action" id="bulkActionInput">
                        <!-- selected_ids will be appended by JS -->
                    </form>

                    <div class="table-wrapper">
                        <table class="cr-table">
                            <thead>
                                <tr>
                                    <th style="width:36px;">
                                        <input type="checkbox" id="selectAll" onclick="toggleAll(this)" style="display:none;">
                                    </th>
                                    <th>Date</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Institution</th>
                                    <th>Services</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($submissions as $sub): ?>
                                    <tr data-id="<?php echo $sub['id']; ?>">
                                        <td>
                                            <input type="checkbox" class="row-check" value="<?php echo $sub['id']; ?>"
                                                   style="display:none;" onchange="updateSelectedCount()">
                                        </td>
                                        <td>
                                            <div style="font-weight:600; color:#333; white-space:nowrap;">
                                                <?php echo date('d M Y', strtotime($sub['submission_date'])); ?>
                                            </div>
                                            <div style="font-size:11px; color:#888;">
                                                <?php echo date('H:i', strtotime($sub['submission_date'])); ?>
                                            </div>
                                        </td>
                                        <td style="font-weight:600;"><?php echo htmlspecialchars($sub['name']); ?></td>
                                        <td>
                                            <span class="ellipsis" style="max-width:160px;" title="<?php echo htmlspecialchars($sub['email']); ?>">
                                                <?php echo htmlspecialchars($sub['email']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo htmlspecialchars($sub['phone'] ?: '—'); ?></td>
                                        <td>
                                            <span class="ellipsis" title="<?php echo htmlspecialchars($sub['institution'] ?? ''); ?>">
                                                <?php echo htmlspecialchars($sub['institution'] ?: '—'); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="ellipsis" title="<?php echo htmlspecialchars($sub['services_required'] ?? ''); ?>">
                                                <?php
                                                    $svc = $sub['services_required'] ?? '';
                                                    echo htmlspecialchars(strlen($svc) > 45 ? substr($svc, 0, 45) . '…' : ($svc ?: '—'));
                                                ?>
                                            </span>
                                        </td>
                                        <td>
                                            <select class="status-select" onchange="updateStatus(<?php echo $sub['id']; ?>, this.value)">
                                                <?php foreach (['new'=>'New','contacted'=>'Contacted','quoted'=>'Quoted','completed'=>'Completed'] as $v => $l): ?>
                                                    <option value="<?php echo $v; ?>" <?php echo ($sub['status'] ?? '') === $v ? 'selected' : ''; ?>><?php echo $l; ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </td>
                                        <td>
                                            <div class="action-group">
                                                <button class="btn-icon view" title="View Details"
                                                        onclick='openModal(<?php echo json_encode($sub); ?>)'>
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <a class="btn-icon delete" title="Delete"
                                                   href="?action=delete&id=<?php echo $sub['id']; ?>"
                                                   onclick="return confirm('Delete this consultation request? This cannot be undone.')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                        <div class="pagination-wrapper">
                            <div class="pagination">
                                <?php if ($page > 1): ?>
                                    <a href="<?php echo paginateUrl($page - 1, $search, $status_filter); ?>" class="page-link">
                                        <i class="fas fa-chevron-left"></i> Prev
                                    </a>
                                <?php endif; ?>

                                <?php
                                $start = max(1, $page - 2);
                                $end   = min($total_pages, $page + 2);
                                if ($start > 1) echo '<span class="page-info">…</span>';
                                for ($p = $start; $p <= $end; $p++):
                                ?>
                                    <a href="<?php echo paginateUrl($p, $search, $status_filter); ?>"
                                       class="page-link <?php echo $p === $page ? 'active' : ''; ?>">
                                        <?php echo $p; ?>
                                    </a>
                                <?php endfor;
                                if ($end < $total_pages) echo '<span class="page-info">…</span>'; ?>

                                <?php if ($page < $total_pages): ?>
                                    <a href="<?php echo paginateUrl($page + 1, $search, $status_filter); ?>" class="page-link">
                                        Next <i class="fas fa-chevron-right"></i>
                                    </a>
                                <?php endif; ?>

                                <span class="page-info" style="margin-left:8px;">
                                    Page <?php echo $page; ?> of <?php echo $total_pages; ?>
                                    (<?php echo $offset + 1; ?>–<?php echo min($offset + $per_page, $total_records); ?> of <?php echo number_format($total_records); ?>)
                                </span>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

        </div><!-- /.container -->
    </main>

    <!-- ═══ Details Modal ═══ -->
    <div class="modal-overlay" id="detailsModal">
        <div class="modal-box">
            <div class="modal-head">
                <h3><i class="fas fa-clipboard-list" style="margin-right:8px;"></i>Consultation Request Details</h3>
                <button class="modal-close-btn" onclick="closeModal()">×</button>
            </div>
            <div class="modal-body" id="modalBody">
                <!-- filled by JS -->
            </div>
            <div class="modal-foot">
                <button class="btn btn-secondary" onclick="closeModal()">Close</button>
            </div>
        </div>
    </div>

    <!-- Toast -->
    <div id="toast"></div>

    <script>
    // ── Toast ──────────────────────────────────────────────────────────────────
    function showToast(msg, type = 'success') {
        const t = document.getElementById('toast');
        t.textContent = msg;
        t.className   = type;
        t.style.display = 'block';
        setTimeout(() => { t.style.display = 'none'; }, 3000);
    }

    // ── Status Update (AJAX) ───────────────────────────────────────────────────
    function updateStatus(id, status) {
        const fd = new FormData();
        fd.append('action', 'update_status');
        fd.append('id', id);
        fd.append('status', status);

        fetch('admin_handler.php', { method: 'POST', body: fd, credentials: 'same-origin' })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    showToast('Status updated successfully!', 'success');
                } else {
                    showToast(data.message || 'Failed to update status.', 'error');
                }
            })
            .catch(() => showToast('Network error. Please try again.', 'error'));
    }

    // ── Modal ──────────────────────────────────────────────────────────────────
    function openModal(data) {
        const hasFile = data.file_name && data.file_name.trim() !== '';

        // FIX: Use download.php?id= to avoid 404
        const fileHtml = hasFile
            ? `<a href="download.php?id=${data.id}" target="_blank">
                   <i class="fas fa-file"></i> ${escHtml(data.file_name)}
                   <i class="fas fa-external-link-alt" style="font-size:10px; margin-left:4px;"></i>
               </a>`
            : '<span style="color:#aaa;">No file attached</span>';

        const rows = [
            ['section', 'Contact Information'],
            ['Name',           escHtml(data.name)                       || '—'],
            ['Email',          escHtml(data.email)                      || '—'],
            ['Phone',          escHtml(data.phone)                      || '—'],
            ['Contact Method', escHtml(data.contact_method)             || '—'],
            ['section', 'Academic Details'],
            ['Qualification',  escHtml(data.qualification)              || '—'],
            ['Institution',    escHtml(data.institution)                || '—'],
            ['Discipline',     escHtml(data.discipline)                 || '—'],
            ['Project Title',  escHtml(data.project_title)              || '—'],
            ['section', 'Service Details'],
            ['Services',       escHtml(data.services_required)          || '—'],
            ['Timeline',       escHtml(data.timeline)                   || '—'],
            ['Budget Range',   escHtml(data.budget_range)               || '—'],
            ['section', 'Message & Notes'],
            ['Message',        escHtml(data.message)                    || '—'],
            ['Additional Notes', escHtml(data.additional_notes)         || '—'],
            ['section', 'Submission Info'],
            ['File Attachment', fileHtml],
            ['Submitted',      new Date(data.submission_date).toLocaleString()],
            ['Status',         `<span class="badge badge-${escHtml(data.status)}">${escHtml(data.status)}</span>`],
        ];

        let html = '<div class="detail-grid">';
        for (const row of rows) {
            if (row[0] === 'section') {
                html += `<div class="detail-section-title">${row[1]}</div>`;
            } else {
                html += `<div class="detail-item">
                    <span class="detail-label">${row[0]}</span>
                    <span class="detail-value">${row[1]}</span>
                </div>`;
            }
        }
        html += '</div>';

        document.getElementById('modalBody').innerHTML = html;
        document.getElementById('detailsModal').classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        document.getElementById('detailsModal').classList.remove('show');
        document.body.style.overflow = '';
    }

    function escHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g,'&amp;')
            .replace(/</g,'&lt;')
            .replace(/>/g,'&gt;')
            .replace(/"/g,'&quot;');
    }

    // Close modal on overlay click
    document.getElementById('detailsModal').addEventListener('click', function(e) {
        if (e.target === this) closeModal();
    });

    // ESC to close
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

    // ── Bulk Actions ───────────────────────────────────────────────────────────
    let bulkModeActive = false;

    function toggleBulkMode() {
        bulkModeActive = !bulkModeActive;
        const bar      = document.getElementById('bulkBar');
        const checks   = document.querySelectorAll('.row-check');
        const selectAll = document.getElementById('selectAll');

        if (bulkModeActive) {
            bar.classList.add('visible');
            checks.forEach(c => c.style.display = 'inline-block');
            selectAll.style.display = 'inline-block';
        } else {
            bar.classList.remove('visible');
            checks.forEach(c => { c.style.display = 'none'; c.checked = false; });
            selectAll.style.display = 'none';
            selectAll.checked = false;
            updateSelectedCount();
        }
    }

    function toggleAll(master) {
        document.querySelectorAll('.row-check').forEach(c => c.checked = master.checked);
        updateSelectedCount();
    }

    function updateSelectedCount() {
        const n = document.querySelectorAll('.row-check:checked').length;
        document.getElementById('selectedCount').textContent = n + ' selected';
    }

    function bulkAction(action) {
        const ids = Array.from(document.querySelectorAll('.row-check:checked')).map(c => c.value);
        if (!ids.length) { showToast('Please select at least one request.', 'error'); return; }

        const label = action === 'delete' ? 'DELETE' : 'update';
        if (!confirm(`Are you sure you want to ${label} ${ids.length} selected request(s)?`)) return;

        // Build and submit form
        const form = document.getElementById('bulkForm');
        form.style.display = 'block';
        document.getElementById('bulkActionInput').value = action;

        // Remove previous id inputs
        form.querySelectorAll('input[name="selected_ids[]"]').forEach(el => el.remove());
        ids.forEach(id => {
            const inp = document.createElement('input');
            inp.type  = 'hidden';
            inp.name  = 'selected_ids[]';
            inp.value = id;
            form.appendChild(inp);
        });
        form.submit();
    }

    // ── Sidebar / Header helpers (keep your existing functions here) ───────────
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        sidebar.classList.toggle('open');
        if (overlay) overlay.classList.toggle('show');
        if (window.innerWidth <= 768) {
            document.body.style.overflow = sidebar.classList.contains('open') ? 'hidden' : '';
        }
    }

    function closeSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        sidebar.classList.remove('open');
        if (overlay) overlay.classList.remove('show');
        document.body.style.overflow = '';
    }

    window.addEventListener('resize', () => { if (window.innerWidth > 768) closeSidebar(); });

    document.addEventListener('click', function(e) {
        const sidebar = document.getElementById('sidebar');
        const toggle  = document.querySelector('.mobile-menu-toggle');
        if (sidebar && toggle && window.innerWidth <= 768 &&
            !sidebar.contains(e.target) && !toggle.contains(e.target) &&
            sidebar.classList.contains('open')) {
            closeSidebar();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && window.innerWidth <= 768) closeSidebar();
    });

    function toggleProfileDropdown() {
        document.getElementById('profileDropdown')?.classList.toggle('show');
    }

    document.addEventListener('click', function(e) {
        const profile  = document.querySelector('.user-profile');
        const dropdown = document.getElementById('profileDropdown');
        if (!profile || !dropdown) return;
        if (!dropdown.contains(e.target) && !profile.contains(e.target)) {
            dropdown.classList.remove('show');
        }
    });
    </script>
</body>
</html>