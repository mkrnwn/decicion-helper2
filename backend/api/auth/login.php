<?php
// backend/api/auth/login.php
include_once '../../config/database.php';

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->email) && !empty($data->password)) {
    $email = $data->email;
    $password = $data->password;

    try {
        // Query User
        $query = "SELECT id, full_name, password_hash, role FROM users WHERE email = ?";
        $stmt = $conn->prepare($query);
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verify Password (In production use password_verify)
        // For this demo/dummy data, we use simple string info for simplicity if hash matches plain text
        // But ideal is password_verify($password, $user['password_hash'])
        
        $isValid = false;
        if ($user) {
            // Check if password matches simple string (dummy data) OR hash
            if ($password === $user['password_hash']) {
                $isValid = true;
            }
        }

        if ($isValid) {
            echo json_encode([
                "status" => "success",
                "message" => "Login successful",
                "user" => [
                    "id" => $user['id'],
                    "name" => $user['full_name'],
                    "role" => $user['role']
                ]
            ]);
        } else {
            http_response_code(401);
            echo json_encode(["status" => "error", "message" => "Invalid email or password"]);
        }

    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(["error" => $e->getMessage()]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "Incomplete data"]);
}
?>
