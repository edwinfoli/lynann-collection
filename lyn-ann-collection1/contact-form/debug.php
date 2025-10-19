<?php
require_once 'config.php';

// Clean up test records if requested
if (isset($_GET['cleanup'])) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("DELETE FROM messages WHERE email LIKE '%@test%'");
        $stmt->execute();
        $cleanupMessage = "<p style='color: green;'>✓ Test records cleaned up</p>";
    } catch (PDOException $e) {
        $cleanupMessage = "<p style='color: red;'>✗ Cleanup failed: " . $e->getMessage() . "</p>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Contact Form Debug - Lyn-Ann Collection</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .success { color: green; }
        .error { color: red; }
        .message { border: 1px solid #ccc; margin: 10px 0; padding: 10px; }
        pre { background: #f4f4f4; padding: 10px; }
    </style>
</head>
<body>
    <h1>Contact Form Debug Test - Lyn-Ann Collection</h1>
    
    <?php if (isset($cleanupMessage)) echo $cleanupMessage; ?>
    <hr>

    <h2>Database Connection Test</h2>
    <?php
    try {
        $pdo = getDBConnection();
        echo "<p class='success'>✓ Database connection: SUCCESS</p>";
        
        // Test insert
        $testStmt = $pdo->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
        $testStmt->execute(['Test User', 'test@example.com', 'This is a test message']);
        echo "<p class='success'>✓ Direct database insert: SUCCESS</p>";
        
    } catch (PDOException $e) {
        echo "<p class='error'>✗ Database connection failed: " . $e->getMessage() . "</p>";
    }
    ?>
    
    <hr>
    
    <h2>Contact Form Processing Test</h2>
    <h3>Simulating POST request to contact.php:</h3>
    <?php
    // Simulate a POST request
    $postData = http_build_query([
        'name' => 'Debug Test User',
        'email' => 'debug@test.com',
        'message' => 'This is a debug test message'
    ]);
    
    $context = stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => 'Content-Type: application/x-www-form-urlencoded',
            'content' => $postData
        ]
    ]);
    
    $response = file_get_contents('http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['REQUEST_URI']) . '/contact.php', false, $context);
    echo "<h4>Contact.php Response:</h4>";
    echo "<pre>" . htmlspecialchars($response) . "</pre>";
    ?>
    
    <hr>
    
    <h2>Recent Messages in Database</h2>
    <?php
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC LIMIT 10");
        $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (empty($messages)) {
            echo "<p>No messages found in database</p>";
        } else {
            foreach ($messages as $message) {
                echo "<div class='message'>";
                echo "<p><strong>ID:</strong> " . $message['id'] . "</p>";
                echo "<p><strong>Name:</strong> " . htmlspecialchars($message['name']) . "</p>";
                echo "<p><strong>Email:</strong> " . htmlspecialchars($message['email']) . "</p>";
                echo "<p><strong>Message:</strong> " . htmlspecialchars($message['message']) . "</p>";
                echo "<p><strong>Date:</strong> " . $message['created_at'] . "</p>";
                echo "</div>";
            }
        }
    } catch (PDOException $e) {
        echo "<p class='error'>Error retrieving messages: " . $e->getMessage() . "</p>";
    }
    ?>
    
    <hr>
    <p><a href="?cleanup=1">Cleanup Test Records</a> | <a href="form.html">Go to Contact Form</a></p>
</body>
</html>