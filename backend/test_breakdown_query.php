<?php
require_once 'config/database.php';

$session_id = 19;
$option_id = 102; // Known option ID

echo "Testing breakdown query for session $session_id, option $option_id...\n\n";

try {
    $breakdownQuery = "
        INSERT INTO session_score_details (session_id, option_id, criteria_id, score, raw_value)
        SELECT 
            ?, ?, c.id,
            (CASE 
                WHEN c.is_benefit = 1 THEN (CAST(ov.value AS DECIMAL(10,2)) * sp.weight)
                ELSE ((100 / NULLIF(CAST(ov.value AS DECIMAL(10,2)), 0)) * sp.weight) 
            END) as weighted_score,
            ov.value
        FROM option_values ov
        JOIN criteria c ON ov.criteria_id = c.id
        JOIN session_preferences sp ON (ov.criteria_id = sp.criteria_id AND sp.session_id = ?)
        WHERE ov.option_id = ?
    ";
    $breakdownStmt = $conn->prepare($breakdownQuery);
    $breakdownStmt->execute([$session_id, $option_id, $session_id, $option_id]);
    
    echo "Success! Breakdown inserted.\n";
} catch(Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
?>
