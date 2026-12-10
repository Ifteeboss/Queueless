
<?php

session_start();

include("db.php");


// Check customer login
if (!isset($_SESSION["user"]) || $_SESSION["user"]["role"] != "customer")
{
    header("Location: ../login.html");
    exit;
}


// Get customer ID
$customerId = (int)$_SESSION["user"]["id"];


// Get selected appointment filter
$filter = "all";

if (isset($_GET["status"]))
{
    $filter = $_GET["status"];
}


// Allowed appointment filters
$allowedFilters = ["all", "pending", "approved", "completed", "rejected", "no_show"];

if (!in_array($filter, $allowedFilters))
{
    $filter = "all";
}


// Get customer appointments
$sql = "SELECT
            appointments.appointment_id,
            appointments.appointment_date,
            appointments.status,
            appointments.price,
            appointments.token_number,
            appointments.estimated_time,
            appointments.provider_message,

            providers.shop_name,

            services.name AS service_name

        FROM appointments

        INNER JOIN providers
            ON appointments.provider_id = providers.provider_id

        INNER JOIN services
            ON appointments.service_id = services.service_id

        WHERE appointments.customer_id = $customerId";


// Apply status filter
if ($filter != "all")
{
    $sql .= " AND appointments.status = '$filter'";
}


// Latest booked appointments first
$sql .= " ORDER BY appointments.appointment_id DESC";


$result = mysqli_query($conn, $sql);

if (!$result)
{
    die("Unable to load appointments: " . mysqli_error($conn));
}


// Count appointments
$totalAppointments = mysqli_num_rows($result);


// Display data safely
function clean($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>My Appointments | QueueLess</title>

    <!-- Correct CSS path -->
    <link rel="stylesheet" href="../css/style.css">


    <style>


:root {
    --brand: #0f766e;
    --brand-hover: #0d5e58;
    --brand-soft: #ccfbf1;
    --brand-tint: #f0fdfa;
    --text-main: #0f172a;
    --text-muted: #475569;
    --text-light: #64748b;
    --bg-page: #f8fafc;
    --bg-surface: #ffffff;
    --border-color: #e2e8f0;
    --radius-sm: 10px;
    --radius-md: 14px;
    --radius-lg: 18px;
    --shadow-sm: 0 2px 10px rgba(15, 23, 42, 0.05);
    --shadow-md: 0 12px 28px rgba(15, 23, 42, 0.09);
}

/* General design */

*,
*::before,
*::after {
    box-sizing: border-box;
}

body {
    margin: 0;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    font-family: "Inter", -apple-system, BlinkMacSystemFont, sans-serif;
    line-height: 1.55;
    color: var(--text-main);
    background: var(--bg-page);
    -webkit-font-smoothing: antialiased;
}

h1,
h2,
h3,
h4,
.logo a {
    font-family: "Plus Jakarta Sans", "Inter", sans-serif;
}


/* Navigation bar */

.navbar {
    position: sticky;
    top: 0;
    z-index: 100;
    height: 68px;
    padding: 0 max(24px, calc((100vw - 1180px) / 2));
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: var(--bg-surface);
    border-bottom: 1px solid var(--border-color);
}

.logo a {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    color: var(--brand);
    font-size: 1.45rem;
    font-weight: 800;
    letter-spacing: -0.025em;
    text-decoration: none;
}

.logo a::before {
    content: "Q";
    width: 32px;
    height: 32px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    color: #fff;
    background: var(--brand);
    font-size: 1.05rem;
    font-weight: 800;
}

.nav-links {
    display: flex;
    align-items: center;
    gap: 12px;
}

.nav-links a {
    padding: 8px 16px;
    border: 1.5px solid #cbd5e1;
    border-radius: 8px;
    color: var(--text-main);
    background: #fff;
    font-size: 0.88rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.15s ease;
}

.nav-links a:hover {
    border-color: var(--brand);
    color: var(--brand);
}

.nav-links a:last-of-type {
    padding-right: 18px;
    padding-left: 18px;
    border-color: var(--brand);
    color: #fff;
    background: var(--brand);
}

.nav-links a:last-of-type:hover {
    background: var(--brand-hover);
}


/* Main appointment page */

.appointments-page {
    width: 100%;
    max-width: 1180px;
    margin: 45px auto;
    padding: 0 20px 70px;
}


/* Page heading */

.appointments-heading {
    margin-bottom: 28px;
}

.appointments-heading h1 {
    margin: 0 0 10px;
    color: var(--text-main);
    font-size: clamp(2rem, 4vw, 2.5rem);
    font-weight: 800;
    letter-spacing: -0.025em;
}

.appointments-heading p {
    margin: 0;
    color: var(--text-light);
    font-size: 1rem;
}


/* Appointment filters */

.appointment-tabs {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 30px;
}

.appointment-tabs a {
    padding: 10px 22px;
    border: 1.5px solid var(--border-color);
    border-radius: 999px;
    color: var(--text-muted);
    background: var(--bg-surface);
    font-size: 0.9rem;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.18s ease;
}

.appointment-tabs a:hover {
    border-color: var(--brand);
    color: var(--brand);
    background: var(--brand-tint);
}

.appointment-tabs a.active {
    border-color: var(--brand);
    color: #fff;
    background: var(--brand);
    box-shadow: 0 6px 16px rgba(15, 118, 110, 0.22);
}


/* Appointment card */

.appointment-card {
    padding: 25px;
    margin-bottom: 24px;
    border: 1px solid var(--border-color);
    border-radius: var(--radius-lg);
    background: var(--bg-surface);
    box-shadow: var(--shadow-sm);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.appointment-card:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-md);
}


