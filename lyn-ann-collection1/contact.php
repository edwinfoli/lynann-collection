<?php
// contact.php - Use this version in your root directory
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

// Use your existing database connection
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $subject = $_POST['subject'] ?? 'General Inquiry';
    $message = $_POST['message'] ?? '';
    $phone = $_POST['phone'] ?? '';

    // Validation
    if (empty($name) || empty($email) || empty($message)) {
        echo json_encode(["success" => false, "message" => "Please fill in all required fields"]);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["success" => false, "message" => "Please enter a valid email address"]);
        exit;
    }

    try {
        $database = new Database();
        $db = $database->getConnection();
        
        if ($db) {
            // Insert into database
            $stmt = $db->prepare("INSERT INTO messages (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
            $success = $stmt->execute([$name, $email, $phone, $subject, $message]);
            
            if ($success) {
                echo json_encode([
                    "success" => true, 
                    "message" => "Thank you for your message! We'll get back to you soon."
                ]);
            } else {
                throw new Exception("Failed to save message to database");
            }
        } else {
            throw new Exception("Database connection failed");
        }
        
    } catch (Exception $e) {
        error_log("Contact form error: " . $e->getMessage());
        echo json_encode([
            "success" => false, 
            "message" => "Sorry, there was an error sending your message. Please try again or contact us directly."
        ]);
    }
    
} else {
    echo json_encode(["success" => false, "message" => "Method not allowed"]);
}
?>