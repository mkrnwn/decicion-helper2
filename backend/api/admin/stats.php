<?php
// backend/api/admin/stats.php
include_once '../../config/database.php';

try {
    // Stat 1: Total Users
    $stmt = $conn->query("SELECT COUNT(*) as total FROM users");
    $totalUsers = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    // Stat 2: Total Sessions
    $stmt = $conn->query("SELECT COUNT(*) as total FROM decision_sessions");
    $totalSessions = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    // Stat 3: Popular Category
    $query = "
        SELECT c.name, COUNT(ds.id) as usage_count 
        FROM decision_sessions ds 
        JOIN categories c ON ds.category_id = c.id 
        GROUP BY c.id 
        ORDER BY usage_count DESC 
        LIMIT 1
    ";
    $stmt = $conn->query($query);
    $popular = $stmt->fetch(PDO::FETCH_ASSOC);

    echo json_encode([
        "users" => $totalUsers,
        "sessions" => $totalSessions,
        "popular_category" => $popular ? $popular['name'] : '-'
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => $e->getMessage()]);
}
?>
