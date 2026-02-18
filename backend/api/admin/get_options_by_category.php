<?php
// backend/api/admin/get_options_by_category.php
// API endpoint to get options filtered by category with pagination
include_once '../../config/database.php';

// Set headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");

try {
    // Get parameters
    $category_id = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;
    $search = isset($_GET['search']) ? $_GET['search'] : '';
    $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
    $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 10;
    
    // Validate
    if ($page < 1) $page = 1;
    if ($limit < 1 || $limit > 100) $limit = 10;
    
    $offset = ($page - 1) * $limit;
    
    // Build SQL query components
    $where = ["o.is_active = 1"];
    $params = [];

    if ($category_id > 0) {
        $where[] = "o.category_id = ?";
        $params[] = $category_id;
    }

    if (!empty($search)) {
        $where[] = "(o.name LIKE ? OR o.brand LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }

    $whereClause = implode(" AND ", $where);

    // Get total count
    $countQuery = "SELECT COUNT(*) as total FROM options o WHERE $whereClause";
    $countStmt = $conn->prepare($countQuery);
    $countStmt->execute($params);
    $totalCount = $countStmt->fetch(PDO::FETCH_ASSOC)['total'];

    // Get options
    $query = "
        SELECT 
            o.id,
            o.category_id,
            o.name,
            o.brand,
            o.short_description,
            o.description,
            o.specifications,
            COALESCE(img.image_url, o.image_url) as image_url,
            COALESCE(img.image_url, o.image_url) as primary_image,
            o.created_at,
            c.name as category_name
        FROM options o
        LEFT JOIN categories c ON o.category_id = c.id
        LEFT JOIN option_images img ON o.id = img.option_id AND img.is_primary = 1
        WHERE $whereClause
        ORDER BY o.id DESC
        LIMIT {$limit} OFFSET {$offset}
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->execute($params);
    
    $options = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Calculate pagination metadata
    $totalPages = ceil($totalCount / $limit);
    
    // Build response
    $response = [
        "success" => true,
        "data" => $options,
        "pagination" => [
            "current_page" => $page,
            "per_page" => $limit,
            "total_items" => intval($totalCount),
            "total_pages" => $totalPages,
            "has_next" => $page < $totalPages,
            "has_prev" => $page > 1
        ],
        "filter" => [
            "category_id" => $category_id,
            "category_name" => $category_id > 0 ? ($options[0]['category_name'] ?? null) : "All Categories"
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
