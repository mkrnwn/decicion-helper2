<?php
// backend/api/admin/delete_category.php
include_once '../../config/database.php';

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->id)) {
    try {
        $query = "DELETE FROM categories WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->execute([$data->id]);

        echo json_encode(["status" => "success", "message" => "Category deleted"]);

    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(["error" => $e->getMessage()]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "Missing ID"]);
}
?>
