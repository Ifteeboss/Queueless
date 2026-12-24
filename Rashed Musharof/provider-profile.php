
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

$sql = "SELECT provider_id, shop_name, address, opening_time, closing_time, off_day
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


// Available days

$days = array(
    "Saturday",
    "Sunday",
    "Monday",
    "Tuesday",
    "Wednesday",
    "Thursday",
    "Friday"
);


// --------------------------------
// UPDATE SHOP PROFILE
// --------------------------------

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    // Get form information

    $shopName = trim($_POST["shop_name"] ?? "");

    $address = trim($_POST["address"] ?? "");

    $openingTime = $_POST["opening_time"] ?? "";

    $closingTime = $_POST["closing_time"] ?? "";

    $offDay = $_POST["off_day"] ?? "";


    // Check required information

    if (
        empty($shopName) ||
        empty($address) ||
        empty($openingTime) ||
        empty($closingTime) ||
        empty($offDay)
    )
    {
        $message = "Please fill in all fields.";
    }

    // Validate selected off day

    else if (!in_array($offDay, $days))
    {
        $message = "Please select a valid off day.";
    }

    // Check opening and closing time

    else if ($openingTime >= $closingTime)
    {
        $message = "Closing time must be later than opening time.";
    }

    else
    {
        // Protect information

        $shopName = mysqli_real_escape_string($conn, $shopName);

        $address = mysqli_real_escape_string($conn, $address);

        $openingTime = mysqli_real_escape_string($conn, $openingTime);

        $closingTime = mysqli_real_escape_string($conn, $closingTime);

        $offDay = mysqli_real_escape_string($conn, $offDay);


        // Update provider information

        $sql = "UPDATE providers

                SET shop_name = '$shopName',
                    address = '$address',
                    opening_time = '$openingTime',
                    closing_time = '$closingTime',
                    off_day = '$offDay'

                WHERE provider_id = $providerId";


        if (mysqli_query($conn, $sql))
        {
            $message = "Shop profile updated successfully.";


            // Get updated provider information

        $sql = "SELECT provider_id, shop_name, address, opening_time, closing_time, off_day
        FROM providers
        WHERE provider_id = $providerId";

            $result = mysqli_query($conn, $sql);

            $provider = mysqli_fetch_assoc($result);
        }
        else
        {
            $message = "Unable to update shop profile.";
        }
    }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Shop Profile - QueueLess</title>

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

            <a href="provider-sales.php">Sales</a>

            <a href="provider-profile.php" class="active">Shop profile</a>

            <a href="provider-schedule.php">My Schedule</a>

        </div>


        <!-- Main Content -->

        <div class="main">


            <!-- Topbar -->

            <div class="topbar">

                <h1>Shop Profile</h1>

                <span>

                    <?php echo htmlspecialchars($provider["shop_name"]); ?>

                    |

                    <a href="../php/logout.php">Logout</a>

                </span>

            </div>


            <!-- Message -->

            <?php if ($message != "") { ?>

                <p><?php echo htmlspecialchars($message); ?></p>

            <?php } ?>


            <!-- Profile Form -->

            <form class="form-box"
                  style="margin-left:0"
                  method="POST">


                <!-- Shop Name -->

                <label>Shop Name</label>

                <input
                    type="text"
                    name="shop_name"
                    value="<?php echo htmlspecialchars($provider["shop_name"]); ?>"
                    required
                >


                <!-- Shop Address -->

                <label>Address</label>

                <input
                    type="text"
                    name="address"
                    value="<?php echo htmlspecialchars($provider["address"]); ?>"
                    required
                >


                <!-- Opening Time -->

                <label>General Opening Time</label>

                <input
                    type="time"
                    name="opening_time"
                    value="<?php echo htmlspecialchars(substr($provider["opening_time"], 0, 5)); ?>"
                    required
                >


                <!-- Closing Time -->

                <label>General Closing Time</label>

                <input
                    type="time"
                    name="closing_time"
                    value="<?php echo htmlspecialchars(substr($provider["closing_time"], 0, 5)); ?>"
                    required
                >


                <!-- Off Day -->

                <label>General Off Day</label>

                <select name="off_day" required>

                    <?php

                    foreach ($days as $day)
                    {
                        $selected = ($provider["off_day"] == $day) ? "selected" : "";

                    ?>

                        <option
                            value="<?php echo $day; ?>"
                            <?php echo $selected; ?>
                        >

                            <?php echo $day; ?>

                        </option>

                    <?php

                    }

                    ?>

                </select>


                <!-- General Shop Information -->

                <p>

                    General shop hours:

                    <span class="badge approved">Open</span>

                    until

                    <?php echo date("g:i A", strtotime($provider["closing_time"])); ?>

                </p>


                <p>

                    <strong>Appointment availability:</strong>

                    Manage your actual working days, time periods and customer capacity from My Schedule.

                </p>


                <!-- Save Button -->

                <button class="btn" type="submit">

                    Save Profile

                </button>


            </form>


        </div>

    </div>


</body>

</html>
