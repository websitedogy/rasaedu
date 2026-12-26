<?php
/**
 * RASA printable invoice
 */

session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

define('ADMIN_ACCESS', true);
require_once 'config/db.php';

$id = (int)($_GET['id'] ?? 0);
if ($id < 1) {
    header('Location: invoice_history.php');
    exit;
}

try {
    $pdo = getDatabaseConnection();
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
    $stmt = $pdo->prepare("SELECT * FROM invoices WHERE id = ?");
    $stmt->execute([$id]);
    $invoice = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $invoice = false;
}

if (!$invoice) {
    header('Location: invoice_history.php');
    exit;
}

$items = [];
try {
    $itemStmt = $pdo->prepare("SELECT * FROM invoice_items WHERE invoice_id = ? ORDER BY id ASC");
    $itemStmt->execute([$id]);
    $items = $itemStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $items = [];
}
if (!$items) {
    $items = [[
        'description' => $invoice['description'],
        'qty' => $invoice['qty'],
        'rate' => $invoice['rate'],
    ]];
}

$subtotal = 0;
foreach ($items as $item) {
    $subtotal += ((int)$item['qty']) * ((float)$item['rate']);
}
$sgst = $subtotal * 0.09;
$cgst = $subtotal * 0.09;
$total = $subtotal + $sgst + $cgst;

