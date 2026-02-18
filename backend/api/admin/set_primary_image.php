<?php
// backend/api/admin/set_primary_image.php
// API endpoint to set an image as primary
include_once '../../config/database.php';

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

try {
    $input = json_decode(file_get_contents('php://input'), true);
    
    $image_id = isset($input['image_id']) ? intval($input['image_id']) : 0;
    $option_id = isset($input['option_id']) ? intval($input['option_id']) : 0;
    
    if ($image_id <= 0 || $option_id <= 0) {
        throw new Exception('Invalid image_id or option_id');
    }
    
    // Verify image exists and belongs to option
    $stmt = $conn->prepare("SELECT id FROM option_images WHERE id = ? AND option_id = ?");
    $stmt->execute([$image_id, $option_id]);
    if (!$stmt->fetch()) {
        throw new Exception('Image not found');
    }
    
    // Unset all primary flags for this option
    $conn->prepare("UPDATE option_images SET is_primary = 0 WHERE option_id = ?")->execute([$option_id]);
    
    // Set new primary
    $conn->prepare("UPDATE option_images SET is_primary = 1 WHERE id = ?")->execute([$image_id]);
    
    // Also update options table
    $imageStmt = $conn->prepare("SELECT image_url FROM option_images WHERE id = ?");
    $imageStmt->execute([$image_id]);
    $imageData = $imageStmt->fetch(PDO::FETCH_ASSOC);
    
    if ($imageData) {
        $conn->prepare("UPDATE options SET image_url = ? WHERE id = ?")->execute([$imageData['image_url'], $option_id]);
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Primary image updated successfully'
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
