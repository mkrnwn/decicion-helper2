<?php
// backend/check_analytics_schema.php
require_once 'config/database.php';

$tables = ['decision_sessions', 'session_results', 'options', 'categories'];

foreach ($tables as $table) {
    echo "--- $table ---\n";
    try {
        $stmt = $conn->query("DESCRIBE $table");
        $cols = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach($cols as $c) {
            echo $c['Field'] . " (" . $c['Type'] . ")\n";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }
    echo "\n";
}
?>
