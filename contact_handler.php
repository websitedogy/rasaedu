<?php
/**
 * Contact Form Handler - Fixed
 */
define('ADMIN_ACCESS', true);
require_once 'admin/config/db.php';

header('Content-Type: application/json');
ob_start(); // prevent accidental output breaking JSON

$response = [
    'success' => false,
    'message' => '',
    'data'    => null
];

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method');
    }

    $name               = sanitizeInput($_POST['name']                ?? '');
    $email              = sanitizeInput($_POST['email']               ?? '');
    $phone              = sanitizeInput($_POST['phone']               ?? '');
    $serviceType        = sanitizeInput($_POST['service_type']        ?? '');
    $projectDescription = sanitizeInput($_POST['project_description'] ?? '');
    $services           = $_POST['services'] ?? [];

    if (empty($name) || empty($email) || empty($projectDescription)) {
        throw new Exception('Please fill in all required fields');
    }

    if (!validateEmail($email)) {
        throw new Exception('Please enter a valid email address');
    }

    $fileName = null;
    if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        $uploadResult = handleFileUpload('file');
        if (!$uploadResult['success']) {
            throw new Exception($uploadResult['message']);
        }
        $fileName = $uploadResult['filename'];
    }

    $pdo = getDatabaseConnection();
    $pdo->beginTransaction();

    try {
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
            date('Y-m-d H:i:s'), // ✅ FIX: was date(DATE_FORMAT) — undefined constant
            'new'
        ]);

        $submissionId = $pdo->lastInsertId();

        if (!empty($services)) {
            $serviceStmt = $pdo->prepare("
                INSERT INTO submission_services (submission_id, service_name) 
                VALUES (?, ?)
            ");
            foreach ($services as $service) {
                $serviceStmt->execute([$submissionId, sanitizeInput($service)]);
            }
        }

        $pdo->commit();

        logActivity('Contact Submission', "Name: $name, Email: $email, Service: $serviceType");

        $response['success'] = true;
        $response['message'] = 'Contact form submitted successfully!';
        $response['data']    = [
            'submission_id' => $submissionId,
            'name'          => $name,
            'email'         => $email
        ];

    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Failed to save submission: ' . $e->getMessage());
    }

} catch (Exception $e) {
    http_response_code(400);
    $response['message'] = $e->getMessage();
    logActivity('Contact Form Error', $e->getMessage());
}

ob_end_clean();
echo json_encode($response);
?>