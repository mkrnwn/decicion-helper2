<?php
$_GET['session_id'] = 12; // Back to Smartphone session
chdir('api');
ob_start();
require_once 'calculate.php';
$json = ob_get_clean();
$data = json_decode($json, true);

if (isset($data['recommendations']) && count($data['recommendations']) > 0) {
    echo "Total Options: " . count($data['recommendations']) . "\n\n";
    foreach (array_slice($data['recommendations'], 0, 5) as $idx => $opt) {
        echo "#{$idx}: {$opt['option_name']} - Score: {$opt['final_score']}\n";
        if ($opt['gap_class']) {
            echo "   Gap: {$opt['gap_from_previous']} ({$opt['gap_percentage']}%) - {$opt['gap_class']}\n";
        }
        echo "\n";
    }
} else {
    echo "Error: " . ($data['error'] ?? 'Unknown error') . "\n";
}
?>
