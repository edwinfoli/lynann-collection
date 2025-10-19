<?php
// test-contact-debug.php
header('Content-Type: text/html; charset=utf-8');
echo "<h2>Contact Form Debug Test</h2>";

// Test database connection
require_once 'config/database.php';
$database = new Database();
$db = $database->getConnection();

if ($db) {
    echo "<p style='color: green;'>✅ Database connection: SUCCESS</p>";
    
    // Test direct insert
    $testStmt = $db->prepare("INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
    $testSuccess = $testStmt->execute(['Test User', 'test@example.com', 'Test Subject', 'Test message from debug']);
    
    if ($testSuccess) {
        echo "<p style='color: green;'>✅ Direct database insert: SUCCESS</p>";
        $messageId = $db->lastInsertId();
        echo "<p>Inserted message ID: $messageId</p>";
        
        // Clean up
        $db->exec("DELETE FROM messages WHERE email = 'test@example.com'");
        echo "<p style='color: green;'>✅ Test record cleaned up</p>";
    } else {
        $errorInfo = $testStmt->errorInfo();
        echo "<p style='color: red;'>❌ Direct database insert: FAILED</p>";
        echo "<p>Error: " . $errorInfo[2] . "</p>";
    }
} else {
    echo "<p style='color: red;'>❌ Database connection: FAILED</p>";
}

echo "<hr>";
echo "<h3>Test Contact Form Processing</h3>";

// Simulate form submission
$_POST = [
    'name' => 'Debug Test User',
    'email' => 'debug@example.com', 
    'subject' => 'Debug Test',
    'message' => 'This is a debug test message'
];

// Include and test the actual contact.php logic
ob_start();
include 'contact.php';
$response = ob_get_clean();

echo "<h4>Contact.php Response:</h4>";
echo "<pre>" . htmlspecialchars($response) . "</pre>";

echo "<hr>";
echo "<h3>Check Recent Messages in Database:</h3>";
$stmt = $db->query("SELECT id, name, email, subject, created_at FROM messages ORDER BY created_at DESC LIMIT 5");
$recentMessages = $stmt->fetchAll();

if ($recentMessages) {
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Subject</th><th>Date</th></tr>";
    foreach ($recentMessages as $msg) {
        echo "<tr>";
        echo "<td>{$msg['id']}</td>";
        echo "<td>{$msg['name']}</td>";
        echo "<td>{$msg['email']}</td>";
        echo "<td>{$msg['subject']}</td>";
        echo "<td>{$msg['created_at']}</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>No messages found in database</p>";
}
?>