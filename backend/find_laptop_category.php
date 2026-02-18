<?php
require_once 'config/database.php';
$stmt = $conn->query("SELECT id, name FROM categories");
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
print_r($results);
?>
