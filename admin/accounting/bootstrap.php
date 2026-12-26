<?php
/**
 * Accounting module bootstrap
 */

session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../index.php');
    exit;
}

define('ADMIN_ACCESS', true);
require_once dirname(__DIR__) . '/config/db.php';

function ensureAccountingTable(PDO $pdo): void
{
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS accounting_entries (
            id INT AUTO_INCREMENT PRIMARY KEY,
            entry_no VARCHAR(50) NOT NULL UNIQUE,
            entry_type ENUM('received', 'paid') NOT NULL,
            entry_date DATE NOT NULL,
            party_name VARCHAR(150) NOT NULL,
            party_phone VARCHAR(30) DEFAULT NULL,
            party_email VARCHAR(150) DEFAULT NULL,
            address TEXT NOT NULL,
            amount DECIMAL(12,2) NOT NULL,
            payment_mode VARCHAR(50) DEFAULT NULL,
            category VARCHAR(100) DEFAULT NULL,
            description VARCHAR(500) DEFAULT NULL,
            receipt_path VARCHAR(255) DEFAULT NULL,
            receipt_name VARCHAR(255) DEFAULT NULL,
            notes TEXT DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_type (entry_type),
            INDEX idx_date (entry_date),
            INDEX idx_party (party_name)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
}

function nextAccountingNo(PDO $pdo): string
{
    $year = date('Y');
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM accounting_entries WHERE entry_no LIKE ?");
    $stmt->execute(['ACC/' . $year . '/%']);
    $next = ((int)$stmt->fetchColumn()) + 1;
    return sprintf('ACC/%s/%03d', $year, $next);
}

function accountingUploadDir(): string
{
    $dir = dirname(__DIR__, 2) . '/uploads/accounting/';
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    return $dir;
}

function handleAccountingReceipt(?array $existing = null): array
{
    $path = $existing['receipt_path'] ?? null;
    $name = $existing['receipt_name'] ?? null;

    if (!isset($_FILES['receipt']) || $_FILES['receipt']['error'] !== UPLOAD_ERR_OK) {
        return [$path, $name];
    }

    $file = $_FILES['receipt'];
    if ($file['size'] > 8 * 1024 * 1024) {
        throw new Exception('Receipt must be under 8MB.');
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['pdf', 'jpg', 'jpeg', 'png', 'webp'];
    if (!in_array($ext, $allowed, true)) {
        throw new Exception('Receipt must be PDF, JPG, PNG or WEBP.');
    }

    $newName = 'receipt_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $dest = accountingUploadDir() . $newName;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        throw new Exception('Failed to upload receipt.');
    }

    if ($path) {
        $old = dirname(__DIR__, 2) . '/' . $path;
        if (is_file($old)) {
            unlink($old);
        }
    }

    return ['uploads/accounting/' . $newName, $file['name']];
}

function accountingFilterState(): array
{
    $type = $_GET['type'] ?? 'all';
    if (!in_array($type, ['all', 'received', 'paid'], true)) {
        $type = 'all';
    }
    $q = trim($_GET['q'] ?? '');
    $from = trim($_GET['from_date'] ?? '');
    $to = trim($_GET['to_date'] ?? '');
    if ($from !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $from)) {
        $from = '';
    }
    if ($to !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $to)) {
        $to = '';
    }
    if ($from !== '' && $to !== '' && $from > $to) {
        [$from, $to] = [$to, $from];
    }

    $where = [];
    $params = [];
    if ($type !== 'all') {
        $where[] = 'entry_type = ?';
        $params[] = $type;
    }
    if ($q !== '') {
        $where[] = '(party_name LIKE ? OR address LIKE ? OR entry_no LIKE ? OR description LIKE ? OR category LIKE ? OR party_phone LIKE ?)';
        $like = '%' . $q . '%';
        array_push($params, $like, $like, $like, $like, $like, $like);
    }
    if ($from !== '') {
        $where[] = 'entry_date >= ?';
        $params[] = $from;
    }
    if ($to !== '') {
        $where[] = 'entry_date <= ?';
        $params[] = $to;
    }

    return [
        'type' => $type,
        'q' => $q,
        'from_date' => $from,
        'to_date' => $to,
        'whereSql' => $where ? ('WHERE ' . implode(' AND ', $where)) : '',
        'params' => $params,
        'query' => http_build_query([
            'type' => $type,
            'q' => $q,
            'from_date' => $from,
            'to_date' => $to,
        ]),
    ];
}

function downloadAccountingExcel(PDO $pdo, array $filter): void
{
    $stmt = $pdo->prepare("SELECT * FROM accounting_entries {$filter['whereSql']} ORDER BY entry_date DESC, id DESC");
    $stmt->execute($filter['params']);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $name = 'accounting';
    if ($filter['from_date'] || $filter['to_date']) {
        $name .= '_' . ($filter['from_date'] ?: 'start') . '_to_' . ($filter['to_date'] ?: 'end');
    }
    $name .= '.xls';

    header('Content-Type: application/vnd.ms-excel; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $name . '"');
    header('Pragma: no-cache');
    echo "\xEF\xBB\xBF";

    $out = fopen('php://output', 'w');
    fputcsv($out, ['Entry No', 'Date', 'Type', 'Name', 'Phone', 'Email', 'Address', 'Amount', 'Payment Mode', 'Category', 'Description', 'Notes']);
    foreach ($rows as $row) {
        fputcsv($out, [
            $row['entry_no'],
            $row['entry_date'],
            ucfirst($row['entry_type']),
            $row['party_name'],
            $row['party_phone'],
            $row['party_email'],
            $row['address'],
            number_format((float)$row['amount'], 2, '.', ''),
            $row['payment_mode'],
            $row['category'],
            $row['description'],
            $row['notes'],
        ]);
    }
    fclose($out);
    exit;
}
