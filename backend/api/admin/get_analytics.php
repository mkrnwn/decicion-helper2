<?php
// backend/api/admin/get_analytics.php
include_once '../../config/database.php';

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");

try {
    $response = [];

    // 1. Jumlah Opsi per Kategori
    $query1 = "
        SELECT c.name as category_name, COUNT(o.id) as total_options
        FROM categories c
        LEFT JOIN options o ON c.id = o.category_id AND o.is_active = 1
        GROUP BY c.id, c.name
        ORDER BY total_options DESC
    ";
    $stmt1 = $conn->prepare($query1);
    $stmt1->execute();
    $response['options_per_category'] = $stmt1->fetchAll(PDO::FETCH_ASSOC);

    // 2. Top 5 Active Users with more detail
    $query2 = "
        SELECT 
            u.full_name as user_name, 
            u.email as user_email,
            COUNT(ds.id) as total_sessions, 
            MAX(ds.created_at) as last_active,
            (SELECT c.name FROM decision_sessions ds2 
             JOIN categories c ON ds2.category_id = c.id 
             WHERE ds2.user_id = u.id 
             GROUP BY ds2.category_id 
             ORDER BY COUNT(ds2.id) DESC LIMIT 1) as fav_category
        FROM users u
        JOIN decision_sessions ds ON u.id = ds.user_id
        GROUP BY u.id, u.full_name, u.email
        ORDER BY total_sessions DESC
        LIMIT 5
    ";
    $stmt2 = $conn->prepare($query2);
    $stmt2->execute();
    $response['top_active_users'] = $stmt2->fetchAll(PDO::FETCH_ASSOC);

    // 3. Total Keputusan User per Kategori (Sessions per category)
    $query3 = "
        SELECT c.name as category_name, COUNT(ds.id) as total_sessions
        FROM categories c
        LEFT JOIN decision_sessions ds ON c.id = ds.category_id
        GROUP BY c.id, c.name
        ORDER BY total_sessions DESC
    ";
    $stmt3 = $conn->prepare($query3);
    $stmt3->execute();
    $response['decisions_per_category'] = $stmt3->fetchAll(PDO::FETCH_ASSOC);

    // Summary Stats
    $stmtUser = $conn->query("SELECT COUNT(*) as total FROM users");
    $response['total_users'] = $stmtUser->fetch(PDO::FETCH_ASSOC)['total'];

    $stmtSession = $conn->query("SELECT COUNT(*) as total FROM decision_sessions");
    $response['total_sessions'] = $stmtSession->fetch(PDO::FETCH_ASSOC)['total'];

    echo json_encode([
        "success" => true,
        "data" => $response
    ], JSON_PRETTY_PRINT);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "error" => $e->getMessage()
    ]);
}
?>
