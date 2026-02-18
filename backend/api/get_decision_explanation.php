<?php
// backend/api/get_decision_explanation.php
include_once '../config/database.php';

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

$session_id = isset($_GET['session_id']) ? $_GET['session_id'] : null;
$option_id = isset($_GET['option_id']) ? $_GET['option_id'] : null;

if (!$session_id || !$option_id) {
    http_response_code(400);
    echo json_encode(["error" => "Missing session_id or option_id"]);
    exit();
}

try {
    // 1. Get Top Level Score & Rank
    $stmtMain = $conn->prepare("
        SELECT sr.total_score, sr.rank_position, o.name as option_name
        FROM session_results sr
        JOIN options o ON sr.option_id = o.id
        WHERE sr.session_id = ? AND sr.option_id = ?
    ");
    $stmtMain->execute([$session_id, $option_id]);
    $mainResult = $stmtMain->fetch(PDO::FETCH_ASSOC);

    if (!$mainResult) {
        throw new Exception("Result not found");
    }

    // 2. Get Breakdown
    $stmtDetails = $conn->prepare("
        SELECT 
            c.name as criteria_name,
            ssd.score,
            ssd.raw_value,
            sp.weight as user_weight
        FROM session_score_details ssd
        JOIN criteria c ON ssd.criteria_id = c.id
        JOIN session_preferences sp ON (c.id = sp.criteria_id AND sp.session_id = ?) # Join again to get weight context
        WHERE ssd.session_id = ? AND ssd.option_id = ?
        ORDER BY ssd.score DESC
    ");
    $stmtDetails->execute([$session_id, $session_id, $option_id]);
    $details = $stmtDetails->fetchAll(PDO::FETCH_ASSOC);

    // 3. Get Max Score for the session (to calculate match percentage)
    $stmtMax = $conn->prepare("SELECT MAX(total_score) FROM session_results WHERE session_id = ?");
    $stmtMax->execute([$session_id]);
    $maxScore = $stmtMax->fetchColumn();

    // 4. Generate Narrative Explanation
    require_once '../utils/ExplanationGenerator.php';
    
    // Prepare data for generator
    $generatorData = [
        'option_name' => $mainResult['option_name'],
        'total_score' => $mainResult['total_score'],
        'max_score' => $maxScore,
        'criteria_scores' => array_map(function($d) {
            return [
                'name' => $d['criteria_name'],
                'score' => $d['score']
            ];
        }, $details)
    ];
    
    $narrativeExplanation = ExplanationGenerator::generate($generatorData);

    echo json_encode([
        "success" => true,
        "option" => $mainResult,
        "breakdown" => $details,
        "explanation" => $narrativeExplanation
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => $e->getMessage()]);
}
?>
