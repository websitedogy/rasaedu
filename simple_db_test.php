<?php
/**
 * Simple Database Test
 */

// Try to connect to MySQL directly
try {
    // Connect to MySQL server (without database)
    $pdo = new PDO("mysql:host=localhost", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✓ MySQL server connection successful\n";
    
    // Create database if it doesn't exist
    $pdo->exec("CREATE DATABASE IF NOT EXISTS rasa_academic CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "✓ Database 'rasa_academic' created/exists\n";
    
    // Select the database
    $pdo->exec("USE rasa_academic");
    echo "✓ Database selected\n";
    
    // Create table if it doesn't exist
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS consultation_requests (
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
    ");
    echo "✓ Table 'consultation_requests' created/exists\n";
    
    // Test with a simple insert
    $stmt = $pdo->prepare("INSERT INTO consultation_requests (name, email, phone, qualification, subject, message, submission_date) VALUES (?, ?, ?, ?, ?, ?, NOW())");
    $stmt->execute(['Test User', 'test@example.com', '1234567890', 'PhD Scholar', 'Test Subject', 'Test message']);
    echo "✓ Test insert successful\n";
    
    // Test with a simple select
    $stmt = $pdo->prepare("SELECT * FROM consultation_requests ORDER BY id DESC LIMIT 1");
    $stmt->execute();
    $result = $stmt->fetch();
    
    if ($result) {
        echo "✓ Database test successful - Found record: " . $result['name'] . "\n";
    } else {
        echo "✗ Database test failed - No records found\n";
    }
    
} catch (Exception $e) {
    echo "✗ ERROR: " . $e->getMessage() . "\n";
    echo "Please check:\n";
    echo "1. MySQL server is running\n";
    echo "2. Username is 'root' and password is empty\n";
    echo "3. Database name is 'rasa_academic'\n";
}
?>
