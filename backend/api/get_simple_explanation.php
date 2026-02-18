<?php
// backend/api/get_simple_explanation.php
// Simplified API endpoint for generating explanation from raw data
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// This endpoint accepts raw scoring data directly
// Useful for testing or when you don't have session_id

$jsonInput = file_get_contents('php://input');
$data = json_decode($jsonInput, true);

if (!$data) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "error" => "Invalid JSON input"
    ]);
    exit();
}

// Validate required fields
$required = ['option_name', 'total_score', 'max_score', 'criteria_scores'];
foreach ($required as $field) {
    if (!isset($data[$field])) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "error" => "Missing required field: {$field}"
        ]);
        exit();
    }
}

try {
    require_once '../utils/ExplanationGenerator.php';
    
    // Generate explanation
    $explanation = ExplanationGenerator::generate($data);
    
    // Calculate match percentage for additional context
    $matchPercent = ($data['max_score'] > 0) 
        ? ($data['total_score'] / $data['max_score']) * 100 
        : 0;
    
    // Get analysis
    $analysis = ExplanationGenerator::analyzeCriteria($data['criteria_scores']);
    
    echo json_encode([
        "success" => true,
        "data" => [
            "option_name" => $data['option_name'],
            "total_score" => $data['total_score'],
            "max_score" => $data['max_score'],
            "match_percentage" => round($matchPercent, 2),
            "explanation" => $explanation,
            "analysis" => [
                "strengths" => $analysis['strengths'],
                "weaknesses" => $analysis['weaknesses']
            ]
        ]
    ], JSON_PRETTY_PRINT);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "error" => $e->getMessage()
    ]);
}
?>
