<?php
/**
 * Contact Form Handler
 */

// Define access constant for config file
define('ADMIN_ACCESS', true);

// Include configuration file
require_once 'admin/config/db.php';

// Set response headers
header('Content-Type: application/json');

// Initialize response array
$response = [
    'success' => false,
    'message' => '',
    'data' => null
];

try {
    // Validate request method
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method');
    }

    // Get and validate input data
    $name = sanitizeInput($_POST['name'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $phone = sanitizeInput($_POST['phone'] ?? '');
    $serviceType = sanitizeInput($_POST['service_type'] ?? '');
    $projectDescription = sanitizeInput($_POST['project_description'] ?? '');
    $services = $_POST['services'] ?? [];

    // Validate required fields
    if (empty($name) || empty($email) || empty($projectDescription)) {
        throw new Exception('Please fill in all required fields');
    }

    // Validate email
    if (!validateEmail($email)) {
        throw new Exception('Please enter a valid email address');
    }

    // Handle file upload if present
    $fileName = null;
    if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        $uploadResult = handleFileUpload('file');
        if (!$uploadResult['success']) {
            throw new Exception($uploadResult['message']);
        }
        $fileName = $uploadResult['filename'];
    }

    // Connect to database
    $pdo = getDatabaseConnection();

    // Start transaction
    $pdo->beginTransaction();

    try {
        // Insert contact submission
        $stmt = $pdo->prepare("
            INSERT INTO contact_submissions 
            (name, email, phone, service_type, project_description, file_name, submission_date, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $name,
            $email,
            $phone,
            $serviceType,
            $projectDescription,
            $fileName,
            date(DATE_FORMAT),
            'new'
        ]);

        // Get submission ID
        $submissionId = $pdo->lastInsertId();

        // Insert selected services
        if (!empty($services)) {
            $serviceStmt = $pdo->prepare("
                INSERT INTO submission_services (submission_id, service_name) 
                VALUES (?, ?)
            ");
            
            foreach ($services as $service) {
                $serviceStmt->execute([$submissionId, sanitizeInput($service)]);
            }
        }

        // Commit transaction
        $pdo->commit();

        // Log activity
        logActivity('Contact Submission', "Name: $name, Email: $email, Service: $serviceType");

        $response['success'] = true;
        $response['message'] = 'Contact form submitted successfully!';
        $response['data'] = [
            'submission_id' => $submissionId,
            'name' => $name,
            'email' => $email
        ];

    } catch (Exception $e) {
        // Rollback transaction
        $pdo->rollBack();
        throw new Exception('Failed to save submission: ' . $e->getMessage());
    }

} catch (Exception $e) {
    $response['message'] = $e->getMessage();
    logActivity('Contact Form Error', $e->getMessage());
}

// Send JSON response
echo json_encode($response);
?>
