<?php

header("Content-Type: application/json");

require_once "db.php";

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
                providers.off_day
            FROM providers
            INNER JOIN categories ON providers.category_id = categories.category_id
            WHERE providers.approval_status = 'approved'";

    $stmt = $conn->prepare($sql);
    $stmt->execute();

    echo json_encode([
        "success" => true,
        "shops" => $stmt->fetchAll(PDO::FETCH_ASSOC)
    ]);
} catch (PDOException $error) {
    error_log($error->getMessage());
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Unable to load shops."
    ]);
}
