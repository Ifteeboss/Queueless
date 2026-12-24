
<?php

session_start();

include("../php/db.php");


// Check provider login

if (!isset($_SESSION["user"]) || $_SESSION["user"]["role"] != "provider")
{
    header("Location: ../login.html");
    exit;
}


// Get user ID

$userId = (int)$_SESSION["user"]["id"];


// Get provider information

$sql = "SELECT provider_id, shop_name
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
// SELECT SALES PERIOD
// --------------------------------

$period = "weekly";

if (isset($_GET["period"]) && $_GET["period"] == "monthly")
{
    $period = "monthly";
}


// --------------------------------
// SET DATE CONDITION
// --------------------------------

if ($period == "weekly")
{
    $dateCondition = "appointment_date >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
                      AND appointment_date <= CURDATE()";
}
else
{
    $dateCondition = "MONTH(appointment_date) = MONTH(CURDATE())
                      AND YEAR(appointment_date) = YEAR(CURDATE())";
}


// --------------------------------
// GET TOTAL SALES
// --------------------------------

$sql = "SELECT
            COUNT(*) AS total_appointments,
            SUM(price) AS total_sales

        FROM appointments

        WHERE provider_id = $providerId
        AND status = 'completed'
        AND $dateCondition";

$result = mysqli_query($conn, $sql);

$row = mysqli_fetch_assoc($result);

$totalAppointments = $row["total_appointments"];

$totalSales = $row["total_sales"] ?? 0;


// --------------------------------
// GET DAILY SALES
// --------------------------------

$sql = "SELECT
            appointment_date,
            COUNT(*) AS total_appointments,
            SUM(price) AS daily_sales

        FROM appointments

        WHERE provider_id = $providerId
        AND status = 'completed'
        AND $dateCondition

        GROUP BY appointment_date

        ORDER BY appointment_date";

$result = mysqli_query($conn, $sql);

$salesList = array();

if ($result)
{
    while ($row = mysqli_fetch_assoc($result))
    {
        $salesList[] = $row;
    }
}


// --------------------------------
// FIND HIGHEST DAILY SALES
// --------------------------------

$maxSales = 0;

foreach ($salesList as $row)
{
    if ($row["daily_sales"] > $maxSales)
    {
        $maxSales = $row["daily_sales"];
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

    <title>Sales - QueueLess</title>

    <link rel="stylesheet" href="../css/style.css">

    <link rel="stylesheet" href="../css/provider.css">

</head>


<body>


    <div class="layout">


        <!-- Sidebar -->

        <div class="sidebar">

            <span class="brand">QueueLess</span>

            <a href="provider-dashboard.php">Dashboard</a>

            <a href="provider-appointments.php">Appointments</a>

            <a href="provider-services.php">Services</a>

            <a href="provider-sales.php" class="active">Sales</a>

            <a href="provider-profile.php">Shop profile</a>

            <a href="provider-schedule.php">My Schedule</a>

        </div>


        <!-- Main Content -->

        <div class="main">


            <!-- Topbar -->

            <div class="topbar">

                <h1>Sales</h1>

                <span>

                    <?php echo htmlspecialchars($provider["shop_name"]); ?>

                    |

                    <a href="../php/logout.php">Logout</a>

                </span>

            </div>


            <!-- Sales Statistics -->

            <div class="stats">


                <div class="stat">

                    Completed Appointments

                    <b><?php echo $totalAppointments; ?></b>

                </div>


                <div class="stat">

                    Total Sales

                    <b><?php echo number_format($totalSales, 2); ?> BDT</b>

                </div>


            </div>


            <!-- Sales Period Tabs -->

            <div class="tabs">


                <a
                    class="<?php echo ($period == 'weekly') ? 'active' : ''; ?>"
                    href="provider-sales.php?period=weekly"
                >

                    Weekly

                </a>


                <a
                    class="<?php echo ($period == 'monthly') ? 'active' : ''; ?>"
                    href="provider-sales.php?period=monthly"
                >

                    Monthly

                </a>


            </div>


            <!-- Sales Chart -->

            <h2>

                <?php echo ucfirst($period); ?> Sales Chart (BDT)

            </h2>


            <div class="bars">


                <?php

                if (count($salesList) > 0)
                {
                    foreach ($salesList as $row)
                    {
                        $height = ($row["daily_sales"] / $maxSales) * 90;

                        if ($height < 5)
                        {
                            $height = 5;
                        }

                        $day = date("d M", strtotime($row["appointment_date"]));

                ?>


                    <div style="height:<?php echo $height; ?>%">

                        <?php echo $day; ?>

                    </div>


                <?php

                    }
                }
                else
                {

                ?>


                    <p>No sales found for this period.</p>


                <?php

                }

                ?>


            </div>


            <br>


            <!-- Sales Details Table -->

            <div class="table-wrap">


                <table>


                    <tr>

                        <th>Day</th>

                        <th>Completed Appointments</th>

                        <th>Sales</th>

                    </tr>


                    <?php

                    if (count($salesList) > 0)
                    {
                        foreach ($salesList as $row)
                        {

                    ?>


                    <tr>


                        <td>

                            <?php echo date("D d M", strtotime($row["appointment_date"])); ?>

                        </td>


                        <td>

                            <?php echo $row["total_appointments"]; ?>

                        </td>


                        <td>

                            <?php echo number_format($row["daily_sales"], 2); ?> BDT

                        </td>


                    </tr>


                    <?php

                        }

                    ?>


                    <!-- Total Row -->

                    <tr>

                        <td><b>Total</b></td>

                        <td><b><?php echo $totalAppointments; ?></b></td>

                        <td><b><?php echo number_format($totalSales, 2); ?> BDT</b></td>

                    </tr>


                    <?php

                    }
                    else
                    {

                    ?>


                    <tr>

                        <td colspan="3">No sales found.</td>

                    </tr>


                    <?php

                    }

                    ?>


                </table>


            </div>


        </div>

    </div>


</body>

</html>
