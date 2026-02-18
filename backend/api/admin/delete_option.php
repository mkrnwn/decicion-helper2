<?php
// backend/api/admin/delete_option.php
// API endpoint for soft deleting an option
include_once '../../config/database.php';

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, DELETE");

try {
    // Get input
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Fallback to $_POST/$_GET
    if (!$input) {
        $input = array_merge($_POST, $_GET);
    }
    
    $id = isset($input['id']) ? intval($input['id']) : 0;
    
    if ($id <= 0) {
        throw new Exception('Invalid option_id');
    }
    
    // Soft delete: update is_active to 0
    $stmt = $conn->prepare("UPDATE options SET is_active = 0 WHERE id = ?");
    $stmt->execute([$id]);
    
    if ($stmt->rowCount() === 0) {
        // Might be already deleted or not exist, but we check existence first for better error
        $checkStmt = $conn->prepare("SELECT id FROM options WHERE id = ?");
        $checkStmt->execute([$id]);
        if (!$checkStmt->fetch()) {
            throw new Exception('Option not found');
        }
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Option marked as inactive (soft deleted)',
        'id' => $id
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
