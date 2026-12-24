
<?php

session_start();

include("../php/db.php");


// Check provider login

if (!isset($_SESSION["user"]) || $_SESSION["user"]["role"] != "provider")
{
    header("Location: ../login.html");
    exit;
}


// Get logged-in user ID

$userId = (int)$_SESSION["user"]["id"];


// Get provider information

$sql = "SELECT *
        FROM providers
        WHERE user_id = $userId";

$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) == 1)
{
    $provider = mysqli_fetch_assoc($result);
    $providerId = (int)$provider["provider_id"];
}
else
{
    die("Provider information not found.");
}


// --------------------------------
// TODAY'S APPOINTMENTS
// --------------------------------

$sql = "SELECT COUNT(*) AS total
        FROM appointments
        WHERE provider_id = $providerId
        AND appointment_date = CURDATE()";

$result = mysqli_query($conn, $sql);

$row = mysqli_fetch_assoc($result);

$todayAppointments = $row["total"];


// --------------------------------
// PENDING APPOINTMENTS
// --------------------------------

$sql = "SELECT COUNT(*) AS total
        FROM appointments
        WHERE provider_id = $providerId
        AND status = 'pending'";

$result = mysqli_query($conn, $sql);

$row = mysqli_fetch_assoc($result);

$pendingAppointments = $row["total"];


// --------------------------------
// THIS WEEK'S SALES
// --------------------------------

$sql = "SELECT SUM(price) AS total
        FROM appointments
        WHERE provider_id = $providerId
        AND status = 'completed'
        AND appointment_date >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
        AND appointment_date <= CURDATE()";

$result = mysqli_query($conn, $sql);

$row = mysqli_fetch_assoc($result);

$weeklySales = $row["total"] ?? 0;


// --------------------------------
// THIS MONTH'S SALES
// --------------------------------

$sql = "SELECT SUM(price) AS total
        FROM appointments
        WHERE provider_id = $providerId
        AND status = 'completed'
        AND MONTH(appointment_date) = MONTH(CURDATE())
        AND YEAR(appointment_date) = YEAR(CURDATE())";

$result = mysqli_query($conn, $sql);

$row = mysqli_fetch_assoc($result);

$monthlySales = $row["total"] ?? 0;


// --------------------------------
// GET TODAY'S APPOINTMENTS
// --------------------------------

$sql = "SELECT
            appointments.appointment_id,
            appointments.start_time,
            appointments.end_time,
            appointments.status,
            appointments.price,
            users.full_name,
            services.name AS primary_service

        FROM appointments

        INNER JOIN users
            ON appointments.customer_id = users.user_id

        INNER JOIN services
            ON appointments.service_id = services.service_id

        WHERE appointments.provider_id = $providerId
        AND appointments.appointment_date = CURDATE()

        ORDER BY appointments.start_time ASC";

$appointmentResult = mysqli_query($conn, $sql);


// --------------------------------
// GET WEEKLY SALES FOR CHART
// --------------------------------

$sql = "SELECT
            appointment_date,
            SUM(price) AS daily_sales

        FROM appointments

        WHERE provider_id = $providerId
        AND status = 'completed'
        AND appointment_date >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
        AND appointment_date <= CURDATE()

        GROUP BY appointment_date

        ORDER BY appointment_date";

$result = mysqli_query($conn, $sql);

$dailySales = array();

if ($result)
{
    while ($row = mysqli_fetch_assoc($result))
    {
        $dailySales[$row["appointment_date"]] = $row["daily_sales"];
    }
}


// --------------------------------
// FIND HIGHEST DAILY SALES
// --------------------------------

$maxSales = 0;

foreach ($dailySales as $sales)
{
    if ($sales > $maxSales)
    {
        $maxSales = $sales;
    }
}

if ($maxSales == 0)
{
    $maxSales = 1;
}

?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Provider Dashboard - QueueLess</title>

    <link rel="stylesheet" href="../css/style.css">

    <link rel="stylesheet" href="../css/provider.css">

</head>


