<?php
/**
 * RASA Admin — Create Invoice
 */

session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

define('ADMIN_ACCESS', true);
require_once 'config/db.php';

$message = '';

function ensureInvoicesTable(PDO $pdo): void
{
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
}

function nextInvoiceNumber(PDO $pdo): string
{
    $year = date('Y');
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM invoices WHERE invoice_no LIKE ?");
    $stmt->execute(['RASA/' . $year . '/%']);
    $next = ((int)$stmt->fetchColumn()) + 1;
    return sprintf('RASA/%s/%02d', $year, $next);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo = getDatabaseConnection();
        ensureInvoicesTable($pdo);

        $invoiceNo = trim($_POST['invoice_no'] ?? '');
        $invoiceDate = trim($_POST['invoice_date'] ?? '');
        $dueDate = trim($_POST['due_date'] ?? '');
        $billName = trim($_POST['bill_name'] ?? '');
        $billLocation = trim($_POST['bill_location'] ?? '');
        $billPhone = trim($_POST['bill_phone'] ?? '');
        $billEmail = trim($_POST['bill_email'] ?? '');

        $descs = $_POST['service_desc'] ?? [];
        $qtys = $_POST['service_qty'] ?? [];
        $rates = $_POST['service_rate'] ?? [];
        $items = [];
        $count = max(count($descs), count($qtys), count($rates));
        for ($i = 0; $i < $count; $i++) {
            $d = trim((string)($descs[$i] ?? ''));
            $q = max(1, (int)($qtys[$i] ?? 1));
            $r = (float)($rates[$i] ?? 0);
            if ($d === '' && $r <= 0) {
                continue;
            }
            if ($d === '' || $r <= 0) {
                throw new Exception('Each service needs a description and rate.');
            }
            $items[] = ['description' => $d, 'qty' => $q, 'rate' => $r];
        }

        if ($invoiceNo === '' || $invoiceDate === '' || $dueDate === '') {
            throw new Exception('Please enter invoice number, date and due date.');
        }
        if ($billName === '' || $billLocation === '' || $billPhone === '' || $billEmail === '') {
            throw new Exception('Please enter all Bill To details.');
        }
        if (!filter_var($billEmail, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Please enter a valid email address.');
        }
        if (!$items) {
            throw new Exception('Add at least one service.');
        }
        if (strtotime($dueDate) < strtotime($invoiceDate)) {
            throw new Exception('Due date cannot be before invoice date.');
        }

        $exists = $pdo->prepare("SELECT id FROM invoices WHERE invoice_no = ?");
        $exists->execute([$invoiceNo]);
        if ($exists->fetch()) {
            throw new Exception('This invoice number already exists. Enter a different number.');
        }

        $stmt = $pdo->prepare("
            INSERT INTO invoices
                (invoice_no, bill_name, bill_location, bill_phone, bill_email, description, qty, rate, invoice_date, due_date)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $invoiceNo,
            $billName,
            $billLocation,
            $billPhone,
            $billEmail,
            $items[0]['description'],
            $items[0]['qty'],
            $items[0]['rate'],
            $invoiceDate,
            $dueDate
        ]);

        $id = (int)$pdo->lastInsertId();
        $itemStmt = $pdo->prepare("INSERT INTO invoice_items (invoice_id, description, qty, rate) VALUES (?, ?, ?, ?)");
        foreach ($items as $item) {
            $itemStmt->execute([$id, $item['description'], $item['qty'], $item['rate']]);
        }
        logActivity('Invoice Created', $invoiceNo . ' — ' . $billName);
        header('Location: invoice_view.php?id=' . $id);
        exit;
    } catch (Exception $e) {
        $message = $e->getMessage();
    }
}

$previewNo = 'RASA/' . date('Y') . '/01';
try {
    $pdo = getDatabaseConnection();
    ensureInvoicesTable($pdo);
    $previewNo = nextInvoiceNumber($pdo);
} catch (Exception $e) {
    // keep fallback
}

