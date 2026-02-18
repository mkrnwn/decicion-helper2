<?php
// backend/api/admin/upload_images.php
// API endpoint to upload multiple images for an option
include_once '../../config/database.php';

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

try {
    // Validate request method
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method');
    }
    
    // Get option_id
    $option_id = isset($_POST['option_id']) ? intval($_POST['option_id']) : 0;
    if ($option_id <= 0) {
        throw new Exception('Invalid option_id');
    }
    
    // Verify option exists
    $stmt = $conn->prepare("SELECT id FROM options WHERE id = ?");
    $stmt->execute([$option_id]);
    if (!$stmt->fetch()) {
        throw new Exception('Option not found');
    }
    
    // Configuration
    $uploadDir = '../../uploads/products/' . date('Y') . '/' . date('m') . '/';
    $maxFileSize = 5 * 1024 * 1024; // 5MB
    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    
    // Create upload directory if not exists
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $uploaded = [];
    $errors = [];
    
    // Process file uploads
    if (isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
        $fileCount = count($_FILES['images']['name']);
        
        for ($i = 0; $i < $fileCount; $i++) {
            $fileName = $_FILES['images']['name'][$i];
            $fileTmpName = $_FILES['images']['tmp_name'][$i];
            $fileSize = $_FILES['images']['size'][$i];
            $fileError = $_FILES['images']['error'][$i];
            $fileType = $_FILES['images']['type'][$i];
            
            // Check for upload errors
            if ($fileError !== UPLOAD_ERR_OK) {
                $errors[] = "Error uploading {$fileName}: Upload error code {$fileError}";
                continue;
            }
            
            // Validate file size
            if ($fileSize > $maxFileSize) {
                $errors[] = "{$fileName}: File too large (max 5MB)";
                continue;
            }
            
            // Get file extension
            $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            
            // Validate extension
            if (!in_array($fileExt, $allowedExtensions)) {
                $errors[] = "{$fileName}: Invalid file type. Allowed: jpg, png, webp, gif";
                continue;
            }
            
            // Validate MIME type
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = finfo_file($finfo, $fileTmpName);
            finfo_close($finfo);
            
            if (!in_array($mimeType, $allowedTypes)) {
                $errors[] = "{$fileName}: Invalid MIME type";
                continue;
            }
            
            // Generate unique filename
            $uniqueId = uniqid('img_', true);
            $newFileName = $uniqueId . '.' . $fileExt;
            $destination = $uploadDir . $newFileName;
            
            error_log("Attempting to move file from {$fileTmpName} to {$destination}");
            
            // Move uploaded file
            if (move_uploaded_file($fileTmpName, $destination)) {
                error_log("File moved successfully: {$destination}");
                // Get relative path for database
                // Correct path for localhost/dcchlp/
                $relativePath = '/dcchlp/backend/uploads/products/' . date('Y') . '/' . date('m') . '/' . $newFileName;
                
                // Insert into database
                $insertStmt = $conn->prepare("
                    INSERT INTO option_images (option_id, image_url, file_size, file_type, storage_type, is_primary) 
                    VALUES (?, ?, ?, ?, 'local', 0)
                ");
                $result = $insertStmt->execute([$option_id, $relativePath, $fileSize, $mimeType]);
                
                if ($result) {
                    $uploaded[] = [
                        'id' => $conn->lastInsertId(),
                        'option_id' => $option_id,
                        'image_url' => $relativePath,
                        'file_size' => $fileSize,
                        'file_type' => $mimeType,
                        'storage_type' => 'local',
                        'is_primary' => 0
                    ];
                } else {
                    $errors[] = "{$fileName}: Failed to save to database record";
                    error_log("Database error: " . print_r($insertStmt->errorInfo(), true));
                }
            } else {
                $error_msg = error_get_last()['message'] ?? 'Unknown error';
                $errors[] = "{$fileName}: Failed to move uploaded file. Detail: {$error_msg}";
                error_log("Failed to move file. Destination: {$destination}. Error: {$error_msg}");
            }
        }
    }
    
    // Process URL uploads
    if (isset($_POST['image_urls']) && is_array($_POST['image_urls'])) {
        foreach ($_POST['image_urls'] as $url) {
            $url = trim($url);
            
            // Validate URL
            if (!filter_var($url, FILTER_VALIDATE_URL)) {
                $errors[] = "Invalid URL: {$url}";
                continue;
            }
            
            // Check if URL points to an image
            $urlExt = strtolower(pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION));
            if (!in_array($urlExt, $allowedExtensions)) {
                $errors[] = "URL does not point to a valid image: {$url}";
                continue;
            }
            
            // Insert into database
            $insertStmt = $conn->prepare("
                INSERT INTO option_images (option_id, image_url, storage_type, is_primary) 
                VALUES (?, ?, 'url', 0)
            ");
            $insertStmt->execute([$option_id, $url]);
            
            $uploaded[] = [
                'id' => $conn->lastInsertId(),
                'option_id' => $option_id,
                'image_url' => $url,
                'storage_type' => 'url',
                'is_primary' => 0
            ];
        }
    }
    
    // Set primary image if specified
    if (isset($_POST['set_primary']) && count($uploaded) > 0) {
        $primaryIndex = intval($_POST['set_primary']);
        if (isset($uploaded[$primaryIndex])) {
            $primaryImageId = $uploaded[$primaryIndex]['id'];
            
            // Unset all primary flags for this option
            $conn->prepare("UPDATE option_images SET is_primary = 0 WHERE option_id = ?")->execute([$option_id]);
            
            // Set new primary
            $conn->prepare("UPDATE option_images SET is_primary = 1 WHERE id = ?")->execute([$primaryImageId]);
            
            $uploaded[$primaryIndex]['is_primary'] = 1;
        }
    }
    
    // Response
    $response = [
        'success' => true,
        'uploaded' => $uploaded,
        'errors' => $errors,
        'message' => count($uploaded) . ' image(s) uploaded successfully'
    ];
    
    if (count($errors) > 0) {
        $response['message'] .= ', ' . count($errors) . ' error(s)';
    }
    
    echo json_encode($response, JSON_PRETTY_PRINT);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
