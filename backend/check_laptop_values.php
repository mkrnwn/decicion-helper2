<?php
require_once 'config/database.php';

// Get Options in Laptop Category (ID 2)
echo "Checking Option Values for Category 2 (Laptop)...\n";

$query = "
    SELECT o.name, c.name as criteria, ov.value, c.is_benefit
    FROM option_values ov
    JOIN options o ON ov.option_id = o.id
    JOIN criteria c ON ov.criteria_id = c.id
    WHERE o.category_id = 2 AND c.is_benefit = 0
";
$stmt = $conn->query($query);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($results as $row) {
    echo "Option: {$row['name']} | Criteria: {$row['criteria']} | Value: '{$row['value']}'\n";
}
echo "Done.\n";
?>
