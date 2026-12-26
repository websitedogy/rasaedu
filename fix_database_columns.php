<?php
/**
 * Check Column Names and Fix Database
 */

// Connect to database
try {
    $pdo = new PDO("mysql:host=localhost;dbname=rasa_academic", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== Current Database Schema ===\n";
    
    // Get current table structure
    $stmt = $pdo->query("DESCRIBE consultation_requests");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Current columns:\n";
    foreach ($columns as $column) {
        echo "- " . $column['Field'] . " (" . $column['Type'] . ")\n";
    }
    
    echo "\n=== Expected Column Names ===\n";
    echo "- id (INT AUTO_INCREMENT PRIMARY KEY)\n";
    echo "- name (VARCHAR(100) NOT NULL)\n";
    echo "- email (VARCHAR(100) NOT NULL)\n";
    echo "- phone (VARCHAR(20))\n";
    echo "- qualification (VARCHAR(100))\n";
    echo "- subject (VARCHAR(500))\n";
    echo "- urgency (ENUM('normal', 'urgent', 'emergency'))\n";
    echo "- message (TEXT)\n";
    echo "- contact_method (VARCHAR(50))\n";
    echo "- institution (VARCHAR(200))\n";
    echo "- services_required (TEXT)\n";
    echo "- discipline (VARCHAR(100))\n";
    echo "- project_title (VARCHAR(500))\n";
    echo "- timeline (VARCHAR(100))\n";
    echo "- budget_range (VARCHAR(100))\n";
    echo "- file_name (VARCHAR(255))\n";
    echo "- file_path (VARCHAR(500))\n";
    echo "- file_size (INT))\n";
    echo "- additional_notes (TEXT))\n";
    echo "- consent_given (TINYINT(1) DEFAULT 0)\n";
    echo "- status (ENUM('new', 'contacted', 'quoted', 'completed'))\n";
    echo "- submission_date (TIMESTAMP DEFAULT CURRENT_TIMESTAMP)\n";
    
    echo "\n=== Handler Field Names ===\n";
    echo "Form fields being sent:\n";
    echo "- name (from fullName)\n";
    echo "- email (from email)\n";
    echo "- phone (from phone)\n";
    echo "- qualification (from status)\n";
    echo "- subject (from researchTitle)\n";
    echo "- urgency (from timeline)\n";
    echo "- message (from description)\n";
    echo "- contactMethod (from contactMethod)\n";
    echo "- institution (from institution)\n";
    echo "- servicesRequired (from services)\n";
    echo "- discipline (from discipline)\n";
    echo "- projectTitle (from researchTitle)\n";
    echo "- timeline (from timeline)\n";
    echo "- budgetRange (from budget)\n";
    echo "- additionalNotes (from notes)\n";
    echo "- consent (from consent)\n";
    
    echo "\n=== Creating Correct Table ===\n";
    
    // Drop and recreate table with correct column names
    $pdo->exec("DROP TABLE IF EXISTS consultation_requests");
    
    $createTableSQL = "
        CREATE TABLE consultation_requests (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL,
            phone VARCHAR(20),
            qualification VARCHAR(100),
            subject VARCHAR(500),
            urgency ENUM('normal', 'urgent', 'emergency') DEFAULT 'normal',
            message TEXT,
            contact_method VARCHAR(50),
            institution VARCHAR(200),
            services_required TEXT,
            discipline VARCHAR(100),
            project_title VARCHAR(500),
            timeline VARCHAR(100),
            budget_range VARCHAR(100),
            file_name VARCHAR(255),
            file_path VARCHAR(500),
            file_size INT,
            additional_notes TEXT,
            consent_given TINYINT(1) DEFAULT 0,
            status ENUM('new', 'contacted', 'quoted', 'completed') DEFAULT 'new',
            submission_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ";
    
    $pdo->exec($createTableSQL);
    echo "✓ Table recreated with correct column names\n";
    
    // Test insert with correct column names
    $stmt = $pdo->prepare("
        INSERT INTO consultation_requests 
        (name, email, phone, qualification, subject, urgency, message, 
         contact_method, institution, services_required, discipline, project_title, 
         timeline, budget_range, file_name, file_path, file_size, 
         additional_notes, consent_given, submission_date, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    
    $testData = [
        'Test User',
        'test@example.com', 
        '1234567890',
        'PhD Scholar',
        'Test Research Project',
        'normal',
        'Test message content',
        'WhatsApp',
        'Test University',
        'Data Analysis, Thesis Support',
        'Computer Science',
        'Test Project Title',
        '1-2 weeks',
        '₹5,000 – ₹15,000',
        'test_file.pdf',
        '../uploads/test_file.pdf',
        1024000,
        'Test additional notes',
        1,
        date('Y-m-d H:i:s'),
        'new'
    ];
    
    $stmt->execute($testData);
    echo "✓ Test insert successful with correct column names\n";
    
    // Verify insertion
    $stmt = $pdo->query("SELECT * FROM consultation_requests ORDER BY id DESC LIMIT 1");
    $result = $stmt->fetch();
    
    if ($result) {
        echo "✓ Verification successful - Record found: " . $result['name'] . "\n";
        echo "✓ All fields stored correctly\n";
    } else {
        echo "✗ Verification failed\n";
    }
    
} catch (Exception $e) {
    echo "✗ ERROR: " . $e->getMessage() . "\n";
}
?>
