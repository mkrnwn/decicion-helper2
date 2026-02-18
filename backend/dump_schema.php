<?php
// backend/dump_schema.php
require_once 'config/database.php'; // Adjust path if necessary, if database.php exists here. 
// Wait, I saw backend/config/database.php in previous step.

$host = "localhost";
$db_name = "decision_helper_db";
$username = "root";
$password = "";

header("Content-Type: text/plain");

try {
    $conn = new PDO("mysql:host=" . $host . ";dbname=" . $db_name, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $tables = ['categories', 'criteria', 'options'];
    
    foreach ($tables as $table) {
        echo "--- STRUCTURE FOR: $table ---\n";
        try {
            $stmt = $conn->query("SHOW CREATE TABLE `$table`");
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            echo $result['Create Table'] . ";\n\n";
        } catch (PDOException $e) {
            echo "Table '$table' not found or error: " . $e->getMessage() . "\n\n";
        }
    }

} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>
