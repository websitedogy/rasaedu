<?php
/**
 * Setup consultation table for RASA
 * This script will create the consultation_requests table if it doesn't exist
 */

require_once 'config/public_db.php';

try {
    // Get database connection
    $pdo = getDatabaseConnection();
    
    echo "<h2>RASA Consultation Database Setup</h2>";
    
    // Check if table exists
    $stmt = $pdo->prepare("SHOW TABLES LIKE 'consultation_requests'");
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        echo "<p style='color: green;'>✅ Table 'consultation_requests' already exists.</p>";
        
        // Show table structure
        $stmt = $pdo->prepare("DESCRIBE consultation_requests");
        $stmt->execute();
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "<h3>Table Structure:</h3>";
        echo "<table border='1' cellpadding='5' style='border-collapse: collapse;'>";
        echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
        
        foreach ($columns as $column) {
            echo "<tr>";
            echo "<td>{$column['Field']}</td>";
            echo "<td>{$column['Type']}</td>";
            echo "<td>{$column['Null']}</td>";
            echo "<td>{$column['Key']}</td>";
            echo "<td>{$column['Default']}</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        // Show recent entries
        $stmt = $pdo->prepare("SELECT id, name, email, status, submission_date FROM consultation_requests ORDER BY submission_date DESC LIMIT 5");
        $stmt->execute();
        $entries = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if ($entries) {
            echo "<h3>Recent Consultation Requests:</h3>";
            echo "<table border='1' cellpadding='5' style='border-collapse: collapse;'>";
            echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Status</th><th>Submission Date</th></tr>";
            
            foreach ($entries as $entry) {
                echo "<tr>";
                echo "<td>{$entry['id']}</td>";
                echo "<td>{$entry['name']}</td>";
                echo "<td>{$entry['email']}</td>";
                echo "<td>{$entry['status']}</td>";
                echo "<td>{$entry['submission_date']}</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No consultation requests yet.</p>";
        }
        
    } else {
        echo "<p style='color: orange;'>⚠️ Table 'consultation_requests' does not exist. Creating it now...</p>";
        
        // Read SQL file
        $sql_file = __DIR__ . '/setup_consultation_table.sql';
        if (file_exists($sql_file)) {
            $sql = file_get_contents($sql_file);
            
            // Execute the SQL
            $pdo->exec($sql);
            
            echo "<p style='color: green;'>✅ Table 'consultation_requests' created successfully!</p>";
            
            // Show the structure
            $stmt = $pdo->prepare("DESCRIBE consultation_requests");
            $stmt->execute();
            $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo "<h3>Created Table Structure:</h3>";
            echo "<table border='1' cellpadding='5' style='border-collapse: collapse;'>";
            echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
            
            foreach ($columns as $column) {
                echo "<tr>";
                echo "<td>{$column['Field']}</td>";
                echo "<td>{$column['Type']}</td>";
                echo "<td>{$column['Null']}</td>";
                echo "<td>{$column['Key']}</td>";
                echo "<td>{$column['Default']}</td>";
                echo "</tr>";
            }
            echo "</table>";
            
        } else {
            echo "<p style='color: red;'>❌ SQL file not found: {$sql_file}</p>";
        }
    }
    
    // Test database connection
    echo "<h3>Database Connection Test:</h3>";
    echo "<p><strong>Database:</strong> " . DB_NAME . "</p>";
    echo "<p><strong>Host:</strong> " . DB_HOST . "</p>";
    echo "<p><strong>Connection:</strong> <span style='color: green;'>✅ Successful</span></p>";
    
    // Check upload directory
    $upload_dir = UPLOAD_PATH . 'consultations/';
    echo "<h3>Upload Directory Check:</h3>";
    echo "<p><strong>Path:</strong> {$upload_dir}</p>";
    
    if (!is_dir($upload_dir)) {
        if (mkdir($upload_dir, 0755, true)) {
            echo "<p style='color: green;'>✅ Upload directory created successfully</p>";
        } else {
            echo "<p style='color: red;'>❌ Failed to create upload directory</p>";
        }
    } else {
        echo "<p style='color: green;'>✅ Upload directory exists</p>";
    }
    
    echo "<hr>";
    echo "<h3>Next Steps:</h3>";
    echo "<ol>";
    echo "<li>Update your form to use: <code>consultation_handler_new.php</code></li>";
    echo "<li>Test the form submission</li>";
    echo "<li>Check the database for new entries</li>";
    echo "<li>Monitor email notifications</li>";
    echo "</ol>";
    
    echo "<p><a href='get_consultation.html'>← Back to Consultation Form</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
    echo "<p>Please check your database configuration in config/public_db.php</p>";
}
?>
