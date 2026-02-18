<?php
include_once 'config/database.php';

header("Content-Type: text/plain");

// 1. Get Categories
$stmt = $conn->query("SELECT * FROM categories");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "=== CATEGORIES ===\n";
foreach($categories as $cat) {
    echo "[{$cat['id']}] {$cat['name']}\n";
}
echo "\n";

// 2. Check Option Values for a sample category (likely Laptop or Handphone if they exist)
// Let's grab the first non-Kost category
$targetCatId = null;
foreach($categories as $cat) {
    if (stripos($cat['name'], 'Laptop') !== false || stripos($cat['name'], 'Handphone') !== false) {
        $targetCatId = $cat['id'];
        break;
    }
}

if (!$targetCatId) $targetCatId = $categories[0]['id']; // Fallback

echo "=== CHECKING DATA FOR CATEGORY ID: $targetCatId ===\n";

$query = "
    SELECT 
        o.id as option_id, 
        o.name as option_name, 
        c.name as criteria_name, 
        ov.value as raw_value,
        CAST(ov.value AS DECIMAL(10,2)) as casted_value
    FROM options o
    JOIN option_values ov ON o.id = ov.option_id
    JOIN criteria c ON ov.criteria_id = c.id
    WHERE o.category_id = ?
    LIMIT 20
";

$stmt = $conn->prepare($query);
$stmt->execute([$targetCatId]);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach($rows as $r) {
    echo "Option: {$r['option_name']} | Criteria: {$r['criteria_name']} | Raw: '{$r['raw_value']}' | Casted: {$r['casted_value']}\n";
}
?>