function inr($amount): string
{
    return 'Rs ' . number_format((float)$amount, 2);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($invoice['invoice_no']); ?> — RASA Invoice</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Great+Vibes&family=Libre+Baskerville:wght@400;700&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --gold: #c9a227;
            --navy: #16325c;
            --ink: #222;
            --muted: #8a8a8a;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: #e9edf2;
            color: var(--ink);
            font-family: "Source Sans 3", "Segoe UI", sans-serif;
        }
        .toolbar {
            position: sticky; top: 0; z-index: 10;
            display: flex; justify-content: space-between; align-items: center;
            padding: 12px 20px; background: #0d1f3c; color: #fff;
        }
        .toolbar a, .toolbar button {
            color: #fff; background: #667eea; border: 0; text-decoration: none;
            padding: 8px 14px; border-radius: 5px; cursor: pointer; font-size: 14px; margin-left: 8px;
        }
        .preview-wrap { padding: 24px 0 40px; }
        .sheet {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            background: #fff;
            padding: 14mm 15mm 12mm;
            box-shadow: 0 8px 30px rgba(0,0,0,.12);
            overflow: hidden;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .letterhead { position: relative; min-height: 72px; padding-left: 84px; }
        .logo {
            position: absolute; left: 0; top: 0;
            width: 72px; height: 72px; object-fit: contain;
        }
        .company {
            text-align: center;
            font-family: "Cormorant Garamond", "Times New Roman", serif;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: .4px;
            color: var(--gold);
            line-height: 1.25;
            margin: 0 0 8px;
        }
        .contact {
            text-align: center;
            font-size: 12.5px;
            line-height: 1.55;
            color: #222;
        }
        .gold-line {
            height: 5px;
            background: var(--gold);
            margin: 14px 0 10px;
        }
        .invoice-title {
            text-align: right;
            font-family: "Libre Baskerville", "Times New Roman", serif;
            color: var(--navy);
            font-size: 42px;
            letter-spacing: 3px;
            margin: 4px 0 18px;
        }
        .meta {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 28px;
        }
        .meta .lbl { color: var(--muted); font-size: 11px; letter-spacing: .6px; text-transform: uppercase; }
        .meta .val { font-family: "Libre Baskerville", serif; font-size: 15px; margin-top: 3px; }
        .bill-to { margin: 8px 0 26px; }
        .bill-to h3 {
            margin: 0 0 8px;
            color: var(--navy);
            font-family: "Libre Baskerville", serif;
            font-size: 18px;
        }
        .bill-to .name { font-weight: 700; font-size: 15px; }
        .bill-to p { margin: 2px 0; font-size: 14px; }
        table.items { width: 100%; border-collapse: collapse; margin-bottom: 28px; }
        table.items th {
            background: var(--navy);
            color: #fff;
            text-align: left;
            padding: 10px 12px;
            font-size: 14px;
            font-weight: 600;
        }
        table.items th.num, table.items td.num { text-align: right; }
        table.items td { padding: 10px 12px; font-size: 14px; border-bottom: 1px solid #cfcfcf; }
        .bottom { display: grid; grid-template-columns: 1.15fr .85fr; gap: 28px; }
        .bank h4 { margin: 0 0 8px; color: var(--navy); font-size: 14px; }
        .bank p { margin: 3px 0; font-size: 13px; }
        .totals { margin-top: 4px; }
        .totals .row { display: flex; justify-content: space-between; padding: 6px 8px; font-size: 14px; }
        .totals .row.grand { background: #ececec; font-weight: 700; margin-top: 4px; }
        .auth {
            display: grid;
            grid-template-columns: 140px 1fr 220px;
            align-items: end;
            gap: 16px;
            margin-top: 28px;
            min-height: 130px;
        }
        .stamp { width: 128px; }
        .stamp img {
            width: 128px; height: 128px; object-fit: contain;
            display: block; transform: rotate(-8deg);
        }
        .qr { text-align: center; }
        .qr img { width: 118px; height: auto; display: block; margin: 0 auto; }
        .sign { text-align: center; }
        .sign .for { font-size: 11.5px; font-weight: 700; color: var(--navy); line-height: 1.35; }
        .sign .sig-img { display: block; max-width: 180px; max-height: 62px; width: auto; height: auto; margin: 8px auto 0; object-fit: contain; }
        .sign .line { border-top: 1px solid #333; margin-top: 4px; padding-top: 4px; font-size: 13px; }
        .footer-copy { text-align: center; font-family: "Libre Baskerville", serif; font-size: 12.5px; color: #1d3557; line-height: 1.5; margin-top: 10px; }
        @page { size: A4; margin: 0; }
        @media print {
            html, body {
                width: 210mm;
                height: 297mm;
                margin: 0;
                padding: 0;
                background: #fff !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .toolbar, .preview-wrap { display: contents; }
            .toolbar { display: none !important; }
            .preview-wrap { padding: 0 !important; }
            .sheet {
                width: 210mm !important;
                min-height: 297mm !important;
                height: auto !important;
                margin: 0 !important;
                box-shadow: none !important;
            }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <div><?php echo htmlspecialchars($invoice['invoice_no']); ?></div>
        <div>
            <a href="invoice_history.php">History</a>
            <a href="invoices.php">New Invoice</a>
            <button type="button" onclick="window.print()">Print</button>
        </div>
    </div>

    <div class="preview-wrap">
    <div class="sheet">
        <div class="letterhead">
            <img class="logo" src="../images/logo.png" alt="RASA logo">
            <h1 class="company">REFINED-RESEARCH &amp; ANALYTICAL SUPPORT ASSOCIATES PRIVATE LIMITED</h1>
            <div class="contact">
                Hyderabad, Telangana, India<br>
                Email: support@rasaedu.org &nbsp;|&nbsp; Web: www.rasaedu.org &nbsp;|&nbsp; Contact Number: +91 8121184095<br>
                GSTIN: 36AAPCR7634F2ZY &nbsp;|&nbsp; CIN: U85500TS2026PTC214657<br>
                PAN: AAPCR7634F &nbsp;|&nbsp; MSME UDYAM: TS-02-0331598
            </div>
        </div>
        <div class="gold-line"></div>
        <div class="invoice-title">INVOICE</div>

        <div class="meta">
            <div>
                <div class="lbl">Invoice No</div>
                <div class="val"><?php echo htmlspecialchars($invoice['invoice_no']); ?></div>
            </div>
            <div>
                <div class="lbl">Date</div>
                <div class="val"><?php echo date('F j, Y', strtotime($invoice['invoice_date'])); ?></div>
            </div>
            <div>
                <div class="lbl">Due Date</div>
                <div class="val"><?php echo date('M, d, Y', strtotime($invoice['due_date'])); ?></div>
            </div>
            <div>
                <div class="lbl">Currency</div>
                <div class="val">INR (Rs)</div>
            </div>
        </div>

        <div class="bill-to">
            <h3>Bill To:</h3>
            <p class="name"><?php echo htmlspecialchars($invoice['bill_name']); ?></p>
            <p><?php echo htmlspecialchars($invoice['bill_location']); ?></p>
            <p><?php echo htmlspecialchars($invoice['bill_phone']); ?></p>
            <p><?php echo htmlspecialchars($invoice['bill_email']); ?></p>
        </div>

        <table class="items">
            <thead>
                <tr>
                    <th>Description</th>
                    <th class="num">Qty</th>
                    <th class="num">Rate</th>
                    <th class="num">Amount</th>
                </tr>
            </thead>
                            <tbody>
                                <?php foreach ($items as $item):
                                    $line = ((int)$item['qty']) * ((float)$item['rate']);
                                ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($item['description']); ?></td>
                                        <td class="num"><?php echo (int)$item['qty']; ?></td>
                                        <td class="num"><?php echo number_format((float)$item['rate'], 2); ?></td>
                                        <td class="num"><?php echo number_format($line, 2); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
        </table>

        <div class="bottom">
            <div class="bank">
                <h4>BANK DETAILS:</h4>
                <p>Bank: Kotak Mahindra Bank</p>
                <p>A/C Holder: REFINED-RESEARCH &amp; ANALYTICAL SUPPORT ASSOCIATES PRIVATE LIMITED</p>
                <p>A/C No: 6055714992</p>
                <p>Branch: Nacharam, Hyderabad</p>
                <p>IFSC: KKBK0007470</p>
                <p>UPI ID: rasaedu@kotak</p>
                <p>Swift Code: KKBKINBBXXX (For International Transactions)</p>
            </div>
            <div class="totals">
                <div class="row"><span>Subtotal</span><span><?php echo inr($subtotal); ?></span></div>
                <div class="row"><span>SGST (9%)</span><span><?php echo inr($sgst); ?></span></div>
                <div class="row"><span>CGST (9%)</span><span><?php echo inr($cgst); ?></span></div>
                <div class="row grand"><span>Total Amount</span><span><?php echo inr($total); ?></span></div>
            </div>
        </div>

        <div class="auth">
            <div class="stamp">
                <img src="../images/stamp.jpeg" alt="Company stamp">
            </div>
            <div class="qr">
                <img src="../images/QR.jpeg" alt="UPI QR rasaedu@kotak">
            </div>
            <div class="sign">
                <div class="for">For REFINED-RESEARCH &amp; ANALYTICAL SUPPORT ASSOCIATES PVT LTD</div>
                <img class="sig-img" src="../images/sign.jpeg" alt="Authorized Signatory">
                <div class="line">Authorized Signatory</div>
            </div>
        </div>

        <div class="gold-line"></div>
        <div class="footer-copy">
            RASA is a premier global hub for Integrated Knowledge Systems and Research Support Services.<br>
            Thank you for your contribution to advancing academic excellence.
        </div>
    </div>
    </div>
</body>
</html>
