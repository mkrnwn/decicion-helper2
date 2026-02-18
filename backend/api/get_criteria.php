<?php
// backend/api/get_criteria.php
include_once '../config/database.php';

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

$category_id = isset($_GET['category_id']) ? $_GET['category_id'] : null;

if (!$category_id) {
    http_response_code(400);
    echo json_encode(["error" => "Missing category_id"]);
    exit();
}


try {
    $query = "SELECT id, name, description, data_type, is_benefit FROM criteria WHERE category_id = ? ORDER BY id ASC";
    $stmt = $conn->prepare($query);
    $stmt->execute([$category_id]);
    
    $criteria = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($criteria);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => $e->getMessage()]);
}
?>
