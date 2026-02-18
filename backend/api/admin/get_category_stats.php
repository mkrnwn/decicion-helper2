<?php
// backend/api/admin/get_category_stats.php
// API endpoint to get statistics for each category
include_once '../../config/database.php';

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");

try {
    $query = "
        SELECT 
            c.id,
            c.name,
            c.description,
            COUNT(o.id) as total_options,
            COUNT(DISTINCT oi.id) as total_images
        FROM categories c
        LEFT JOIN options o ON c.id = o.category_id
        LEFT JOIN option_images oi ON o.id = oi.option_id
        GROUP BY c.id, c.name, c.description
        ORDER BY c.id ASC
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->execute();
    
    $stats = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Calculate totals
    $totalOptions = 0;
    $totalImages = 0;
    foreach ($stats as $stat) {
        $totalOptions += $stat['total_options'];
        $totalImages += $stat['total_images'];
    }
    
    $response = [
        "success" => true,
        "categories" => $stats,
        "totals" => [
            "total_categories" => count($stats),
            "total_options" => $totalOptions,
            "total_images" => $totalImages
        ]
    ];
    
    echo json_encode($response, JSON_PRETTY_PRINT);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "error" => $e->getMessage()
    ]);
}
?>
