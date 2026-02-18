<?php
// backend/fix_image_paths.php
require_once 'config/database.php';

echo "=== Fixing Image Paths ===\n";

try {
    // 1. Get all images with /backend/ prefix but NOT /dcchlp/backend/
    $stmt = $conn->query("SELECT id, image_url FROM option_images WHERE image_url LIKE '/backend/%' AND image_url NOT LIKE '/dcchlp/backend/%'");
    $images = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Found " . count($images) . " images to fix.\n";
    
    $updateStmt = $conn->prepare("UPDATE option_images SET image_url = ? WHERE id = ?");
    
    foreach ($images as $img) {
        $newUrl = '/dcchlp' . $img['image_url'];
        $updateStmt->execute([$newUrl, $img['id']]);
        echo "Fixed ID {$img['id']}: {$img['image_url']} -> {$newUrl}\n";
    }
    
    echo "=== Fix Complete ===\n";

} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
