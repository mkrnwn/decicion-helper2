<?php
// backend/api/admin/create_option.php
// API endpoint to create a new option with image upload
include_once '../../config/database.php';

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

try {
    // Check if request method is POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Method not allowed. Use POST.");
    }
    
    // Get POST data
    $category_id = isset($_POST['category_id']) ? intval($_POST['category_id']) : 0;
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $brand = isset($_POST['brand']) ? trim($_POST['brand']) : '';
    $short_description = isset($_POST['short_description']) ? trim($_POST['short_description']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $specifications = isset($_POST['specifications']) ? trim($_POST['specifications']) : '';
    
    // Validation
    $errors = [];
    
    if ($category_id <= 0) {
        $errors[] = "Category is required";
    }
    
    if (empty($name)) {
        $errors[] = "Name is required";
    }
    
    if (!empty($errors)) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "errors" => $errors
        ]);
        exit;
    }
    
    // Verify category exists
    $checkCat = $conn->prepare("SELECT id FROM categories WHERE id = ?");
    $checkCat->execute([$category_id]);
    if ($checkCat->rowCount() == 0) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "errors" => ["Invalid category ID"]
        ]);
        exit;
    }
    
    // Handle image upload
    $image_url = null;
    $uploadDir = '../../../uploads/products/';
    
    // Create upload directory if it doesn't exist
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
        $fileType = $_FILES['image']['type'];
        
        if (!in_array($fileType, $allowedTypes)) {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "errors" => ["Invalid file type. Only JPG, PNG, and WebP are allowed."]
            ]);
            exit;
        }
        
        // Generate unique filename
        $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $filename = uniqid('product_') . '_' . time() . '.' . $extension;
        $targetPath = $uploadDir . $filename;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            $image_url = '/uploads/products/' . $filename;
        }
    }
    
    // Begin transaction
    $conn->beginTransaction();
    
    try {
        // Insert option
        $query = "INSERT INTO options (category_id, name, brand, short_description, description, specifications, image_url) 
                  VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->execute([
            $category_id,
            $name,
            $brand,
            $short_description,
            $description,
            $specifications,
            $image_url
        ]);
        
        $option_id = $conn->lastInsertId();
        
        // Handle multiple image uploads (if provided)
        if (isset($_FILES['images']) && is_array($_FILES['images']['name'])) {
            $imageCount = count($_FILES['images']['name']);
            
            for ($i = 0; $i < $imageCount; $i++) {
                if ($_FILES['images']['error'][$i] === UPLOAD_ERR_OK) {
                    $fileType = $_FILES['images']['type'][$i];
                    
                    if (in_array($fileType, $allowedTypes)) {
                        $extension = pathinfo($_FILES['images']['name'][$i], PATHINFO_EXTENSION);
                        $filename = uniqid('product_') . '_' . time() . '_' . $i . '.' . $extension;
                        $targetPath = $uploadDir . $filename;
                        
                        if (move_uploaded_file($_FILES['images']['tmp_name'][$i], $targetPath)) {
                            $imageUrl = '/uploads/products/' . $filename;
                            
                            // Insert into option_images
                            $imgQuery = "INSERT INTO option_images (option_id, image_url, image_order) VALUES (?, ?, ?)";
                            $imgStmt = $conn->prepare($imgQuery);
                            $imgStmt->execute([$option_id, $imageUrl, $i]);
                        }
                    }
                }
            }
        }
        
        // Commit transaction
        $conn->commit();
        
        // Get the created option
        $getOption = $conn->prepare("
            SELECT o.*, c.name as category_name 
            FROM options o 
            LEFT JOIN categories c ON o.category_id = c.id 
            WHERE o.id = ?
        ");
        $getOption->execute([$option_id]);
        $createdOption = $getOption->fetch(PDO::FETCH_ASSOC);
        
        echo json_encode([
            "success" => true,
            "message" => "Option created successfully",
            "data" => $createdOption
        ], JSON_PRETTY_PRINT);
        
    } catch (Exception $e) {
        // Rollback on error
        $conn->rollBack();
        throw $e;
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "error" => $e->getMessage()
    ]);
}
?>
