<?php
// backend/test_all_endpoints.php
// Script untuk test semua API endpoint
echo "<h1>Testing All API Endpoints</h1>";
echo "<style>body{font-family:Arial;padding:20px;} .success{color:green;} .error{color:red;} pre{background:#f5f5f5;padding:10px;border-radius:4px;}</style>";

$baseUrl = "http://localhost/dcchlp/backend/api/";

$endpoints = [
    "get_categories.php",
    "admin/stats.php",
    "admin/get_category_stats.php",
    "admin/get_options_by_category.php?category_id=0&page=1&limit=10"
];

foreach ($endpoints as $endpoint) {
    echo "<h2>Testing: $endpoint</h2>";
    
    $url = $baseUrl . $endpoint;
    echo "<p><strong>URL:</strong> <a href='$url' target='_blank'>$url</a></p>";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HEADER, false);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($error) {
        echo "<p class='error'>❌ CURL Error: $error</p>";
    } else {
        if ($httpCode == 200) {
            echo "<p class='success'>✅ HTTP $httpCode - OK</p>";
            echo "<pre>" . htmlspecialchars(substr($response, 0, 500)) . (strlen($response) > 500 ? "..." : "") . "</pre>";
        } else {
            echo "<p class='error'>❌ HTTP $httpCode - Error</p>";
            echo "<pre>" . htmlspecialchars($response) . "</pre>";
        }
    }
    
    echo "<hr>";
}

echo "<h2>Database Check</h2>";
$host = "localhost";
$db_name = "decision_helper_db";
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=" . $host . ";dbname=" . $db_name, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $stmt = $conn->query("SELECT COUNT(*) as total FROM options");
    $total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    echo "<p class='success'>✅ Database connected. Total options: $total</p>";
    
    $stmt = $conn->query("SELECT COUNT(*) as total FROM categories");
    $totalCat = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    echo "<p class='success'>✅ Total categories: $totalCat</p>";
    
} catch(PDOException $e) {
    echo "<p class='error'>❌ Database Error: " . $e->getMessage() . "</p>";
}
?>
