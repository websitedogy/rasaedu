<?php
/**
 * RASA Consultation Form Handler
 * Handles multi-step consultation form submission for rasa_contact database
 */

// Include configuration
require_once 'config/public_db.php';

// Set headers for JSON response
header('Content-Type: application/json');

// Initialize response array
$response = [
    'success' => false,
    'message' => '',
    'data' => null
];

function mapConsultationUrgencyNew($value)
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
    // Validate request method
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method. Please submit the form properly.');
    }

    // Get database connection
    $pdo = getDatabaseConnection();

    // Validate required fields
    $required_fields = ['name', 'email', 'qualification', 'discipline', 'message', 'consent'];
    foreach ($required_fields as $field) {
        if (empty($_POST[$field]) && $field !== 'consent') {
            throw new Exception("Missing required field: " . ucfirst(str_replace('_', ' ', $field)));
        }
        if ($field === 'consent' && (!isset($_POST[$field]) || $_POST[$field] !== '1')) {
            throw new Exception('You must consent to be contacted to submit the form.');
        }
    }

    // Validate email
    if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Please provide a valid email address.');
    }

    // Handle file upload
    $file_name = null;
    $file_path = null;
    $file_size = null;
    
    if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['file'];
        
        // Validate file size (10MB max)
        if ($file['size'] > 10 * 1024 * 1024) {
            throw new Exception('File size exceeds 10MB limit.');
        }
        
        // Validate file type
        $allowed_types = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'text/plain'];
        if (!in_array($file['type'], $allowed_types)) {
            throw new Exception('Invalid file type. Please upload PDF, DOC, DOCX, or TXT files only.');
        }
        
        // Create upload directory if it doesn't exist
        $upload_dir = UPLOAD_PATH . 'consultations/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        // Generate unique filename
        $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $file_name = 'consultation_' . time() . '_' . uniqid() . '.' . $file_extension;
        $file_path = $upload_dir . $file_name;
        
        // Move uploaded file
        if (!move_uploaded_file($file['tmp_name'], $file_path)) {
            throw new Exception('Failed to upload file. Please try again.');
        }
        
        $file_size = $file['size'];
    }

    // Prepare SQL statement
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

    // Bind parameters
    $params = [
        ':name' => trim($_POST['name']),
        ':email' => trim($_POST['email']),
        ':phone' => !empty($_POST['phone']) ? trim($_POST['phone']) : null,
        ':qualification' => trim($_POST['qualification']),
        ':subject' => !empty($_POST['subject']) ? trim($_POST['subject']) : 'Consultation Request',
        ':urgency' => mapConsultationUrgencyNew($_POST['urgency'] ?? $_POST['timeline'] ?? 'normal'),
        ':message' => trim($_POST['message']),
        ':contact_method' => !empty($_POST['contactMethod']) ? trim($_POST['contactMethod']) : null,
        ':institution' => !empty($_POST['institution']) ? trim($_POST['institution']) : null,
        ':services_required' => !empty($_POST['servicesRequired']) ? trim($_POST['servicesRequired']) : null,
        ':discipline' => trim($_POST['discipline']),
        ':project_title' => !empty($_POST['projectTitle']) ? trim($_POST['projectTitle']) : null,
        ':timeline' => !empty($_POST['timeline']) ? trim($_POST['timeline']) : null,
        ':budget_range' => !empty($_POST['budgetRange']) ? trim($_POST['budgetRange']) : null,
        ':file_name' => $file_name,
        ':file_path' => $file_path,
        ':file_size' => $file_size,
        ':additional_notes' => !empty($_POST['additionalNotes']) ? trim($_POST['additionalNotes']) : null,
        ':consent_given' => 1
    ];

    // Execute the statement
    if ($stmt->execute($params)) {
        // Get the inserted record ID
        $consultation_id = $pdo->lastInsertId();
        
        // Send email notification to admin
        $admin_email_sent = sendAdminEmail($consultation_id, $params);
        
        // Send confirmation email to client
        $client_email_sent = sendClientEmail($params);
        
        $response['success'] = true;
        $response['message'] = 'Your consultation request has been submitted successfully! We will contact you within 24-48 hours.';
        $response['data'] = [
            'consultation_id' => $consultation_id,
            'admin_email_sent' => $admin_email_sent,
            'client_email_sent' => $client_email_sent
        ];
        
    } else {
        throw new Exception('Failed to save your consultation request. Please try again.');
    }

} catch (Exception $e) {
    // Log error
    error_log("Consultation Form Error: " . $e->getMessage() . " in " . $e->getFile() . " on line " . $e->getLine());
    
    $response['message'] = $e->getMessage();
    
    // Clean up uploaded file if there was an error
    if (isset($file_path) && file_exists($file_path)) {
        unlink($file_path);
    }
}

// Send JSON response
echo json_encode($response);
exit;

/**
 * Send email notification to admin
 */
