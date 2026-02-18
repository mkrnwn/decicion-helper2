<?php
// backend/get_criteria_structure.php
require_once 'config/database.php';

try {
    $categories = [1 => 'Smartphone', 2 => 'Laptop Kerja', 3 => 'Kost Mahasiswa'];
    
    foreach ($categories as $catId => $catName) {
        echo "=== CATEGORY: $catName (ID: $catId) ===\n";
        $stmt = $conn->prepare("SELECT id, name, data_type, is_benefit FROM criteria WHERE category_id = ? ORDER BY id");
        $stmt->execute([$catId]);
        $criteria = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($criteria as $crit) {
            echo "  - ID: " . $crit['id'] . " | " . $crit['name'] . " | Type: " . $crit['data_type'] . " | Benefit: " . $crit['is_benefit'] . "\n";
        }
        echo "\n";
    }

} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