/* Card heading */

.appointment-card-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 15px;
    margin-bottom: 22px;
}

.appointment-card-header h2 {
    margin: 0 0 6px;
    color: var(--text-main);
    font-size: 1.2rem;
    font-weight: 800;
}

.appointment-card-header p {
    margin: 0;
    color: var(--text-light);
    font-size: 0.85rem;
}


/* Status badge */

.status-badge {
    display: inline-block;
    padding: 7px 14px;
    border-radius: 999px;
    font-size: 0.78rem;
    font-weight: 700;
    text-transform: capitalize;
    white-space: nowrap;
}

.status-pending {
    color: #92400e;
    background: #fef3c7;
}

.status-approved {
    color: #166534;
    background: #dcfce7;
}

.status-completed {
    color: #1e40af;
    background: #dbeafe;
}

.status-rejected {
    color: #991b1b;
    background: #fee2e2;
}

.status-no_show {
    color: #475569;
    background: #e2e8f0;
}


/* Appointment details */

.appointment-details {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
    padding: 22px;
    border-radius: var(--radius-md);
    background: var(--bg-page);
}

.detail-item small {
    display: block;
    margin-bottom: 6px;
    color: var(--text-light);
    font-size: 0.82rem;
}

.detail-item strong {
    color: var(--text-main);
    font-size: 0.95rem;
    font-weight: 700;
}


/* Token section */

.token-box {
    margin-top: 22px;
    padding: 22px;
    border: 1px solid var(--brand-soft);
    border-radius: var(--radius-md);
    background: var(--brand-tint);
}

.token-box h3 {
    margin: 0 0 18px;
    color: var(--brand-hover);
    font-size: 1.05rem;
    font-weight: 800;
}

.token-number {
    display: inline-block;
    margin-bottom: 18px;
    padding: 12px 22px;
    border-radius: 10px;
    color: #fff;
    background: var(--brand);
    font-size: 1.5rem;
    font-weight: 800;
    letter-spacing: 0.03em;
}

.token-info {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
}

.token-info small {
    display: block;
    margin-bottom: 6px;
    color: var(--text-light);
    font-size: 0.82rem;
}

.token-info strong {
    color: var(--brand-hover);
    font-size: 0.95rem;
    font-weight: 700;
}


