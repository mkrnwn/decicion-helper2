<?php
// backend/test_chart_data_structures.php
// Test script to generate sample JSON for all chart types

require_once 'utils/ChartDataTransformer.php';

echo "===========================================\n";
echo "  Chart Data Structures - Test Output\n";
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
            ['criteria_name' => 'Harga', 'score' => 450.2],
            ['criteria_name' => 'RAM', 'score' => 380.5],
            ['criteria_name' => 'Battery', 'score' => 520.8],
            ['criteria_name' => 'Storage', 'score' => 300.0],
            ['criteria_name' => 'Camera', 'score' => 199.0],
        ]
    ],
    [
        'option_id' => 2,
        'option_name' => 'Xiaomi Redmi Note 12',
        'total_score' => 1305.0,
        'rank_position' => 2,
        'match_level' => 'Moderate Match',
        'criteria_scores' => [
            ['criteria_name' => 'Harga', 'score' => 490.0],
            ['criteria_name' => 'RAM', 'score' => 280.0],
            ['criteria_name' => 'Battery', 'score' => 350.0],
            ['criteria_name' => 'Storage', 'score' => 120.0],
            ['criteria_name' => 'Camera', 'score' => 65.0],
        ]
    ],
    [
        'option_id' => 3,
        'option_name' => 'OPPO A77',
        'total_score' => 1150.0,
        'rank_position' => 3,
        'match_level' => 'Moderate Match',
        'criteria_scores' => [
            ['criteria_name' => 'Harga', 'score' => 380.0],
            ['criteria_name' => 'RAM', 'score' => 300.0],
            ['criteria_name' => 'Battery', 'score' => 280.0],
            ['criteria_name' => 'Storage', 'score' => 110.0],
            ['criteria_name' => 'Camera', 'score' => 80.0],
        ]
    ],
    [
        'option_id' => 4,
        'option_name' => 'Nokia G20',
        'total_score' => 703.5,
        'rank_position' => 4,
        'match_level' => 'Weak Match',
        'criteria_scores' => [
            ['criteria_name' => 'Harga', 'score' => 350.0],
            ['criteria_name' => 'RAM', 'score' => 180.5],
            ['criteria_name' => 'Battery', 'score' => 100.0],
            ['criteria_name' => 'Storage', 'score' => 50.0],
            ['criteria_name' => 'Camera', 'score' => 23.0],
        ]
    ]
];

$criteriaNames = ['Harga', 'RAM', 'Battery', 'Storage', 'Camera'];

// Test 1: Bar Chart
echo "📊 Test 1: BAR CHART (Total Score Comparison)\n";
echo str_repeat("-", 43) . "\n";
$barChart = ChartDataTransformer::transformForBarChart($sampleOptions);
echo json_encode($barChart, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
echo "\n\n";

// Test 2: Radar Chart
echo "🕸️  Test 2: RADAR CHART (Multi-Criteria Comparison)\n";
echo str_repeat("-", 43) . "\n";
$radarChart = ChartDataTransformer::transformForRadarChart($sampleOptions, $criteriaNames);
echo json_encode($radarChart, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
echo "\n\n";

// Test 3: Gap Chart
echo "📉 Test 3: GAP CHART (Score Distance)\n";
echo str_repeat("-", 43) . "\n";
$gapChart = ChartDataTransformer::transformForGapChart($sampleOptions);
echo json_encode($gapChart, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
echo "\n\n";

// Test 4: All Charts at Once
echo "🎨 Test 4: ALL CHARTS (Complete Package)\n";
echo str_repeat("-", 43) . "\n";
$allCharts = ChartDataTransformer::transformAll($sampleOptions, $criteriaNames);
echo json_encode($allCharts, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
echo "\n\n";

echo "===========================================\n";
echo "  ✅ All Tests Complete!\n";
echo "===========================================\n";
echo "\nNotes:\n";
echo "- Output JSON dapat langsung digunakan di Chart.js\n";
echo "- Warna konsisten untuk setiap opsi di semua chart\n";
echo "- Gap chart menggunakan color coding berdasarkan jarak\n\n";

echo "API Endpoints:\n";
echo "- Bar Chart:   GET /api/get_chart_data.php?session_id=XXX&chart_type=bar\n";
echo "- Radar Chart: GET /api/get_chart_data.php?session_id=XXX&chart_type=radar\n";
echo "- Gap Chart:   GET /api/get_chart_data.php?session_id=XXX&chart_type=gap\n";
echo "- All Charts:  GET /api/get_chart_data.php?session_id=XXX&chart_type=all\n";
?>
