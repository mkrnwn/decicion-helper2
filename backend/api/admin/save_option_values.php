<?php
// backend/api/admin/save_option_values.php
// API endpoint to save/update option values for an option with validation

include_once '../../config/database.php';
require_once '../../utils/OptionValueValidator.php';

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Method not allowed. Use POST.");
    }
    
    // Get JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    
    $option_id = isset($input['option_id']) ? intval($input['option_id']) : 0;
    $values = isset($input['values']) ? $input['values'] : [];
    
    // Validation
    if ($option_id <= 0) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "errors" => ["Option ID is required"]
        ]);
        exit;
    }
    
    if (empty($values) || !is_array($values)) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "errors" => ["Values array is required"]
        ]);
        exit;
    }
    
    // Verify option exists
    $checkOpt = $conn->prepare("SELECT id FROM options WHERE id = ?");
    $checkOpt->execute([$option_id]);
    if ($checkOpt->rowCount() == 0) {
        http_response_code(404);
        echo json_encode([
            "success" => false,
            "errors" => ["Option not found"]
        ]);
        exit;
    }
    
    // Fetch criteria info for validation
    $criteriaQuery = "
        SELECT c.id, c.name, c.is_benefit
        FROM criteria c
        WHERE c.id IN (" . implode(',', array_fill(0, count($values), '?')) . ")
    ";
    $stmt = $conn->prepare($criteriaQuery);
    $stmt->execute(array_column($values, 'criteria_id'));
    $criteriaMap = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $criteriaMap[$row['id']] = $row;
    }
    
    // Validate all values
    $validationErrors = [];
    $validatedValues = [];
    
    foreach ($values as $item) {
        $criteria_id = intval($item['criteria_id']);
        $value = $item['value'];
        
        if (!isset($criteriaMap[$criteria_id])) {
            $validationErrors[] = "Invalid criteria ID: {$criteria_id}";
            continue;
        }
        
        $criteria = $criteriaMap[$criteria_id];
        
        // Validate using OptionValueValidator
        $validationResult = OptionValueValidator::validate(
            $criteria['name'],
            $value,
            $criteria['is_benefit']
        );
        
        if (!$validationResult['valid']) {
            $validationErrors[] = $validationResult['error'];
        } else {
            $validatedValues[] = [
                'criteria_id' => $criteria_id,
                'value' => $value
            ];
        }
    }
    
    // If there are validation errors, return them
    if (!empty($validationErrors)) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "errors" => $validationErrors
        ]);
        exit;
    }
    
    // Begin transaction
    $conn->beginTransaction();
    
    try {
        // Delete existing values for this option
        $deleteQuery = "DELETE FROM option_values WHERE option_id = ?";
        $deleteStmt = $conn->prepare($deleteQuery);
        $deleteStmt->execute([$option_id]);
        
        // Insert validated values
        $insertQuery = "INSERT INTO option_values (option_id, criteria_id, value) VALUES (?, ?, ?)";
        $insertStmt = $conn->prepare($insertQuery);
        
        foreach ($validatedValues as $item) {
            $insertStmt->execute([
                $option_id,
                $item['criteria_id'],
                $item['value']
            ]);
        }
        
        $conn->commit();
        
        // Get saved values
        $getValues = $conn->prepare("
            SELECT ov.*, c.name as criteria_name
            FROM option_values ov
            JOIN criteria c ON ov.criteria_id = c.id
            WHERE ov.option_id = ?
        ");
        $getValues->execute([$option_id]);
        $savedValues = $getValues->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode([
            "success" => true,
            "message" => "Option values saved successfully (all values validated)",
            "data" => $savedValues
        ], JSON_PRETTY_PRINT);
        
    } catch (Exception $e) {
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
