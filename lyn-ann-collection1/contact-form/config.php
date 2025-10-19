<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'lyn_ann_collection');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');

// Create database connection
function getDBConnection() {
    try {
        $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch(PDOException $e) {
        die("Database connection failed: " . $e->getMessage());
    }
}
?>