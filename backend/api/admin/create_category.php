<?php
// backend/api/admin/create_category.php
include_once '../../config/database.php';

$data = json_decode(file_get_contents("php://input"));

// Validate Admin Role (Should be done via Middleware/Session in real app)
// Here we just check inputs
if(!empty($data->name)) {
    try {
        $desc = isset($data->description) ? $data->description : '';
        
        $query = "INSERT INTO categories (name, description, created_at) VALUES (?, ?, NOW())";
        $stmt = $conn->prepare($query);
        $stmt->execute([$data->name, $desc]);

        echo json_encode(["status" => "success", "message" => "Category created"]);

    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(["error" => $e->getMessage()]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "Incomplete data"]);
}
?>
