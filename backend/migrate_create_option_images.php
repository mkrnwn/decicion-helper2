<?php
// backend/migrate_create_option_images.php
require_once 'config/database.php';

echo "=== Creating option_images Table ===\n";

try {
    // Check if table already exists
    $stmt = $conn->query("SHOW TABLES LIKE 'option_images'");
    if ($stmt->rowCount() > 0) {
        echo "Table 'option_images' already exists. Skipping creation.\n";
    } else {
        echo "Creating table 'option_images'... ";
        
        $sql = "
        CREATE TABLE `option_images` (
          `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
          `option_id` INT UNSIGNED NOT NULL,
          `image_url` VARCHAR(255) NOT NULL COMMENT 'Path or URL to the image file',
          `image_order` TINYINT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Display order for images (0 = primary)',
          `alt_text` VARCHAR(255) NULL COMMENT 'Alternative text for accessibility',
          `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
          PRIMARY KEY (`id`),
          INDEX `idx_option_id` (`option_id`),
          INDEX `idx_option_order` (`option_id`, `image_order`),
          CONSTRAINT `fk_option_images_options` 
            FOREIGN KEY (`option_id`) 
            REFERENCES `options` (`id`) 
            ON DELETE CASCADE 
            ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        COMMENT='Stores multiple images for each option (smartphone, laptop, kost)'
        ";
        
        $conn->exec($sql);
        echo "DONE.\n";
    }

    echo "\n=== Table Creation Complete ===\n";

} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
