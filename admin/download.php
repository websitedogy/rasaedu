<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(403);
    exit('Access denied.');
}

define('ADMIN_ACCESS', true);
require_once 'config/db.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { http_response_code(400); exit('Invalid ID.'); }

try {
    $pdo  = getDatabaseConnection();
    $stmt = $pdo->prepare("SELECT file_name, file_path, name, email FROM consultation_requests WHERE id = ? LIMIT 1");
    $stmt->execute([$id]);
    $row  = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row || empty($row['file_name'])) {
        http_response_code(404); exit('No file found.');
    }

    $fileName = basename($row['file_name']);
    $ext      = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    // Find actual file
    $diskPath = null;
    $candidates = [
        dirname(__DIR__) . '/uploads/consultations/' . $fileName,
        $_SERVER['DOCUMENT_ROOT'] . '/uploads/consultations/' . $fileName,
    ];
    foreach ($candidates as $c) {
        if (file_exists($c)) { $diskPath = $c; break; }
    }

    // If force download requested
    if (isset($_GET['dl'])) {
        if (!$diskPath) { http_response_code(404); exit('File not found on server.'); }
        $mimes = [
            'pdf'  => 'application/pdf',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'doc'  => 'application/msword',
            'txt'  => 'text/plain',
        ];
        header('Content-Type: ' . ($mimes[$ext] ?? 'application/octet-stream'));
        header('Content-Disposition: attachment; filename="' . $fileName . '"');
        header('Content-Length: ' . filesize($diskPath));
        readfile($diskPath);
        exit;
    }

    // Read file content for display
    $fileContent = '';
    $fileSize    = $diskPath ? filesize($diskPath) : 0;
    $fileSizeStr = $fileSize > 0 ? round($fileSize / 1024, 1) . ' KB' : 'Unknown';

    if ($diskPath) {
        if ($ext === 'txt') {
            $fileContent = htmlspecialchars(file_get_contents($diskPath));
        } elseif ($ext === 'pdf') {
            $fileContent = 'pdf'; // handled via iframe
        } else {
            $fileContent = 'binary'; // docx/doc
        }
    }

} catch (Exception $e) {
    http_response_code(500);
    exit('Error: ' . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>File Viewer — <?php echo htmlspecialchars($fileName); ?></title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
  *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
  body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; min-height: 100vh; }

  .topbar {
    background: linear-gradient(135deg, #1a1a2e, #0d1f3c);
    color: white;
    padding: 14px 28px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    position: sticky;
    top: 0;
    z-index: 100;
    box-shadow: 0 2px 12px rgba(0,0,0,.3);
  }
  .topbar-left { display: flex; align-items: center; gap: 14px; }
  .topbar-left .icon { font-size: 24px; color: #c8982a; }
  .file-name { font-size: 16px; font-weight: 700; }
  .file-meta { font-size: 12px; opacity: .65; margin-top: 2px; }
  .topbar-right { display: flex; gap: 10px; align-items: center; }

  .btn {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 9px 18px; border: none; border-radius: 7px;
    cursor: pointer; font-size: 13px; font-weight: 600;
    text-decoration: none; transition: all .2s;
  }
  .btn:hover { transform: translateY(-1px); }
  .btn-gold { background: #c8982a; color: #07121f; }
  .btn-gold:hover { background: #e8bb5a; }
  .btn-ghost { background: rgba(255,255,255,.12); color: white; border: 1px solid rgba(255,255,255,.2); }
  .btn-ghost:hover { background: rgba(255,255,255,.2); }

  .viewer-wrap { max-width: 960px; margin: 32px auto; padding: 0 20px 40px; }

  /* Info card */
  .info-card {
    background: white; border-radius: 12px;
    padding: 20px 24px; margin-bottom: 20px;
    box-shadow: 0 2px 12px rgba(0,0,0,.07);
    display: flex; gap: 20px; flex-wrap: wrap; align-items: center;
  }
  .info-item { display: flex; flex-direction: column; gap: 3px; }
  .info-label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; color: #888; }
  .info-value { font-size: 14px; font-weight: 600; color: #1a1a2e; }
  .badge-ext {
    padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 700;
    text-transform: uppercase; letter-spacing: .5px;
  }
  .badge-pdf  { background: #fde8e8; color: #c0392b; }
  .badge-docx, .badge-doc { background: #e8f0fe; color: #1a56db; }
  .badge-txt  { background: #e8f5e9; color: #2e7d32; }

  /* Content card */
  .content-card {
    background: white; border-radius: 12px;
    box-shadow: 0 2px 12px rgba(0,0,0,.07);
    overflow: hidden;
  }
  .content-header {
    padding: 14px 20px; background: #f8f9fa;
    border-bottom: 1px solid #e9ecef;
    display: flex; align-items: center; gap: 8px;
    font-size: 13px; font-weight: 600; color: #495057;
  }

  /* PDF iframe */
  .pdf-frame { width: 100%; height: 78vh; border: none; display: block; }

  /* TXT content */
  .txt-content {
    padding: 28px; font-family: 'Courier New', monospace;
    font-size: 13.5px; line-height: 1.75; color: #2d2d2d;
    white-space: pre-wrap; word-break: break-word;
    max-height: 78vh; overflow-y: auto;
    background: #fafafa;
  }

  /* DOCX/DOC — no preview */
  .no-preview {
    padding: 60px 32px; text-align: center;
  }
  .no-preview-icon { font-size: 64px; color: #1a56db; margin-bottom: 16px; }
  .no-preview h3 { font-size: 20px; font-weight: 700; color: #1a1a2e; margin-bottom: 8px; }
  .no-preview p  { font-size: 14px; color: #6c757d; line-height: 1.6; margin-bottom: 24px; }
  .no-preview .actions { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }

  /* File not found */
  .not-found { padding: 60px 32px; text-align: center; }
  .not-found-icon { font-size: 64px; color: #dc3545; margin-bottom: 16px; }
  .not-found h3 { font-size: 20px; font-weight: 700; color: #1a1a2e; margin-bottom: 8px; }
  .not-found p  { font-size: 14px; color: #6c757d; }
</style>
</head>
<body>

<div class="topbar">
  <div class="topbar-left">
    <?php
    $iconMap = ['pdf' => 'fa-file-pdf', 'docx' => 'fa-file-word', 'doc' => 'fa-file-word', 'txt' => 'fa-file-alt'];
    $icon    = $iconMap[$ext] ?? 'fa-file';
    ?>
    <i class="fas <?php echo $icon; ?> icon"></i>
    <div>
      <div class="file-name"><?php echo htmlspecialchars($fileName); ?></div>
      <div class="file-meta">
        Submitted by <?php echo htmlspecialchars($row['name']); ?>
        (<?php echo htmlspecialchars($row['email']); ?>)
        &nbsp;·&nbsp; <?php echo $fileSizeStr; ?>
      </div>
    </div>
  </div>
  <div class="topbar-right">
    <?php if ($diskPath): ?>
      <a href="download.php?id=<?php echo $id; ?>&dl=1" class="btn btn-gold">
        <i class="fas fa-download"></i> Download
      </a>
    <?php endif; ?>
    <button class="btn btn-ghost" onclick="window.close()">
      <i class="fas fa-times"></i> Close
    </button>
  </div>
</div>

<div class="viewer-wrap">
  <!-- Info card -->
  <div class="info-card">
    <div class="info-item">
      <span class="info-label">File Type</span>
      <span class="badge-ext badge-<?php echo $ext; ?>"><?php echo strtoupper($ext); ?></span>
    </div>
    <div class="info-item">
      <span class="info-label">File Size</span>
      <span class="info-value"><?php echo $fileSizeStr; ?></span>
    </div>
    <div class="info-item">
      <span class="info-label">Submitted By</span>
      <span class="info-value"><?php echo htmlspecialchars($row['name']); ?></span>
    </div>
    <div class="info-item">
      <span class="info-label">Email</span>
      <span class="info-value"><?php echo htmlspecialchars($row['email']); ?></span>
    </div>
    <div class="info-item">
      <span class="info-label">Submission ID</span>
      <span class="info-value">#<?php echo $id; ?></span>
    </div>
  </div>

  <!-- Content viewer -->
  <div class="content-card">
    <div class="content-header">
      <i class="fas fa-eye"></i> File Preview
    </div>

    <?php if (!$diskPath): ?>
      <!-- File missing on server -->
      <div class="not-found">
        <div class="not-found-icon"><i class="fas fa-exclamation-triangle"></i></div>
        <h3>File Not Found on Server</h3>
        <p>The file <strong><?php echo htmlspecialchars($fileName); ?></strong> was recorded in the database but is missing from the server's upload directory.</p>
      </div>

    <?php elseif ($ext === 'pdf'): ?>
      <!-- PDF inline viewer -->
      <iframe
        class="pdf-frame"
        src="/uploads/consultations/<?php echo urlencode($fileName); ?>"
        title="PDF Viewer">
      </iframe>

    <?php elseif ($ext === 'txt'): ?>
      <!-- TXT content -->
      <div class="txt-content"><?php echo $fileContent; ?></div>

    <?php else: ?>
      <!-- DOCX / DOC — no browser preview possible -->
      <div class="no-preview">
        <div class="no-preview-icon"><i class="fas fa-file-word"></i></div>
        <h3>Word Document</h3>
        <p>
          Browser lo Word documents (.docx/.doc) preview cheyyaడం possible కాదు.<br>
          Download chesi Microsoft Word లో open cheyyyandi.
        </p>
        <div class="actions">
          <a href="download.php?id=<?php echo $id; ?>&dl=1" class="btn btn-gold" style="font-size:15px; padding:12px 28px;">
            <i class="fas fa-download"></i> Download File
          </a>
          <a href="https://view.officeapps.live.com/op/view.aspx?src=<?php echo urlencode('https://rasaedu.org/uploads/consultations/' . $fileName); ?>"
             target="_blank" class="btn" style="background:#1a56db; color:white; font-size:15px; padding:12px 28px;">
            <i class="fas fa-external-link-alt"></i> Open in Office Online
          </a>
        </div>
      </div>
    <?php endif; ?>

  </div>
</div>

</body>
</html>