<?php
require_once 'config/database.php';

echo "Checking ALL Cost criteria values for Laptop (Category 2)...\n\n";

$query = "
    SELECT DISTINCT ov.value
    FROM option_values ov
    JOIN options o ON ov.option_id = o.id
    JOIN criteria c ON ov.criteria_id = c.id
    WHERE o.category_id = 2 AND c.is_benefit = 0
    ORDER BY ov.value
";
$stmt = $conn->query($query);
$results = $stmt->fetchAll(PDO::FETCH_COLUMN);

foreach ($results as $val) {
    $isNumeric = is_numeric($val) ? 'YES' : 'NO';
    echo "Value: '$val' | Numeric: $isNumeric\n";
}
?>
