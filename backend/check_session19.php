<?php
require_once 'config/database.php';

echo "Checking Session 19 Data...\n\n";

// Check if session exists
$stmt = $conn->query("SELECT * FROM decision_sessions WHERE id = 19");
$session = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$session) {
    die("Session 19 not found!\n");
}
echo "Session 19 exists: Category ID = {$session['category_id']}, User ID = {$session['user_id']}\n\n";

// Check preferences
$stmt = $conn->query("SELECT COUNT(*) FROM session_preferences WHERE session_id = 19");
$prefCount = $stmt->fetchColumn();
echo "Session Preferences Count: $prefCount\n\n";

// Check options for category
$catId = $session['category_id'];
$stmt = $conn->query("SELECT COUNT(*) FROM options WHERE category_id = $catId AND is_active = 1");
$optCount = $stmt->fetchColumn();
echo "Active Options in Category: $optCount\n\n";

// Check option_values
$stmt = $conn->query("
    SELECT COUNT(DISTINCT o.id) as option_count
    FROM options o
    JOIN option_values ov ON o.id = ov.option_id
    WHERE o.category_id = $catId
");
$optWithValues = $stmt->fetchColumn();
echo "Options with values: $optWithValues\n";
?>
