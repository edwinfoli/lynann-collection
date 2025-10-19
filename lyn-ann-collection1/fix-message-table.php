<?php
// fix-messages-table.php
header('Content-Type: text/html; charset=utf-8');
echo "<h2>Fixing Messages Table</h2>";

require_once 'config/database.php';
$database = new Database();
$db = $database->getConnection();

if (!$db) {
    echo "<p style='color: red;'>❌ Cannot connect to database</p>";
    exit;
}

// Check if table exists
$stmt = $db->query("SHOW TABLES LIKE 'messages'");
$tableExists = $stmt->fetch();

if (!$tableExists) {
    echo "<p style='color: orange;'>⚠️ Messages table doesn't exist. Creating it...</p>";
    
    $createSQL = "
    CREATE TABLE messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        phone VARCHAR(255),
        subject VARCHAR(255),
        message TEXT NOT NULL,
        is_read TINYINT(1) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if ($db->exec($createSQL)) {
        echo "<p style='color: green;'>✅ Messages table created successfully!</p>";
    } else {
        echo "<p style='color: red;'>❌ Failed to create messages table</p>";
    }
} else {
    echo "<p style='color: green;'>✅ Messages table already exists</p>";
}

// Test insert
$testStmt = $db->prepare("INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
if ($testStmt->execute(['Test User', 'test@example.com', 'Test', 'Test message'])) {
    echo "<p style='color: green;'>✅ Test insert successful</p>";
    
    // Clean up
    $db->exec("DELETE FROM messages WHERE email = 'test@example.com'");
    echo "<p style='color: green;'>✅ Test data cleaned up</p>";
} else {
    echo "<p style='color: red;'>❌ Test insert failed</p>";
}

echo "<p><a href='contact.html'>← Back to Contact Form</a></p>";
?>