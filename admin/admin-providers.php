
<?php

session_start();
include("../php/db.php");

// Check admin login
if (!isset($_SESSION["user"]) || $_SESSION["user"]["role"] !== "admin")
{
    header("Location: ../login.html");
    exit;
}


// Admin action message
$message = "";


// Handle provider actions
if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $providerId = (int)$_POST["provider_id"];
    $action = $_POST["action"];

    // Get provider user ID
    $sqlUser = "SELECT user_id FROM providers WHERE provider_id=$providerId";
    $resultUser = mysqli_query($conn, $sqlUser);

    if ($resultUser && mysqli_num_rows($resultUser) == 1)
    {
        $provider = mysqli_fetch_assoc($resultUser);
        $userId = (int)$provider["user_id"];

        // Approve provider
        if ($action == "approve")
        {
            $sql = "UPDATE providers
                    SET approval_status='approved'
                    WHERE provider_id=$providerId";

            $result = mysqli_query($conn, $sql);

            if ($result)
            {
                $sqlAccount = "UPDATE users
                               SET status='active'
                               WHERE user_id=$userId AND role='provider'";

                mysqli_query($conn, $sqlAccount);

                $message = "Provider approved successfully.";
            }
        }

        // Reject provider
        else if ($action == "reject")
        {
            $sql = "UPDATE providers
                    SET approval_status='rejected'
                    WHERE provider_id=$providerId";

            $result = mysqli_query($conn, $sql);

            if ($result)
            {
                $message = "Provider registration rejected.";
            }
        }

        // Block provider
        else if ($action == "block")
        {
            $sql = "UPDATE users
                    SET status='blocked'
                    WHERE user_id=$userId AND role='provider'";

            $result = mysqli_query($conn, $sql);

            if ($result)
            {
                $message = "Provider blocked successfully.";
            }
        }

        // Unblock provider
        else if ($action == "unblock")
        {
            $sql = "UPDATE users
                    SET status='active'
                    WHERE user_id=$userId AND role='provider'";

            $result = mysqli_query($conn, $sql);

            if ($result)
            {
                $message = "Provider unblocked successfully.";
            }
        }
    }
    else
    {
        $message = "Provider not found.";
    }
}


// Get selected filter
$filter = "all";

if (isset($_GET["status"]))
{
    $filter = $_GET["status"];
}


// Get all providers
$sqlProviders = "SELECT
                    providers.provider_id,
                    providers.shop_name,
                    providers.area,
                    providers.address,
                    providers.approval_status,
                    users.user_id,
                    users.full_name,
                    users.email,
                    users.phone,
                    users.status AS user_status,
                    categories.name AS category_name

                 FROM providers

                 INNER JOIN users
                 ON providers.user_id = users.user_id

                 LEFT JOIN categories
                 ON providers.category_id = categories.category_id";


// Apply filters
if ($filter == "pending")
{
    $sqlProviders .= " WHERE providers.approval_status='pending'
                       AND users.status != 'blocked'";
}

else if ($filter == "approved")
{
    $sqlProviders .= " WHERE providers.approval_status='approved'
                       AND users.status != 'blocked'";
}

else if ($filter == "rejected")
{
    $sqlProviders .= " WHERE providers.approval_status='rejected'
                       AND users.status != 'blocked'";
}

else if ($filter == "blocked")
{
    $sqlProviders .= " WHERE users.status='blocked'";
}

$sqlProviders .= " ORDER BY providers.provider_id DESC";

$resultProviders = mysqli_query($conn, $sqlProviders);


// Get provider counts
$sqlPending = "SELECT COUNT(*) AS total
               FROM providers
               INNER JOIN users ON providers.user_id=users.user_id
               WHERE providers.approval_status='pending'
               AND users.status != 'blocked'";

$resultPending = mysqli_query($conn, $sqlPending);
$rowPending = mysqli_fetch_assoc($resultPending);
$totalPending = $rowPending["total"];


$sqlApproved = "SELECT COUNT(*) AS total
                FROM providers
                INNER JOIN users ON providers.user_id=users.user_id
                WHERE providers.approval_status='approved'
                AND users.status != 'blocked'";

$resultApproved = mysqli_query($conn, $sqlApproved);
$rowApproved = mysqli_fetch_assoc($resultApproved);
$totalApproved = $rowApproved["total"];


$sqlRejected = "SELECT COUNT(*) AS total
                FROM providers
                INNER JOIN users ON providers.user_id=users.user_id
                WHERE providers.approval_status='rejected'
                AND users.status != 'blocked'";

$resultRejected = mysqli_query($conn, $sqlRejected);
$rowRejected = mysqli_fetch_assoc($resultRejected);
$totalRejected = $rowRejected["total"];


$sqlBlocked = "SELECT COUNT(*) AS total
               FROM providers
               INNER JOIN users ON providers.user_id=users.user_id
               WHERE users.status='blocked'";

