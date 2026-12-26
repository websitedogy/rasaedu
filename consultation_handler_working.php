<?php
/**
 * RASA Consultation Form Handler - Simplified Working Version
 * Handles consultation form submission for rasa_contact database
 */

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 0);

// Set headers
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Initialize response
$response = ['success' => false, 'message' => ''];

function mapConsultationUrgency($value)
{
    $value = strtolower(trim((string)$value));
    if (in_array($value, ['normal', 'urgent', 'emergency'], true)) {
        return $value;
    }
    if (str_contains($value, 'emergency')) {
        return 'emergency';
    }
    if (str_contains($value, 'urgent') || str_contains($value, '1 week')) {
        return 'urgent';
    }
    return 'normal';
}

try {
    // Check if it's a POST request
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method');
    }

    // Include database configuration
    require_once 'config/db.php';
    
    // Create connection
    $pdo = getDatabaseConnection();

    // Validate required fields
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $qualification = trim($_POST['qualification'] ?? '');
    $discipline = trim($_POST['discipline'] ?? '');
    $consent = $_POST['consent'] ?? '0';

    // Basic validation
    if (empty($name) || empty($email) || empty($message) || empty($qualification) || empty($discipline)) {
        throw new Exception('Please fill all required fields');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Please provide a valid email address');
    }

    if ($consent !== '1') {
        throw new Exception('You must consent to be contacted');
    }

    // Get optional fields
    $phone = trim($_POST['phone'] ?? '');
    $contactMethod = trim($_POST['contactMethod'] ?? '');
    $institution = trim($_POST['institution'] ?? '');
    $servicesRequired = trim($_POST['servicesRequired'] ?? '');
    $projectTitle = trim($_POST['projectTitle'] ?? $_POST['project_title'] ?? '');
    $timeline = trim($_POST['timeline'] ?? '');
    $budgetRange = trim($_POST['budgetRange'] ?? $_POST['budget_range'] ?? '');
    $additionalNotes = trim($_POST['additionalNotes'] ?? $_POST['additional_notes'] ?? '');
    $subject = trim($_POST['subject'] ?? 'Consultation Request');
    $urgencyRaw = trim($_POST['urgency'] ?? $timeline);
    $urgency = mapConsultationUrgency($urgencyRaw);
    if ($timeline === '' && $urgencyRaw !== '') {
        $timeline = $urgencyRaw;
    }

    // Handle file upload
    $fileName = null;
    $filePath = null;
    $fileSize = null;
    
    if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['file'];
        $maxSize = 10 * 1024 * 1024; // 10MB
        
        if ($file['size'] > $maxSize) {
            throw new Exception('File size exceeds 10MB limit');
        }
        
        $allowedTypes = ['pdf', 'doc', 'docx', 'txt'];
        $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if (!in_array($fileExt, $allowedTypes)) {
            throw new Exception('Invalid file type. Only PDF, DOC, DOCX, TXT allowed');
        }
        
        // Create upload directory
        $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/uploads/consultations/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        // Generate unique filename
        $fileName = 'consultation_' . time() . '_' . uniqid() . '.' . $fileExt;
        $destPath = $uploadDir . $fileName;   // actual save location
