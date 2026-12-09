
<?php

require_once "db.php";

// Initialize variables
$providerId = 0;
$shop = null;
$services = [];
$hoursText = "Not available";


// Get shop ID from URL
if (isset($_GET["shop"]))
{
    $providerId = (int)$_GET["shop"];
}


// Check whether shop ID is valid
if ($providerId > 0)
{
    // Get shop information
    $sql = "SELECT
                providers.provider_id,
                providers.shop_name,
                providers.address,
                providers.area,
                providers.description,
                providers.image,
                providers.opening_time,
                providers.closing_time,
                providers.off_day,
                categories.name AS category,
                users.phone,
                users.email
            FROM providers
            INNER JOIN users
                ON providers.user_id = users.user_id
            INNER JOIN categories
                ON providers.category_id = categories.category_id
            WHERE providers.provider_id = $providerId
            AND providers.approval_status = 'approved'";

    $result = mysqli_query($conn, $sql);


    // Check whether shop information was found
    if ($result && mysqli_num_rows($result) > 0)
    {
        $shop = mysqli_fetch_assoc($result);


        // Get active services of this shop
        $sql = "SELECT
                    service_id,
                    name,
                    price,
                    duration_minutes
                FROM services
                WHERE provider_id = $providerId
                AND is_active = 1";

        $serviceResult = mysqli_query($conn, $sql);


        // Store all services
        if ($serviceResult)
        {
            while ($row = mysqli_fetch_assoc($serviceResult))
            {
                $services[] = $row;
            }
        }


        // Get opening and closing hours
        if (!empty($shop["opening_time"]) && !empty($shop["closing_time"]))
        {
            $openingTime = substr($shop["opening_time"], 0, 5);

            $closingTime = substr($shop["closing_time"], 0, 5);

            $hoursText = $openingTime . " - " . $closingTime;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Shop Details | QueueLess</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../css/shop-details.css">

</head>

<body>

    <nav class="navbar">

        <div class="logo">

            <a href="../shops.html">QueueLess</a>

        </div>

        <div class="nav-links">

            <a href="../shops.html">Back to Shops</a>

        </div>

    </nav>


    <main class="details-container">

        <?php

        // Check whether shop information was found
        if ($shop != null)
        {

        ?>

            <!-- Shop Header -->

            <section class="shop-header">

                <div class="shop-image">

                    <?php

                    if (!empty($shop["image"]))
                    {

                    ?>

                        <img
                            src="../<?php echo htmlspecialchars($shop["image"]); ?>"
                            alt="Shop Image"
                        >

                    <?php

                    }
                    else
                    {

                    ?>

                        <p>Shop Image Not Available</p>

                    <?php

                    }

                    ?>

                </div>


                <div class="shop-intro">

                    <span class="category">

                        <?php echo htmlspecialchars($shop["category"]); ?>

                    </span>


                    <h1>

                        <?php echo htmlspecialchars($shop["shop_name"]); ?>

                    </h1>


                    <p>

                        <?php

                        if (!empty($shop["description"]))
                        {
                            echo htmlspecialchars($shop["description"]);
                        }
                        else
                        {
                            echo "No description available.";
                        }

                        ?>

                    </p>


                    <div class="shop-rating">

                        <span>Rating: Not available</span>

                        <span><?php echo htmlspecialchars($hoursText); ?></span>

                    </div>

                </div>

            </section>


            <!-- Shop Information -->

            <section class="information-section">

                <h2>Shop Information</h2>

                <div class="information-grid">


                    <div class="info-card">

                        <h3>Address</h3>

                        <p>

                            <?php

                            if (!empty($shop["address"]))
                            {
                                echo htmlspecialchars($shop["address"]);
                            }
                            else
                            {
                                echo "Not available";
                            }

                            ?>

                        </p>

                    </div>


                    <div class="info-card">

                        <h3>Phone Number</h3>

                        <p>

                            <?php

                            if (!empty($shop["phone"]))
                            {
                                echo htmlspecialchars($shop["phone"]);
                            }
                            else
                            {
                                echo "Not available";
                            }

                            ?>

                        </p>

                    </div>


                    <div class="info-card">

                        <h3>Email</h3>

                        <p>

                            <?php

                            if (!empty($shop["email"]))
                            {
                                echo htmlspecialchars($shop["email"]);
                            }
                            else
                            {
                                echo "Not available";
                            }

                            ?>

                        </p>

                    </div>


                    <div class="info-card">

                        <h3>Opening Hours</h3>

                        <p>

                            <?php echo htmlspecialchars($hoursText); ?>

                            | Off day:

                            <?php

                            if (!empty($shop["off_day"]))
                            {
                                echo htmlspecialchars($shop["off_day"]);
                            }
                            else
                            {
                                echo "None";
                            }

                            ?>

                        </p>

                    </div>

                </div>

            </section>


            <!-- Available Services -->

            <section class="services-section">

                <h2>Available Services</h2>

                <div class="services-grid">

                    <?php

                    // Check whether services are available
                    if (count($services) > 0)
                    {

                        // Display each service
                        foreach ($services as $service)
                        {

                    ?>

                            <div class="service-card">

                                <h3>

                                    <?php echo htmlspecialchars($service["name"]); ?>

                                </h3>


                                <p>

                                    Duration:

                                    <?php echo (int)$service["duration_minutes"]; ?>

                                    minutes

                                </p>


                                <span class="service-price">

                                    ৳<?php echo htmlspecialchars($service["price"]); ?>

                                </span>

                            </div>

                    <?php

                        }

                    }
                    else
                    {

                    ?>

                        <p>No services available.</p>

                    <?php

                    }

                    ?>

                </div>

            </section>


            <!-- Appointment Section -->

            <section class="appointment-section">

                <div>

                    <h2>Book Your Appointment</h2>

                    <p>Choose this shop and book your next available slot.</p>

                </div>


                <button
                    onclick="window.location.href='../book.html?shop=<?php echo (int)$shop["provider_id"]; ?>'"
                >

                    Book Now

                </button>

            </section>


        <?php

        }
        else
        {

        ?>

            <!-- Shop Not Found -->

            <div style="text-align: center; padding: 80px 20px;">

                <h2>Shop Not Found</h2>

                <p>Sorry, we could not find this shop.</p>

                <br>

                <a href="../shops.html">Back to Shops</a>

            </div>

        <?php

        }

        ?>

    </main>


    <footer class="footer">

        <p>&copy; 2026 QueueLess. All rights reserved.</p>

    </footer>

</body>

</html>