<body>


    <div class="layout">


        <!-- Sidebar -->

        <div class="sidebar">

            <span class="brand">QueueLess</span>

            <a href="provider-dashboard.php" class="active">Dashboard</a>

            <a href="provider-appointments.php">Appointments</a>

            <a href="provider-services.php">Services</a>

            <a href="provider-sales.php">Sales</a>

            <a href="provider-profile.php">Shop profile</a>

            <a href="provider-schedule.php">My Schedule</a>

        </div>


        <!-- Main Content -->

        <div class="main">


            <!-- Topbar -->

            <div class="topbar">

                <h1>Provider Dashboard</h1>

                <span>

                    <?php echo htmlspecialchars($provider["shop_name"]); ?>

                    |

                    <a href="../php/logout.php">Logout</a>

                </span>

            </div>


            <!-- Statistics -->

            <div class="stats">


                <div class="stat">

                    Today's Appointments

                    <b><?php echo $todayAppointments; ?> appointments</b>

                </div>


                <div class="stat">

                    Pending Appointments

                    <b><?php echo $pendingAppointments; ?> requests</b>

                </div>


                <div class="stat">

                    This Week's Sales

                    <b><?php echo number_format($weeklySales, 2); ?> BDT</b>

                </div>


                <div class="stat">

                    This Month's Sales

                    <b><?php echo number_format($monthlySales, 2); ?> BDT</b>

                </div>


            </div>


            <!-- Today's Appointments -->

            <h2>Today's Appointments</h2>


            <div class="table-wrap">

                <table>

                    <tr>

                        <th>#</th>

                        <th>Customer</th>

                        <th>Services</th>

                        <th>Appointment Time</th>

                        <th>Price</th>

                        <th>Status</th>

                    </tr>


                    <?php

                    if ($appointmentResult && mysqli_num_rows($appointmentResult) > 0)
                    {
                        $number = 1;

                        while ($row = mysqli_fetch_assoc($appointmentResult))
                        {

                    ?>


                    <tr>


                        <!-- Appointment Number -->

                        <td>

                            <?php echo $number; ?>

                        </td>


                        <!-- Customer Name -->

                        <td>

                            <?php echo htmlspecialchars($row["full_name"]); ?>

                        </td>


                        <!-- All Selected Services -->

                        <td>

                            <?php

                            $appointmentId = (int)$row["appointment_id"];

                            $sql2 = "SELECT services.name

                                     FROM appointment_services

                                     INNER JOIN services

                                     ON appointment_services.service_id = services.service_id

                                     WHERE appointment_services.appointment_id = $appointmentId";

                            $serviceResult = mysqli_query($conn, $sql2);


                            if ($serviceResult && mysqli_num_rows($serviceResult) > 0)
                            {
                                while ($service = mysqli_fetch_assoc($serviceResult))
                                {
                                    echo htmlspecialchars($service["name"]);

                                    echo "<br>";
                                }
                            }
                            else
                            {
                                // Show primary service for older appointments

                                echo htmlspecialchars($row["primary_service"]);
                            }

                            ?>

                        </td>


                        <!-- Appointment Time -->

                        <td>

                            <?php

                            if ($row["start_time"] != null && $row["end_time"] != null)
                            {
                                echo date("g:i A", strtotime($row["start_time"]));

                                echo " - ";

                                echo date("g:i A", strtotime($row["end_time"]));
                            }
                            else
                            {
                                echo "Time not available";
                            }

                            ?>

                        </td>


                        <!-- Appointment Price -->

                        <td>

                            <?php echo number_format($row["price"], 2); ?> BDT

                        </td>


                        <!-- Appointment Status -->

                        <td>

                            <span class="badge <?php echo htmlspecialchars($row["status"]); ?>">

                                <?php echo htmlspecialchars(ucfirst($row["status"])); ?>

                            </span>

                        </td>


                    </tr>


                    <?php

                            $number++;
                        }
                    }
                    else
                    {

                    ?>


                    <tr>

                        <td colspan="6">

                            No appointments today.

                        </td>

                    </tr>


                    <?php

                    }

                    ?>


                </table>

            </div>


            <!-- Weekly Sales Chart -->

            <h2>Weekly Sales (BDT)</h2>


            <div class="bars">

                <?php

                for ($i = 6; $i >= 0; $i--)
                {
                    $date = date("Y-m-d", strtotime("-" . $i . " days"));

                    $sales = $dailySales[$date] ?? 0;

                    $height = ($sales / $maxSales) * 90;


                    if ($height < 5 && $sales == 0)
                    {
                        $height = 5;
                    }


                    $day = date("D", strtotime($date));

                ?>


                    <div style="height:<?php echo $height; ?>%">

                        <?php echo $day; ?>

                    </div>


                <?php

                }

                ?>

            </div>


        </div>

    </div>


</body>

</html>
