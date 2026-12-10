
<?php

session_start();

require_once "db.php";


// Check customer login
if (!isset($_SESSION["user"]) || $_SESSION["user"]["role"] != "customer")
{
    header("Location: ../login.html");
    exit;
}


$customerId = (int)$_SESSION["user"]["id"];

$providerId = isset($_GET["shop"]) ? (int)$_GET["shop"] : 0;


// Initialize variables
$shop = null;
$services = [];

$message = "";
$success = false;

$tokenNumber = 0;
$tokenText = "";

$selectedService = isset($_POST["service_id"])
    ? (int)$_POST["service_id"]
    : (isset($_GET["service"]) ? (int)$_GET["service"] : 0);


// Get shop information
if ($providerId > 0)
{
    $sql = "SELECT
                providers.provider_id,
                providers.shop_name,
                providers.area,
                providers.address,
                categories.name AS category
            FROM providers
            INNER JOIN categories
                ON providers.category_id = categories.category_id
            WHERE providers.provider_id = $providerId
            AND providers.approval_status = 'approved'";

    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) == 1)
    {
        $shop = mysqli_fetch_assoc($result);
    }
}


// Get active services
if ($shop != null)
{
    $sql = "SELECT service_id, name, price, duration_minutes
            FROM services
            WHERE provider_id = $providerId
            AND is_active = 1
            ORDER BY service_id DESC";

    $result = mysqli_query($conn, $sql);

    if ($result)
    {
        while ($row = mysqli_fetch_assoc($result))
        {
            $services[] = $row;
        }
    }
}


// Set default service
if ($selectedService == 0 && count($services) > 0)
{
    $selectedService = (int)$services[0]["service_id"];
}


// Check selected service
$validService = false;

foreach ($services as $service)
{
    if ((int)$service["service_id"] == $selectedService)
    {
        $validService = true;
        break;
    }
}


// Process booking
if (
    $_SERVER["REQUEST_METHOD"] == "POST" &&
    $shop != null
)
{
    if (!$validService)
    {
        $message = "Please select a valid service.";
    }
    else
    {
        // Get service price
        $sql = "SELECT service_id, price
                FROM services
                WHERE service_id = $selectedService
                AND provider_id = $providerId
                AND is_active = 1";

        $result = mysqli_query($conn, $sql);

        if (!$result || mysqli_num_rows($result) == 0)
        {
            $message = "Selected service is not available.";
        }
        else
        {
            $service = mysqli_fetch_assoc($result);

            // Today's booking date
            $bookingDate = date("Y-m-d");

            // Find the last token number for this provider today
            $sql = "SELECT MAX(token_number) AS last_token
                    FROM appointments
                    WHERE provider_id = $providerId
                    AND appointment_date = '$bookingDate'";

            $result = mysqli_query($conn, $sql);

            if (!$result)
            {
                $message = "Unable to generate your token.";
            }
            else
            {
                $row = mysqli_fetch_assoc($result);

                $tokenNumber = (int)$row["last_token"] + 1;

                $price = (float)$service["price"];

                // Save booking
                $sql = "INSERT INTO appointments
                        (
                            customer_id,
                            provider_id,
                            service_id,
                            appointment_date,
                            start_time,
                            token_number,
                            status,
                            price
                        )
                        VALUES
                        (
                            $customerId,
                            $providerId,
                            $selectedService,
                            '$bookingDate',
                            NULL,
                            $tokenNumber,
                            'pending',
                            $price
                        )";

                if (mysqli_query($conn, $sql))
                {
                    $success = true;

                    // Create token text
                    $tokenText = "T-" . str_pad($tokenNumber, 3, "0", STR_PAD_LEFT);

                    $message = "Your token has been generated successfully!";
                }
                else
                {
                    $message = "Unable to complete your booking. Please try again.";
                }
            }
        }
    }
}


// Get selected service information
$selectedServiceInfo = null;

