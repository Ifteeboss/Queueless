
<?php

session_start();

include("../php/db.php");


// Check provider login
if (!isset($_SESSION["user"]) || $_SESSION["user"]["role"] != "provider")
{
    header("Location: ../../login.html");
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


// Update shop profile
if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $shopName = trim($_POST["shop_name"]);
    $address = trim($_POST["address"]);
    $openingTime = $_POST["opening_time"];
    $closingTime = $_POST["closing_time"];
    $offDay = $_POST["off_day"];


    if (empty($shopName) || empty($address) ||
        empty($openingTime) || empty($closingTime) || empty($offDay))
    {
        $message = "Please fill in all fields.";
    }
    else
    {
        $shopName = mysqli_real_escape_string($conn, $shopName);
        $address = mysqli_real_escape_string($conn, $address);
        $openingTime = mysqli_real_escape_string($conn, $openingTime);
        $closingTime = mysqli_real_escape_string($conn, $closingTime);
        $offDay = mysqli_real_escape_string($conn, $offDay);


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

            // Get updated information
            $sql = "SELECT * FROM providers WHERE provider_id = $providerId";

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

    <title>Shop profile - QueueLess</title>


   <link rel="stylesheet" href="../css/style.css">
   <link rel="stylesheet" href="../css/provider.css">
</head>

<body>

    <div class="layout">

        <div class="sidebar">

            <span class="brand">QueueLess</span>

            <a href="provider-dashboard.php">Dashboard</a>
            <a href="provider-appointments.php">Appointments</a>
            <a href="provider-services.php">Services</a>
            <a href="provider-sales.php">Sales</a>
            <a href="provider-profile.php" class="active">Shop profile</a>

        </div>


        <div class="main">

            <div class="topbar">

                <h1>Shop profile</h1>

                <span>
                    <?php echo htmlspecialchars($provider["shop_name"]); ?> |
                    <a href="../../php/logout.php">Logout</a>
                </span>

            </div>


            <?php if ($message != "") { ?>

                <p><?php echo htmlspecialchars($message); ?></p>

            <?php } ?>


            <form class="form-box" style="margin-left:0" method="POST">

                <label>Shop name</label>

                <input type="text" name="shop_name"
                       value="<?php echo htmlspecialchars($provider["shop_name"]); ?>"
                       required>


                <label>Address</label>

                <input type="text" name="address"
                       value="<?php echo htmlspecialchars($provider["address"]); ?>"
                       required>


                <label>Opening time</label>

                <input type="time" name="opening_time"
                       value="<?php echo htmlspecialchars(substr($provider["opening_time"], 0, 5)); ?>"
                       required>


                <label>Closing time</label>

                <input type="time" name="closing_time"
                       value="<?php echo htmlspecialchars(substr($provider["closing_time"], 0, 5)); ?>"
                       required>


                <label>Off day</label>

                <select name="off_day" required>

                    <?php

                    $days = ["Saturday", "Sunday", "Monday", "Tuesday",
                             "Wednesday", "Thursday", "Friday"];

                    foreach ($days as $day)
                    {
                        $selected = ($provider["off_day"] == $day) ? "selected" : "";
                    ?>

                        <option value="<?php echo $day; ?>" <?php echo $selected; ?>>
                            <?php echo $day; ?>
                        </option>

                    <?php
                    }
                    ?>

                </select>


                <p>
                    Preview:
                    <span class="badge approved">Open</span>
                    until <?php echo date("g A", strtotime($provider["closing_time"])); ?>
                </p>


                <button class="btn" type="submit">Save</button>

            </form>

        </div>

    </div>

</body>
</html>
