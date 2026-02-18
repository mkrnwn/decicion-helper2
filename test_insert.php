<?php
include_once 'backend/config/database.php';

try {
    $user_id = 1; // Demouser
    $message = "Test message from debug script";
    $query = "INSERT INTO user_feedbacks (user_id, message) VALUES (?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->execute([$user_id, $message]);
    echo "SUCCESS: Inserted test message. ID: " . $conn->lastInsertId();
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
