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

$sql = "SELECT
            providers.provider_id,
            providers.shop_name,
            categories.name AS category

        FROM providers

        INNER JOIN categories
            ON providers.category_id = categories.category_id

        WHERE providers.user_id = $userId";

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


// --------------------------------
// DELETE SERVICE
// --------------------------------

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
        $message = "Unable to delete service. It may already have appointments.";
    }
}


// --------------------------------
// SAVE SERVICE
// --------------------------------

if (isset($_POST["save_service"]))
{
    $serviceId = (int)$_POST["service_id"];

    $serviceName = trim($_POST["service_name"]);

    $price = ($_POST["price"] == "") ? 0 : (float)$_POST["price"];

    $duration = ($_POST["duration"] == "") ? 0 : (int)$_POST["duration"];


    // Validate service information

    if ($serviceName == "")
    {
        $message = "Please enter a service name.";
    }
    else if ($price < 0)
    {
        $message = "Price cannot be negative.";
    }
    else if ($duration <= 0)
    {
        $message = "Please enter a valid service duration.";
    }
    else
    {
        $serviceName = mysqli_real_escape_string($conn, $serviceName);


        // Update existing service

        if ($serviceId > 0)
        {
            $sql = "UPDATE services

                    SET name = '$serviceName',
                        price = $price,
                        duration_minutes = $duration

                    WHERE service_id = $serviceId
                    AND provider_id = $providerId";
        }

        // Insert new service

        else
        {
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


// --------------------------------
// LOAD SERVICE FOR EDITING
// --------------------------------

if (isset($_GET["edit"]))
{
    $serviceId = (int)$_GET["edit"];

    $sql = "SELECT service_id, name, price, duration_minutes

            FROM services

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


// --------------------------------
// GET ALL SERVICES
// --------------------------------

$sql = "SELECT service_id, name, price, duration_minutes

        FROM services

        WHERE provider_id = $providerId

        ORDER BY service_id DESC";

$servicesResult = mysqli_query($conn, $sql);


// --------------------------------
// CLEAN OUTPUT
// --------------------------------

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

    <title>Services - QueueLess</title>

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

        <a href="provider-services.php" class="active">Services</a>

        <a href="provider-sales.php">Sales</a>

        <a href="provider-profile.php">Shop profile</a>

        <a href="provider-schedule.php">My Schedule</a>

    </div>


    <!-- Main Content -->

    <div class="main">


        <!-- Topbar -->

        <div class="topbar">

            <h1>Services</h1>

            <span>

                <?php echo clean($provider["shop_name"]); ?>

                |

                <a href="../php/logout.php">Logout</a>

            </span>

        </div>


        <!-- Category Information -->

        <p class="service-type-note">

            Category:

            <?php echo clean($provider["category"]); ?>

            — Timetable-based appointments

        </p>


        <!-- Success or Error Message -->

        <?php if ($message != "") { ?>

            <p class="service-message">

                <?php echo clean($message); ?>

            </p>

        <?php } ?>


        <!-- Add or Edit Service -->

        <div class="service-form-card">


            <h2>

                <?php

                if ($serviceId > 0)
                {
                    echo "Edit service";
                }
                else
                {
                    echo "Add new service";
                }

                ?>

            </h2>


            <form method="POST">


                <input
                    type="hidden"
                    name="service_id"
                    value="<?php echo $serviceId; ?>"
                >


                <!-- Service Name -->

                <label>Service name</label>

                <input
                    type="text"
                    name="service_name"
                    value="<?php echo clean($serviceName); ?>"
                    placeholder="Example: General Consultation"
                    required
                >


                <!-- Service Price -->

                <label>Price (BDT) — optional</label>

                <input
                    type="number"
                    name="price"
                    min="0"
                    step="0.01"
                    value="<?php echo clean($price); ?>"
                    placeholder="Enter price"
                >


                <!-- Service Duration -->

                <label>Duration (minutes)</label>

                <input
                    type="number"
                    name="duration"
                    min="1"
                    value="<?php echo clean($duration); ?>"
                    placeholder="Example: 30"
                    required
                >


                <!-- Save Button -->

                <button
                    class="btn"
                    type="submit"
                    name="save_service"
                >

                    Save service

                </button>


            </form>


        </div>


        <!-- Service List -->

        <h2 class="section-title">Your services</h2>


        <div class="table-wrap">


            <table>


                <tr>

                    <th>Service</th>

                    <th>Price</th>

                    <th>Duration</th>

                    <th>Actions</th>

                </tr>


                <?php

                if ($servicesResult && mysqli_num_rows($servicesResult) > 0)
                {
                    while ($row = mysqli_fetch_assoc($servicesResult))
                    {

                ?>


                <tr>


                    <!-- Service Name -->

                    <td>

                        <?php echo clean($row["name"]); ?>

                    </td>


                    <!-- Service Price -->

                    <td>

                        <?php echo number_format($row["price"], 2); ?> BDT

                    </td>


                    <!-- Service Duration -->

                    <td>

                        <?php echo (int)$row["duration_minutes"]; ?> min

                    </td>


                    <!-- Actions -->

                    <td>


                        <!-- Edit Button -->

                        <a
                            class="btn btn-small btn-outline"
                            href="provider-services.php?edit=<?php echo $row["service_id"]; ?>"
                        >

                            Edit

                        </a>


                        <!-- Delete Button -->

                        <form method="POST" style="display:inline">


                            <input
                                type="hidden"
                                name="service_id"
                                value="<?php echo $row["service_id"]; ?>"
                            >


                            <button
                                class="btn btn-small btn-danger"
                                type="submit"
                                name="delete_service"
                                onclick="return confirm('Delete this service?')"
                            >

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

                    <td colspan="4">

                        No services found. Add your first service.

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