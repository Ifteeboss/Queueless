
<?php

session_start();
include("../php/db.php");

// Check admin login
if (!isset($_SESSION["user"]) || $_SESSION["user"]["role"] !== "admin")
{
    header("Location: ../login.html");
    exit;
}


// Message
$message = "";


// Handle block and unblock actions
if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $userId = (int)$_POST["user_id"];
    $action = $_POST["action"];

    // Prevent admin accounts from being blocked
    if ($userId > 0 && ($action == "block" || $action == "unblock"))
    {
        $sqlCheck = "SELECT user_id, role FROM users WHERE user_id=$userId";
        $resultCheck = mysqli_query($conn, $sqlCheck);

        if ($resultCheck && mysqli_num_rows($resultCheck) == 1)
        {
            $user = mysqli_fetch_assoc($resultCheck);

            if ($user["role"] == "customer" || $user["role"] == "provider")
            {
                if ($action == "block")
                {
                    $sqlUpdate = "UPDATE users
                                  SET status='blocked'
                                  WHERE user_id=$userId";

                    $resultUpdate = mysqli_query($conn, $sqlUpdate);

                    if ($resultUpdate)
                    {
                        $message = "User blocked successfully.";
                    }
                }

                else if ($action == "unblock")
                {
                    $sqlUpdate = "UPDATE users
                                  SET status='active'
                                  WHERE user_id=$userId";

                    $resultUpdate = mysqli_query($conn, $sqlUpdate);

                    if ($resultUpdate)
                    {
                        $message = "User unblocked successfully.";
                    }
                }
            }
            else
            {
                $message = "Admin accounts cannot be blocked from this page.";
            }
        }
        else
        {
            $message = "User not found.";
        }
    }
}


// Get search value
$search = "";

if (isset($_GET["search"]))
{
    $search = trim($_GET["search"]);
}


// Get role filter
$roleFilter = "all";

if (isset($_GET["role"]))
{
    $roleFilter = $_GET["role"];
}


// Get status filter
$statusFilter = "all";

if (isset($_GET["status"]))
{
    $statusFilter = $_GET["status"];
}


// Build user query
$sqlUsers = "SELECT *
             FROM users
             WHERE 1=1";


// Search by name, email or phone
if (!empty($search))
{
    $safeSearch = mysqli_real_escape_string($conn, $search);

    $sqlUsers .= " AND (
                    full_name LIKE '%$safeSearch%'
                    OR email LIKE '%$safeSearch%'
                    OR phone LIKE '%$safeSearch%'
                   )";
}


// Filter by role
if ($roleFilter == "customer" || $roleFilter == "provider" || $roleFilter == "admin")
{
    $sqlUsers .= " AND role='$roleFilter'";
}


// Filter by account status
if ($statusFilter == "active" || $statusFilter == "blocked")
{
    $sqlUsers .= " AND status='$statusFilter'";
}


// Newest users first
$sqlUsers .= " ORDER BY user_id DESC";

$resultUsers = mysqli_query($conn, $sqlUsers);


// Get total user count
$sqlTotal = "SELECT COUNT(*) AS total FROM users";
$resultTotal = mysqli_query($conn, $sqlTotal);
$rowTotal = mysqli_fetch_assoc($resultTotal);
$totalUsers = $rowTotal["total"];


// Get customer count
$sqlCustomers = "SELECT COUNT(*) AS total
                 FROM users
                 WHERE role='customer'";

$resultCustomers = mysqli_query($conn, $sqlCustomers);
$rowCustomers = mysqli_fetch_assoc($resultCustomers);
$totalCustomers = $rowCustomers["total"];


// Get provider account count
$sqlProviders = "SELECT COUNT(*) AS total
                 FROM users
                 WHERE role='provider'";

$resultProviders = mysqli_query($conn, $sqlProviders);
$rowProviders = mysqli_fetch_assoc($resultProviders);
$totalProviders = $rowProviders["total"];


// Get blocked account count
$sqlBlocked = "SELECT COUNT(*) AS total
               FROM users
               WHERE status='blocked'";

$resultBlocked = mysqli_query($conn, $sqlBlocked);
$rowBlocked = mysqli_fetch_assoc($resultBlocked);
$totalBlocked = $rowBlocked["total"];

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Users | QueueLess</title>

    <link rel="stylesheet" href="../css/admin-users.css">

</head>

<body>


<!-- SIDEBAR -->

<div class="sidebar">

    <div class="logo">
        QueueLess
        <span>ADMIN PANEL</span>
    </div>

    <nav>

        <a href="admin-dashboard.php">Dashboard</a>

        <a href="admin-providers.php">Providers</a>

        <a href="admin-users.php" class="active">Users</a>

        <a href="admin-banners.php">Banners</a>

    </nav>

    <div class="sidebar-bottom">

        <a href="../php/logout.php">Logout</a>

    </div>

</div>


<!-- MAIN CONTENT -->