/* Provider message */

.provider-message {
    margin-top: 20px;
    padding: 17px;
    border: 1px solid #bae6fd;
    border-radius: var(--radius-sm);
    color: #075985;
    background: #e0f2fe;
}

.provider-message h4 {
    margin: 0 0 8px;
    font-size: 0.95rem;
}

.provider-message p {
    margin: 0;
    font-size: 0.88rem;
    line-height: 1.7;
    white-space: pre-wrap;
    overflow-wrap: anywhere;
}


/* Waiting message */

.waiting-message {
    margin-top: 18px;
    padding: 15px;
    border: 1px solid #fde68a;
    border-radius: var(--radius-sm);
    color: #92400e;
    background: #fffbeb;
    font-size: 0.88rem;
    line-height: 1.7;
}


/* Empty appointments */

.empty-appointments {
    padding: 55px 20px;
    border: 1px dashed #cbd5e1;
    border-radius: var(--radius-lg);
    color: var(--text-muted);
    background: var(--bg-surface);
    text-align: center;
}

.empty-appointments h2 {
    margin: 0 0 10px;
    color: var(--text-main);
    font-size: 1.4rem;
}

.empty-appointments p {
    margin: 0 0 22px;
    color: var(--text-light);
    font-size: 0.95rem;
}

.browse-button {
    display: inline-block;
    padding: 12px 24px;
    border: 1px solid var(--brand);
    border-radius: 8px;
    color: #fff;
    background: var(--brand);
    font-size: 0.9rem;
    font-weight: 700;
    text-decoration: none;
    transition: background 0.15s ease;
}

.browse-button:hover {
    border-color: var(--brand-hover);
    background: var(--brand-hover);
}


/* Responsive design */

@media (max-width: 640px) {

    .navbar {
        height: 64px;
        padding: 0 16px;
    }

    .logo a {
        font-size: 1.2rem;
    }

    .nav-links {
        gap: 8px;
    }

    .nav-links a {
        padding: 7px 12px;
        font-size: 0.82rem;
    }

    .appointments-page {
        margin: 30px auto;
        padding: 0 16px 45px;
    }

    .appointments-heading h1 {
        font-size: 1.8rem;
    }

    .appointment-tabs {
        gap: 8px;
    }

    .appointment-tabs a {
        padding: 8px 14px;
        font-size: 0.82rem;
    }

    .appointment-card {
        padding: 18px;
    }

    .appointment-card-header {
        flex-direction: column;
    }

    .appointment-details,
    .token-info {
        grid-template-columns: 1fr;
        gap: 16px;
    }

    .token-box {
        padding: 17px;
    }

}

@media (max-width: 400px) {

    .logo a {
        font-size: 1.05rem;
    }

    .nav-links {
        gap: 6px;
    }

    .nav-links a {
        padding: 7px 9px;
        font-size: 0.76rem;
    }

}

    </style>

</head>


<body>


<!-- Navigation -->

<header class="navbar">

    <div class="logo">
        <a href="../shops.html">QueueLess</a>
    </div>

    <nav class="nav-links">

        <a href="../shops.html">Shops</a>

        <a href="logout.php">Logout</a>

    </nav>

</header>


<!-- Main content -->

