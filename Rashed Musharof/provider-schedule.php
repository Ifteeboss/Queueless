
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


// Days of the week

$days = array(
    0 => "Sunday",
    1 => "Monday",
    2 => "Tuesday",
    3 => "Wednesday",
    4 => "Thursday",
    5 => "Friday",
    6 => "Saturday"
);


// Allowed booking intervals

$intervals = array(15, 30, 60);


// Message

$message = "";


// Default form values

$scheduleId = 0;
$day = "";
$startTime = "";
$endTime = "";
$capacity = 1;
$bookingInterval = 15;


// Save schedule

if (isset($_POST["save_schedule"]))
{
    $scheduleId = (int)$_POST["schedule_id"];

    $day = (int)$_POST["day"];

    $startTime = $_POST["start_time"];

    $endTime = $_POST["end_time"];

    $capacity = (int)$_POST["capacity"];

    $bookingInterval = (int)$_POST["booking_interval"];


    if (!isset($days[$day]))
    {
        $message = "Please select a valid day.";
    }
    else if ($startTime == "" || $endTime == "")
    {
        $message = "Please enter both start and end times.";
    }
    else if ($startTime >= $endTime)
    {
        $message = "End time must be later than start time.";
    }
    else if ($capacity <= 0)
    {
        $message = "Capacity must be at least 1.";
    }
    else if (!in_array($bookingInterval, $intervals))
    {
        $message = "Please select a valid booking interval.";
    }
    else
    {
        if ($scheduleId > 0)
        {
            $sql = "UPDATE provider_schedules

                    SET day_of_week = $day,
                        start_time = '$startTime',
                        end_time = '$endTime',
                        capacity = $capacity,
                        booking_interval = $bookingInterval

                    WHERE schedule_id = $scheduleId
                    AND provider_id = $providerId";
        }
        else
        {
            $sql = "INSERT INTO provider_schedules

                    (provider_id, day_of_week, start_time,
                     end_time, capacity, booking_interval)

                    VALUES

                    ($providerId, $day, '$startTime',
                     '$endTime', $capacity, $bookingInterval)";
        }


        if (mysqli_query($conn, $sql))
        {
            header("Location: provider-schedule.php?message=saved");
            exit;
        }
        else
        {
            $message = "Unable to save schedule. This working period may already exist.";
        }
    }
}


// Delete schedule

if (isset($_POST["delete_schedule"]))
{
    $scheduleId = (int)$_POST["schedule_id"];

    $sql = "DELETE FROM provider_schedules

            WHERE schedule_id = $scheduleId
            AND provider_id = $providerId";


    if (mysqli_query($conn, $sql))
    {
        header("Location: provider-schedule.php?message=deleted");
        exit;
    }
    else
    {
        $message = "Unable to delete schedule.";
    }
}


// Activate or deactivate schedule

if (isset($_POST["change_status"]))
{
    $scheduleId = (int)$_POST["schedule_id"];

    $sql = "UPDATE provider_schedules

            SET is_active = IF(is_active = 1, 0, 1)

            WHERE schedule_id = $scheduleId
            AND provider_id = $providerId";


    if (mysqli_query($conn, $sql))
    {
        header("Location: provider-schedule.php?message=updated");
        exit;
    }
    else
    {
        $message = "Unable to update schedule.";
    }
}


// Load schedule for editing

if (isset($_GET["edit"]))
{
    $scheduleId = (int)$_GET["edit"];

    $sql = "SELECT schedule_id, day_of_week, start_time, end_time,
               capacity, booking_interval

        FROM provider_schedules

        WHERE schedule_id = $scheduleId
        AND provider_id = $providerId";

    $result = mysqli_query($conn, $sql);


    if ($result && mysqli_num_rows($result) == 1)
    {
        $schedule = mysqli_fetch_assoc($result);

        $day = $schedule["day_of_week"];

        $startTime = $schedule["start_time"];

        $endTime = $schedule["end_time"];

        $capacity = $schedule["capacity"];

        $bookingInterval = $schedule["booking_interval"];
    }
    else
    {
        $message = "Schedule not found.";

        $scheduleId = 0;
    }
}


// Messages after redirect

if (isset($_GET["message"]))
{
    if ($_GET["message"] == "saved")
    {
        $message = "Schedule saved successfully.";
    }
    else if ($_GET["message"] == "deleted")
    {
        $message = "Schedule deleted successfully.";
    }
    else if ($_GET["message"] == "updated")
    {
        $message = "Schedule status updated.";
    }
}


// Get all provider schedules

$sql = "SELECT schedule_id, day_of_week, start_time, end_time,
               capacity, booking_interval, is_active

        FROM provider_schedules

        WHERE provider_id = $providerId

        ORDER BY day_of_week, start_time";

$schedulesResult = mysqli_query($conn, $sql);


// Clean output

