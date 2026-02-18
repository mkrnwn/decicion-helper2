<?php
require_once 'utils/ExplanationGenerator.php';

echo "Testing ExplanationGenerator\n";
echo "=============================\n\n";

// Test Case 1: High match (>75%)
echo "Test 1: High Match (92%)\n";
$data1 = [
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
$explanation1 = ExplanationGenerator::generate($data1);
echo "$explanation1\n\n";

// Test Case 2: Medium match (50-75%)
echo "Test 2: Medium Match (65%)\n";
$data2 = [
    'option_name' => 'Xiaomi Redmi Note 12',
    'total_score' => 1305.0,
    'max_score' => 2010.0,
    'criteria_scores' => [
        ['name' => 'Harga', 'score' => 490.0],
        ['name' => 'RAM', 'score' => 280.0],
        ['name' => 'Battery', 'score' => 350.0],
        ['name' => 'Storage', 'score' => 120.0],
        ['name' => 'Camera', 'score' => 65.0],
    ]
];
$explanation2 = ExplanationGenerator::generate($data2);
echo "$explanation2\n\n";

// Test Case 3: Low match (<50%)
echo "Test 3: Low Match (35%)\n";
$data3 = [
    'option_name' => 'Nokia G20',
    'total_score' => 703.5,
    'max_score' => 2010.0,
    'criteria_scores' => [
        ['name' => 'Harga', 'score' => 350.0],
        ['name' => 'RAM', 'score' => 180.5],
        ['name' => 'Battery', 'score' => 100.0],
        ['name' => 'Storage', 'score' => 50.0],
        ['name' => 'Camera', 'score' => 23.0],
    ]
];
$explanation3 = ExplanationGenerator::generate($data3);
echo "$explanation3\n\n";

// Test Case 4: Comparison
echo "Test 4: Option Comparison\n";
$comparison = ExplanationGenerator::compareOptions($data1, $data2);
echo "$comparison\n\n";

// Test Case 5: Criteria Analysis
echo "Test 5: Strength/Weakness Analysis\n";
$analysis = ExplanationGenerator::analyzeCriteria($data1['criteria_scores']);
echo "Strengths:\n";
foreach ($analysis['strengths'] as $s) {
    echo "  - {$s['name']}: {$s['score']}\n";
}
echo "\nWeaknesses:\n";
foreach ($analysis['weaknesses'] as $w) {
    echo "  - {$w['name']}: {$w['score']}\n";
}
?>
