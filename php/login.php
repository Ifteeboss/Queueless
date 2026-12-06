<?php

require_once "db.php";

header("Content-Type: application/json");
session_start();

$input = json_decode(file_get_contents("php://input"), true);
$identifier = trim($input["identifier"] ?? "");
$password = $input["password"] ?? "";

if ($identifier === "" || $password === "") {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Please enter your email or phone and password."
    ]);
    exit;
}

try {
    $stmt = $conn->prepare(
        "SELECT user_id, full_name, email, phone, password_hash, role
         FROM users
         WHERE email = :identifier OR phone = :identifier
         LIMIT 1"
    );
    $stmt->execute([":identifier" => $identifier]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user || !password_verify($password, $user["password_hash"])) {
        http_response_code(401);
        echo json_encode([
            "success" => false,
            "message" => "Invalid email, phone, or password."
        ]);
        exit;
    }

    $_SESSION["user"] = [
        "id" => $user["user_id"],
        "name" => $user["full_name"],
        "email" => $user["email"],
        "phone" => $user["phone"],
        "role" => $user["role"]
    ];

    echo json_encode(["success" => true]);
} catch (PDOException $error) {
    error_log($error->getMessage());
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Login failed. Please try again."
    ]);
}
