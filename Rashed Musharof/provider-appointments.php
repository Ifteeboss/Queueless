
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


// Initialize message

$message = "";


// --------------------------------
// UPDATE APPOINTMENT STATUS
// --------------------------------

if (
    $_SERVER["REQUEST_METHOD"] == "POST" &&
    isset($_POST["update_status"])
)
{
    $appointmentId = (int)$_POST["appointment_id"];
    $newStatus = $_POST["status"];

    if (
        $newStatus == "approved" ||
        $newStatus == "rejected" ||
        $newStatus == "completed" ||
        $newStatus == "no_show"
    )
    {
        // Check current appointment status

        $sql = "SELECT status FROM appointments
                WHERE appointment_id = $appointmentId
                AND provider_id = $providerId";

        $checkResult = mysqli_query($conn, $sql);

        if ($checkResult && mysqli_num_rows($checkResult) == 1)
        {
            $appointment = mysqli_fetch_assoc($checkResult);

            $currentStatus = $appointment["status"];

            // Allow only valid status changes

            if ($currentStatus == "pending" &&
                ($newStatus == "approved" || $newStatus == "rejected"))
            {
                $sql = "UPDATE appointments
                        SET status = '$newStatus'
                        WHERE appointment_id = $appointmentId
                        AND provider_id = $providerId";

                if (mysqli_query($conn, $sql))
                {
                    $message = "Appointment status updated successfully.";
                }
                else
                {
                    $message = "Unable to update appointment.";
                }
            }
            else if ($currentStatus == "approved" &&
                    ($newStatus == "completed" || $newStatus == "no_show"))
            {
                $sql = "UPDATE appointments
                        SET status = '$newStatus'
                        WHERE appointment_id = $appointmentId
                        AND provider_id = $providerId";

                if (mysqli_query($conn, $sql))
                {
                    $message = "Appointment status updated successfully.";
                }
                else
                {
                    $message = "Unable to update appointment.";
                }
            }
            else
            {
                $message = "This status change is not allowed.";
            }
        }
        else
        {
            $message = "Appointment not found.";
        }
    }
}


// --------------------------------
// SELECT APPOINTMENT TAB
// --------------------------------

$tab = "pending";

if (isset($_GET["tab"]))
{
    $tab = $_GET["tab"];
}

if ($tab == "pending")
{
    $condition = "appointments.status = 'pending'";
}
else if ($tab == "approved")
{
    $condition = "appointments.status = 'approved'";
}
else
{
    $tab = "all";
    $condition = "1";
}


// --------------------------------
// GET APPOINTMENTS
// --------------------------------

$sql = "SELECT
            appointments.appointment_id,
            appointments.appointment_date,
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
        AND $condition

        ORDER BY appointments.appointment_date DESC,
                 appointments.start_time ASC";

$result = mysqli_query($conn, $sql);

?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Appointments - QueueLess</title>

    <link rel="stylesheet" href="../css/style.css">

    <link rel="stylesheet" href="../css/provider.css">

</head>


