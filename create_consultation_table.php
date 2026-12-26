<?php
// Setup consultation_requests table
try {
    $pdo = new PDO('mysql:host=localhost;dbname=rasa', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== SETTING UP CONSULTATION_REQUESTS TABLE ===\n\n";
    
    // Read and execute SQL file
    $sql = file_get_contents('setup_consultation_table.sql');
    
    if ($sql === false) {
        throw new Exception("Could not read setup_consultation_table.sql file");
    }
    
    // Split SQL into individual statements
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    
    foreach ($statements as $statement) {
        if (!empty($statement)) {
            echo "Executing: " . substr($statement, 0, 50) . "...\n";
            $pdo->exec($statement);
            echo "✓ Success\n";
        }
    }
    
    echo "\n=== VERIFYING TABLE CREATION ===\n";
    $stmt = $pdo->query('DESCRIBE consultation_requests');
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Table created with " . count($columns) . " columns:\n";
    foreach ($columns as $col) {
        echo "  - " . $col['Field'] . " (" . $col['Type'] . ")\n";
    }
    
    echo "\n✓ Database setup complete!\n";
    
} catch (PDOException $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
?>
