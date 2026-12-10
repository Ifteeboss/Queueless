
<?php

session_start();

include("../php/db.php");

// Check admin login
if (!isset($_SESSION["user"]) || $_SESSION["user"]["role"] !== "admin")
{
    header("Location: ../login.html");
    exit;
}


// Get admin name
$adminName = $_SESSION["user"]["name"];


// ======================================
// Total Customers
// ======================================

$sqlCustomer = "SELECT * FROM users
                WHERE role='customer'";

$resultCustomer = mysqli_query($conn, $sqlCustomer);

$totalCustomers = mysqli_num_rows($resultCustomer);


// ======================================
// Total Providers
// ======================================

$sqlProvider = "SELECT * FROM providers";

$resultProvider = mysqli_query($conn, $sqlProvider);

$totalProviders = mysqli_num_rows($resultProvider);


// ======================================
// Total Appointments
// ======================================

$sqlAppointments = "SELECT * FROM appointments";

$resultAppointments = mysqli_query($conn, $sqlAppointments);

$totalAppointments = mysqli_num_rows($resultAppointments);


// ======================================
// Pending Shop Approvals
// ======================================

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

    <title>Admin Dashboard | QueueLess</title>

    <link rel="stylesheet" href="../css/admin-dashboard.css">

</head>


<body>


    <!-- Sidebar -->

    <div class="sidebar">

        <div class="logo">

            QueueLess

            <span>ADMIN PANEL</span>

        </div>


        <nav>

            <a href="admin-dashboard.php" class="active">
                Dashboard
            </a>

            <a href="admin-providers.php">
                Providers
            </a>

            <a href="admin-users.php">
                Users
            </a>

            <a href="admin-banners.php">
                Banners
            </a>

        </nav>


        <div class="sidebar-bottom">

            <a href="../php/logout.php">
                Logout
            </a>

        </div>

    </div>



    <!-- Main Content -->

    <div class="main-content">


        <!-- Topbar -->

        <div class="topbar">

            <div>

                <h2>Admin Dashboard</h2>

                <p>
                    Welcome, <?php echo htmlspecialchars($adminName); ?>!
                </p>

            </div>

        </div>



        <!-- Dashboard Content -->

        <div class="content">


            <h2>Platform Overview</h2>

            <p class="description">

                Monitor your QueueLess platform from one place.

            </p>



            <!-- Statistics Cards -->

            <div class="stats">


                <!-- Total Customers -->

                <div class="stat-card">

                    <div class="stat-icon">👥</div>

                    <h3>Total Customers</h3>

                    <h1>
                        <?php echo $totalCustomers; ?>
                    </h1>

                </div>



                <!-- Total Providers -->

                <div class="stat-card">

                    <div class="stat-icon">🏪</div>

                    <h3>Total Providers</h3>

                    <h1>
                        <?php echo $totalProviders; ?>
                    </h1>

                </div>



                <!-- Total Appointments -->

                <div class="stat-card">

                    <div class="stat-icon">📅</div>

                    <h3>Total Appointments</h3>

                    <h1>
                        <?php echo $totalAppointments; ?>
                    </h1>

                </div>



                <!-- Pending Approvals -->

                <div class="stat-card pending-card">

                    <div class="stat-icon">⏳</div>

                    <h3>Pending Approvals</h3>

                    <h1>
                        <?php echo $totalPending; ?>
                    </h1>

                </div>


            </div>



            <!-- Quick Actions -->

            <div class="quick-section">


                <h2>Quick Actions</h2>


                <div class="quick-cards">


                    <!-- Manage Providers -->

                    <a href="admin-providers.php" class="quick-card">

                        <h3>Manage Providers</h3>

                        <p>
                            Review and approve new shop registrations.
                        </p>

                        <span>View Providers →</span>

                    </a>



                    <!-- Manage Users -->

                    <a href="admin-users.php" class="quick-card">

                        <h3>Manage Users</h3>

                        <p>
                            View and manage customer accounts.
                        </p>

                        <span>View Users →</span>

                    </a>



                    <!-- Manage Banners -->

                    <a href="admin-banners.php" class="quick-card">

                        <h3>Manage Banners</h3>

                        <p>
                            Add and manage promotional banners.
                        </p>

                        <span>View Banners →</span>

                    </a>


                </div>

            </div>


        </div>


    </div>


</body>

</html>
