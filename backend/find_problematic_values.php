<?php
require_once 'config/database.php';

echo "Checking for problematic values in Laptop category...\n\n";

$query = "
    SELECT o.name, c.name as criteria, ov.value, LENGTH(ov.value) as len
    FROM option_values ov
    JOIN options o ON ov.option_id = o.id
    JOIN criteria c ON ov.criteria_id = c.id
    WHERE o.category_id = 2 AND c.is_benefit = 0
    AND (ov.value = '' OR ov.value IS NULL OR ov.value = '0' OR CAST(ov.value AS DECIMAL(10,2)) = 0)
";
$stmt = $conn->query($query);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($results) > 0) {
    foreach ($results as $row) {
        echo "Option: {$row['name']} | Criteria: {$row['criteria']} | Value: '{$row['value']}' | Length: {$row['len']}\n";
    }
} else {
    echo "No problematic values found!\n";
}
?>
