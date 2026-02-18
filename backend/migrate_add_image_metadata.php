<?php
// backend/migrate_add_image_metadata.php
require_once 'config/database.php';

echo "=== Adding Metadata Columns to option_images ===\n";

try {
    // 1. Add file_size
    try {
        $conn->exec("ALTER TABLE option_images ADD COLUMN file_size BIGINT UNSIGNED NULL AFTER image_url");
        echo "[OK] Added file_size column\n";
    } catch (PDOException $e) {
        if (strpos($e->getMessage(), 'Duplicate column') !== false) {
            echo "[SKIP] file_size column already exists\n";
        } else {
            throw $e;
        }
    }

    // 2. Add file_type
    try {
        $conn->exec("ALTER TABLE option_images ADD COLUMN file_type VARCHAR(50) NULL AFTER file_size");
        echo "[OK] Added file_type column\n";
    } catch (PDOException $e) {
        if (strpos($e->getMessage(), 'Duplicate column') !== false) {
            echo "[SKIP] file_type column already exists\n";
        } else {
            throw $e;
        }
    }

    // 3. Add storage_type
    try {
        $conn->exec("ALTER TABLE option_images ADD COLUMN storage_type ENUM('local', 'url') NOT NULL DEFAULT 'local' AFTER file_type");
        echo "[OK] Added storage_type column\n";
    } catch (PDOException $e) {
        if (strpos($e->getMessage(), 'Duplicate column') !== false) {
            echo "[SKIP] storage_type column already exists\n";
        } else {
            throw $e;
        }
    }

    // 4. Add is_primary
    try {
        $conn->exec("ALTER TABLE option_images ADD COLUMN is_primary TINYINT(1) NOT NULL DEFAULT 0 AFTER storage_type");
        echo "[OK] Added is_primary column\n";
    } catch (PDOException $e) {
        if (strpos($e->getMessage(), 'Duplicate column') !== false) {
            echo "[SKIP] is_primary column already exists\n";
        } else {
            throw $e;
        }
    }

    // 5. Add index on is_primary
    try {
        $conn->exec("CREATE INDEX idx_is_primary ON option_images(is_primary)");
        echo "[OK] Added index on is_primary\n";
    } catch (PDOException $e) {
        if (strpos($e->getMessage(), 'Duplicate key') !== false || strpos($e->getMessage(), 'already exists') !== false) {
            echo "[SKIP] Index on is_primary already exists\n";
        } else {
            // Index creation might fail if it already exists with a different name on some versions, mostly safe to ignore or log
             echo "[INFO] Index creation message: " . $e->getMessage() . "\n";
        }
    }
    
    // 6. Check if image_url in options table exists and migrate data if needed (Optional step for future, right now just schema)
    
    echo "\n=== Migration Complete ===\n";
    
    // Verify columns
    $stmt = $conn->query("DESCRIBE option_images");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "Current columns: " . implode(", ", $columns) . "\n";

} catch(PDOException $e) {
    echo "\n[CRITICAL ERROR] Migration failed: " . $e->getMessage() . "\n";
    exit(1);
}
?>
