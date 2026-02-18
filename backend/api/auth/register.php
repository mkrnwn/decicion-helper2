<?php
// backend/api/auth/register.php
include_once '../../config/database.php';

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->email) && !empty($data->password) && !empty($data->full_name)) {
    try {
        // Check if email exists
        $checkQuery = "SELECT id FROM users WHERE email = ?";
        $stmt_check = $conn->prepare($checkQuery);
        $stmt_check->execute([$data->email]);
        if($stmt_check->rowCount() > 0){
             http_response_code(400);
             echo json_encode(["message" => "Email already exists"]);
             exit();
        }

        // Insert User (Default role: user)
        $query = "INSERT INTO users (email, password_hash, full_name, role) VALUES (?, ?, ?, 'user')";
        $stmt = $conn->prepare($query);
        
        // In production: password_hash($data->password, PASSWORD_BCRYPT)
        $stmt->execute([$data->email, $data->password, $data->full_name]);

        echo json_encode(["status" => "success", "message" => "User registered successfully"]);

    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(["error" => $e->getMessage()]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "Incomplete data"]);
}
?>
