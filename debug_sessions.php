<?php
include_once 'backend/config/database.php';

try {
    $stmt = $conn->query("DESCRIBE decision_sessions");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<pre>";
    print_r($columns);
    echo "</pre>";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
