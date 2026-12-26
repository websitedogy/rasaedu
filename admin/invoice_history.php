<?php
/**
 * RASA Admin — Invoice History
 */

session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

define('ADMIN_ACCESS', true);
require_once 'config/db.php';

$message = '';

$q = trim($_GET['q'] ?? '');
$fromDate = trim($_GET['from_date'] ?? '');
$toDate = trim($_GET['to_date'] ?? '');
if ($fromDate !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $fromDate)) {
    $fromDate = '';
}
if ($toDate !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $toDate)) {
    $toDate = '';
}
if ($fromDate !== '' && $toDate !== '' && $fromDate > $toDate) {
    [$fromDate, $toDate] = [$toDate, $fromDate];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete_invoice') {
    try {
        $pdo = getDatabaseConnection();
        $id = (int)$_POST['id'];
        $stmt = $pdo->prepare("SELECT invoice_no FROM invoices WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $pdo->prepare("DELETE FROM invoice_items WHERE invoice_id = ?")->execute([$id]);
            $del = $pdo->prepare("DELETE FROM invoices WHERE id = ?");
            $del->execute([$id]);
            $message = 'Invoice deleted.';
            logActivity('Invoice Deleted', $row['invoice_no']);
        }
    } catch (Exception $e) {
        $message = 'Could not delete invoice.';
    }
}

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) {
    $page = 1;
}
$perPage = 8;
$offset = ($page - 1) * $perPage;
$total = 0;
$totalPages = 0;
$invoices = [];

