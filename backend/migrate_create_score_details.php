<?php
// backend/migrate_create_score_details.php
require_once 'config/database.php';

try {
    $sql = "CREATE TABLE IF NOT EXISTS session_score_details (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        session_id INT UNSIGNED NOT NULL,
        option_id INT UNSIGNED NOT NULL,
        criteria_id INT UNSIGNED NOT NULL,
        score DECIMAL(10,4) NOT NULL,
        raw_value VARCHAR(255) NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (session_id) REFERENCES decision_sessions(id) ON DELETE CASCADE,
        FOREIGN KEY (option_id) REFERENCES options(id) ON DELETE CASCADE,
        FOREIGN KEY (criteria_id) REFERENCES criteria(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

    $conn->exec($sql);
    echo "Table session_score_details created successfully.\n";

} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