function sendAdminEmail($consultation_id, $data) {
    try {
        $to = ADMIN_EMAIL;
        $subject = "New Consultation Request #{$consultation_id} - {$data[':name']}";
        
        $message = "
        <html>
        <head>
            <title>New Consultation Request</title>
        </head>
        <body style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
            <div style='background: #07121f; color: white; padding: 20px; text-align: center;'>
                <h2 style='margin: 0;'>RASA Academic Support</h2>
                <p style='margin: 5px 0 0 0; color: #c8982a;'>New Consultation Request</p>
            </div>
            
            <div style='padding: 20px; background: #f9f9f9;'>
                <h3 style='color: #07121f; margin-top: 0;'>Request Details</h3>
                <p><strong>Request ID:</strong> #{$consultation_id}</p>
                <p><strong>Name:</strong> {$data[':name']}</p>
                <p><strong>Email:</strong> {$data[':email']}</p>
                <p><strong>Phone:</strong> " . ($data[':phone'] ?: 'Not provided') . "</p>
                <p><strong>Status:</strong> {$data[':qualification']}</p>
                <p><strong>Institution:</strong> " . ($data[':institution'] ?: 'Not provided') . "</p>
                <p><strong>Discipline:</strong> {$data[':discipline']}</p>
                <p><strong>Services Required:</strong> " . ($data[':services_required'] ?: 'Not specified') . "</p>
                <p><strong>Project Title:</strong> " . ($data[':project_title'] ?: 'Not provided') . "</p>
                <p><strong>Timeline:</strong> " . ($data[':timeline'] ?: 'Not specified') . "</p>
                <p><strong>Budget Range:</strong> " . ($data[':budget_range'] ?: 'Not specified') . "</p>
                <p><strong>Contact Method:</strong> " . ($data[':contact_method'] ?: 'Not specified') . "</p>
                
                <h4 style='color: #07121f;'>Project Description:</h4>
                <p style='background: white; padding: 15px; border-left: 4px solid #c8982a;'>" . nl2br(htmlspecialchars($data[':message'])) . "</p>
                
                " . ($data[':additional_notes'] ? "<h4 style='color: #07121f;'>Additional Notes:</h4><p style='background: white; padding: 15px; border-left: 4px solid #c8982a;'>" . nl2br(htmlspecialchars($data[':additional_notes'])) . "</p>" : "") . "
                
                " . ($data[':file_name'] ? "<p><strong>File Uploaded:</strong> {$data[':file_name']}</p>" : "") . "
                
                <p style='margin-top: 30px; padding: 15px; background: #e8bb5a; color: #07121f; text-align: center;'>
                    <strong>Please contact the client within 24-48 hours</strong>
                </p>
            </div>
            
            <div style='background: #07121f; color: white; padding: 15px; text-align: center; font-size: 12px;'>
                <p>&copy; 2025 Research & Academic Support Associates (RASA)</p>
            </div>
        </body>
        </html>";
        
        $headers = [
            'MIME-Version: 1.0',
            'Content-Type: text/html; charset=UTF-8',
            'From: RASA Academic Support <' . ADMIN_EMAIL . '>',
            'Reply-To: ' . $data[':email']
        ];
        
        return mail($to, $subject, $message, implode("\r\n", $headers));
        
    } catch (Exception $e) {
        error_log("Admin email error: " . $e->getMessage());
        return false;
    }
}

/**
 * Send confirmation email to client
 */
function sendClientEmail($data) {
    try {
        $to = $data[':email'];
        $subject = "Your Consultation Request - RASA Academic Support";
        
        $message = "
        <html>
        <head>
            <title>Consultation Request Confirmation</title>
        </head>
        <body style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
            <div style='background: #07121f; color: white; padding: 20px; text-align: center;'>
                <h2 style='margin: 0;'>RASA Academic Support</h2>
                <p style='margin: 5px 0 0 0; color: #c8982a;'>Consultation Request Received</p>
            </div>
            
            <div style='padding: 20px; background: #f9f9f9;'>
                <h3 style='color: #07121f; margin-top: 0;'>Thank You, {$data[':name']}!</h3>
                
                <p>We have successfully received your consultation request. Our team, led by Dr. Srinivas Katherasala, will review your project details and contact you within 24-48 hours.</p>
                
                <h4 style='color: #07121f;'>What Happens Next?</h4>
                <ol>
                    <li><strong>Initial Review:</strong> Our team will analyze your project requirements and any uploaded materials.</li>
                    <li><strong>Expert Consultation:</strong> A specialist will contact you to discuss your specific needs and timeline.</li>
                    <li><strong>Tailored Quote:</strong> You'll receive a detailed consultation plan and pricing based on your requirements.</li>
                </ol>
                
                <div style='background: white; padding: 15px; border-left: 4px solid #c8982a; margin: 20px 0;'>
                    <h4 style='color: #07121f; margin-top: 0;'>Your Request Summary:</h4>
                    <p><strong>Services:</strong> " . ($data[':services_required'] ?: 'Consultation') . "</p>
                    <p><strong>Discipline:</strong> {$data[':discipline']}</p>
                    <p><strong>Contact Method:</strong> " . ($data[':contact_method'] ?: 'To be determined') . "</p>
                </div>
                
                <p style='margin-top: 30px; padding: 15px; background: #e8bb5a; color: #07121f; text-align: center;'>
                    <strong>Need immediate assistance?</strong><br>
                    Call us directly: <a href='tel:+918121184095' style='color: #07121f; text-decoration: none;'>+91 8121184095</a>
                </p>
            </div>
            
            <div style='background: #07121f; color: white; padding: 15px; text-align: center; font-size: 12px;'>
                <p>&copy; 2025 Research & Academic Support Associates (RASA)</p>
                <p>Led by Dr. Srinivas Katherasala, CEO</p>
            </div>
        </body>
        </html>";
        
        $headers = [
            'MIME-Version: 1.0',
            'Content-Type: text/html; charset=UTF-8',
            'From: RASA Academic Support <' . ADMIN_EMAIL . '>',
            'Reply-To: RASA Academic Support <' . ADMIN_EMAIL . '>'
        ];
        
        return mail($to, $subject, $message, implode("\r\n", $headers));
        
    } catch (Exception $e) {
        error_log("Client email error: " . $e->getMessage());
        return false;
    }
}
?>
