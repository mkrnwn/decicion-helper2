<?php
// backend/api/admin/update_option.php
// API endpoint to update an existing option
include_once '../../config/database.php';

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, PUT");

try {
    // Get input
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Fallback to $_POST if json_decode fails (for direct form submissions)
    if (!$input) {
        $input = $_POST;
    }
    
    $id = isset($input['id']) ? intval($input['id']) : 0;
    
    if ($id <= 0) {
        throw new Exception('Invalid option_id');
    }
    
    // Verify option exists
    $stmt = $conn->prepare("SELECT id FROM options WHERE id = ?");
    $stmt->execute([$id]);
    if (!$stmt->fetch()) {
        throw new Exception('Option not found');
    }
    
    // Fields to update
    $fields = [];
    $params = [];
    
    $allowedFields = [
        'category_id' => PDO::PARAM_INT,
        'name' => PDO::PARAM_STR,
        'brand' => PDO::PARAM_STR,
        'short_description' => PDO::PARAM_STR,
        'description' => PDO::PARAM_STR,
        'specifications' => PDO::PARAM_STR,
        'image_url' => PDO::PARAM_STR,
        'is_active' => PDO::PARAM_INT
    ];
    
    foreach ($allowedFields as $field => $type) {
        if (isset($input[$field])) {
            $fields[] = "{$field} = ?";
            $params[] = ($type === PDO::PARAM_INT) ? intval($input[$field]) : $input[$field];
        }
    }
    
    if (empty($fields)) {
        throw new Exception('No fields to update');
    }
    
    // Add ID to params
    $params[] = $id;
    
    // Execute update
    $query = "UPDATE options SET " . implode(', ', $fields) . " WHERE id = ?";
    $updateStmt = $conn->prepare($query);
    $updateStmt->execute($params);
    
    echo json_encode([
        'success' => true,
        'message' => 'Option updated successfully',
        'id' => $id
    ], JSON_PRETTY_PRINT);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