foreach ($services as $service)
{
    if ((int)$service["service_id"] == $selectedService)
    {
        $selectedServiceInfo = $service;
        break;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Book Appointment | QueueLess</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <link rel="stylesheet" href="../css/book.css">

</head>

<body>

<?php if ($shop != null) { ?>

    <nav class="navbar">

        <div class="navbar-content">

            <a href="../shops.html" class="logo">QueueLess</a>

            <div class="nav-links">
                <a href="../shops.html">Shops</a>
                <a href="../php/logout.php">Logout</a>
            </div>

        </div>

    </nav>


    <main class="booking-container">

        <section class="shop-info">

            <h1><?php echo htmlspecialchars($shop["shop_name"]); ?></h1>

            <p>
                <?php echo htmlspecialchars($shop["category"]); ?>

                <?php if (!empty($shop["area"])) { ?>
                    | <?php echo htmlspecialchars($shop["area"]); ?>
                <?php } ?>
            </p>

        </section>


        <?php if ($message != "") { ?>

            <div class="message <?php echo $success ? "success" : "error"; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php } ?>


        <?php if (count($services) == 0) { ?>

            <section class="booking-card">

                <h2>No services available</h2>

                <p>This shop has not published any services yet.</p>

            </section>


        <?php } else if ($success) { ?>

            <!-- TOKEN CONFIRMATION -->

            <section class="token-card">

                <p class="token-label">YOUR QUEUELESS TOKEN</p>

                <h1><?php echo htmlspecialchars($tokenText); ?></h1>

                <span class="confirmed-label">Booking Confirmed</span>

                <div class="token-details">

                    <p>
                        Shop:
                        <strong>
                            <?php echo htmlspecialchars($shop["shop_name"]); ?>
                        </strong>
                    </p>

                    <p>
                        Service:
                        <strong>
                            <?php echo htmlspecialchars($selectedServiceInfo["name"]); ?>
                        </strong>
                    </p>

                    <p>
                        Date:
                        <strong>
                            <?php echo date("d M Y"); ?>
                        </strong>
                    </p>

                    <p>
                        Price:
                        <strong>
                            <?php echo number_format($selectedServiceInfo["price"], 2); ?> BDT
                        </strong>
                    </p>

                </div>

                <div class="provider-note">

                    <h3>Waiting for provider update</h3>

                    <p>
                        The provider will send your expected service time.
                        You can check the update from your My Appointments page.
                    </p>

                </div>

                <a href="../shops.html" class="back-button">
                    Back to Shops
                </a>

            </section>


        <?php } else { ?>

            <!-- TOKEN BOOKING FORM -->

            <form method="POST"
                  action="book.php?shop=<?php echo $providerId; ?>"
                  class="booking-layout">

                <div class="booking-left">

                    <section class="booking-card">

                        <h2>Select your service</h2>

                        <div class="service-list">

                            <?php foreach ($services as $service) { ?>

                                <label class="service-option">

                                    <input type="radio"
                                           name="service_id"
                                           value="<?php echo $service["service_id"]; ?>"
                                           <?php echo ($selectedService == $service["service_id"]) ? "checked" : ""; ?>
                                           required>

                                    <span>

                                        <strong>
                                            <?php echo htmlspecialchars($service["name"]); ?>
                                        </strong>

                                        <small>
                                            <?php echo (int)$service["duration_minutes"]; ?> minutes
                                            |
                                            <?php echo number_format($service["price"], 2); ?> BDT
                                        </small>

                                    </span>

                                </label>

                            <?php } ?>

                        </div>

                    </section>

                </div>


                <aside class="summary-card">

                    <h2>Booking summary</h2>

                    <p>
                        Shop:
                        <strong>
                            <?php echo htmlspecialchars($shop["shop_name"]); ?>
                        </strong>
                    </p>

                    <p>
                        Service:
                        <strong>
                            <?php
                            echo $selectedServiceInfo
                                ? htmlspecialchars($selectedServiceInfo["name"])
                                : "-";
                            ?>
                        </strong>
                    </p>

                    <p>
                        Price:
                        <strong>
                            <?php
                            echo $selectedServiceInfo
                                ? number_format($selectedServiceInfo["price"], 2) . " BDT"
                                : "-";
                            ?>
                        </strong>
                    </p>

                    <button type="submit" class="confirm-button">
                        Generate My Token
                    </button>

                    <p class="booking-status">
                        Your token will be generated immediately after booking.
                    </p>

                </aside>

            </form>

        <?php } ?>

    </main>


<?php } else { ?>

    <div class="not-found">

        <h2>Shop Not Found</h2>

        <p>This shop is unavailable or does not exist.</p>

        <a href="../shops.html">Back to Shops</a>

    </div>

<?php } ?>

</body>
</html>
