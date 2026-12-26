<?php
/**
 * Complete Database and Form Test
 */

echo "=== RASA Consultation Form Complete Test ===\n\n";

// Test 1: Database Connection
echo "1. Testing database connection...\n";
try {
    $pdo = new PDO("mysql:host=localhost;dbname=rasa_academic", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✓ Database connection: SUCCESS\n";
    echo "   Host: localhost\n";
    echo "   Database: rasa_academic\n";
    echo "   User: root\n";
    echo "   Password: (empty)\n\n";
    
    // Test 2: Check if table exists
    echo "2. Checking table structure...\n";
    $stmt = $pdo->query("SHOW TABLES LIKE 'consultation_requests'");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (in_array('consultation_requests', $tables)) {
        echo "✓ Table exists: consultation_requests\n";
        
        // Test 3: Check column names
        echo "3. Checking column names...\n";
        $stmt = $pdo->query("DESCRIBE consultation_requests");
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $expectedColumns = [
            'name', 'email', 'phone', 'qualification', 'subject', 'urgency', 'message',
            'contact_method', 'institution', 'services_required', 'discipline', 'project_title',
            'timeline', 'budget_range', 'file_name', 'file_path', 'file_size',
            'additional_notes', 'consent_given', 'submission_date', 'status'
        ];
        
        $actualColumns = array_column($columns, 'Field');
        
        echo "   Expected columns: " . implode(', ', $expectedColumns) . "\n";
        echo "   Actual columns:  " . implode(', ', $actualColumns) . "\n";
        
        $missingColumns = array_diff($expectedColumns, $actualColumns);
        if (empty($missingColumns)) {
            echo "✓ All required columns exist\n";
        } else {
            echo "✗ Missing columns: " . implode(', ', $missingColumns) . "\n";
        }
        
        // Test 4: Try to insert test data
        echo "\n4. Testing data insertion...\n";
        $testData = [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '1234567890',
            'qualification' => 'PhD Scholar',
            'subject' => 'Test Research Project',
            'urgency' => 'normal',
            'message' => 'This is a test message for consultation request.',
            'contact_method' => 'WhatsApp',
            'institution' => 'Test University',
            'services_required' => 'Data Analysis, Thesis Support',
            'discipline' => 'Computer Science',
            'project_title' => 'Test Project Title',
            'timeline' => '1-2 weeks',
            'budget_range' => '₹5,000 – ₹15,000',
            'additional_notes' => 'Test additional notes',
            'consent_given' => 1
        ];
        
        // Build INSERT query dynamically
        $columns = array_keys($testData);
        $placeholders = str_repeat('?,', count($testData));
        $values = array_values($testData);
        
        $insertSQL = "INSERT INTO consultation_requests (" . implode(', ', $columns) . ") VALUES (" . $placeholders . ")";
        echo "   SQL: " . $insertSQL . "\n";
        
        $stmt = $pdo->prepare($insertSQL);
        $result = $stmt->execute($values);
        
        if ($result) {
            echo "✓ Test insertion: SUCCESS\n";
            echo "   Inserted ID: " . $pdo->lastInsertId() . "\n";
        } else {
            echo "✗ Test insertion: FAILED\n";
            echo "   Error: " . implode(', ', $stmt->errorInfo()) . "\n";
        }
        
        // Test 5: Verify insertion
        echo "\n5. Verifying data...\n";
        $stmt = $pdo->prepare("SELECT * FROM consultation_requests ORDER BY id DESC LIMIT 1");
        $stmt->execute();
        $record = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($record) {
            echo "✓ Verification: SUCCESS\n";
            echo "   Found record with ID: " . $record['id'] . "\n";
            echo "   Name: " . $record['name'] . "\n";
            echo "   Email: " . $record['email'] . "\n";
            echo "   Phone: " . ($record['phone'] ?: 'N/A') . "\n";
            echo "   Qualification: " . ($record['qualification'] ?: 'N/A') . "\n";
            echo "   Contact Method: " . ($record['contact_method'] ?: 'N/A') . "\n";
            echo "   Institution: " . ($record['institution'] ?: 'N/A') . "\n";
            echo "   Services: " . ($record['services_required'] ?: 'N/A') . "\n";
            echo "   Discipline: " . ($record['discipline'] ?: 'N/A') . "\n";
            echo "   Project Title: " . ($record['project_title'] ?: 'N/A') . "\n";
            echo "   Timeline: " . ($record['timeline'] ?: 'N/A') . "\n";
            echo "   Budget Range: " . ($record['budget_range'] ?: 'N/A') . "\n";
            echo "   Notes: " . ($record['additional_notes'] ?: 'N/A') . "\n";
            echo "   Consent: " . ($record['consent_given'] ? 'Yes' : 'No') . "\n";
            echo "   Status: " . $record['status'] . "\n";
            echo "   Submitted: " . $record['submission_date'] . "\n";
        } else {
            echo "✗ Verification: FAILED - No records found\n";
        }
        
    } else {
        echo "✗ Table does not exist\n";
    }
    
} catch (Exception $e) {
    echo "✗ ERROR: " . $e->getMessage() . "\n";
    echo "\n=== Troubleshooting ===\n";
    echo "1. Check if MySQL server is running\n";
    echo "2. Check if database 'rasa_academic' exists\n";
    echo "3. Check if user 'root' has access\n";
    echo "4. Check if PHP has PDO MySQL extension\n";
    echo "5. Check file permissions for uploads/\n";
}
?>