try {
    $pdo = getDatabaseConnection();
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS invoices (
            id INT AUTO_INCREMENT PRIMARY KEY,
            invoice_no VARCHAR(50) NOT NULL UNIQUE,
            bill_name VARCHAR(150) NOT NULL,
            bill_location VARCHAR(200) NOT NULL,
            bill_phone VARCHAR(30) NOT NULL,
            bill_email VARCHAR(150) NOT NULL,
            description VARCHAR(500) NOT NULL,
            qty INT NOT NULL DEFAULT 1,
            rate DECIMAL(10,2) NOT NULL,
            invoice_date DATE NOT NULL,
            due_date DATE NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS invoice_items (
            id INT AUTO_INCREMENT PRIMARY KEY,
            invoice_id INT NOT NULL,
            description VARCHAR(500) NOT NULL,
            qty INT NOT NULL DEFAULT 1,
            rate DECIMAL(10,2) NOT NULL,
            INDEX idx_invoice (invoice_id)
        )
    ");

    $where = [];
    $params = [];
    if ($q !== '') {
        $where[] = '(invoice_no LIKE ? OR bill_name LIKE ? OR bill_email LIKE ? OR bill_phone LIKE ? OR bill_location LIKE ?)';
        $like = '%' . $q . '%';
        array_push($params, $like, $like, $like, $like, $like);
    }
    if ($fromDate !== '') {
        $where[] = 'invoice_date >= ?';
        $params[] = $fromDate;
    }
    if ($toDate !== '') {
        $where[] = 'invoice_date <= ?';
        $params[] = $toDate;
    }
    $whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

    if (isset($_GET['export']) && $_GET['export'] === '1') {
        $exp = $pdo->prepare("SELECT * FROM invoices $whereSql ORDER BY invoice_date DESC, id DESC");
        $exp->execute($params);
        $exportRows = $exp->fetchAll(PDO::FETCH_ASSOC);
        $itemMap = [];
        $allItems = $pdo->query("SELECT * FROM invoice_items ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
        foreach ($allItems as $it) {
            $itemMap[(int)$it['invoice_id']][] = $it;
        }

        $fname = 'invoices';
        if ($fromDate || $toDate) {
            $fname .= '_' . ($fromDate ?: 'start') . '_to_' . ($toDate ?: 'end');
        }
        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $fname . '.xls"');
        echo "\xEF\xBB\xBF";
        $out = fopen('php://output', 'w');
        fputcsv($out, ['Invoice No', 'Date', 'Due Date', 'Name', 'Location', 'Phone', 'Email', 'Services', 'Subtotal', 'SGST 9%', 'CGST 9%', 'Total']);
        foreach ($exportRows as $inv) {
            $lines = $itemMap[(int)$inv['id']] ?? [[
                'description' => $inv['description'],
                'qty' => $inv['qty'],
                'rate' => $inv['rate'],
            ]];
            $sub = 0;
            $svc = [];
            foreach ($lines as $line) {
                $amt = ((int)$line['qty']) * ((float)$line['rate']);
                $sub += $amt;
                $svc[] = $line['description'] . ' (' . $line['qty'] . ' x ' . $line['rate'] . ')';
            }
            $sgst = $sub * 0.09;
            $cgst = $sub * 0.09;
            fputcsv($out, [
                $inv['invoice_no'],
                $inv['invoice_date'],
                $inv['due_date'],
                $inv['bill_name'],
                $inv['bill_location'],
                $inv['bill_phone'],
                $inv['bill_email'],
                implode('; ', $svc),
                number_format($sub, 2, '.', ''),
                number_format($sgst, 2, '.', ''),
                number_format($cgst, 2, '.', ''),
                number_format($sub + $sgst + $cgst, 2, '.', ''),
            ]);
        }
        fclose($out);
        exit;
    }

    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM invoices $whereSql");
    $countStmt->execute($params);
    $total = (int)$countStmt->fetchColumn();
    $totalPages = (int)ceil($total / $perPage);
    if ($totalPages > 0 && $page > $totalPages) {
        $page = $totalPages;
        $offset = ($page - 1) * $perPage;
    }

    $stmt = $pdo->prepare("SELECT * FROM invoices $whereSql ORDER BY created_at DESC LIMIT $perPage OFFSET $offset");
    $stmt->execute($params);
    $invoices = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $itemSums = [];
    if ($invoices) {
        $sumStmt = $pdo->query("SELECT invoice_id, SUM(qty * rate) AS subtotal FROM invoice_items GROUP BY invoice_id");
        foreach ($sumStmt->fetchAll(PDO::FETCH_ASSOC) as $sumRow) {
            $itemSums[(int)$sumRow['invoice_id']] = (float)$sumRow['subtotal'];
        }
    }
} catch (Exception $e) {
    $message = 'Database error: ' . $e->getMessage();
}
$queryBase = http_build_query(['q' => $q, 'from_date' => $fromDate, 'to_date' => $toDate]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice History - RASA Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="includes/admin_styles.css">
    <style>
        .page-header {
            background: #0d1f3c; color: #fff; padding: 12px 18px; margin-bottom: 18px;
            border-radius: 8px; display: flex; align-items: center; justify-content: space-between; gap: 12px;
        }
        .page-header h1 { margin: 0; font-size: 1.15rem; }
        .btn-new { display: inline-block; background: #667eea; color: #fff; text-decoration: none; padding: 8px 14px; border-radius: 5px; font-size: 13px; white-space: nowrap; }
        .filters { display: flex; gap: 8px; margin-bottom: 14px; flex-wrap: wrap; align-items: center; }
        .filters input, .filters button { padding: 9px 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; }
        .filters input[type="text"] { flex: 1; min-width: 180px; }
        .filters button { background: #0d1f3c; color: #fff; border: 0; cursor: pointer; }
        .btn-export { display: inline-block; background: #198754; color: #fff; text-decoration: none; padding: 9px 14px; border-radius: 5px; font-size: 14px; }
        .card { background: #fff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,.1); overflow: hidden; }
        .table-wrap { width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; }
        table { width: 100%; min-width: 720px; border-collapse: collapse; }
        th { background: #f8f9fa; text-align: left; padding: 14px; border-bottom: 2px solid #e0e0e0; white-space: nowrap; }
        td { padding: 14px; border-bottom: 1px solid #eee; vertical-align: middle; }
        td:first-child, td:nth-child(3), td:nth-child(4) { white-space: nowrap; }
        .actions { display: flex; gap: 6px; flex-wrap: nowrap; }
        .btn-view { background: #28a745; color: #fff; text-decoration: none; padding: 6px 10px; border-radius: 4px; font-size: 12px; }
        .btn-del { background: #dc3545; color: #fff; border: 0; padding: 6px 10px; border-radius: 4px; cursor: pointer; font-size: 12px; }
        .empty { text-align: center; padding: 50px 20px; color: #666; }
        .table-footer {
            display: flex; justify-content: space-between; align-items: center; gap: 12px;
            padding: 12px 16px; border-top: 1px solid #eee; flex-wrap: wrap;
        }
        .count-note { color: #666; font-size: 13px; }
        .pagination { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
        .pagination a, .pagination span {
            display: inline-block; min-width: 34px; text-align: center; padding: 6px 10px;
            border: 1px solid #ddd; border-radius: 4px; text-decoration: none; color: #333; font-size: 13px; background: #fff;
        }
        .pagination .active { background: #667eea; color: #fff; border-color: #667eea; }
        .pagination .disabled { opacity: .45; pointer-events: none; }
        @media (max-width: 768px) {
            .page-header { flex-direction: column; align-items: flex-start; }
            .container { padding-left: 12px; padding-right: 12px; }
            .table-footer { flex-direction: column; align-items: flex-start; }
        }
    </style>
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>
    <main class="main-content">
        <?php include 'includes/header.php'; ?>
        <div class="container">
            <?php if ($message): ?><div class="message"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
            <div class="page-header">
                <h1><i class="fas fa-history"></i> Invoice History</h1>
                <a href="invoices.php" class="btn-new"><i class="fas fa-plus"></i> New Invoice</a>
            </div>
            <form class="filters" method="GET">
                <input type="text" name="q" value="<?php echo htmlspecialchars($q); ?>" placeholder="Search invoice no, name, email, phone">
                <input type="date" name="from_date" value="<?php echo htmlspecialchars($fromDate); ?>">
                <input type="date" name="to_date" value="<?php echo htmlspecialchars($toDate); ?>">
                <button type="submit">Search</button>
                <a class="btn-export" href="?<?php echo htmlspecialchars($queryBase); ?>&export=1">Export Excel</a>
            </form>
            <div class="card">
                <?php if ($invoices): ?>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Invoice No</th>
                                    <th>Bill To</th>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($invoices as $row):
                                    $sub = $itemSums[(int)$row['id']] ?? ((int)$row['qty'] * (float)$row['rate']);
                                    $amount = $sub * 1.18;
                                ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['invoice_no']); ?></td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($row['bill_name']); ?></strong><br>
                                            <small><?php echo htmlspecialchars($row['bill_email']); ?></small>
                                        </td>
                                        <td><?php echo date('M j, Y', strtotime($row['invoice_date'])); ?></td>
                                        <td>Rs <?php echo number_format($amount, 2); ?></td>
                                        <td>
                                            <div class="actions">
                                                <a class="btn-view" href="invoice_view.php?id=<?php echo (int)$row['id']; ?>" target="_blank">View</a>
                                                <button class="btn-del" onclick="deleteInvoice(<?php echo (int)$row['id']; ?>)">Delete</button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="table-footer">
                        <div class="count-note">
                            Showing <?php echo $offset + 1; ?>–<?php echo $offset + count($invoices); ?> of <?php echo $total; ?>
                        </div>
                        <?php if ($totalPages > 1): ?>
                            <div class="pagination">
                                <a class="<?php echo $page <= 1 ? 'disabled' : ''; ?>" href="?<?php echo $queryBase; ?>&page=<?php echo max(1, $page - 1); ?>">Prev</a>
                                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                    <?php if ($i === $page): ?>
                                        <span class="active"><?php echo $i; ?></span>
                                    <?php else: ?>
                                        <a href="?<?php echo $queryBase; ?>&page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                    <?php endif; ?>
                                <?php endfor; ?>
                                <a class="<?php echo $page >= $totalPages ? 'disabled' : ''; ?>" href="?<?php echo $queryBase; ?>&page=<?php echo min($totalPages, $page + 1); ?>">Next</a>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="empty">No invoices found. <?php echo ($q || $fromDate || $toDate) ? 'Try another search.' : '<a href="invoices.php">Create one</a>.'; ?></div>
                <?php endif; ?>
            </div>
        </div>
    </main>
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('open');
            document.getElementById('sidebarOverlay').classList.toggle('show');
        }
        function closeSidebar() {
            document.getElementById('sidebar').classList.remove('open');
            document.getElementById('sidebarOverlay').classList.remove('show');
        }
        function deleteInvoice(id) {
            if (!confirm('Delete this invoice?')) return;
            const form = document.createElement('form');
            form.method = 'POST';
            form.innerHTML = '<input type="hidden" name="action" value="delete_invoice"><input type="hidden" name="id" value="' + id + '">';
            document.body.appendChild(form);
            form.submit();
        }
    </script>
</body>
</html>
