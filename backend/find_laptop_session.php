<?php
require_once 'config/database.php';
$stmt = $conn->query("SELECT id FROM decision_sessions WHERE category_id = 2 ORDER BY id DESC LIMIT 1");
$sessionId = $stmt->fetchColumn();
echo "Session ID for Laptop: " . ($sessionId ? $sessionId : "None") . "\n";
?>
