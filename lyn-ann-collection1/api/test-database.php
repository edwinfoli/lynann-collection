<?php
// test-database.php - Run this to test your database connection
header('Content-Type: text/plain; charset=utf-8');

echo "=== Lyn_Ann Collection Database Test ===\n\n";

require_once 'config/database.php';

try {
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db) {
        echo "✅ Database connection: SUCCESS\n";
        
        // Test if tables exist
        $tables = ['products', 'messages', 'admin_users', 'testimonials'];
        
        foreach ($tables as $table) {
            $stmt = $db->prepare("SHOW TABLES LIKE ?");
            $stmt->execute([$table]);
            $exists = $stmt->fetch() ? 'EXISTS' : 'MISSING';
            echo "Table '$table': $exists\n";
        }
        
        // Test products count
        $stmt = $db->query("SELECT COUNT(*) as count FROM products");
        $count = $stmt->fetch()['count'];
        echo "Products in database: $count\n";
        
        // Test messages count
        $stmt = $db->query("SELECT COUNT(*) as count FROM messages");
        $count = $stmt->fetch()['count'];
        echo "Messages in database: $count\n";
        
        echo "\n🎉 Database setup appears to be working correctly!\n";
        
    } else {
        echo "❌ Database connection: FAILED\n";
        echo "Make sure:\n";
        echo "1. XAMPP/WAMP is running\n";
        echo "2. MySQL is started\n";
        echo "3. Database credentials in config/database.php are correct\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "\nTroubleshooting:\n";
    echo "1. Run setup.php first to create database and tables\n";
    echo "2. Check database credentials\n";
    echo "3. Ensure MySQL server is running\n";
}
?>