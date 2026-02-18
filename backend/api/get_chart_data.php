<?php
// backend/api/get_chart_data.php
// API endpoint for visual chart comparisons

include_once '../config/database.php';
require_once '../utils/ChartDataTransformer.php';

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

$session_id = isset($_GET['session_id']) ? $_GET['session_id'] : null;
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 5; // Default top 5
$chart_type = isset($_GET['chart_type']) ? $_GET['chart_type'] : 'all'; // bar, radar, gap, or all

if (!$session_id) {
    http_response_code(400);
    echo json_encode(["error" => "Missing session_id"]);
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
    
    // Get top N options with scores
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
        LIMIT $limit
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
    
    // Get criteria names for the category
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

    
    // Transform data based on chart_type
    $response = [
        "success" => true,
        "session_id" => $session_id,
        "chart_type" => $chart_type
    ];
    
    switch ($chart_type) {
        case 'bar':
            $response['data'] = ChartDataTransformer::transformForBarChart($options);
            break;
        
        case 'radar':
            $response['data'] = ChartDataTransformer::transformForRadarChart($options, $criteriaNames);
            break;
        
        case 'gap':
            $response['data'] = ChartDataTransformer::transformForGapChart($options);
            break;
        
        case 'all':
        default:
            $response['data'] = ChartDataTransformer::transformAll($options, $criteriaNames);
            break;
    }
    
    // Add raw data for backward compatibility
    $response['raw_data'] = [
        "options" => array_map(function($opt) {
            return [
                "option_id" => $opt['option_id'],
                "option_name" => $opt['option_name'],
                "total_score" => round($opt['total_score'], 2),
                "rank" => $opt['rank_position'],
                "match_level" => $opt['match_level'],
                "criteria_scores" => array_map(function($cs) {
                    return [
                        "criteria_name" => $cs['criteria_name'],
                        "score" => round($cs['score'], 2)
                    ];
                }, $opt['criteria_scores'])
            ];
        }, $options),
        "criteria_names" => $criteriaNames
    ];
    
    echo json_encode($response, JSON_PRETTY_PRINT);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => $e->getMessage()]);
}
?>
