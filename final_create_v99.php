<?php
include_once 'backend/config/database.php';

try {
    echo "TIME: " . date('Y-m-d H:i:s') . "\n";
    $conn->exec("DROP TABLE IF EXISTS user_feedbacks");
    
    $sql = "CREATE TABLE user_feedbacks (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        user_id INT UNSIGNED NOT NULL,
        message TEXT NOT NULL,
        status ENUM('pending', 'read', 'done') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $conn->exec($sql);
    echo "SUCCESS: Table user_feedbacks created without FK.";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
