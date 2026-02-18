<?php
// backend/update_db.php
$host = "localhost";
$db_name = "decision_helper_db";
$username = "root";
$password = "";

try {
    echo "Connecting to database...\n";
    $conn = new PDO("mysql:host=" . $host . ";dbname=" . $db_name, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Checking for 'role' column in users table...\n";
    
    // Check if column exists
    $stmt = $conn->query("SHOW COLUMNS FROM users LIKE 'role'");
    if ($stmt->rowCount() == 0) {
        echo "Column 'role' not found. Adding it...\n";
        $sql = "ALTER TABLE `users` ADD COLUMN `role` ENUM('admin', 'user') NOT NULL DEFAULT 'user' AFTER `password_hash`";
        $conn->exec($sql);
        echo "Column 'role' added successfully.\n";
    } else {
        echo "Column 'role' already exists.\n";
    }

    echo "Updating Admin User (ID 1)...\n";
    $sql = "UPDATE `users` SET `role` = 'admin' WHERE `id` = 1";
    $conn->exec($sql);
    
    // Ensure admin user exists if ID 1 was deleted
    $sql = "INSERT IGNORE INTO `users` (`id`, `email`, `password_hash`, `full_name`, `role`) VALUES (999, 'admin@decisionhelper.com', 'admin123', 'Super Admin', 'admin')";
    $conn->exec($sql);

    echo "Database update complete.\n";

} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
