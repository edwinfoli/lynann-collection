<?php
// api/products.php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    http_response_code(500);
    echo json_encode(["error" => "Database connection failed"]);
    exit;
}

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

$method = $_SERVER['REQUEST_METHOD'];

try {
    if ($method == 'GET') {
        $featured = isset($_GET['featured']) && $_GET['featured'] == 'true';
        
        if ($featured) {
            $stmt = $db->prepare("SELECT * FROM products WHERE featured = 1 ORDER BY created_at DESC");
        } else {
            $stmt = $db->prepare("SELECT * FROM products ORDER BY created_at DESC");
        }
        
        $stmt->execute();
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Convert data types for JSON
        foreach ($products as &$product) {
            $product['id'] = (int)$product['id'];
            $product['featured'] = (bool)$product['featured'];
            
            // Ensure image path is correct
            if (!empty($product['image']) && !filter_var($product['image'], FILTER_VALIDATE_URL)) {
                // If it's not a full URL, make it relative to site root
                $product['image'] = $product['image'];
            }
        }
        
        echo json_encode($products);
        
    } elseif ($method == 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (isset($input['action'])) {
            switch($input['action']) {
                case 'create':
                    $stmt = $db->prepare("INSERT INTO products (name, description, price, image, category, featured, whatsapp_link) VALUES (?, ?, ?, ?, ?, ?, ?)");
                    $success = $stmt->execute([
                        $input['name'],
                        $input['description'] ?? '',
                        $input['price'],
                        $input['image'],
                        $input['category'] ?? 'accessory',
                        $input['featured'] ? 1 : 0,
                        $input['whatsapp_link'] ?? "https://wa.me/233531944060?text=I'm interested in the " . urlencode($input['name'])
                    ]);
                    
                    if ($success) {
                        echo json_encode([
                            "success" => true,
                            "message" => "Product created successfully",
                            "id" => $db->lastInsertId()
                        ]);
                    } else {
                        http_response_code(500);
                        echo json_encode(["success" => false, "error" => "Failed to create product"]);
                    }
                    break;
                    
                case 'update':
                    $stmt = $db->prepare("UPDATE products SET name=?, description=?, price=?, image=?, category=?, featured=?, whatsapp_link=? WHERE id=?");
                    $success = $stmt->execute([
                        $input['name'],
                        $input['description'] ?? '',
                        $input['price'],
                        $input['image'],
                        $input['category'] ?? 'accessory',
                        $input['featured'] ? 1 : 0,
                        $input['whatsapp_link'] ?? '',
                        $input['id']
                    ]);
                    
                    if ($success) {
                        echo json_encode(["success" => true, "message" => "Product updated successfully"]);
                    } else {
                        http_response_code(500);
                        echo json_encode(["success" => false, "error" => "Failed to update product"]);
                    }
                    break;
                    
                case 'delete':
                    $stmt = $db->prepare("DELETE FROM products WHERE id=?");
                    $success = $stmt->execute([$input['id']]);
                    
                    if ($success) {
                        echo json_encode(["success" => true, "message" => "Product deleted successfully"]);
                    } else {
                        http_response_code(500);
                        echo json_encode(["success" => false, "error" => "Failed to delete product"]);
                    }
                    break;
            }
        }
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => "Server error: " . $e->getMessage()]);
}
?>