$resultBlocked = mysqli_query($conn, $sqlBlocked);
$rowBlocked = mysqli_fetch_assoc($resultBlocked);
$totalBlocked = $rowBlocked["total"];

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Providers | QueueLess</title>

    <link rel="stylesheet" href="../css/admin-providers.css">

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

        <a href="admin-providers.php" class="active">Providers</a>

        <a href="admin-users.php">Users</a>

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

            <h2>Manage Providers</h2>

            <p>Review and manage registered service providers.</p>

        </div>

    </div>


    <!-- PAGE CONTENT -->

    <div class="content">

        <h2>Provider Management</h2>

        <p class="description">
            View shop registrations and manage provider accounts.
        </p>


        <!-- MESSAGE -->

        <?php if (!empty($message)) { ?>

            <div class="message">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php } ?>


        <!-- PROVIDER COUNTS -->

        <div class="provider-stats">

            <div class="provider-stat">

                <h3>Pending</h3>

                <h1><?php echo $totalPending; ?></h1>

            </div>


            <div class="provider-stat">

                <h3>Approved</h3>

                <h1><?php echo $totalApproved; ?></h1>

            </div>


            <div class="provider-stat">

                <h3>Rejected</h3>

                <h1><?php echo $totalRejected; ?></h1>

            </div>


            <div class="provider-stat">

                <h3>Blocked</h3>

                <h1><?php echo $totalBlocked; ?></h1>

            </div>

        </div>


        <!-- FILTER TABS -->

        <div class="filter-section">

            <a href="admin-providers.php"
               class="<?php if ($filter == 'all') echo 'active'; ?>">
                All Providers
            </a>

            <a href="admin-providers.php?status=pending"
               class="<?php if ($filter == 'pending') echo 'active'; ?>">
                Pending
            </a>

            <a href="admin-providers.php?status=approved"
               class="<?php if ($filter == 'approved') echo 'active'; ?>">
                Approved
            </a>

            <a href="admin-providers.php?status=rejected"
               class="<?php if ($filter == 'rejected') echo 'active'; ?>">
                Rejected
            </a>

            <a href="admin-providers.php?status=blocked"
               class="<?php if ($filter == 'blocked') echo 'active'; ?>">
                Blocked
            </a>

        </div>


        <!-- PROVIDER TABLE -->

        <div class="table-container">

            <table>

                <thead>

                    <tr>

                        <th>Shop Name</th>

                        <th>Owner</th>

                        <th>Category</th>

                        <th>Area</th>

                        <th>Approval</th>

                        <th>Account</th>

                        <th>Actions</th>

                    </tr>

                </thead>


                <tbody>

                    <?php

                    if ($resultProviders && mysqli_num_rows($resultProviders) > 0)
                    {

                        while ($row = mysqli_fetch_assoc($resultProviders))
                        {

                    ?>

                        <tr>

                            <td>

                                <strong>
                                    <?php echo htmlspecialchars($row["shop_name"]); ?>
                                </strong>

                                <small>
                                    <?php echo htmlspecialchars($row["address"]); ?>
                                </small>

                            </td>


                            <td>

                                <?php echo htmlspecialchars($row["full_name"]); ?>

                                <small>
                                    <?php echo htmlspecialchars($row["email"]); ?>
                                </small>

                                <small>
                                    <?php echo htmlspecialchars($row["phone"]); ?>
                                </small>

                            </td>


                            <td>
                                <?php echo htmlspecialchars($row["category_name"] ?? "N/A"); ?>
                            </td>


                            <td>
                                <?php echo htmlspecialchars($row["area"]); ?>
                            </td>


                            <td>

                                <span class="status
                                <?php echo htmlspecialchars($row["approval_status"]); ?>">

                                    <?php echo ucfirst(htmlspecialchars($row["approval_status"])); ?>

                                </span>

                            </td>


                            <td>

                                <span class="status
                                <?php echo htmlspecialchars($row["user_status"]); ?>">

                                    <?php echo ucfirst(htmlspecialchars($row["user_status"])); ?>

                                </span>

                            </td>


                            <td>

                                <div class="action-buttons">


                                    <?php if ($row["user_status"] == "blocked") { ?>

                                        <form method="POST">

                                            <input type="hidden"
                                                   name="provider_id"
                                                   value="<?php echo $row["provider_id"]; ?>">

                                            <button type="submit"
                                                    name="action"
                                                    value="unblock"
                                                    class="unblock-btn">

                                                Unblock

                                            </button>

                                        </form>


                                    <?php } else { ?>


                                        <?php if ($row["approval_status"] != "approved") { ?>

                                            <form method="POST">

                                                <input type="hidden"
                                                       name="provider_id"
                                                       value="<?php echo $row["provider_id"]; ?>">

                                                <button type="submit"
                                                        name="action"
                                                        value="approve"
                                                        class="approve-btn">

                                                    Approve

                                                </button>

                                            </form>

                                        <?php } ?>


                                        <?php if ($row["approval_status"] == "pending") { ?>

                                            <form method="POST">

                                                <input type="hidden"
                                                       name="provider_id"
                                                       value="<?php echo $row["provider_id"]; ?>">

                                                <button type="submit"
                                                        name="action"
                                                        value="reject"
                                                        class="reject-btn">

                                                    Reject

                                                </button>

                                            </form>

                                        <?php } ?>


                                        <form method="POST"
                                              onsubmit="return confirm('Are you sure you want to block this provider?');">

                                            <input type="hidden"
                                                   name="provider_id"
                                                   value="<?php echo $row["provider_id"]; ?>">

                                            <button type="submit"
                                                    name="action"
                                                    value="block"
                                                    class="block-btn">

                                                Block

                                            </button>

                                        </form>


                                    <?php } ?>


                                </div>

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

                                No providers found.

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
