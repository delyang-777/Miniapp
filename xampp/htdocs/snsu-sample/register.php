<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Content-Type: application/json; charset=UTF-8");

// Handle preflight (OPTIONS)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200); // OK for preflight
    exit();
}

require 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data = json_decode(file_get_contents("php://input"));

    if (!empty($data->full_name) && !empty($data->email) && !empty($data->password)) {
        // Check if email exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$data->email]);
        if ($stmt->rowCount() > 0) {
            http_response_code(400); // Bad Request
            echo json_encode([
                "success" => false,
                "message" => "Email already registered"
            ]);
            exit;
        }

        // Hash password
        $hashed_password = password_hash($data->password, PASSWORD_DEFAULT);

        // Insert user into database
        $stmt = $conn->prepare("INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)");
        if ($stmt->execute([$data->full_name, $data->email, $hashed_password])) {
            http_response_code(200); // OK
            echo json_encode([
                "success" => true,
                "message" => "Registration successful"
            ]);
        } else {
            http_response_code(500); // Internal Server Error
            echo json_encode([
                "success" => false,
                "message" => "Registration failed"
            ]);
        }
    } else {
        http_response_code(400); // Bad Request
        echo json_encode([
            "success" => false,
            "message" => "All fields are required"
        ]);
    }
}
?>
