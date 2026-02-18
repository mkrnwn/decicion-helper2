<?php
require_once 'config/database.php';
$stmt = $conn->query("SELECT COUNT(*) FROM session_score_details WHERE session_id = 12");
echo "Count: " . $stmt->fetchColumn() . "\n";
?>
