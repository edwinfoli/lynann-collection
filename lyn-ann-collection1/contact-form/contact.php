<?php
require_once 'config.php';

header('Content-Type: application/json');

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        "success" => false, 
        "message" => "Method not allowed. Please use POST."
    ]);
    exit;
}

// Get and validate form data
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

// Validation
$errors = [];

if (empty($name)) {
    $errors[] = "Name is required";
}

if (empty($email)) {
    $errors[] = "Email is required";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email format";
}

if (empty($message)) {
    $errors[] = "Message is required";
}

if (!empty($errors)) {
    echo json_encode([
        "success" => false, 
        "message" => "Validation errors: " . implode(", ", $errors)
    ]);
    exit;
}

// Sanitize data
$name = htmlspecialchars($name);
$email = htmlspecialchars($email);
$message = htmlspecialchars($message);
$ip_address = $_SERVER['REMOTE_ADDR'];
$user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';

try {
    // Insert into database
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("
        INSERT INTO messages (name, email, message, ip_address, user_agent) 
        VALUES (?, ?, ?, ?, ?)
    ");
    
    $stmt->execute([$name, $email, $message, $ip_address, $user_agent]);
    
    // Success response
    echo json_encode([
        "success" => true, 
        "message" => "Thank you! Your message has been sent successfully."
    ]);
    
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    echo json_encode([
        "success" => false, 
        "message" => "Sorry, there was a problem sending your message. Please try again later."
    ]);
}
?>