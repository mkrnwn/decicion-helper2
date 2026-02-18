<?php
require_once 'config/database.php';
$stmt = $conn->query("SELECT category_id, COUNT(*) as c FROM options GROUP BY category_id");
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach($results as $row) {
    echo "Category ID: " . $row['category_id'] . " - Count: " . $row['c'] . "\n";
}
?>
