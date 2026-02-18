<?php
// backend/api/get_history.php
include_once '../config/database.php';

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

$user_id = isset($_GET['user_id']) ? $_GET['user_id'] : null;

if (!$user_id) {
    http_response_code(400);
    echo json_encode(["error" => "Missing user_id"]);
    exit();
}


try {
    $query = "
        SELECT 
            ds.id, 
            ds.title, 
            c.name as category_name, 
            ds.created_at,
            (SELECT COUNT(*) FROM session_results sr WHERE sr.session_id = ds.id) as result_count
        FROM decision_sessions ds
        JOIN categories c ON ds.category_id = c.id
        WHERE ds.user_id = ?
        ORDER BY ds.created_at DESC
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->execute([$user_id]);
    
    $history = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($history);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => $e->getMessage()]);
}
?>
