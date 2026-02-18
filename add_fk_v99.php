<?php
include_once 'backend/config/database.php';

try {
    $conn->exec("ALTER TABLE user_feedbacks ADD CONSTRAINT fk_user_feedback FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE");
    echo "SUCCESS: Foreign key added to user_feedbacks.";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
