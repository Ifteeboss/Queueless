
<?php

session_start();

include("../php/db.php");

// Check manager login
if (!isset($_SESSION["user"]) || $_SESSION["user"]["role"] !== "manager")
{
    header("Location: ../login.html");
    exit;
}

$managerName = $_SESSION["user"]["name"];


// Total Customers
$sqlCustomer = "SELECT * FROM users WHERE role='customer'";
$resultCustomer = mysqli_query($conn, $sqlCustomer);
$totalCustomers = mysqli_num_rows($resultCustomer);


// Total Providers
$sqlProvider = "SELECT * FROM providers";
$resultProvider = mysqli_query($conn, $sqlProvider);
$totalProviders = mysqli_num_rows($resultProvider);


// Total Appointments
$sqlAppointments = "SELECT * FROM appointments";
$resultAppointments = mysqli_query($conn, $sqlAppointments);
$totalAppointments = mysqli_num_rows($resultAppointments);


// Pending Approvals
$sqlPending = "SELECT * FROM providers
               WHERE approval_status='pending'";
$resultPending = mysqli_query($conn, $sqlPending);
$totalPending = mysqli_num_rows($resultPending);

?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manager Dashboard | QueueLess</title>

    <link rel="stylesheet" href="../css/admin-dashboard.css">

</head>

<body>


<!-- SIDEBAR -->

<div class="sidebar">

    <div class="logo">

        QueueLess

        <span>MANAGER PANEL</span>

    </div>


    <nav>

        <a href="manager-dashboard.php" class="active">
            Dashboard
        </a>

        <a href="manager-providers.php">
            Providers
        </a>

        <a href="manager-users.php">
            Users
        </a>

    </nav>


    <div class="sidebar-bottom">

        <a href="../php/logout.php">
            Logout
        </a>

    </div>

</div>



<!-- MAIN CONTENT -->

<div class="main-content">


    <div class="topbar">

        <div>

            <h2>Manager Dashboard</h2>

            <p>
                Welcome, <?php echo htmlspecialchars($managerName); ?>!
            </p>

        </div>

    </div>



    <div class="content">


        <h2>Platform Overview</h2>

        <p class="description">
            Monitor QueueLess platform activity and provider registrations.
        </p>



        <!-- STATISTICS -->

        <div class="stats">


            <div class="stat-card">

                <div class="stat-icon">👥</div>

                <h3>Total Customers</h3>

                <h1><?php echo $totalCustomers; ?></h1>

            </div>



            <div class="stat-card">

                <div class="stat-icon">🏪</div>

                <h3>Total Providers</h3>

                <h1><?php echo $totalProviders; ?></h1>

            </div>



            <div class="stat-card">

                <div class="stat-icon">📅</div>

                <h3>Total Appointments</h3>

                <h1><?php echo $totalAppointments; ?></h1>

            </div>



            <div class="stat-card pending-card">

                <div class="stat-icon">⏳</div>

                <h3>Pending Approvals</h3>

                <h1><?php echo $totalPending; ?></h1>

            </div>


        </div>



        <!-- QUICK ACTIONS -->

        <div class="quick-section">


            <h2>Quick Actions</h2>


            <div class="quick-cards">


                <a href="manager-providers.php" class="quick-card">

                    <h3>Manage Providers</h3>

                    <p>
                        Review and approve provider registrations.
                    </p>

                    <span>View Providers →</span>

                </a>



                <a href="manager-users.php" class="quick-card">

                    <h3>View Users</h3>

                    <p>
                        View customer accounts registered on QueueLess.
                    </p>

                    <span>View Users →</span>

                </a>


            </div>


        </div>


    </div>


</div>


</body>

</html>
