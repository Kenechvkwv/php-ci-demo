<?php
require_once 'db.php';

echo "Starting test...\n";

try {
    $pdo = getDbConnection();
    
    // Create table if it doesn't exist
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(50) NOT NULL
    )");
    echo "Table 'users' created or already exists.\n";

    // Insert a record
    $stmt = $pdo->prepare("INSERT INTO users (name) VALUES (?)");
    $stmt->execute(['Alice']);
    echo "Inserted user 'Alice'.\n";

    // Query the record
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
    $result = $stmt->fetch();
    
    if ($result['count'] > 0) {
        echo "SUCCESS: Found " . $result['count'] . " user(s) in the database.\n";
    } else {
        throw new Exception("Query failed: No users found.");
    }

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    exit(1); // Fail the CI step
}
