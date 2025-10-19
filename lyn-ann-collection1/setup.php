<?php
// setup.php - Run this once to auto-create everything!

header('Content-Type: text/html; charset=utf-8');
echo "<h2>Lyn_Ann Collection - Auto Setup</h2>";

$host = "localhost";
$username = "root"; 
$password = "";
$dbname = "lynann_collection";

try {
    // Connect to MySQL (without selecting database)
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname`");
    $pdo->exec("USE `$dbname`");
    
    echo "✅ Database created successfully!<br>";
    
    // Create tables
    $tables = [
        "products" => "CREATE TABLE IF NOT EXISTS products (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            description TEXT,
            price VARCHAR(50) NOT NULL,
            image VARCHAR(500) NOT NULL,
            category VARCHAR(100) NOT NULL,
            featured TINYINT(1) DEFAULT 0,
            whatsapp_link VARCHAR(500),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )",
        
        "testimonials" => "CREATE TABLE IF NOT EXISTS testimonials (
            id INT AUTO_INCREMENT PRIMARY KEY,
            client_name VARCHAR(255) NOT NULL,
            client_role VARCHAR(255),
            client_quote TEXT NOT NULL,
            client_image VARCHAR(500),
            location VARCHAR(255),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        
        "admin_users" => "CREATE TABLE IF NOT EXISTS admin_users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(100) UNIQUE NOT NULL,
            password_hash VARCHAR(255) NOT NULL,
            email VARCHAR(255),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        
        "messages" => "CREATE TABLE IF NOT EXISTS messages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL,
            subject VARCHAR(255),
            message TEXT NOT NULL,
            is_read TINYINT(1) DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )"
    ];
    
    foreach ($tables as $table => $sql) {
        $pdo->exec($sql);
        echo "✅ Table '$table' created successfully!<br>";
    }
    
    // Insert default admin (password: lyn@2025)
    $adminQuery = "INSERT IGNORE INTO admin_users (username, password_hash, email) 
                   VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'evelynanniekatnil@gmail.com')";
    $pdo->exec($adminQuery);
    echo "✅ Admin user created (username: admin, password: lyn@2025)<br>";
    
    // Insert sample products
    $sampleProducts = [
        "('Gold Embrace Necklace', 'A timeless gold-plated necklace that adds grace to any outfit.', 'GH₵ 250', 'images/uploads/product1.jpg', 'necklace', 1, 'https://wa.me/233531944060?text=I''m interested in the Gold Embrace Necklace')",
        "('Pearl Radiance Earrings', 'Elegant pearl earrings for a confident, feminine look.', 'GH₵ 180', 'images/uploads/product2.jpg', 'earrings', 1, 'https://wa.me/233531944060?text=I''m interested in the Pearl Radiance Earrings')",
        "('Blush Charm Bracelet', 'Delicate bracelet handcrafted with blush stones and golden charm.', 'GH₵ 200', 'images/uploads/product3.jpg', 'bracelet', 0, 'https://wa.me/233531944060?text=I''m interested in the Blush Charm Bracelet')",
        "('Signature Hairpiece', 'Our signature hair accessory — perfect for formal occasions.', 'GH₵ 150', 'images/uploads/product4.jpg', 'hair', 1, 'https://wa.me/233531944060?text=I''m interested in the Signature Hairpiece')"
    ];
    
    $productsQuery = "INSERT IGNORE INTO products (name, description, price, image, category, featured, whatsapp_link) VALUES " . implode(',', $sampleProducts);
    $pdo->exec($productsQuery);
    echo "✅ Sample products added!<br>";
    
    // Insert sample testimonials
    $sampleTestimonials = [
        "('Sarah Owusu', 'Accra, Ghana', 'The necklace I bought from Lyn_Ann Collection is pure elegance! I felt confident and radiant wearing it.', 'images/uploads/client1.jpg', 'Accra, Ghana')",
        "('Ama Boateng', 'Kumasi, Ghana', 'Every piece I own from this brand is stunning. The attention to detail and quality is beyond amazing.', 'images/uploads/client2.jpg', 'Kumasi, Ghana')",
        "('Linda Amankwah', 'Takoradi, Ghana', 'I wore the Blush Charm Bracelet for my engagement shoot and everyone loved it!', 'images/uploads/client3.jpg', 'Takoradi, Ghana')"
    ];
    
    $testimonialsQuery = "INSERT IGNORE INTO testimonials (client_name, client_role, client_quote, client_image, location) VALUES " . implode(',', $sampleTestimonials);
    $pdo->exec($testimonialsQuery);
    echo "✅ Sample testimonials added!<br>";
    
    echo "<h3 style='color: green;'>🎉 Setup Complete! Your website is ready.</h3>";
    echo "<p><a href='../' style='color: blue;'>Go to Website</a> | <a href='admin-login.html' style='color: blue;'>Admin Login</a></p>";
    
} catch(PDOException $e) {
    echo "<h3 style='color: red;'>❌ Setup Error: " . $e->getMessage() . "</h3>";
    echo "<p>Make sure XAMPP MySQL is running!</p>";
}
?>