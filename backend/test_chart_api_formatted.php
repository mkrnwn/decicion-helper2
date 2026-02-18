<?php
$_GET['session_id'] = 12;
$_GET['limit'] = 3;
chdir('api');
ob_start();
require_once 'get_chart_data.php';
$json = ob_get_clean();
$data = json_decode($json, true);

if ($data['success']) {
    echo "Chart Data API Response\n";
    echo "=======================\n\n";
    echo "Session ID: {$data['session_id']}\n";
    echo "Options Count: " . count($data['options']) . "\n\n";
    
    echo "Criteria Names: " . implode(', ', $data['criteria_names']) . "\n\n";
    
    foreach ($data['options'] as $opt) {
        echo "Option #{$opt['rank']}: {$opt['option_name']}\n";
        echo "  Total Score: {$opt['total_score']}\n";
        echo "  Match Level: {$opt['match_level']}\n";
        echo "  Criteria Scores:\n";
        foreach ($opt['criteria_scores'] as $cs) {
            echo "    - {$cs['criteria_name']}: {$cs['score']}\n";
        }
        echo "\n";
    }
} else {
    echo "Error: " . $data['error'] . "\n";
}
?>
