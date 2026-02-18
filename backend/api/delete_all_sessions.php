<?php
// backend/api/delete_all_sessions.php
include_once '../config/database.php';

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: DELETE, POST");

$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 1;

try {
    $conn->beginTransaction();

    // Delete cascade for all sessions of this user
    // 1. Get all session IDs for this user
    $stmtIds = $conn->prepare("SELECT id FROM decision_sessions WHERE user_id = ?");
    $stmtIds->execute([$user_id]);
    $sessionIds = $stmtIds->fetchAll(PDO::FETCH_COLUMN);

    if (empty($sessionIds)) {
        echo json_encode(["success" => true, "message" => "Tidak ada riwayat untuk dihapus"]);
        exit();
    }

    $inQuery = implode(',', array_fill(0, count($sessionIds), '?'));

    // 2. Delete score details
    $stmt1 = $conn->prepare("DELETE FROM session_score_details WHERE session_id IN ($inQuery)");
    $stmt1->execute($sessionIds);

    // 3. Delete results
    $stmt2 = $conn->prepare("DELETE FROM session_results WHERE session_id IN ($inQuery)");
    $stmt2->execute($sessionIds);

    // 4. Delete preferences
    $stmt3 = $conn->prepare("DELETE FROM session_preferences WHERE session_id IN ($inQuery)");
    $stmt3->execute($sessionIds);

    // 5. Delete sessions
    $stmt4 = $conn->prepare("DELETE FROM decision_sessions WHERE user_id = ?");
    $stmt4->execute([$user_id]);

    $conn->commit();
    echo json_encode(["success" => true, "message" => "Seluruh riwayat berhasil dibersihkan"]);

} catch (Exception $e) {
    if ($conn->inTransaction()) $conn->rollBack();
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Gagal membersihkan riwayat: " . $e->getMessage()]);
}
?>
