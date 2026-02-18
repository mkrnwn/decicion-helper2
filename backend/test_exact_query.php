<?php
require_once 'config/database.php';

$session_id = 19;

echo "Testing exact query from calculate.php for session $session_id...\n\n";

try {
    $query = "
        SELECT 
            o.id AS option_id,
            o.name AS option_name,
            o.description,
            SUM(
                CASE 
                    WHEN c.is_benefit = 1 THEN (CAST(ov.value AS DECIMAL(10,2)) * sp.weight)
                    ELSE ((100 / NULLIF(CAST(ov.value AS DECIMAL(10,2)), 0)) * sp.weight) 
                END
            ) AS final_score
        FROM options o
        JOIN option_values ov ON o.id = ov.option_id
        JOIN criteria c ON ov.criteria_id = c.id
        JOIN session_preferences sp ON (ov.criteria_id = sp.criteria_id AND sp.session_id = ?)
        WHERE o.category_id = (SELECT category_id FROM decision_sessions WHERE id = ?)
        GROUP BY o.id, o.name
        ORDER BY final_score DESC
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->execute([$session_id, $session_id]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Success! Got " . count($results) . " results\n";
    if (count($results) > 0) {
        echo "First result: {$results[0]['option_name']} - Score: {$results[0]['final_score']}\n";
    }
    
} catch(Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
?>