<body>

    <div class="layout">


        <!-- Sidebar -->

        <div class="sidebar">

            <span class="brand">QueueLess</span>

            <a href="provider-dashboard.php">Dashboard</a>

            <a href="provider-appointments.php" class="active">Appointments</a>

            <a href="provider-services.php">Services</a>

            <a href="provider-sales.php">Sales</a>

            <a href="provider-profile.php">Shop profile</a>

            <a href="provider-schedule.php">My Schedule</a>

        </div>


        <!-- Main Content -->

        <div class="main">


            <!-- Topbar -->

            <div class="topbar">

                <h1>Appointments</h1>

                <span>

                    <?php echo htmlspecialchars($provider["shop_name"]); ?>

                    |

                    <a href="../php/logout.php">Logout</a>

                </span>

            </div>


            <!-- Message -->

            <?php if ($message != "") { ?>

                <p class="appointment-message">

                    <?php echo htmlspecialchars($message); ?>

                </p>

            <?php } ?>


            <!-- Appointment Tabs -->

            <div class="tabs">

                <a class="<?php echo ($tab == 'pending') ? 'active' : ''; ?>"
                   href="provider-appointments.php?tab=pending">

                    Pending

                </a>


                <a class="<?php echo ($tab == 'approved') ? 'active' : ''; ?>"
                   href="provider-appointments.php?tab=approved">

                    Approved

                </a>


                <a class="<?php echo ($tab == 'all') ? 'active' : ''; ?>"
                   href="provider-appointments.php?tab=all">

                    All

                </a>

            </div>


            <!-- Appointment Table -->

            <div class="table-wrap">

                <table>

                    <tr>

                        <th>Customer</th>

                        <th>Services</th>

                        <th>Date</th>

                        <th>Appointment Time</th>

                        <th>Price</th>

                        <th>Status</th>

                        <th>Action</th>

                    </tr>


                    <?php

                    if ($result && mysqli_num_rows($result) > 0)
                    {
                        while ($row = mysqli_fetch_assoc($result))
                        {

                    ?>


                    <tr>


                        <!-- Customer -->

                        <td>

                            <?php echo htmlspecialchars($row["full_name"]); ?>

                        </td>


                        <!-- Selected Services -->

                        <td>

                            <?php

                            $appointmentId = (int)$row["appointment_id"];

                            // Get all services for this appointment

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


                        <!-- Appointment Date -->

                        <td>

                            <?php echo date("D d M Y", strtotime($row["appointment_date"])); ?>

                        </td>


                        <!-- Appointment Start and End Time -->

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


                        <!-- Total Price -->

                        <td>

                            <?php echo number_format($row["price"], 2); ?> BDT

                        </td>


                        <!-- Appointment Status -->

                        <td>

                            <span class="badge <?php echo htmlspecialchars($row["status"]); ?>">

                                <?php echo htmlspecialchars(ucfirst($row["status"])); ?>

                            </span>

                        </td>


                        <!-- Actions -->

                        <td>


                            <!-- Approve and Reject -->

                            <?php if ($row["status"] == "pending") { ?>


                                <form method="POST" style="display:inline">

                                    <input type="hidden"
                                           name="appointment_id"
                                           value="<?php echo $row["appointment_id"]; ?>">

                                    <input type="hidden"
                                           name="status"
                                           value="approved">

                                    <button class="btn btn-small"
                                            type="submit"
                                            name="update_status">

                                        Approve

                                    </button>

                                </form>


                                <form method="POST" style="display:inline">

                                    <input type="hidden"
                                           name="appointment_id"
                                           value="<?php echo $row["appointment_id"]; ?>">

                                    <input type="hidden"
                                           name="status"
                                           value="rejected">

                                    <button class="btn btn-small btn-danger"
                                            type="submit"
                                            name="update_status">

                                        Reject

                                    </button>

                                </form>


                            <?php } ?>


                            <!-- Complete and No-show -->

                            <?php if ($row["status"] == "approved") { ?>


                                <form method="POST" style="display:inline">

                                    <input type="hidden"
                                           name="appointment_id"
                                           value="<?php echo $row["appointment_id"]; ?>">

                                    <input type="hidden"
                                           name="status"
                                           value="completed">

                                    <button class="btn btn-small"
                                            type="submit"
                                            name="update_status">

                                        Completed

                                    </button>

                                </form>


                                <form method="POST" style="display:inline">

                                    <input type="hidden"
                                           name="appointment_id"
                                           value="<?php echo $row["appointment_id"]; ?>">

                                    <input type="hidden"
                                           name="status"
                                           value="no_show">

                                    <button class="btn btn-small btn-danger"
                                            type="submit"
                                            name="update_status">

                                        No-show

                                    </button>

                                </form>


                            <?php } ?>


                        </td>


                    </tr>


                    <?php

                        }
                    }
                    else
                    {

                    ?>


                    <tr>

                        <td colspan="7">

                            No appointments found.

                        </td>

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
