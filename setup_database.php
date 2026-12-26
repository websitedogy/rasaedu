<?php
/**
 * Create RASA Academic Database
 */

// Database configuration
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'rasa_academic';

try {
    // Connect to MySQL server (without selecting database)
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database if it doesn't exist
    $pdo->exec("CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "Database '$dbname' created successfully or already exists.\n";
    
    // Select the database
    $pdo->exec("USE $dbname");
    
    // Create consultation_requests table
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
            submission_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_email (email),
            INDEX idx_status (status),
            INDEX idx_submission_date (submission_date),
            INDEX idx_urgency (urgency),
            INDEX idx_contact_method (contact_method),
            INDEX idx_discipline (discipline),
            INDEX idx_timeline (timeline),
            INDEX idx_budget_range (budget_range)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    echo "Table 'consultation_requests' created successfully or already exists.\n";
    
    echo "Database setup completed successfully!\n";
    
} catch (PDOException $e) {
    die("Database setup failed: " . $e->getMessage() . "\n");
}
?>
