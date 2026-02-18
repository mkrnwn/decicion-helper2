<?php
// backend/migrate.php
// Script ini bertujuan untuk memperbaiki struktur database secara otomatis via browser.
$host = "localhost";
$db_name = "decision_helper_db";
$username = "root";
$password = "";

header("Content-Type: text/plain");

try {
    echo "1. Connecting to database... ";
    $conn = new PDO("mysql:host=" . $host . ";dbname=" . $db_name, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "OK.\n";

    echo "2. Checking for 'role' column in users table... ";
    $stmt = $conn->query("SHOW COLUMNS FROM users LIKE 'role'");
    if ($stmt->rowCount() == 0) {
        $sql = "ALTER TABLE `users` ADD COLUMN `role` ENUM('admin', 'user') NOT NULL DEFAULT 'user' AFTER `password_hash`";
        $conn->exec($sql);
        echo "ADDED.\n";
    } else {
        echo "EXISTS.\n";
    }

    echo "3. Updating Admin User (ID 1)... ";
    // Update user pertama jadi admin
    $sql = "UPDATE `users` SET `role` = 'admin' WHERE `id` = 1";
    $conn->exec($sql);
    echo "OK.\n";
    
    echo "4. Ensuring Admin Account (admin@decisionhelper.com)... ";
    // Insert dummy admin jika belum ada
    $sql = "INSERT IGNORE INTO `users` (`id`, `email`, `password_hash`, `full_name`, `role`) VALUES (999, 'admin@decisionhelper.com', 'admin123', 'Super Admin', 'admin')";
    $conn->exec($sql);
    echo "OK.\n";

    echo "\nSUCCESS! Database has been fixed. Silakan coba login lagi.";

} catch(PDOException $e) {
    echo "\nERROR: " . $e->getMessage();
    echo "\nPastikan MySQL sudah berjalan di Laragon.";
}
?>
