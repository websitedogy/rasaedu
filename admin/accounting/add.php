<?php
require_once __DIR__ . '/bootstrap.php';

$pdo = getDatabaseConnection();
ensureAccountingTable($pdo);

$id = (int)($_GET['id'] ?? 0);
$edit = null;
if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM accounting_entries WHERE id = ?");
    $stmt->execute([$id]);
    $edit = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}

$message = '';
$form = [
    'entry_type' => $_POST['entry_type'] ?? ($edit['entry_type'] ?? 'paid'),
    'entry_date' => $_POST['entry_date'] ?? ($edit['entry_date'] ?? date('Y-m-d')),
    'party_name' => $_POST['party_name'] ?? ($edit['party_name'] ?? ''),
    'party_phone' => $_POST['party_phone'] ?? ($edit['party_phone'] ?? ''),
    'party_email' => $_POST['party_email'] ?? ($edit['party_email'] ?? ''),
    'address' => $_POST['address'] ?? ($edit['address'] ?? ''),
    'amount' => $_POST['amount'] ?? ($edit['amount'] ?? ''),
    'payment_mode' => $_POST['payment_mode'] ?? ($edit['payment_mode'] ?? 'UPI'),
    'category' => $_POST['category'] ?? ($edit['category'] ?? ''),
    'description' => $_POST['description'] ?? ($edit['description'] ?? ''),
    'notes' => $_POST['notes'] ?? ($edit['notes'] ?? ''),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $type = $_POST['entry_type'] ?? '';
        if (!in_array($type, ['received', 'paid'], true)) {
            throw new Exception('Select Received or Paid.');
        }
        $date = trim($_POST['entry_date'] ?? '');
        $name = trim($_POST['party_name'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $amount = (float)($_POST['amount'] ?? 0);
        if ($date === '' || $name === '' || $address === '') {
            throw new Exception('Date, name and address are required.');
        }
        if ($amount <= 0) {
            throw new Exception('Amount must be greater than 0.');
        }

        [$receiptPath, $receiptName] = handleAccountingReceipt($edit);

        if ($edit) {
            $stmt = $pdo->prepare("
                UPDATE accounting_entries SET
                    entry_type = ?, entry_date = ?, party_name = ?, party_phone = ?, party_email = ?,
                    address = ?, amount = ?, payment_mode = ?, category = ?, description = ?,
                    receipt_path = ?, receipt_name = ?, notes = ?
                WHERE id = ?
            ");
            $stmt->execute([
                $type, $date, $name,
                trim($_POST['party_phone'] ?? '') ?: null,
                trim($_POST['party_email'] ?? '') ?: null,
                $address, $amount,
                trim($_POST['payment_mode'] ?? '') ?: null,
                trim($_POST['category'] ?? '') ?: null,
                trim($_POST['description'] ?? '') ?: null,
                $receiptPath, $receiptName,
                trim($_POST['notes'] ?? '') ?: null,
                $edit['id']
            ]);
            logActivity('Accounting Updated', $edit['entry_no']);
            header('Location: view.php?id=' . (int)$edit['id']);
            exit;
        }

        $entryNo = nextAccountingNo($pdo);
        $stmt = $pdo->prepare("
            INSERT INTO accounting_entries
                (entry_no, entry_type, entry_date, party_name, party_phone, party_email, address, amount,
                 payment_mode, category, description, receipt_path, receipt_name, notes)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)
        ");
        $stmt->execute([
            $entryNo, $type, $date, $name,
            trim($_POST['party_phone'] ?? '') ?: null,
            trim($_POST['party_email'] ?? '') ?: null,
            $address, $amount,
            trim($_POST['payment_mode'] ?? '') ?: null,
            trim($_POST['category'] ?? '') ?: null,
            trim($_POST['description'] ?? '') ?: null,
            $receiptPath, $receiptName,
            trim($_POST['notes'] ?? '') ?: null
        ]);
        $newId = (int)$pdo->lastInsertId();
        logActivity('Accounting Added', $entryNo . ' — ' . $name);
        header('Location: view.php?id=' . $newId);
        exit;
    } catch (Exception $e) {
        $message = $e->getMessage();
    }
}

$page_title = $edit ? 'Edit Accounting Entry' : 'Add Accounting Entry';
$breadcrumb = 'Home / Accounting / ' . ($edit ? 'Edit' : 'Add');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?> - RASA Admin</title>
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
                    <h1><i class="fas fa-pen"></i> <?php echo $edit ? 'Edit Entry' : 'Add Entry'; ?></h1>
                    <p>Who, amount, address and receipt — all in one record.</p>
                </div>
                <a href="index.php" class="btn-new"><i class="fas fa-list"></i> Ledger</a>
            </div>

            <?php if ($message): ?><div class="message"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>

            <form class="form-card" method="POST" enctype="multipart/form-data">
                <div class="form-content">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Type *</label>
                            <select name="entry_type" required>
                                <option value="paid" <?php echo $form['entry_type'] === 'paid' ? 'selected' : ''; ?>>Paid</option>
                                <option value="received" <?php echo $form['entry_type'] === 'received' ? 'selected' : ''; ?>>Received</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Date *</label>
                            <input type="date" name="entry_date" required value="<?php echo htmlspecialchars($form['entry_date']); ?>">
                        </div>
                        <div class="form-group">
                            <label>Amount (INR) *</label>
                            <input type="number" name="amount" min="0.01" step="0.01" required value="<?php echo htmlspecialchars((string)$form['amount']); ?>">
                        </div>
                        <div class="form-group">
                            <label>Payment mode</label>
                            <select name="payment_mode">
                                <?php foreach (['UPI', 'Bank Transfer', 'Cash', 'Cheque', 'Card'] as $mode): ?>
                                    <option value="<?php echo $mode; ?>" <?php echo $form['payment_mode'] === $mode ? 'selected' : ''; ?>><?php echo $mode; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Name *</label>
                            <input type="text" name="party_name" required placeholder="Person / company name" value="<?php echo htmlspecialchars($form['party_name']); ?>">
                        </div>
                        <div class="form-group">
                            <label>Phone</label>
                            <input type="text" name="party_phone" value="<?php echo htmlspecialchars((string)$form['party_phone']); ?>">
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="party_email" value="<?php echo htmlspecialchars((string)$form['party_email']); ?>">
                        </div>
                        <div class="form-group">
                            <label>Category</label>
                            <input type="text" name="category" placeholder="Salary, rent, APC, vendor..." value="<?php echo htmlspecialchars((string)$form['category']); ?>">
                        </div>
                        <div class="form-group full">
                            <label>Address *</label>
                            <textarea name="address" required placeholder="Full address"><?php echo htmlspecialchars($form['address']); ?></textarea>
                        </div>
                        <div class="form-group full">
                            <label>Description</label>
                            <input type="text" name="description" placeholder="What was this payment for?" value="<?php echo htmlspecialchars((string)$form['description']); ?>">
                        </div>
                        <div class="form-group">
                            <label>Receipt upload</label>
                            <input type="file" name="receipt" accept=".pdf,.jpg,.jpeg,.png,.webp">
                            <small>PDF / image, max 8MB<?php echo !empty($edit['receipt_name']) ? ' — current: ' . htmlspecialchars($edit['receipt_name']) : ''; ?></small>
                        </div>
                        <div class="form-group">
                            <label>Notes</label>
                            <input type="text" name="notes" value="<?php echo htmlspecialchars((string)$form['notes']); ?>">
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn-submit"><?php echo $edit ? 'Update Entry' : 'Save Entry'; ?></button>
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
    </script>
</body>
</html>
