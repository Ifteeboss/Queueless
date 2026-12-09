
<?php

// Set response type to JSON
header("Content-Type: application/json");

include("db.php");


// Initialize variables
$shops = [];


// Get approved shops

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
        INNER JOIN categories
            ON providers.category_id = categories.category_id
        WHERE providers.approval_status = 'approved'";


// Execute SQL query
$result = mysqli_query($conn, $sql);


// Check query result
if ($result)
{
    // Get all shop information
    while ($row = mysqli_fetch_assoc($result))
    {
        $shops[] = $row;
    }


    // Send successful response
    echo json_encode([
        "success" => true,
        "shops" => $shops
    ]);


    // Free result
    mysqli_free_result($result);
}
else
{
    // Save error in server log
    error_log(mysqli_error($conn));


    // Set server error status
    http_response_code(500);


    // Send error response
    echo json_encode([
        "success" => false,
        "message" => "Unable to load shops."
    ]);
}

?>
