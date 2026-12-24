```php
<?php

session_start();

include("db.php");


// --------------------------------
// CHECK CUSTOMER LOGIN
// --------------------------------

if (!isset($_SESSION["user"]) || $_SESSION["user"]["role"] != "customer")
{
    header("Location: ../login.html");
    exit;
}


$customerId = (int)$_SESSION["user"]["id"];

$providerId = isset($_GET["shop"]) ? (int)$_GET["shop"] : 0;


$message = "";
$success = false;

$shop = null;

$services = array();

$selectedServices = array();
$serviceIds = array();

$totalPrice = 0;
$totalDuration = 0;

$appointmentId = 0;

$bookingStart = "";
$bookingEnd = "";


// Get appointment date

$appointmentDate = isset($_POST["appointment_date"])
    ? $_POST["appointment_date"]
    : date("Y-m-d");


// Get selected starting time

$selectedTime = isset($_POST["start_time"])
    ? $_POST["start_time"]
    : "";


// Available starting times

$availableTimes = array();


// --------------------------------
// GET PROVIDER INFORMATION
// --------------------------------

$sql = "SELECT providers.provider_id,
               providers.shop_name,
               providers.area,
               categories.name AS category

        FROM providers

        INNER JOIN categories
        ON providers.category_id = categories.category_id

        INNER JOIN users
        ON providers.user_id = users.user_id

        WHERE providers.provider_id = $providerId

        AND providers.approval_status = 'approved'

        AND users.status = 'active'";

$result = mysqli_query($conn, $sql);


if ($result && mysqli_num_rows($result) > 0)
{
    $shop = mysqli_fetch_assoc($result);
}


// --------------------------------
// GET PROVIDER SERVICES
// --------------------------------

if ($shop != null)
{
    $sql = "SELECT *

            FROM services

            WHERE provider_id = $providerId

            AND is_active = 1";

    $result = mysqli_query($conn, $sql);


    while ($row = mysqli_fetch_assoc($result))
    {
        $services[] = $row;
    }
}


// --------------------------------
// GET SELECTED SERVICES
// --------------------------------

if (isset($_POST["service_ids"]) && is_array($_POST["service_ids"]))
{
    foreach ($_POST["service_ids"] as $id)
    {
        $id = (int)$id;

        if ($id > 0 && !in_array($id, $serviceIds))
        {
            $serviceIds[] = $id;
        }
    }
}


$selectedServices = $serviceIds;


// --------------------------------
// CALCULATE TOTAL PRICE AND DURATION
// --------------------------------

$idList = "";


if (count($serviceIds) > 0 && $shop != null)
{
    $idList = implode(",", $serviceIds);


    $sql = "SELECT *

            FROM services

            WHERE provider_id = $providerId

            AND is_active = 1

            AND service_id IN ($idList)";

    $result = mysqli_query($conn, $sql);


    $foundServices = 0;


    while ($row = mysqli_fetch_assoc($result))
    {
        $foundServices++;

        $totalPrice = $totalPrice + $row["price"];

        $totalDuration = $totalDuration + $row["duration_minutes"];
    }


    // Check whether all selected services are valid

    if ($foundServices != count($serviceIds))
    {
        $serviceIds = array();

        $selectedServices = array();

        $totalPrice = 0;

        $totalDuration = 0;

        $idList = "";

        $message = "One or more selected services are unavailable.";
    }
}


// --------------------------------
// VALIDATE APPOINTMENT DATE
// --------------------------------

$dateValid = false;


$dateCheck = DateTime::createFromFormat("Y-m-d", $appointmentDate);


if ($dateCheck &&
    $dateCheck->format("Y-m-d") == $appointmentDate &&
    $appointmentDate >= date("Y-m-d"))
{
    $dateValid = true;
}


// --------------------------------
// FIND AVAILABLE TIMES
// --------------------------------

if ($shop != null && $dateValid && $totalDuration > 0)
{
    // Sunday = 0, Monday = 1 ... Saturday = 6

    $day = date("w", strtotime($appointmentDate));


    // Get provider working periods

    $sql = "SELECT *

            FROM provider_schedules

            WHERE provider_id = $providerId

            AND day_of_week = $day

            AND is_active = 1

            ORDER BY start_time";

    $result = mysqli_query($conn, $sql);


    while ($schedule = mysqli_fetch_assoc($result))
    {
        // Get working period starting and ending times

        $start = strtotime($schedule["start_time"]);

        $end = strtotime($schedule["end_time"]);


        // Get provider-selected booking interval

        $interval = (int)$schedule["booking_interval"];


        // Prevent invalid interval values

        if ($interval <= 0)
        {
            $interval = 15;
        }


        // Check possible appointment starting times

        while (($start + ($totalDuration * 60)) <= $end)
        {
            $bookingStart = date("H:i:s", $start);


            $bookingEnd = date(
                "H:i:s",
                $start + ($totalDuration * 60)
            );


            // Do not show past times

            if ($appointmentDate != date("Y-m-d") || $start > time())
            {
                // Count overlapping appointments

                $sql2 = "SELECT COUNT(*) AS total

                         FROM appointments

                         WHERE provider_id = $providerId

                         AND appointment_date = '$appointmentDate'

                         AND status IN ('pending', 'approved')

                         AND start_time < '$bookingEnd'

                         AND end_time > '$bookingStart'";

                $result2 = mysqli_query($conn, $sql2);

                $booking = mysqli_fetch_assoc($result2);


                // Check provider capacity

                if ($booking["total"] < $schedule["capacity"])
                {
                    // Avoid duplicate starting times

                    if (!in_array($bookingStart, $availableTimes))
                    {
                        $availableTimes[] = $bookingStart;
                    }
                }
            }


            // Move to the next provider-selected interval

            $start = $start + ($interval * 60);
        }
    }
}


// --------------------------------
// CONFIRM APPOINTMENT
// --------------------------------

if (isset($_POST["confirm_booking"]))
{
    if (!$dateValid)
    {
        $message = "Please select a valid appointment date.";
    }
    else if ($totalDuration <= 0 || count($serviceIds) == 0)
    {
        $message = "Please select at least one service.";
    }
    else if ($selectedTime == "")
    {
        $message = "Please select an appointment time.";
    }
    else if (!in_array($selectedTime, $availableTimes))
    {
        $message = "This appointment time is no longer available. Please select another time.";
    }
    else
    {
        // Calculate appointment end time

        $startTimestamp = strtotime($selectedTime);

        $endTimestamp = $startTimestamp + ($totalDuration * 60);


        $bookingStart = date("H:i:s", $startTimestamp);

        $bookingEnd = date("H:i:s", $endTimestamp);


        // Get selected date's weekday

        $day = date("w", strtotime($appointmentDate));


        // Get provider working period

        $sql = "SELECT *

                FROM provider_schedules

                WHERE provider_id = $providerId

                AND day_of_week = $day

                AND is_active = 1

                AND start_time <= '$bookingStart'

                AND end_time >= '$bookingEnd'

                LIMIT 1";

        $result = mysqli_query($conn, $sql);


        if (!$result || mysqli_num_rows($result) == 0)
        {
            $message = "This time is outside the provider's working hours.";
        }
        else
        {
            $schedule = mysqli_fetch_assoc($result);


            // Check capacity again before booking

            $sql = "SELECT COUNT(*) AS total

                    FROM appointments

                    WHERE provider_id = $providerId

                    AND appointment_date = '$appointmentDate'

                    AND status IN ('pending', 'approved')

                    AND start_time < '$bookingEnd'

                    AND end_time > '$bookingStart'";

            $result = mysqli_query($conn, $sql);

            $booking = mysqli_fetch_assoc($result);


            if ($booking["total"] >= $schedule["capacity"])
            {
                $message = "Sorry, this time is already full.";
            }
            else
            {
                // Get first selected service

                $firstServiceId = $serviceIds[0];


                // Insert main appointment

                $sql = "INSERT INTO appointments

                        (customer_id, provider_id, service_id,
                         appointment_date, start_time, end_time,
                         status, price)

                        VALUES

                        ($customerId, $providerId, $firstServiceId,
                         '$appointmentDate', '$bookingStart', '$bookingEnd',
                         'pending', $totalPrice)";


                if (mysqli_query($conn, $sql))
                {
                    // Get newly created appointment ID

                    $appointmentId = mysqli_insert_id($conn);


                    // Save all selected services

                    $sql = "SELECT *

                            FROM services

                            WHERE provider_id = $providerId

                            AND is_active = 1

                            AND service_id IN ($idList)";

                    $result = mysqli_query($conn, $sql);


                    $saved = true;


                    while ($service = mysqli_fetch_assoc($result))
                    {
                        $serviceId = (int)$service["service_id"];

                        $price = (float)$service["price"];

                        $duration = (int)$service["duration_minutes"];


                        // Insert service into appointment_services

                        $sql2 = "INSERT INTO appointment_services

                                 (appointment_id, service_id, price, duration_minutes)

                                 VALUES

                                 ($appointmentId, $serviceId, $price, $duration)";


                        if (!mysqli_query($conn, $sql2))
                        {
                            $saved = false;

                            break;
                        }
                    }


                    // Check whether all services were saved

                    if ($saved)
                    {
                        $success = true;

                        $message = "Your appointment has been booked successfully!";
                    }
                    else
                    {
                        // Delete incomplete appointment

                        mysqli_query(
                            $conn,
                            "DELETE FROM appointments
                             WHERE appointment_id = $appointmentId"
                        );

                        $message = "Something went wrong. Please try again.";
                    }
                }
                else
                {
                    $message = "Booking failed. Please try again.";
                }
            }
        }
    }
}

?>


<!DOCTYPE html>
<html lang="en">


<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Book Appointment | QueueLess</title>

    <link rel="stylesheet" href="../css/book.css?v=20261218">

</head>


<body>


<?php if ($shop != null) { ?>


    <!-- Navbar -->

    <nav class="navbar">

        <div class="navbar-content">

            <a href="../shops.html" class="logo">QueueLess</a>

            <div class="nav-links">

                <a href="../shops.html">Shops</a>

                <a href="my-appointments.php">My Appointments</a>

                <a href="logout.php">Logout</a>

            </div>

        </div>

    </nav>


    <main class="booking-container">


        <!-- Shop Information -->

        <section class="shop-info">

            <h1>
                <?php echo htmlspecialchars($shop["shop_name"]); ?>
            </h1>

            <p>

                <?php echo htmlspecialchars($shop["category"]); ?>

                |

                <?php echo htmlspecialchars($shop["area"]); ?>

            </p>

        </section>


        <!-- Messages -->

        <?php if ($message != "") { ?>

            <div class="message <?php echo $success ? 'success' : 'error'; ?>">

                <?php echo htmlspecialchars($message); ?>

            </div>

        <?php } ?>


        <?php if ($success) { ?>


            <!-- Booking Confirmation -->

            <section class="token-card">

                <span class="confirmed-label">BOOKING SUCCESSFUL</span>

                <h2>Appointment Confirmed</h2>


                <div class="token-details">


                    <p>

                        <strong>Booking ID</strong>

                        <span>#<?php echo $appointmentId; ?></span>

                    </p>


                    <p>

                        <strong>Date</strong>

                        <span>
                            <?php echo date("d M Y", strtotime($appointmentDate)); ?>
                        </span>

                    </p>


                    <p>

                        <strong>Time</strong>

                        <span>

                            <?php echo date("h:i A", strtotime($bookingStart)); ?>

                            -

                            <?php echo date("h:i A", strtotime($bookingEnd)); ?>

                        </span>

                    </p>


                    <p>

                        <strong>Total Duration</strong>

                        <span><?php echo $totalDuration; ?> minutes</span>

                    </p>


                    <p>

                        <strong>Total Price</strong>

                        <span><?php echo number_format($totalPrice, 2); ?> BDT</span>

                    </p>


                    <p>

                        <strong>Status</strong>

                        <span>Pending Approval</span>

                    </p>


                </div>


                <a href="my-appointments.php" class="back-button">

                    View My Appointments

                </a>


            </section>


        <?php } else { ?>


            <!-- Booking Form -->

            <form method="POST"

                  action="book.php?shop=<?php echo $providerId; ?>"

                  class="booking-layout">


                <div class="booking-left">


                    <!-- Service Selection -->

                    <section class="booking-card">


                        <h2>Select Services</h2>


                        <div class="service-list">


                            <?php foreach ($services as $service) { ?>


                                <label class="service-option">


                                    <input type="checkbox"

                                           name="service_ids[]"

                                           value="<?php echo $service["service_id"]; ?>"

                                           <?php echo in_array($service["service_id"], $selectedServices) ? "checked" : ""; ?>>


                                    <span>


                                        <strong>

                                            <?php echo htmlspecialchars($service["name"]); ?>

                                        </strong>


                                        <small>

                                            <?php echo $service["duration_minutes"]; ?> minutes

                                            |

                                            <?php echo $service["price"]; ?> BDT

                                        </small>


                                    </span>


                                </label>


                            <?php } ?>


                        </div>


                        <button type="submit" class="confirm-button">

                            Show Available Times

                        </button>


                    </section>


                    <!-- Date Selection -->

                    <section class="booking-card">


                        <h2>Select Appointment Date</h2>


                        <input type="date"

                               name="appointment_date"

                               min="<?php echo date("Y-m-d"); ?>"

                               value="<?php echo htmlspecialchars($appointmentDate); ?>"

                               onchange="this.form.submit()"

                               required>


                    </section>


                    <!-- Available Times -->

                    <section class="booking-card">


                        <h2>Available Times</h2>


                        <?php if ($totalDuration == 0) { ?>


                            <p>Please select services first.</p>


                        <?php } else if (!$dateValid) { ?>


                            <p>Please select a valid date.</p>


                        <?php } else if (count($availableTimes) == 0) { ?>


                            <p>No available times for this date.</p>


                        <?php } else { ?>


                            <div class="available-times">


                                <?php foreach ($availableTimes as $time) { ?>


                                    <label>


                                        <input type="radio"

                                               name="start_time"

                                               value="<?php echo $time; ?>"

                                               <?php echo ($selectedTime == $time) ? "checked" : ""; ?>

                                               required>


                                        <span>

                                            <?php echo date("h:i A", strtotime($time)); ?>

                                        </span>


                                    </label>


                                <?php } ?>


                            </div>


                        <?php } ?>


                    </section>


                </div>


                <!-- Booking Summary -->

                <aside class="summary-card">


                    <h2>Booking Summary</h2>


                    <p>

                        Provider:

                        <strong>

                            <?php echo htmlspecialchars($shop["shop_name"]); ?>

                        </strong>

                    </p>


                    <div class="booking-summary-details">


                        <p>

                            Selected Services:

                            <strong><?php echo count($selectedServices); ?></strong>

                        </p>


                        <p>

                            Total Duration:

                            <strong><?php echo $totalDuration; ?> minutes</strong>

                        </p>


                        <p>

                            Total Price:

                            <strong><?php echo number_format($totalPrice, 2); ?> BDT</strong>

                        </p>


                    </div>


                    <button type="submit"

                            name="confirm_booking"

                            class="confirm-button"

                            <?php echo count($availableTimes) == 0 ? "disabled" : ""; ?>>

                        Confirm Appointment

                    </button>


                    <p class="booking-status">

                        Your appointment will remain pending until the provider approves it.

                    </p>


                </aside>


            </form>


        <?php } ?>


    </main>


<?php } else { ?>


    <div class="not-found">

        <h2>Provider Not Available</h2>

        <p>This provider is inactive or has not been approved.</p>

        <a href="../shops.html">Back to Shops</a>

    </div>


<?php } ?>


</body>

</html>