$filePath = 'uploads/consultations/' . $fileName;
        
        if (move_uploaded_file($file['tmp_name'], $filePath)) {
            $fileSize = $file['size'];
        } else {
            throw new Exception('Failed to upload file');
        }
    }

    // Create table if it doesn't exist
    $createTableSQL = "
    CREATE TABLE IF NOT EXISTS consultation_requests (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        phone VARCHAR(20) DEFAULT NULL,
        qualification VARCHAR(100) DEFAULT NULL,
        subject VARCHAR(500) DEFAULT NULL,
        urgency ENUM('normal', 'urgent', 'emergency') DEFAULT 'normal',
        message TEXT DEFAULT NULL,
        contact_method VARCHAR(50) DEFAULT NULL,
        institution VARCHAR(200) DEFAULT NULL,
        services_required TEXT DEFAULT NULL,
        discipline VARCHAR(100) DEFAULT NULL,
        project_title VARCHAR(500) DEFAULT NULL,
        timeline VARCHAR(100) DEFAULT NULL,
        budget_range VARCHAR(100) DEFAULT NULL,
        file_name VARCHAR(255) DEFAULT NULL,
        file_path VARCHAR(500) DEFAULT NULL,
        file_size INT DEFAULT NULL,
        additional_notes TEXT DEFAULT NULL,
        consent_given TINYINT(1) DEFAULT 0,
        status ENUM('new', 'contacted', 'quoted', 'completed') DEFAULT 'new',
        submission_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $pdo->exec($createTableSQL);

    // Insert data
    $sql = "INSERT INTO consultation_requests (
        name, email, phone, qualification, subject, urgency, message,
        contact_method, institution, services_required, discipline,
        project_title, timeline, budget_range, file_name, file_path,
        file_size, additional_notes, consent_given, status, submission_date
    ) VALUES (
        :name, :email, :phone, :qualification, :subject, :urgency, :message,
        :contact_method, :institution, :services_required, :discipline,
        :project_title, :timeline, :budget_range, :file_name, :file_path,
        :file_size, :additional_notes, :consent_given, 'new', NOW()
    )";

    $stmt = $pdo->prepare($sql);
    
    $params = [
        ':name' => $name,
        ':email' => $email,
        ':phone' => $phone ?: null,
        ':qualification' => $qualification,
        ':subject' => $subject ?: 'Consultation Request',
        ':urgency' => $urgency ?: 'normal',
        ':message' => $message,
        ':contact_method' => $contactMethod ?: null,
        ':institution' => $institution ?: null,
        ':services_required' => $servicesRequired ?: null,
        ':discipline' => $discipline,
        ':project_title' => $projectTitle ?: null,
        ':timeline' => $timeline ?: null,
        ':budget_range' => $budgetRange ?: null,
        ':file_name' => $fileName,
        ':file_path' => $filePath,
        ':file_size' => $fileSize,
        ':additional_notes' => $additionalNotes ?: null,
        ':consent_given' => 1
    ];

    if ($stmt->execute($params)) {
        $consultationId = $pdo->lastInsertId();
        
        // Send email to admin (simplified)
        $adminEmail = 'contact@rasa-academic.in';
        $emailSubject = "New Consultation Request #$consultationId - $name";
        $emailBody = "
        <h2>New Consultation Request</h2>
        <p><strong>Name:</strong> $name</p>
        <p><strong>Email:</strong> $email</p>
        <p><strong>Phone:</strong> $phone</p>
        <p><strong>Status:</strong> $qualification</p>
        <p><strong>Services:</strong> $servicesRequired</p>
        <p><strong>Discipline:</strong> $discipline</p>
        <p><strong>Message:</strong><br>" . nl2br(htmlspecialchars($message)) . "</p>
        ";
        
        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        $headers .= "From: RASA Academic Support <$adminEmail>\r\n";
        $headers .= "Reply-To: $email\r\n";
        
        @mail($adminEmail, $emailSubject, $emailBody, $headers);
        
        $response['success'] = true;
        $response['message'] = 'Your consultation request has been submitted successfully! We will contact you within 24-48 hours.';
        $response['consultation_id'] = $consultationId;
        
    } else {
        throw new Exception('Failed to save consultation request');
    }

} catch (Exception $e) {
    $response['message'] = $e->getMessage();
    // Log error
    error_log("Consultation Form Error: " . $e->getMessage());
}

// Clean any output buffers
if (ob_get_level()) {
    ob_end_clean();
}

// Send JSON response
echo json_encode($response, JSON_UNESCAPED_UNICODE);
exit;
?>
