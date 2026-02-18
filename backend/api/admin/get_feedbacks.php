<?php
// backend/api/admin/get_feedbacks.php
include_once '../../config/database.php';

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

try {
    $query = "
        SELECT 
            uf.id, 
            uf.message, 
            uf.status, 
            uf.created_at, 
            u.full_name as user_name,
            u.email as user_email
        FROM user_feedbacks uf
        JOIN users u ON uf.user_id = u.id
        ORDER BY uf.created_at DESC
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->execute();
    
    $feedbacks = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode(["status" => "success", "data" => $feedbacks]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
