
<?php

session_start();

include("../php/db.php");


// Check provider login
if (!isset($_SESSION["user"]) || $_SESSION["user"]["role"] != "provider")
{
    header("Location:   ../login.html");
    exit;
}


// Get user ID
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


// Update appointment status
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $appointmentId = (int)$_POST["appointment_id"];
    $newStatus = $_POST["status"];

    if ($newStatus == "approved" || $newStatus == "rejected" ||
        $newStatus == "completed" || $newStatus == "no_show")
    {
        $newStatus = mysqli_real_escape_string($conn, $newStatus);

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
}


// Select appointment tab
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



// Get appointments
$sql = "SELECT
            appointments.appointment_id,
            appointments.appointment_date,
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
        AND $condition
        ORDER BY appointments.appointment_date DESC,
                 appointments.start_time DESC";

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

<body>

    <div class="layout">

        <div class="sidebar">

            <span class="brand">QueueLess</span>

            <a href="provider-dashboard.php">Dashboard</a>
            <a href="provider-appointments.php" class="active">Appointments</a>
            <a href="provider-services.php">Services</a>
            <a href="provider-sales.php">Sales</a>
            <a href="provider-profile.php">Shop profile</a>

        </div>


        <div class="main">

            <div class="topbar">

                <h1>Appointments</h1>

                <span>
                    <?php echo htmlspecialchars($provider["shop_name"]); ?> |
                    <a href="../php/logout.php">Logout</a>
                </span>

            </div>


            <?php if ($message != "") { ?>

                <p><?php echo htmlspecialchars($message); ?></p>

            <?php } ?>


            <div class="tabs">

                <a class="<?php echo ($tab == 'pending') ? 'active' : ''; ?>"
                   href="provider-appointments.php?tab=pending">Pending</a>

                <a class="<?php echo ($tab == 'approved') ? 'active' : ''; ?>"
                   href="provider-appointments.php?tab=approved">Approved</a>

                <a class="<?php echo ($tab == 'all') ? 'active' : ''; ?>"
                   href="provider-appointments.php?tab=all">All</a>

            </div>


            <div class="table-wrap">

                <table>

                    <tr>
                        <th>Customer</th>
                        <th>Service</th>
                        <th>Date and time</th>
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

                        <td>
                            <?php echo htmlspecialchars($row["full_name"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row["service_name"]); ?>
                        </td>

                        <td>
                            <?php
                            echo date("D d M", strtotime($row["appointment_date"]));
                            echo ", ";
                            echo date("g:i A", strtotime($row["start_time"]));
                            ?>
                        </td>

                        <td>
                            <span class="badge <?php echo htmlspecialchars($row["status"]); ?>">
                                <?php echo htmlspecialchars(ucfirst($row["status"])); ?>
                            </span>
                        </td>

                        <td>

                            <?php if ($row["status"] == "pending") { ?>

                                <form method="POST" style="display:inline">

                                    <input type="hidden" name="appointment_id"
                                           value="<?php echo $row["appointment_id"]; ?>">

                                    <input type="hidden" name="status" value="approved">

                                    <button class="btn btn-small" type="submit">
                                        Approve
                                    </button>

                                </form>


                                <form method="POST" style="display:inline">

                                    <input type="hidden" name="appointment_id"
                                           value="<?php echo $row["appointment_id"]; ?>">

                                    <input type="hidden" name="status" value="rejected">

                                    <button class="btn btn-small btn-danger" type="submit">
                                        Reject
                                    </button>

                                </form>

                            <?php } ?>


                            <?php if ($row["status"] == "approved") { ?>

                                <form method="POST" style="display:inline">

                                    <input type="hidden" name="appointment_id"
                                           value="<?php echo $row["appointment_id"]; ?>">

                                    <input type="hidden" name="status" value="completed">

                                    <button class="btn btn-small" type="submit">
                                        Completed
                                    </button>

                                </form>


                                <form method="POST" style="display:inline">

                                    <input type="hidden" name="appointment_id"
                                           value="<?php echo $row["appointment_id"]; ?>">

                                    <input type="hidden" name="status" value="no_show">

                                    <button class="btn btn-small btn-danger" type="submit">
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
                        <td colspan="5">No appointments found.</td>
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