function clean($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Schedule - QueueLess</title>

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

        <a href="provider-schedule.php" class="active">My Schedule</a>

        <a href="provider-sales.php">Sales</a>

        <a href="provider-profile.php">Shop profile</a>

    </div>


    <!-- Main content -->

    <div class="main">


        <div class="topbar">

            <h1>My Schedule</h1>

            <span>

                <?php echo clean($provider["shop_name"]); ?>

                |

                <a href="../php/logout.php">Logout</a>

            </span>

        </div>


        <p class="service-type-note">

            Set your weekly working days, working hours,
            customer capacity and appointment starting-time interval.

        </p>


        <!-- Message -->

        <?php if ($message != "") { ?>

            <div class="schedule-message">

                <?php echo clean($message); ?>

            </div>

        <?php } ?>


        <!-- Schedule form -->

        <div class="form-box">


            <h2>

                <?php echo ($scheduleId > 0) ? "Edit Working Period" : "Add Working Period"; ?>

            </h2>


            <form method="POST" action="">


                <input type="hidden"
                       name="schedule_id"
                       value="<?php echo $scheduleId; ?>">


                <!-- Select Day -->

                <label>Select Day</label>

                <select name="day" required>

                    <option value="">Choose a day</option>

                    <?php foreach ($days as $number => $dayName) { ?>

                        <option value="<?php echo $number; ?>"

                            <?php if ((string)$day === (string)$number) echo "selected"; ?>>

                            <?php echo $dayName; ?>

                        </option>

                    <?php } ?>

                </select>


                <!-- Starting Time -->

                <label>Starting Time</label>

                <input type="time"
                       name="start_time"
                       value="<?php echo clean($startTime); ?>"
                       required>


                <!-- Ending Time -->

                <label>Ending Time</label>

                <input type="time"
                       name="end_time"
                       value="<?php echo clean($endTime); ?>"
                       required>


                <!-- Customer Capacity -->

                <label>Customer Capacity</label>

                <input type="number"
                       name="capacity"
                       min="1"
                       value="<?php echo clean($capacity); ?>"
                       required>


                <p class="schedule-help">

                    Example: Capacity 3 means up to 3 customers
                    can be served simultaneously during this working period.

                </p>


                <!-- Booking Interval -->

                <label>Appointment Starting-Time Interval</label>

                <select name="booking_interval" required>

                    <option value="15"
                        <?php if ($bookingInterval == 15) echo "selected"; ?>>

                        Every 15 minutes

                    </option>


                    <option value="30"
                        <?php if ($bookingInterval == 30) echo "selected"; ?>>

                        Every 30 minutes

                    </option>


                    <option value="60"
                        <?php if ($bookingInterval == 60) echo "selected"; ?>>

                        Every 60 minutes

                    </option>

                </select>


                <p class="schedule-help">

                    This controls how frequently customers can select
                    a new appointment starting time.

                </p>


                <!-- Save Button -->

                <button type="submit"
                        name="save_schedule"
                        class="btn">

                    <?php echo ($scheduleId > 0) ? "Update Schedule" : "Save Schedule"; ?>

                </button>


                <?php if ($scheduleId > 0) { ?>

                    <a href="provider-schedule.php" class="btn btn-outline">

                        Cancel

                    </a>

                <?php } ?>


            </form>

        </div>


        <!-- Weekly schedule table -->

        <h2>My Weekly Working Hours</h2>


        <div class="table-wrap">


            <table>


                <tr>

                    <th>Day</th>

                    <th>Start Time</th>

                    <th>End Time</th>

                    <th>Capacity</th>

                    <th>Interval</th>

                    <th>Status</th>

                    <th>Actions</th>

                </tr>


                <?php

                if ($schedulesResult && mysqli_num_rows($schedulesResult) > 0)
                {
                    while ($row = mysqli_fetch_assoc($schedulesResult))
                    {

                ?>


                    <tr>


                        <td>

                            <?php echo $days[$row["day_of_week"]]; ?>

                        </td>


                        <td>

                            <?php echo date("h:i A", strtotime($row["start_time"])); ?>

                        </td>


                        <td>

                            <?php echo date("h:i A", strtotime($row["end_time"])); ?>

                        </td>


                        <td>

                            <?php echo $row["capacity"]; ?> customers

                        </td>


                        <td>

                            Every <?php echo $row["booking_interval"]; ?> minutes

                        </td>


                        <td>

                            <?php if ($row["is_active"] == 1) { ?>

                                <span class="badge approved">Active</span>

                            <?php } else { ?>

                                <span class="badge rejected">Inactive</span>

                            <?php } ?>

                        </td>


                        <td>


                            <!-- Edit -->

                            <a href="provider-schedule.php?edit=<?php echo $row["schedule_id"]; ?>"
                               class="btn btn-small btn-outline">

                                Edit

                            </a>


                            <!-- Activate or deactivate -->

                            <form method="POST"
                                  action=""
                                  style="display:inline;">

                                <input type="hidden"
                                       name="schedule_id"
                                       value="<?php echo $row["schedule_id"]; ?>">

                                <button type="submit"
                                        name="change_status"
                                        class="btn btn-small">

                                    <?php echo ($row["is_active"] == 1) ? "Deactivate" : "Activate"; ?>

                                </button>

                            </form>


                            <!-- Delete -->

                            <form method="POST"
                                  action=""
                                  style="display:inline;"
                                  onsubmit="return confirm('Delete this working period?');">

                                <input type="hidden"
                                       name="schedule_id"
                                       value="<?php echo $row["schedule_id"]; ?>">

                                <button type="submit"
                                        name="delete_schedule"
                                        class="btn btn-small btn-danger">

                                    Delete

                                </button>

                            </form>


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

                            No working hours added yet.

                        </td>

                    </tr>


                <?php } ?>


            </table>


        </div>


    </div>


</div>


</body>

</html>
