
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
$sql = "SELECT * FROM providers WHERE user_id = $userId";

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


// Today's appointments
$sql = "SELECT COUNT(*) AS total
        FROM appointments
        WHERE provider_id = $providerId
        AND appointment_date = CURDATE()";

$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$todayAppointments = $row["total"];


// Pending appointments
$sql = "SELECT COUNT(*) AS total
        FROM appointments
        WHERE provider_id = $providerId
        AND status = 'pending'";

$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$pendingAppointments = $row["total"];


// This week's sales
$sql = "SELECT SUM(price) AS total
        FROM appointments
        WHERE provider_id = $providerId
        AND status = 'completed'
        AND appointment_date >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
        AND appointment_date <= CURDATE()";

$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$weeklySales = $row["total"] ?? 0;


// This month's sales
$sql = "SELECT SUM(price) AS total
        FROM appointments
        WHERE provider_id = $providerId
        AND status = 'completed'
        AND MONTH(appointment_date) = MONTH(CURDATE())
        AND YEAR(appointment_date) = YEAR(CURDATE())";

$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$monthlySales = $row["total"] ?? 0;


// Get today's queue
$sql = "SELECT
            appointments.appointment_id,
            appointments.start_time,
            appointments.status,
            users.full_name,
            services.name AS service_name
        FROM appointments
        INNER JOIN users
            ON appointments.customer_id = users.user_id
        INNER JOIN services
            ON appointments.service_id = services.service_id
        WHERE appointments.provider_id = $providerId
        AND appointments.appointment_date = CURDATE()
        ORDER BY appointments.start_time ASC";

$queueResult = mysqli_query($conn, $sql);


// Get weekly sales for chart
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

$dailySales = [];

if ($result)
{
    while ($row = mysqli_fetch_assoc($result))
    {
        $dailySales[$row["appointment_date"]] = $row["daily_sales"];
    }
}


// Find highest daily sales for chart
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

    <title>Dashboard - Today - QueueLess</title>


    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/provider.css">
</head>

<body>

    <div class="layout">

        <div class="sidebar">

            <span class="brand">QueueLess</span>

            <a href="provider-dashboard.php" class="active">Dashboard</a>
            <a href="provider-appointments.php">Appointments</a>
            <a href="provider-services.php">Services</a>
            <a href="provider-sales.php">Sales</a>
            <a href="provider-profile.php">Shop profile</a>

        </div>


        <div class="main">

            <div class="topbar">

                <h1>Dashboard - Today</h1>

                <span>
                    <?php echo htmlspecialchars($provider["shop_name"]); ?> |
                    <a href="../../php/logout.php">Logout</a>
                </span>

            </div>


            <div class="stats">

                <div class="stat">
                    Today
                    <b><?php echo $todayAppointments; ?> appts</b>
                </div>

                <div class="stat">
                    Pending
                    <b><?php echo $pendingAppointments; ?> requests</b>
                </div>

                <div class="stat">
                    This week
                    <b><?php echo number_format($weeklySales, 2); ?> BDT</b>
                </div>

                <div class="stat">
                    This month
                    <b><?php echo number_format($monthlySales, 2); ?> BDT</b>
                </div>

            </div>


            <h2>Today's queue</h2>

            <div class="table-wrap">

                <table>

                    <tr>
                        <th>#</th>
                        <th>Customer</th>
                        <th>Service</th>
                        <th>Time</th>
                        <th>Status</th>
                    </tr>

                    <?php

                    if ($queueResult && mysqli_num_rows($queueResult) > 0)
                    {
                        $number = 1;

                        while ($row = mysqli_fetch_assoc($queueResult))
                        {
                    ?>

                    <tr>
                        <td><?php echo $number; ?></td>

                        <td>
                            <?php echo htmlspecialchars($row["full_name"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row["service_name"]); ?>
                        </td>

                        <td>
                            <?php echo date("g:i A", strtotime($row["start_time"])); ?>
                        </td>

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
                        <td colspan="5">No appointments today.</td>
                    </tr>

                    <?php
                    }
                    ?>

                </table>

            </div>


            <h2>Weekly sales (BDT)</h2>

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
