<?php
include_once 'backend/config/database.php';

try {
    $stmt = $conn->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    foreach ($tables as $table) {
        $stmt2 = $conn->query("SHOW CREATE TABLE `$table`");
        $res = $stmt2->fetch(PDO::FETCH_ASSOC);
        echo "=== TABLE: $table ===\n";
        echo $res['Create Table'] . "\n\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
