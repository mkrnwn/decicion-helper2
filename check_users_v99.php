<?php
include_once 'backend/config/database.php';

try {
    echo "TIME: " . date('Y-m-d H:i:s') . "\n";
    echo "DB: " . $conn->query("SELECT DATABASE()")->fetchColumn() . "\n";
    $stmt = $conn->query("SHOW CREATE TABLE users");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<pre>";
    echo "=== TABLE: users ===\n";
    print_r($result['Create Table']);
    echo "</pre>";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
