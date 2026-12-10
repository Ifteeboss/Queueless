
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


// Initialize message
$message = "";


// Update appointment status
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


// Update expected time and provider message
if (
    $_SERVER["REQUEST_METHOD"] == "POST" &&
    isset($_POST["send_update"])
)
{
    $appointmentId = (int)$_POST["appointment_id"];

    $estimatedTime = mysqli_real_escape_string(
        $conn,
        $_POST["estimated_time"]
    );

    $providerMessage = mysqli_real_escape_string(
        $conn,
        $_POST["provider_message"]
    );


    // Check that this appointment belongs to this provider
    $sql = "SELECT appointment_id
            FROM appointments
            WHERE appointment_id = $appointmentId
            AND provider_id = $providerId";

    $checkResult = mysqli_query($conn, $sql);


    if ($checkResult && mysqli_num_rows($checkResult) == 1)
    {
        if (
            !preg_match("/^([01]\d|2[0-3]):[0-5]\d$/", $estimatedTime)
        )
        {
            $message = "Please enter a valid expected time.";
        }
        else if (trim($providerMessage) == "")
        {
            $message = "Please write a message for the customer.";
        }
        else
        {
            $estimatedTime = $estimatedTime . ":00";

            $sql = "UPDATE appointments
                    SET estimated_time = '$estimatedTime',
                        provider_message = '$providerMessage'
                    WHERE appointment_id = $appointmentId
                    AND provider_id = $providerId";

            if (mysqli_query($conn, $sql))
            {
                $message = "Expected time and message sent successfully.";
            }
            else
            {
                $message = "Unable to send the update.";
            }
        }
    }
    else
    {
        $message = "Appointment not found.";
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
            appointments.token_number,
            appointments.estimated_time,
            appointments.provider_message,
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
                 appointments.token_number ASC,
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

                <p class="appointment-message">
                    <?php echo htmlspecialchars($message); ?>
                </p>

            <?php } ?>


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


            <div class="table-wrap">

                <table>

                    <tr>
                        <th>Token</th>
                        <th>Customer</th>
                        <th>Service</th>
                        <th>Date</th>
                        <th>Expected Time</th>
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
                            <?php
                            if ($row["token_number"] != null)
                            {
                                echo "T-" . str_pad(
                                    $row["token_number"],
                                    3,
                                    "0",
                                    STR_PAD_LEFT
                                );
                            }
                            else
                            {
                                echo "-";
                            }
                            ?>
                        </td>


                        <td>
                            <?php echo htmlspecialchars($row["full_name"]); ?>
                        </td>


                        <td>
                            <?php echo htmlspecialchars($row["service_name"]); ?>
                        </td>


                        <td>
                            <?php echo date("D d M", strtotime($row["appointment_date"])); ?>

                            <?php if ($row["start_time"] != null) { ?>

                                <br>

                                <?php echo date("g:i A", strtotime($row["start_time"])); ?>

                            <?php } ?>
                        </td>


                        <td>
                            <?php
                            if ($row["estimated_time"] != null)
                            {
                                echo date("g:i A", strtotime($row["estimated_time"]));
                            }
                            else
                            {
                                echo "Not set";
                            }
                            ?>
                        </td>


                        <td>

                            <span class="badge <?php echo htmlspecialchars($row["status"]); ?>">
                                <?php echo htmlspecialchars(ucfirst($row["status"])); ?>
                            </span>

                        </td>


                        <td>

                            <!-- Update expected time and message -->

                            <?php if (
                                $row["status"] == "pending" ||
                                $row["status"] == "approved"
                            ) { ?>

                                <form method="POST" class="token-update-form">

                                    <input type="hidden"
                                           name="appointment_id"
                                           value="<?php echo $row["appointment_id"]; ?>">

                                    <label>Expected Time</label>

                                    <input type="time"
                                           name="estimated_time"
                                           value="<?php
                                           if ($row["estimated_time"] != null)
                                           {
                                               echo date("H:i", strtotime($row["estimated_time"]));
                                           }
                                           ?>"
                                           required>

                                    <label>Message</label>

                                    <textarea name="provider_message"
                                              rows="3"
                                              required><?php
                                        echo htmlspecialchars($row["provider_message"] ?? "");
                                    ?></textarea>

                                    <button type="submit"
                                            name="send_update"
                                            class="btn btn-small">
                                        Send Update
                                    </button>

                                </form>

                            <?php } ?>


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
                        <td colspan="7">No appointments found.</td>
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
