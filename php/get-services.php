<?php

header("Content-Type: application/json");

require_once "db.php";

$providerId = (int)($_GET["shop"] ?? $_GET["provider_id"] ?? 0);

if ($providerId <= 0) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Invalid shop."
    ]);
    exit;
}

try {
    $stmt = $conn->prepare(
        "SELECT service_id, name, price, duration_minutes
         FROM services
         WHERE provider_id = :provider_id
           AND is_active = 1
         ORDER BY name"
    );
    $stmt->execute([":provider_id" => $providerId]);

    echo json_encode([
        "success" => true,
        "services" => $stmt->fetchAll(PDO::FETCH_ASSOC)
    ]);
} catch (PDOException $error) {
    error_log($error->getMessage());
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Unable to load services."
    ]);
}
