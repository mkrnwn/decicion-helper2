<?php
// backend/api/admin/test_finfo.php
header("Content-Type: text/plain");
if (function_exists('finfo_open')) {
    echo "finfo_open is available\n";
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    echo "finfo_open() returned: " . (get_class($finfo) ?: 'resource') . "\n";
    finfo_close($finfo);
} else {
    echo "finfo_open is NOT available\n";
}

$uploadDir = '../../uploads/products/' . date('Y') . '/' . date('m') . '/';
echo "Upload dir: $uploadDir\n";
if (!file_exists($uploadDir)) {
    echo "Creating directory...\n";
    mkdir($uploadDir, 0755, true);
}

if (is_writable($uploadDir)) {
    echo "Upload directory is WRITABLE\n";
} else {
    echo "Upload directory is NOT WRITABLE\n";
    echo "Current permissions: " . substr(sprintf('%o', fileperms($uploadDir)), -4) . "\n";
}

phpinfo();
?>
