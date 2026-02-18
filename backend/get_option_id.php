<?php
require_once 'config/database.php';
$stmt = $conn->query("SELECT option_id FROM session_results WHERE session_id = 12 LIMIT 1");
echo "Option ID: " . $stmt->fetchColumn() . "\n";
?>
