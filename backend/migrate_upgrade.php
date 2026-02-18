<?php
// backend/migrate_upgrade.php
require_once 'config/database.php';

echo "=== Starting Database Upgrade ===\n";

try {
    // 1. Add columns to 'options' table
    $columns = [
        'brand' => "VARCHAR(100) NULL AFTER `name`",
        'short_description' => "VARCHAR(255) NULL AFTER `brand`",
        'specifications' => "TEXT NULL AFTER `description`",
        'image_url' => "VARCHAR(255) NULL AFTER `specifications`"
    ];

    foreach ($columns as $colName => $colDef) {
        // Check if column exists
        $stmt = $conn->query("SHOW COLUMNS FROM `options` LIKE '$colName'");
        if ($stmt->rowCount() == 0) {
            echo "Adding column '$colName' to options table... ";
            try {
                $sql = "ALTER TABLE `options` ADD COLUMN `$colName` $colDef";
                $conn->exec($sql);
                echo "DONE.\n";
            } catch (PDOException $e) {
                echo "FAILED: " . $e->getMessage() . "\n";
            }
        } else {
            echo "Column '$colName' already exists. Skipping.\n";
        }
    }

    echo "\n=== Upgrade Complete ===\n";

} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
