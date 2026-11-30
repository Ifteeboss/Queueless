<?php

header("Content-Type: application/json");

require_once "db.php";

$providerId = (int)($_GET["shop"] ?? $_GET["id"] ?? 0);

if ($providerId <= 0) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Invalid shop."
    ]);
    exit;
}

try {
    $sql = "SELECT
                providers.provider_id,
                providers.shop_name,
                providers.category_id,
                categories.name AS category,
                providers.address,
                providers.area,
                providers.description,
                providers.image,
                providers.opening_time,
                providers.closing_time,
                providers.off_day,
                users.phone,
                users.email
            FROM providers
            INNER JOIN users ON providers.user_id = users.user_id
            INNER JOIN categories ON providers.category_id = categories.category_id
            WHERE providers.provider_id = :provider_id
              AND providers.approval_status = 'approved'";

    $stmt = $conn->prepare($sql);
    $stmt->execute([":provider_id" => $providerId]);
    $shop = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$shop) {
        echo json_encode([
            "success" => false,
            "message" => "Shop not found."
        ]);
        exit;
    }

    echo json_encode([
        "success" => true,
        "shop" => $shop
    ]);
} catch (PDOException $error) {
    error_log($error->getMessage());
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Error fetching shop details."
    ]);
}
