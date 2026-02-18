<?php
// backend/test_env.php
header('Content-Type: text/plain');

echo "Checking environment for image upload...\n\n";

// Check fileinfo extension
echo "1. Checking fileinfo extension...\n";
if (extension_loaded('fileinfo')) {
    echo "[OK] fileinfo extension is loaded.\n";
} else {
    echo "[ERROR] fileinfo extension is NOT loaded.\n";
}

// Check uploads directory
$year = date('Y');
$month = date('m');
$uploadDir = __DIR__ . '/uploads/products/' . $year . '/' . $month . '/';

echo "\n2. Checking upload directory: $uploadDir\n";

if (!file_exists($uploadDir)) {
    echo "Directory does not exist. Attempting to create...\n";
    if (mkdir($uploadDir, 0755, true)) {
        echo "[OK] Directory created successfully.\n";
    } else {
        echo "[ERROR] Failed to create directory. Check permissions.\n";
        $lastError = error_get_last();
        echo "Error details: " . ($lastError['message'] ?? 'Unknown') . "\n";
    }
} else {
    echo "[OK] Directory exists.\n";
    if (is_writable($uploadDir)) {
        echo "[OK] Directory is writable.\n";
    } else {
        echo "[ERROR] Directory is NOT writable.\n";
    }
}

// Check Database Schema
echo "\n3. Checking database schema for 'option_images'...\n";
require_once __DIR__ . '/config/database.php';

try {
    $stmt = $conn->query("DESCRIBE option_images");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "Table 'option_images' exists. Columns:\n";
    foreach ($columns as $col) {
        echo "- " . $col['Field'] . " (" . $col['Type'] . ")\n";
    }
} catch (PDOException $e) {
    echo "[ERROR] Database error: " . $e->getMessage() . "\n";
}
?>
