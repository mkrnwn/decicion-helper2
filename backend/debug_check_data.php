<?php
include_once 'config/database.php';
header("Content-Type: text/plain");

// 1. Find Kost Category
$stmt = $conn->query("SELECT id, name FROM categories WHERE name LIKE '%Kost%' LIMIT 1");
$cat = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$cat) die("Category Kost not found");

echo "Category: {$cat['name']} (ID: {$cat['id']})\n";

// 2. Check Criteria
echo "\n=== CRITERIA ===\n";
$stmt = $conn->prepare("SELECT id, name, is_benefit, data_type FROM criteria WHERE category_id = ?");
$stmt->execute([$cat['id']]);
$criteria = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach($criteria as $c) {
    $benefitStr = $c['is_benefit'] ? "BENEFIT (Higher is better)" : "COST (Lower is better)";
    echo "[{$c['id']}] {$c['name']} - Type: {$c['data_type']} - {$benefitStr}\n";
}

// 3. Check Option Values
echo "\n=== OPTION VALUES (Sample) ===\n";
$query = "
    SELECT o.name, c.name as c_name, ov.value
    FROM options o
    JOIN option_values ov ON o.id = ov.option_id
    JOIN criteria c ON ov.criteria_id = c.id
    WHERE o.category_id = ?
    ORDER BY o.name, c.id
";
$stmt = $conn->prepare($query);
$stmt->execute([$cat['id']]);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$currOpt = "";
foreach($rows as $r) {
    if($r['name'] !== $currOpt) {
        echo "\n[Option: {$r['name']}]\n";
        $currOpt = $r['name'];
    }
    echo "  - {$r['c_name']}: {$r['value']}\n";
}
?>