<div class="main-content">


    <!-- TOPBAR -->

    <div class="topbar">

        <div>

            <h2>Manage Users</h2>

            <p>View and manage QueueLess user accounts.</p>

        </div>

    </div>


    <!-- CONTENT -->

    <div class="content">

        <h2>User Management</h2>

        <p class="description">
            Search, view and manage customer and provider accounts.
        </p>


        <!-- MESSAGE -->

        <?php if (!empty($message)) { ?>

            <div class="message">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php } ?>


        <!-- USER STATISTICS -->

        <div class="user-stats">

            <div class="user-stat">

                <h3>Total Users</h3>

                <h1><?php echo $totalUsers; ?></h1>

            </div>


            <div class="user-stat">

                <h3>Customers</h3>

                <h1><?php echo $totalCustomers; ?></h1>

            </div>


            <div class="user-stat">

                <h3>Providers</h3>

                <h1><?php echo $totalProviders; ?></h1>

            </div>


            <div class="user-stat">

                <h3>Blocked Accounts</h3>

                <h1><?php echo $totalBlocked; ?></h1>

            </div>

        </div>


        <!-- SEARCH AND FILTER -->

        <div class="filter-card">

            <form method="GET" action="admin-users.php">

                <div class="search-box">

                    <label for="search">Search Users</label>

                    <input
                        type="text"
                        id="search"
                        name="search"
                        placeholder="Enter name, email or phone..."
                        value="<?php echo htmlspecialchars($search); ?>"
                    >

                </div>


                <div class="filter-box">

                    <label for="role">User Role</label>

                    <select name="role" id="role">

                        <option value="all" <?php if ($roleFilter == "all") echo "selected"; ?>>
                            All Roles
                        </option>

                        <option value="customer" <?php if ($roleFilter == "customer") echo "selected"; ?>>
                            Customers
                        </option>

                        <option value="provider" <?php if ($roleFilter == "provider") echo "selected"; ?>>
                            Providers
                        </option>

                        <option value="admin" <?php if ($roleFilter == "admin") echo "selected"; ?>>
                            Admins
                        </option>

                    </select>

                </div>


                <div class="filter-box">

                    <label for="status">Account Status</label>

                    <select name="status" id="status">

                        <option value="all" <?php if ($statusFilter == "all") echo "selected"; ?>>
                            All Status
                        </option>

                        <option value="active" <?php if ($statusFilter == "active") echo "selected"; ?>>
                            Active
                        </option>

                        <option value="blocked" <?php if ($statusFilter == "blocked") echo "selected"; ?>>
                            Blocked
                        </option>

                    </select>

                </div>


                <div class="filter-actions">

                    <button type="submit" class="search-btn">
                        Search
                    </button>

                    <a href="admin-users.php" class="reset-btn">
                        Reset
                    </a>

                </div>

            </form>

        </div>


        <!-- USERS TABLE -->

        <div class="table-heading">

            <h2>Registered Users</h2>

        </div>


        <div class="table-container">

            <table>

                <thead>

                    <tr>

                        <th>User ID</th>

                        <th>Full Name</th>

                        <th>Email</th>

                        <th>Phone</th>

                        <th>Role</th>

                        <th>Status</th>

                        <th>Action</th>

                    </tr>

                </thead>


                <tbody>

                    <?php

                    if ($resultUsers && mysqli_num_rows($resultUsers) > 0)
                    {

                        while ($row = mysqli_fetch_assoc($resultUsers))
                        {

                    ?>

                        <tr>

                            <td>
                                #<?php echo $row["user_id"]; ?>
                            </td>


                            <td>

                                <strong>
                                    <?php echo htmlspecialchars($row["full_name"]); ?>
                                </strong>

                            </td>


                            <td>
                                <?php echo htmlspecialchars($row["email"]); ?>
                            </td>


                            <td>
                                <?php echo htmlspecialchars($row["phone"]); ?>
                            </td>


                            <td>

                                <span class="role <?php echo htmlspecialchars($row["role"]); ?>">

                                    <?php echo ucfirst(htmlspecialchars($row["role"])); ?>

                                </span>

                            </td>


                            <td>

                                <span class="status <?php echo htmlspecialchars($row["status"]); ?>">

                                    <?php echo ucfirst(htmlspecialchars($row["status"])); ?>

                                </span>

                            </td>


                            <td>

                                <?php if ($row["role"] != "admin") { ?>


                                    <?php if ($row["status"] == "active") { ?>

                                        <form method="POST"
                                              onsubmit="return confirm('Are you sure you want to block this user?');">

                                            <input
                                                type="hidden"
                                                name="user_id"
                                                value="<?php echo $row["user_id"]; ?>"
                                            >

                                            <button
                                                type="submit"
                                                name="action"
                                                value="block"
                                                class="block-btn"
                                            >
                                                Block
                                            </button>

                                        </form>

                                    <?php } else { ?>

                                        <form method="POST">

                                            <input
                                                type="hidden"
                                                name="user_id"
                                                value="<?php echo $row["user_id"]; ?>"
                                            >

                                            <button
                                                type="submit"
                                                name="action"
                                                value="unblock"
                                                class="unblock-btn"
                                            >
                                                Unblock
                                            </button>

                                        </form>

                                    <?php } ?>


                                <?php } else { ?>

                                    <span class="admin-label">
                                        Protected
                                    </span>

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

                            <td colspan="7" class="no-data">

                                No users found.

                            </td>

                        </tr>

                    <?php

                    }

                    ?>

                </tbody>

            </table>

        </div>

    </div>

</div>


</body>
</html>
