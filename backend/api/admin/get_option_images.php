<?php
// backend/api/admin/get_option_images.php
// API endpoint to get all images for a specific option
include_once '../../config/database.php';

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

try {
    $option_id = isset($_GET['option_id']) ? intval($_GET['option_id']) : 0;
    
    if ($option_id <= 0) {
        throw new Exception('Invalid option_id');
    }
    
    // Get all images for this option, ordered by primary first
    $stmt = $conn->prepare("
        SELECT 
            id,
            option_id,
            image_url,
            is_primary,
            file_size,
            file_type,
            storage_type,
            created_at
        FROM option_images
        WHERE option_id = ?
        ORDER BY is_primary DESC, created_at ASC
    ");
    
    $stmt->execute([$option_id]);
    $images = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'option_id' => $option_id,
        'total' => count($images),
        'images' => $images
    ], JSON_PRETTY_PRINT);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
