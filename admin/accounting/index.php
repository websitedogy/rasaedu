<?php
require_once __DIR__ . '/bootstrap.php';

$pdo = getDatabaseConnection();
ensureAccountingTable($pdo);

$filter = accountingFilterState();
$type = $filter['type'];
$q = $filter['q'];
$fromDate = $filter['from_date'];
$toDate = $filter['to_date'];
$whereSql = $filter['whereSql'];
$params = $filter['params'];

$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 8;

if (isset($_GET['export']) && $_GET['export'] === '1') {
    downloadAccountingExcel($pdo, $filter);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    $stmt = $pdo->prepare("SELECT * FROM accounting_entries WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row) {
        if (!empty($row['receipt_path'])) {
            $file = dirname(__DIR__, 2) . '/' . $row['receipt_path'];
            if (is_file($file)) {
                unlink($file);
            }
        }
        $pdo->prepare("DELETE FROM accounting_entries WHERE id = ?")->execute([$id]);
        logActivity('Accounting Deleted', $row['entry_no']);
    }
    header('Location: index.php?' . $filter['query']);
    exit;
}

$sumSql = "SELECT
    COALESCE(SUM(CASE WHEN entry_type = 'received' THEN amount ELSE 0 END), 0) AS received,
    COALESCE(SUM(CASE WHEN entry_type = 'paid' THEN amount ELSE 0 END), 0) AS paid
    FROM accounting_entries $whereSql";
$sumStmt = $pdo->prepare($sumSql);
$sumStmt->execute($params);
$sums = $sumStmt->fetch(PDO::FETCH_ASSOC);
$totalReceived = (float)$sums['received'];
$totalPaid = (float)$sums['paid'];
$balance = $totalReceived - $totalPaid;

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM accounting_entries $whereSql");
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($total / $perPage));
if ($page > $totalPages) {
    $page = $totalPages;
}
$offset = ($page - 1) * $perPage;

$listStmt = $pdo->prepare("SELECT * FROM accounting_entries $whereSql ORDER BY entry_date DESC, id DESC LIMIT $perPage OFFSET $offset");
$listStmt->execute($params);
$entries = $listStmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = 'Accounting';
$breadcrumb = 'Home / Accounting';
$queryBase = $filter['query'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accounting - RASA Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../includes/admin_styles.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php include '../includes/sidebar.php'; ?>
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>
    <main class="main-content">
        <?php include '../includes/header.php'; ?>
        <div class="container">
            <div class="page-header">
                <div>
                    <h1><i class="fas fa-book"></i> Accounting Ledger</h1>
                    <p>Record money received and paid, with address and receipt.</p>
                </div>
                <a href="add.php" class="btn-new"><i class="fas fa-plus"></i> Add Entry</a>
            </div>

            <div class="stats">
                <div class="stat in">
                    <span>Total Received</span>
                    <strong>Rs <?php echo number_format($totalReceived, 2); ?></strong>
                </div>
                <div class="stat out">
                    <span>Total Paid</span>
                    <strong>Rs <?php echo number_format($totalPaid, 2); ?></strong>
                </div>
                <div class="stat bal">
                    <span>Balance</span>
                    <strong>Rs <?php echo number_format($balance, 2); ?></strong>
                </div>
            </div>

            <form class="filters" method="GET">
                <select name="type" onchange="this.form.submit()">
                    <option value="all" <?php echo $type === 'all' ? 'selected' : ''; ?>>All types</option>
                    <option value="received" <?php echo $type === 'received' ? 'selected' : ''; ?>>Received</option>
                    <option value="paid" <?php echo $type === 'paid' ? 'selected' : ''; ?>>Paid</option>
                </select>
                <input type="text" name="q" value="<?php echo htmlspecialchars($q); ?>" placeholder="Search name, phone, address, entry no">
                <input type="date" name="from_date" value="<?php echo htmlspecialchars($fromDate); ?>" title="From date">
                <input type="date" name="to_date" value="<?php echo htmlspecialchars($toDate); ?>" title="To date">
                <button type="submit">Search</button>
                <a class="btn-export" href="?<?php echo htmlspecialchars($queryBase); ?>&export=1">Export Excel</a>
            </form>

            <div class="card">
                <?php if ($entries): ?>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Entry No</th>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Name</th>
                                    <th>Address</th>
                                    <th>Amount</th>
                                    <th>Receipt</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($entries as $row): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['entry_no']); ?></td>
                                        <td><?php echo date('d M Y', strtotime($row['entry_date'])); ?></td>
                                        <td>
                                            <span class="badge <?php echo $row['entry_type']; ?>">
                                                <?php echo $row['entry_type'] === 'paid' ? 'Paid' : 'Received'; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($row['party_name']); ?></strong>
                                            <?php if ($row['party_phone']): ?>
                                                <br><small><?php echo htmlspecialchars($row['party_phone']); ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($row['address']); ?></td>
                                        <td>Rs <?php echo number_format((float)$row['amount'], 2); ?></td>
                                        <td>
                                            <?php if ($row['receipt_path']): ?>
                                                <a href="../../<?php echo htmlspecialchars($row['receipt_path']); ?>" target="_blank">View</a>
                                            <?php else: ?>
                                                —
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="actions">
                                                <a class="btn-view" href="view.php?id=<?php echo (int)$row['id']; ?>">Open</a>
                                                <a class="btn-edit" href="add.php?id=<?php echo (int)$row['id']; ?>">Edit</a>
                                                <button class="btn-del" onclick="deleteEntry(<?php echo (int)$row['id']; ?>)">Delete</button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="table-footer">
                        <div class="count-note">
                            Showing <?php echo $offset + 1; ?>–<?php echo $offset + count($entries); ?> of <?php echo $total; ?>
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
                    <div class="empty">No accounting entries yet. <a href="add.php">Add the first one</a>.</div>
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
        function deleteEntry(id) {
            if (!confirm('Delete this accounting entry?')) return;
            const form = document.createElement('form');
            form.method = 'POST';
            form.innerHTML = '<input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="' + id + '">';
            document.body.appendChild(form);
            form.submit();
        }
    </script>
</body>
</html>
