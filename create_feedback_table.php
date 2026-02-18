<?php
include_once 'backend/config/database.php';

try {
    $conn->exec("DROP TABLE IF EXISTS user_reports");
    
    $sql = "CREATE TABLE user_reports (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        user_id INT UNSIGNED NOT NULL,
        message TEXT NOT NULL,
        status ENUM('pending', 'read', 'done') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        CONSTRAINT fk_user_report FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $conn->exec($sql);
    echo "Table user_reports created successfully!";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
