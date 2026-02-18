<?php
require_once 'config/database.php';
try {
    $stmt = $conn->query("DESCRIBE users");
    $cols = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach($cols as $c) {
        echo $c['Field'] . " (" . $c['Type'] . ")\n";
    }
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
