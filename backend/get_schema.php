<?php
// backend/get_schema.php
$host = "localhost";
$db_name = "decision_helper_db";
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=" . $host . ";dbname=" . $db_name, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $tables = ['categories', 'criteria', 'options', 'option_values', 'option_images'];
    
    $output = "";
    foreach ($tables as $table) {
        $output .= "=== TABLE: $table ===\n";
        try {
            $stmt = $conn->query("SHOW CREATE TABLE `$table`");
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $output .= $result['Create Table'] . ";\n\n";
        } catch (PDOException $e) {
            $output .= "Error fetching table '$table': " . $e->getMessage() . "\n\n";
        }
    }
    file_put_contents('schema_dump_final.txt', $output);
    echo "Schema dumped to schema_dump_final.txt";

} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>
