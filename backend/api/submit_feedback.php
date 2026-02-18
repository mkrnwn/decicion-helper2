<?php
// backend/api/submit_feedback.php
include_once '../config/database.php';

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->user_id) && !empty($data->message)) {
    try {
        $query = "INSERT INTO user_feedbacks (user_id, message) VALUES (?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->execute([$data->user_id, $data->message]);

        echo json_encode(["success" => true, "message" => "Ide/Laporan Anda berhasil dikirim!", "debug" => "v2"]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(["success" => false, "message" => "Gagal mengirim: " . $e->getMessage()]);
    }
} else {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Data tidak lengkap"]);
}
