<?php
require_once __DIR__ . '/bootstrap.php';

$id = (int)($_GET['id'] ?? 0);
$pdo = getDatabaseConnection();
ensureAccountingTable($pdo);

$stmt = $pdo->prepare("SELECT * FROM accounting_entries WHERE id = ?");
$stmt->execute([$id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$row) {
    header('Location: index.php');
    exit;
}

$page_title = $row['entry_no'];
$breadcrumb = 'Home / Accounting / View';
$isPaid = $row['entry_type'] === 'paid';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($row['entry_no']); ?> - Accounting</title>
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
                    <h1><?php echo htmlspecialchars($row['entry_no']); ?></h1>
                    <p><?php echo $isPaid ? 'Paid to' : 'Received from'; ?> <?php echo htmlspecialchars($row['party_name']); ?></p>
                </div>
                <div class="header-btns">
                    <a href="add.php?id=<?php echo (int)$row['id']; ?>" class="btn-new">Edit</a>
                    <a href="index.php" class="btn-new">Ledger</a>
                </div>
            </div>

            <div class="detail-grid">
                <div class="form-card">
                    <div class="form-content">
                        <div class="kv">
                            <div><span>Type</span><strong><?php echo $isPaid ? 'Paid' : 'Received'; ?></strong></div>
                            <div><span>Date</span><strong><?php echo date('d M Y', strtotime($row['entry_date'])); ?></strong></div>
                            <div><span>Amount</span><strong>Rs <?php echo number_format((float)$row['amount'], 2); ?></strong></div>
                            <div><span>Mode</span><strong><?php echo htmlspecialchars($row['payment_mode'] ?: '—'); ?></strong></div>
                            <div><span>Name</span><strong><?php echo htmlspecialchars($row['party_name']); ?></strong></div>
                            <div><span>Phone</span><strong><?php echo htmlspecialchars($row['party_phone'] ?: '—'); ?></strong></div>
                            <div><span>Email</span><strong><?php echo htmlspecialchars($row['party_email'] ?: '—'); ?></strong></div>
                            <div><span>Category</span><strong><?php echo htmlspecialchars($row['category'] ?: '—'); ?></strong></div>
                            <div class="full"><span>Address</span><strong><?php echo nl2br(htmlspecialchars($row['address'])); ?></strong></div>
                            <div class="full"><span>Description</span><strong><?php echo htmlspecialchars($row['description'] ?: '—'); ?></strong></div>
                            <div class="full"><span>Notes</span><strong><?php echo htmlspecialchars($row['notes'] ?: '—'); ?></strong></div>
                        </div>
                    </div>
                </div>
                <div class="form-card">
                    <div class="form-content">
                        <h3 style="margin:0 0 12px;">Receipt</h3>
                        <?php if ($row['receipt_path']):
                            $url = '../../' . $row['receipt_path'];
                            $ext = strtolower(pathinfo($row['receipt_path'], PATHINFO_EXTENSION));
                        ?>
                            <?php if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)): ?>
                                <img class="receipt-preview" src="<?php echo htmlspecialchars($url); ?>" alt="Receipt">
                            <?php else: ?>
                                <p>PDF receipt uploaded.</p>
                            <?php endif; ?>
                            <p><a href="<?php echo htmlspecialchars($url); ?>" target="_blank">Open receipt</a></p>
                        <?php else: ?>
                            <p>No receipt uploaded.</p>
                        <?php endif; ?>
                    </div>
                </div>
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
    </script>
</body>
</html>
