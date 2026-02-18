<?php
// backend/get_data_for_seeding.php
require_once 'config/database.php';

try {
    echo "--- CATEGORIES ---\n";
    $stmt = $conn->query("SELECT id, name FROM categories");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($categories as $cat) {
        echo "ID: " . $cat['id'] . " - " . $cat['name'] . "\n";
    }

    echo "\n--- OPTIONS ---\n";
    $stmt = $conn->query("SELECT id, category_id, name FROM options");
    $options = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($options as $opt) {
        echo "ID: " . $opt['id'] . " | CatID: " . $opt['category_id'] . " | Name: " . $opt['name'] . "\n";
    }

} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
