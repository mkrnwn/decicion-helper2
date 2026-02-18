<?php
// backend/test_display_modes.php
// Test script to compare Simple Mode and Advanced Mode responses

require_once 'utils/DisplayModeFormatter.php';
require_once 'utils/ExplanationGenerator.php';
require_once 'utils/ChartDataTransformer.php';

echo "===========================================\n";
echo "  Display Mode Comparison Test\n";
echo "===========================================\n\n";

// Sample data (simulating database results)
$sampleOptions = [
    [
        'option_id' => 1,
        'option_name' => 'Samsung Galaxy A54',
        'total_score' => 1850.5,
        'rank_position' => 1,
        'match_level' => 'Strong Match',
        'criteria_scores' => [
            ['criteria_name' => 'Harga', 'score' => 450.2, 'raw_value' => 4500000],
            ['criteria_name' => 'RAM', 'score' => 380.5, 'raw_value' => 8],
            ['criteria_name' => 'Battery', 'score' => 520.8, 'raw_value' => 5000],
            ['criteria_name' => 'Storage', 'score' => 300.0, 'raw_value' => 256],
            ['criteria_name' => 'Camera', 'score' => 199.0, 'raw_value' => 50],
        ]
    ],
    [
        'option_id' => 2,
        'option_name' => 'Xiaomi Redmi Note 12',
        'total_score' => 1305.0,
        'rank_position' => 2,
        'match_level' => 'Moderate Match',
        'criteria_scores' => [
            ['criteria_name' => 'Harga', 'score' => 490.0, 'raw_value' => 3500000],
            ['criteria_name' => 'RAM', 'score' => 280.0, 'raw_value' => 6],
            ['criteria_name' => 'Battery', 'score' => 350.0, 'raw_value' => 4500],
            ['criteria_name' => 'Storage', 'score' => 120.0, 'raw_value' => 128],
            ['criteria_name' => 'Camera', 'score' => 65.0, 'raw_value' => 48],
        ]
    ],
    [
        'option_id' => 3,
        'option_name' => 'OPPO A77',
        'total_score' => 1150.0,
        'rank_position' => 3,
        'match_level' => 'Moderate Match',
        'criteria_scores' => [
            ['criteria_name' => 'Harga', 'score' => 380.0, 'raw_value' => 3000000],
            ['criteria_name' => 'RAM', 'score' => 300.0, 'raw_value' => 6],
            ['criteria_name' => 'Battery', 'score' => 280.0, 'raw_value' => 4000],
            ['criteria_name' => 'Storage', 'score' => 110.0, 'raw_value' => 128],
            ['criteria_name' => 'Camera', 'score' => 80.0, 'raw_value' => 48],
        ]
    ],
    [
        'option_id' => 4,
        'option_name' => 'Nokia G20',
        'total_score' => 703.5,
        'rank_position' => 4,
        'match_level' => 'Weak Match',
        'criteria_scores' => [
            ['criteria_name' => 'Harga', 'score' => 350.0, 'raw_value' => 2500000],
            ['criteria_name' => 'RAM', 'score' => 180.5, 'raw_value' => 4],
            ['criteria_name' => 'Battery', 'score' => 100.0, 'raw_value' => 3500],
            ['criteria_name' => 'Storage', 'score' => 50.0, 'raw_value' => 64],
            ['criteria_name' => 'Camera', 'score' => 23.0, 'raw_value' => 13],
        ]
    ]
];

$criteriaNames = ['Harga', 'RAM', 'Battery', 'Storage', 'Camera'];
$sessionId = 'TEST_SESSION_123';

// Test 1: Simple Mode
echo "📱 TEST 1: SIMPLE MODE\n";
echo str_repeat("=", 43) . "\n";
$simpleResponse = DisplayModeFormatter::formatSimpleMode($sampleOptions, $criteriaNames, $sessionId);
echo json_encode($simpleResponse, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
echo "\n\n";

// Calculate size
$simpleSize = strlen(json_encode($simpleResponse));
echo "📊 Simple Mode JSON Size: " . number_format($simpleSize) . " bytes\n\n";

// Test 2: Advanced Mode
echo str_repeat("=", 43) . "\n\n";
echo "🔬 TEST 2: ADVANCED MODE\n";
echo str_repeat("=", 43) . "\n";
$advancedResponse = DisplayModeFormatter::formatAdvancedMode($sampleOptions, $criteriaNames, $sessionId, 5);
echo json_encode($advancedResponse, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
echo "\n\n";

// Calculate size
$advancedSize = strlen(json_encode($advancedResponse));
echo "📊 Advanced Mode JSON Size: " . number_format($advancedSize) . " bytes\n\n";

// Comparison
echo str_repeat("=", 43) . "\n";
echo "📈 COMPARISON\n";
echo str_repeat("=", 43) . "\n";
echo "Simple Mode Size:   " . number_format($simpleSize) . " bytes\n";
echo "Advanced Mode Size: " . number_format($advancedSize) . " bytes\n";
echo "Difference:         " . number_format($advancedSize - $simpleSize) . " bytes\n";
echo "Ratio:              Advanced is " . round($advancedSize / $simpleSize, 2) . "x larger\n\n";

echo "Simple Mode includes:\n";
echo "  ✓ Top 1 recommendation only\n";
echo "  ✓ Match percentage\n";
echo "  ✓ Explanation text\n";
echo "  ✓ Top 3 strengths\n\n";

echo "Advanced Mode includes:\n";
echo "  ✓ Top recommendation with full details\n";
echo "  ✓ Strengths & weaknesses analysis\n";
echo "  ✓ All options with rankings\n";
echo "  ✓ Full criteria breakdown for each option\n";
echo "  ✓ Interactive charts data (Bar, Radar, Gap)\n\n";

// Test 3: Mode Suggestion
echo str_repeat("=", 43) . "\n";
echo "💡 MODE SUGGESTION TEST\n";
echo str_repeat("=", 43) . "\n";
echo "2 options  -> Suggested: " . DisplayModeFormatter::suggestMode(2) . "\n";
echo "3 options  -> Suggested: " . DisplayModeFormatter::suggestMode(3) . "\n";
echo "5 options  -> Suggested: " . DisplayModeFormatter::suggestMode(5) . "\n";
echo "10 options -> Suggested: " . DisplayModeFormatter::suggestMode(10) . "\n\n";

echo "===========================================\n";
echo "  ✅ All Tests Complete!\n";
echo "===========================================\n\n";

echo "API Endpoints:\n";
echo "Simple Mode:   GET /api/get_results.php?session_id=XXX&mode=simple\n";
echo "Advanced Mode: GET /api/get_results.php?session_id=XXX&mode=advanced\n";
?>
