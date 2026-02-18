<?php
// backend/api/admin/delete_image.php
// API endpoint to delete an image
include_once '../../config/database.php';

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, DELETE");

try {
    // Get input
    $input = json_decode(file_get_contents('php://input'), true);
    
    $image_id = isset($input['image_id']) ? intval($input['image_id']) : 0;
    $option_id = isset($input['option_id']) ? intval($input['option_id']) : 0;
    
    if ($image_id <= 0) {
        throw new Exception('Invalid image_id');
    }
    
    // Get image info
    $stmt = $conn->prepare("SELECT * FROM option_images WHERE id = ? AND option_id = ?");
    $stmt->execute([$image_id, $option_id]);
    $image = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$image) {
        throw new Exception('Image not found');
    }
    
    // Delete physical file if it's local storage
    if ($image['storage_type'] === 'local') {
        $filePath = __DIR__ . '/../..' . $image['image_url'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }
    
    // Delete from database
    $deleteStmt = $conn->prepare("DELETE FROM option_images WHERE id = ?");
    $deleteStmt->execute([$image_id]);
    
    // If deleted image was primary, set another image as primary
    if ($image['is_primary'] == 1) {
        $newPrimaryStmt = $conn->prepare("
            SELECT id FROM option_images 
            WHERE option_id = ? 
            ORDER BY created_at ASC 
            LIMIT 1
        ");
        $newPrimaryStmt->execute([$option_id]);
        $newPrimary = $newPrimaryStmt->fetch(PDO::FETCH_ASSOC);
        
        if ($newPrimary) {
            $conn->prepare("UPDATE option_images SET is_primary = 1 WHERE id = ?")->execute([$newPrimary['id']]);
        }
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Image deleted successfully'
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
