<?php
// backend/test_explanation_api.php
// Test script for explanation API endpoints

echo "===========================================\n";
echo "  Testing Explanation API Endpoints\n";
echo "===========================================\n\n";

// Test 1: Simple Explanation API (POST with raw data)
echo "Test 1: Simple Explanation API\n";
echo "----------------------------\n";

$testData = [
    'option_name' => 'Samsung Galaxy A54',
    'total_score' => 1850.5,
    'max_score' => 2010.0,
    'criteria_scores' => [
        ['name' => 'Harga', 'score' => 450.2],
        ['name' => 'RAM', 'score' => 380.5],
        ['name' => 'Battery', 'score' => 520.8],
        ['name' => 'Storage', 'score' => 300.0],
        ['name' => 'Camera', 'score' => 199.0],
    ]
];

$url = 'http://localhost/dcchlp/backend/api/get_simple_explanation.php';
$options = [
    'http' => [
        'header'  => "Content-type: application/json\r\n",
        'method'  => 'POST',
        'content' => json_encode($testData)
    ]
];

$context  = stream_context_create($options);
$result = file_get_contents($url, false, $context);

if ($result === FALSE) {
    echo "❌ Error calling API\n\n";
} else {
    echo "✅ Response:\n";
    $response = json_decode($result, true);
    echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    echo "\n\n";
}

// Test 2: Decision Explanation API (requires session_id and option_id)
echo "Test 2: Decision Explanation API\n";
echo "--------------------------------\n";
echo "Note: This requires valid session_id and option_id from database\n";
echo "Example usage:\n";
echo "  GET /api/get_decision_explanation.php?session_id=abc123&option_id=45\n\n";

echo "Response format:\n";
echo json_encode([
    "success" => true,
    "option" => [
        "total_score" => 1850.5,
        "rank_position" => 1,
        "option_name" => "Samsung Galaxy A54"
    ],
    "breakdown" => [
        [
            "criteria_name" => "Battery",
            "score" => 520.8,
            "raw_value" => 5000,
            "user_weight" => 5
        ]
    ],
    "explanation" => "**Samsung Galaxy A54** sangat direkomendasikan untuk Anda..."
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

echo "\n\n";

echo "===========================================\n";
echo "  Test Complete\n";
echo "===========================================\n";
?>
