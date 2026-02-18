<?php
include_once 'backend/config/database.php';

try {
    $stmt = $conn->query("SELECT id, email, role FROM users LIMIT 10");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<pre>";
    print_r($rows);
    echo "</pre>";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