$form = [
    'invoice_no' => $_POST['invoice_no'] ?? $previewNo,
    'invoice_date' => $_POST['invoice_date'] ?? date('Y-m-d'),
    'due_date' => $_POST['due_date'] ?? date('Y-m-d', strtotime('+7 days')),
    'bill_name' => $_POST['bill_name'] ?? '',
    'bill_location' => $_POST['bill_location'] ?? '',
    'bill_phone' => $_POST['bill_phone'] ?? '',
    'bill_email' => $_POST['bill_email'] ?? '',
];
$postedItems = [];
if (!empty($_POST['service_desc'])) {
    foreach ($_POST['service_desc'] as $i => $desc) {
        $postedItems[] = [
            'description' => $desc,
            'qty' => $_POST['service_qty'][$i] ?? 1,
            'rate' => $_POST['service_rate'][$i] ?? 5000,
        ];
    }
}
if (!$postedItems) {
    $postedItems[] = ['description' => 'Article Processing Charge', 'qty' => 1, 'rate' => 5000];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Invoice - RASA Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="includes/admin_styles.css">
    <style>
        .page-header {
            background: #0d1f3c; color: white; padding: 12px 18px; margin-bottom: 18px;
            border-radius: 8px; display: flex; align-items: center; justify-content: space-between; gap: 16px;
        }
        .page-header h1 { margin: 0; font-size: 1.15rem; font-weight: 600; }
        .page-header p { margin: 2px 0 0; opacity: .8; font-size: 12px; }
        .btn-history {
            display: inline-block; background: #667eea; color: #fff; text-decoration: none;
            padding: 8px 14px; border-radius: 5px; font-weight: 500; font-size: 13px; white-space: nowrap;
        }
        .form-card {
            background: #fff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,.1); overflow: hidden;
            margin-bottom: 24px;
        }
        .form-header { background: #f8f9fa; padding: 20px 25px; border-bottom: 1px solid #e0e0e0; }
        .form-header h2 { margin: 0; font-size: 1.2rem; }
        .form-header p { margin: 6px 0 0; color: #666; font-size: 13px; }
        .form-content { padding: 25px; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
        .form-grid.three { grid-template-columns: 1fr 1fr 1fr; }
        .form-group { margin-bottom: 0; }
        .form-group.full { grid-column: 1 / -1; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #333; }
        .form-group input {
            width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 5px; font-size: 14px;
        }
        .form-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 22px; }
        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff; border: none; padding: 12px 24px; border-radius: 5px; cursor: pointer; font-weight: 500;
        }
        .meta-note { color: #666; font-size: 13px; background: #f8f9fa; padding: 12px 14px; border-radius: 6px; }
        .svc-table { width: 100%; border-collapse: collapse; }
        .svc-table th { text-align: left; font-size: 13px; padding: 0 6px 8px; }
        .svc-table td { padding: 6px; vertical-align: middle; }
        .svc-table input { width: 100%; padding: 10px; border: 2px solid #e0e0e0; border-radius: 5px; }
        .svc-table .qty { width: 90px; }
        .svc-table .rate { width: 140px; }
        .svc-table .amt { width: 120px; font-weight: 600; padding-left: 8px; }
        .svc-table .act { width: 44px; }
        .btn-add {
            background: #0d1f3c; color: #fff; border: 0; padding: 8px 14px; border-radius: 5px; cursor: pointer; font-size: 13px;
        }
        .btn-remove { background: #dc3545; color: #fff; border: 0; width: 34px; height: 34px; border-radius: 4px; cursor: pointer; }
        @media (max-width: 768px) {
            .page-header { flex-direction: column; align-items: flex-start; }
            .form-grid, .form-grid.three { grid-template-columns: 1fr; }
            .form-content { padding: 16px; }
            .form-actions { justify-content: stretch; }
            .btn-submit { width: 100%; }
            .container { padding-left: 12px; padding-right: 12px; }
            .svc-table { display: block; overflow-x: auto; }
            .svc-table th:nth-child(4), .svc-table td.amt { display: none; }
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
                <div>
                    <h1><i class="fas fa-file-invoice"></i> Create Invoice</h1>
                    <p>Enter invoice number, dates and Bill To details.</p>
                </div>
                <a href="invoice_history.php" class="btn-history"><i class="fas fa-history"></i> Invoice History</a>
            </div>

            <form method="POST">
                <div class="form-card">
                    <div class="form-header">
                        <h2><i class="fas fa-hashtag"></i> Invoice Details</h2>
                        <p>These appear at the top of the invoice. Suggested values are filled — change if needed.</p>
                    </div>
                    <div class="form-content">
                        <div class="form-grid three">
                            <div class="form-group">
                                <label for="invoice_no">Invoice No *</label>
                                <input type="text" id="invoice_no" name="invoice_no" required
                                       value="<?php echo htmlspecialchars($form['invoice_no']); ?>"
                                       placeholder="RASA/2026/03">
                            </div>
                            <div class="form-group">
                                <label for="invoice_date">Date *</label>
                                <input type="date" id="invoice_date" name="invoice_date" required
                                       value="<?php echo htmlspecialchars($form['invoice_date']); ?>">
                            </div>
                            <div class="form-group">
                                <label for="due_date">Due Date *</label>
                                <input type="date" id="due_date" name="due_date" required
                                       value="<?php echo htmlspecialchars($form['due_date']); ?>">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-card">
                    <div class="form-header">
                        <h2><i class="fas fa-user"></i> Bill To</h2>
                        <p>These details appear in the invoice To section.</p>
                    </div>
                    <div class="form-content">
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="bill_name">Name *</label>
                                <input type="text" id="bill_name" name="bill_name" required placeholder="Full name"
                                       value="<?php echo htmlspecialchars($form['bill_name']); ?>">
                            </div>
                            <div class="form-group">
                                <label for="bill_location">Location *</label>
                                <input type="text" id="bill_location" name="bill_location" required placeholder="City / address"
                                       value="<?php echo htmlspecialchars($form['bill_location']); ?>">
                            </div>
                            <div class="form-group">
                                <label for="bill_phone">Phone *</label>
                                <input type="text" id="bill_phone" name="bill_phone" required placeholder="Phone number"
                                       value="<?php echo htmlspecialchars($form['bill_phone']); ?>">
                            </div>
                            <div class="form-group">
                                <label for="bill_email">Email *</label>
                                <input type="email" id="bill_email" name="bill_email" required placeholder="email@example.com"
                                       value="<?php echo htmlspecialchars($form['bill_email']); ?>">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-card">
                    <div class="form-header">
                        <h2><i class="fas fa-list"></i> Services</h2>
                        <p>Add each service with its own quantity and amount.</p>
                    </div>
                    <div class="form-content">
                        <table class="svc-table">
                            <thead>
                                <tr>
                                    <th>Service / Description</th>
                                    <th>Qty</th>
                                    <th>Rate (INR)</th>
                                    <th>Amount</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="serviceRows">
                                <?php foreach ($postedItems as $item): ?>
                                    <tr class="service-row">
                                        <td><input type="text" name="service_desc[]" required placeholder="Service name" value="<?php echo htmlspecialchars((string)$item['description']); ?>"></td>
                                        <td class="qty"><input type="number" name="service_qty[]" min="1" value="<?php echo htmlspecialchars((string)$item['qty']); ?>" oninput="recalcRow(this)"></td>
                                        <td class="rate"><input type="number" name="service_rate[]" min="0.01" step="0.01" value="<?php echo htmlspecialchars((string)$item['rate']); ?>" oninput="recalcRow(this)"></td>
                                        <td class="amt">0.00</td>
                                        <td class="act"><button type="button" class="btn-remove" onclick="removeService(this)" title="Remove">&times;</button></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <div style="margin-top:12px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
                            <button type="button" class="btn-add" onclick="addService()"><i class="fas fa-plus"></i> Add Service</button>
                            <strong>Subtotal: Rs <span id="subtotalView">0.00</span></strong>
                        </div>
                        <p class="meta-note" style="margin-top:18px;">
                            SGST 9% + CGST 9% calculated automatically on the subtotal of all services.
                        </p>
                        <div class="form-actions">
                            <button type="submit" class="btn-submit"><i class="fas fa-file-invoice"></i> Generate Invoice</button>
                        </div>
                    </div>
                </div>
            </form>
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
        document.getElementById('invoice_date').addEventListener('change', function () {
            const due = document.getElementById('due_date');
            if (!this.value) return;
            const d = new Date(this.value);
            d.setDate(d.getDate() + 7);
            due.value = d.toISOString().slice(0, 10);
        });
        function money(n) { return Number(n || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); }
        function recalcRow(el) {
            const row = el.closest('tr');
            const qty = parseFloat(row.querySelector('[name="service_qty[]"]').value) || 0;
            const rate = parseFloat(row.querySelector('[name="service_rate[]"]').value) || 0;
            row.querySelector('.amt').textContent = money(qty * rate);
            let total = 0;
            document.querySelectorAll('.service-row').forEach(r => {
                const q = parseFloat(r.querySelector('[name="service_qty[]"]').value) || 0;
                const rt = parseFloat(r.querySelector('[name="service_rate[]"]').value) || 0;
                total += q * rt;
            });
            document.getElementById('subtotalView').textContent = money(total);
        }
        function addService() {
            const tbody = document.getElementById('serviceRows');
            const tr = document.createElement('tr');
            tr.className = 'service-row';
            tr.innerHTML = '<td><input type="text" name="service_desc[]" required placeholder="Service name"></td>' +
                '<td class="qty"><input type="number" name="service_qty[]" min="1" value="1" oninput="recalcRow(this)"></td>' +
                '<td class="rate"><input type="number" name="service_rate[]" min="0.01" step="0.01" value="0" oninput="recalcRow(this)"></td>' +
                '<td class="amt">0.00</td>' +
                '<td class="act"><button type="button" class="btn-remove" onclick="removeService(this)">&times;</button></td>';
            tbody.appendChild(tr);
        }
        function removeService(btn) {
            const rows = document.querySelectorAll('.service-row');
            if (rows.length < 2) return;
            btn.closest('tr').remove();
            const first = document.querySelector('[name="service_qty[]"]');
            if (first) recalcRow(first);
        }
        document.querySelectorAll('[name="service_qty[]"]').forEach(el => recalcRow(el));
    </script>
</body>
</html>
