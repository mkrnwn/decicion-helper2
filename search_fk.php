<?php
include_once 'backend/config/database.php';

try {
    $stmt = $conn->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    foreach ($tables as $table) {
        $stmt2 = $conn->query("SHOW CREATE TABLE `$table`");
        $res = $stmt2->fetch(PDO::FETCH_ASSOC);
        if (strpos($res['Create Table'], 'fk_user_feedback') !== false) {
            echo "Found in table: $table\n";
        }
    }
    echo "Search complete.";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