<div class="appointments-page">


    <div class="appointments-heading">

        <h1>My Appointments</h1>

        <p>
            Track your tokens and check updates from your service providers.
        </p>

    </div>


    <!-- Appointment filters -->

    <div class="appointment-tabs">

        <a href="my-appointments.php?status=all"
           class="<?php if ($filter == 'all') echo 'active'; ?>">
            All
        </a>

        <a href="my-appointments.php?status=pending"
           class="<?php if ($filter == 'pending') echo 'active'; ?>">
            Pending
        </a>

        <a href="my-appointments.php?status=approved"
           class="<?php if ($filter == 'approved') echo 'active'; ?>">
            Approved
        </a>

        <a href="my-appointments.php?status=completed"
           class="<?php if ($filter == 'completed') echo 'active'; ?>">
            Completed
        </a>

        <a href="my-appointments.php?status=rejected"
           class="<?php if ($filter == 'rejected') echo 'active'; ?>">
            Rejected
        </a>

        <a href="my-appointments.php?status=no_show"
           class="<?php if ($filter == 'no_show') echo 'active'; ?>">
            No Show
        </a>

    </div>


    <?php

    // Check whether appointments exist

    if ($totalAppointments > 0)
    {

        while ($row = mysqli_fetch_assoc($result))
        {

            $statusClass = "status-" . $row["status"];

            $statusText = str_replace("_", " ", $row["status"]);

    ?>


        <!-- Appointment card -->

        <div class="appointment-card">


            <div class="appointment-card-header">

                <div>

                    <h2>
                        <?php echo clean($row["shop_name"]); ?>
                    </h2>

                    <p>
                        Appointment #<?php echo $row["appointment_id"]; ?>
                    </p>

                </div>


                <span class="status-badge <?php echo clean($statusClass); ?>">

                    <?php echo clean($statusText); ?>

                </span>

            </div>


            <!-- Appointment details -->

            <div class="appointment-details">


                <div class="detail-item">

                    <small>Service</small>

                    <strong>
                        <?php echo clean($row["service_name"]); ?>
                    </strong>

                </div>


                <div class="detail-item">

                    <small>Appointment Date</small>

                    <strong>
                        <?php echo date("d M Y", strtotime($row["appointment_date"])); ?>
                    </strong>

                </div>


                <div class="detail-item">

                    <small>Appointment Price</small>

                    <strong>
                        ৳<?php echo number_format((float)$row["price"], 2); ?>
                    </strong>

                </div>


                <div class="detail-item">

                    <small>Booking ID</small>

                    <strong>
                        <?php echo $row["appointment_id"]; ?>
                    </strong>

                </div>


            </div>


            <!-- Token information -->

            <div class="token-box">

                <h3>Your Queue Token</h3>


                <?php

                if (!empty($row["token_number"]))
                {

                    $tokenNumber = "T-" . str_pad($row["token_number"], 3, "0", STR_PAD_LEFT);

                ?>

                    <div class="token-number">

                        <?php echo clean($tokenNumber); ?>

                    </div>


                    <div class="token-info">


                        <div>

                            <small>Estimated Service Time</small>

                            <strong>

                                <?php

                                if (!empty($row["estimated_time"]))
                                {
                                    echo date("h:i A", strtotime($row["estimated_time"]));
                                }
                                else
                                {
                                    echo "Not updated yet";
                                }

                                ?>

                            </strong>

                        </div>


                        <div>

                            <small>Token Status</small>

                            <strong>
                                <?php echo clean($statusText); ?>
                            </strong>

                        </div>


                    </div>


                    <?php

                    // Display provider message

                    if (!empty($row["provider_message"]))
                    {

                    ?>

                        <div class="provider-message">

                            <h4>Message from your service provider</h4>

                            <p><?php echo clean($row["provider_message"]); ?></p>

                        </div>


                    <?php

                    }
                    else
                    {

                    ?>

                        <div class="waiting-message">

                            Your token has been generated.
                            Waiting for the service provider to send
                            an estimated time or additional instructions.

                        </div>

                    <?php

                    }

                    ?>


                <?php

                }
                else
                {

                ?>

                    <div class="waiting-message">

                        No token number is available for this appointment.

                    </div>

                <?php

                }

                ?>

            </div>


        </div>


    <?php

        }

    }
    else
    {

    ?>


        <!-- No appointments -->

        <div class="empty-appointments">

            <h2>No Appointments Found</h2>

            <p>
                You don't have any appointments in this section yet.
            </p>

            <a href="../shops.html" class="browse-button">
                Browse Shops
            </a>

        </div>


    <?php

    }

    mysqli_free_result($result);

    ?>


</div>


</body>

</html>
