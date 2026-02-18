<?php
// backend/api/get_results.php
// Unified API endpoint for getting decision results with display mode support

include_once '../config/database.php';
require_once '../utils/DisplayModeFormatter.php';

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

$session_id = isset($_GET['session_id']) ? $_GET['session_id'] : null;
$mode = isset($_GET['mode']) ? strtolower($_GET['mode']) : 'advanced'; // Default: advanced
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 10;

if (!$session_id) {
    http_response_code(400);
    echo json_encode(["success" => false, "error" => "Missing session_id"]);
    exit();
}

// Validate mode
if (!in_array($mode, ['simple', 'advanced'])) {
    http_response_code(400);
    echo json_encode(["success" => false, "error" => "Invalid mode. Use 'simple' or 'advanced'"]);
    exit();
}

try {
    // Get session info
    $stmt = $conn->prepare("SELECT category_id FROM decision_sessions WHERE id = ?");
    $stmt->execute([$session_id]);
    $session = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$session) {
        throw new Exception("Session not found");
    }
    
    // Get options with scores (sorted by rank)
    $query = "
        SELECT 
            sr.option_id,
            o.name as option_name,
            sr.total_score,
            sr.rank_position
        FROM session_results sr
        JOIN options o ON sr.option_id = o.id
        WHERE sr.session_id = ?
        ORDER BY sr.rank_position ASC
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->execute([$session_id]);
    $options = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($options)) {
        throw new Exception("No results found. Please run calculation first.");
    }
    
    // Calculate match levels
    $maxScore = $options[0]['total_score'];
    foreach ($options as &$option) {
        $percentage = ($maxScore > 0) ? ($option['total_score'] / $maxScore) : 0;
        if ($percentage >= 0.75) {
            $option['match_level'] = 'Strong Match';
        } elseif ($percentage >= 0.50) {
            $option['match_level'] = 'Moderate Match';
        } else {
            $option['match_level'] = 'Weak Match';
        }
    }
    
    // Get criteria names
    $criteriaQuery = "
        SELECT id, name
        FROM criteria
        WHERE category_id = ?
        ORDER BY id
    ";
    $stmt = $conn->prepare($criteriaQuery);
    $stmt->execute([$session['category_id']]);
    $criteria = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $criteriaNames = array_column($criteria, 'name');
    
    // Get score breakdown for each option
    foreach ($options as &$option) {
        $scoreQuery = "
            SELECT 
                c.name as criteria_name,
                ssd.score,
                ssd.raw_value
            FROM session_score_details ssd
            JOIN criteria c ON ssd.criteria_id = c.id
            WHERE ssd.session_id = ? AND ssd.option_id = ?
            ORDER BY c.id
        ";
        $stmt = $conn->prepare($scoreQuery);
        $stmt->execute([$session_id, $option['option_id']]);
        $scores = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $option['criteria_scores'] = $scores;
    }
    
    // Format response based on mode
    if ($mode === 'simple') {
        $response = DisplayModeFormatter::formatSimpleMode($options, $criteriaNames, $session_id);
    } else {
        $response = DisplayModeFormatter::formatAdvancedMode($options, $criteriaNames, $session_id, $limit);
    }
    
    echo json_encode($response, JSON_PRETTY_PRINT);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "error" => $e->getMessage()
    ]);
}
?>
