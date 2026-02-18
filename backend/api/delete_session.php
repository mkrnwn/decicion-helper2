<?php
// backend/api/delete_session.php
include_once '../config/database.php';

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: DELETE, POST");

$session_id = isset($_GET['session_id']) ? intval($_GET['session_id']) : null;
$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 1; // Default user_id = 1

if (!$session_id) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "session_id diperlukan"
    ]);
    exit();
}

try {
    // Verify session belongs to user
    $stmtCheck = $conn->prepare("SELECT id FROM decision_sessions WHERE id = ? AND user_id = ?");
    $stmtCheck->execute([$session_id, $user_id]);
    
    if (!$stmtCheck->fetch()) {
        http_response_code(404);
        echo json_encode([
            "success" => false,
            "message" => "Sesi tidak ditemukan atau bukan milik Anda"
        ]);
        exit();
    }

    // Delete cascade (order matters due to foreign keys)
    // 1. Delete score details
    $stmt1 = $conn->prepare("DELETE FROM session_score_details WHERE session_id = ?");
    $stmt1->execute([$session_id]);

    // 2. Delete results
    $stmt2 = $conn->prepare("DELETE FROM session_results WHERE session_id = ?");
    $stmt2->execute([$session_id]);

    // 3. Delete preferences
    $stmt3 = $conn->prepare("DELETE FROM session_preferences WHERE session_id = ?");
    $stmt3->execute([$session_id]);

    // 4. Delete session
    $stmt4 = $conn->prepare("DELETE FROM decision_sessions WHERE id = ?");
    $stmt4->execute([$session_id]);

    echo json_encode([
        "success" => true,
        "message" => "Riwayat berhasil dihapus"
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Gagal menghapus riwayat: " . $e->getMessage()
    ]);
}
?>
