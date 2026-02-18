<?php
// backend/api/save_preference.php
include_once '../config/database.php';

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// Handle preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$data = json_decode(file_get_contents("php://input"));


if(
    !empty($data->user_id) && 
    !empty($data->category_id) && 
    !empty($data->weights) &&
    is_array($data->weights)
) {
    try {
        $conn->beginTransaction();

        // 1. Create New Session
        $title = isset($data->title) ? $data->title : "Decision Session " . date("Y-m-d H:i");
        $querySession = "INSERT INTO decision_sessions (user_id, category_id, title, created_at) VALUES (?, ?, ?, NOW())";
        $stmt = $conn->prepare($querySession);
        $stmt->execute([$data->user_id, $data->category_id, $title]);
        $session_id = $conn->lastInsertId();

        // 2. Save Preferences (Looping)
        $queryPref = "INSERT INTO session_preferences (session_id, criteria_id, weight) VALUES (?, ?, ?)";
        $stmtPref = $conn->prepare($queryPref);

        foreach ($data->weights as $pref) {
            // Validation: weight must be set
            $weight = isset($pref->weight) ? $pref->weight : 1.0;
            $criteria_id = isset($pref->criteria_id) ? $pref->criteria_id : null;
            
            if ($criteria_id) {
                $stmtPref->execute([$session_id, $criteria_id, $weight]);
            }
        }

        $conn->commit();
        echo json_encode([
            "message" => "Preferences saved successfully.", 
            "session_id" => $session_id,
            "status" => "success"
        ]);

    } catch (Exception $e) {
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }
        http_response_code(500);
        echo json_encode(["error" => $e->getMessage()]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "Incomplete data. Required: user_id, category_id, weights array."]);
}
?>
