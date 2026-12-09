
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


// Initialize variables
$message = "";

$serviceId = 0;
$serviceName = "";
$price = "";
$duration = "";


// Delete service
if (isset($_POST["delete_service"]))
{
    $serviceId = (int)$_POST["service_id"];

    $sql = "DELETE FROM services
            WHERE service_id = $serviceId
            AND provider_id = $providerId";

    if (mysqli_query($conn, $sql))
    {
        $message = "Service deleted successfully.";
    }
    else
    {
        $message = "Unable to delete service.";
    }
}


// Add or update service
if (isset($_POST["save_service"]))
{
    $serviceId = (int)$_POST["service_id"];

    $serviceName = trim($_POST["service_name"]);
    $price = (float)$_POST["price"];
    $duration = (int)$_POST["duration"];


    if (empty($serviceName) || $price <= 0 || $duration <= 0)
    {
        $message = "Please enter valid service information.";
    }
    else
    {
        $serviceName = mysqli_real_escape_string($conn, $serviceName);


        if ($serviceId > 0)
        {
            // Update existing service
            $sql = "UPDATE services
                    SET name = '$serviceName',
                        price = $price,
                        duration_minutes = $duration
                    WHERE service_id = $serviceId
                    AND provider_id = $providerId";
        }
        else
        {
            // Add new service
            $sql = "INSERT INTO services
                    (provider_id, name, price, duration_minutes, is_active)
                    VALUES
                    ($providerId, '$serviceName', $price, $duration, 1)";
        }


        if (mysqli_query($conn, $sql))
        {
            $message = "Service saved successfully.";

            $serviceId = 0;
            $serviceName = "";
            $price = "";
            $duration = "";
        }
        else
        {
            $message = "Unable to save service.";
        }
    }
}


// Load service information for editing
if (isset($_GET["edit"]))
{
    $serviceId = (int)$_GET["edit"];

    $sql = "SELECT * FROM services
            WHERE service_id = $serviceId
            AND provider_id = $providerId";

    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) == 1)
    {
        $service = mysqli_fetch_assoc($result);

        $serviceName = $service["name"];
        $price = $service["price"];
        $duration = $service["duration_minutes"];
    }
    else
    {
        $message = "Service not found.";
        $serviceId = 0;
    }
}


// Get all provider services
$sql = "SELECT * FROM services
        WHERE provider_id = $providerId
        ORDER BY service_id DESC";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Services - QueueLess</title>

    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/provider.css">
</head>

<body>

    <div class="layout">

        <div class="sidebar">

            <span class="brand">QueueLess</span>

            <a href="provider-dashboard.php">Dashboard</a>
            <a href="provider-appointments.php">Appointments</a>
            <a href="provider-services.php" class="active">Services</a>
            <a href="provider-sales.php">Sales</a>
            <a href="provider-profile.php">Shop profile</a>

        </div>


        <div class="main">

            <div class="topbar">

                <h1>Services</h1>

                <span>
                    <?php echo htmlspecialchars($provider["shop_name"]); ?> |
                    <a href="../../php/logout.php">Logout</a>
                </span>

            </div>


            <?php if ($message != "") { ?>

                <p><?php echo htmlspecialchars($message); ?></p>

            <?php } ?>


            <p>
                <a class="btn" href="provider-services.php">+ Add service</a>
            </p>

            <br>


            <div class="table-wrap">

                <table>

                    <tr>
                        <th>Service</th>
                        <th>Price</th>
                        <th>Duration</th>
                        <th></th>
                    </tr>


                    <?php

                    if ($result && mysqli_num_rows($result) > 0)
                    {
                        while ($row = mysqli_fetch_assoc($result))
                        {
                    ?>

                    <tr>

                        <td>
                            <?php echo htmlspecialchars($row["name"]); ?>
                        </td>

                        <td>
                            <?php echo number_format($row["price"], 2); ?> BDT
                        </td>

                        <td>
                            <?php echo $row["duration_minutes"]; ?> min
                        </td>

                        <td>

                            <a class="btn btn-small btn-outline"
                               href="provider-services.php?edit=<?php echo $row["service_id"]; ?>">
                                Edit
                            </a>


                            <form method="POST" style="display:inline">

                                <input type="hidden" name="service_id"
                                       value="<?php echo $row["service_id"]; ?>">

                                <button class="btn btn-small btn-danger"
                                        type="submit" name="delete_service"
                                        onclick="return confirm('Are you sure you want to delete this service?')">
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
                        <td colspan="4">No services found.</td>
                    </tr>

                    <?php
                    }
                    ?>

                </table>

            </div>


            <form class="card" style="max-width:360px; margin-top:24px"
                  method="POST">

                <h3>
                    <?php echo ($serviceId > 0) ? "Edit service" : "Add service"; ?>
                </h3>


                <input type="hidden" name="service_id"
                       value="<?php echo $serviceId; ?>">


                <label>Name</label>

                <input type="text" name="service_name"
                       value="<?php echo htmlspecialchars($serviceName); ?>"
                       required>


                <label>Price (BDT)</label>

                <input type="number" name="price" step="0.01" min="0.01"
                       value="<?php echo htmlspecialchars((string)$price); ?>"
                       required>


                <label>Duration (minutes)</label>

                <input type="number" name="duration" min="1"
                       value="<?php echo htmlspecialchars((string)$duration); ?>"
                       required>


                <button class="btn" type="submit" name="save_service">
                    Save
                </button>

            </form>

        </div>

    </div>

</body>
</html>
