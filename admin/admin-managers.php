
<?php

session_start();

include("../php/db.php");

// Check Superadmin login
if (!isset($_SESSION["user"]) || $_SESSION["user"]["role"] !== "admin")
{
    header("Location: ../login.html");
    exit;
}

$message = "";


// ======================================
// CREATE MANAGER
// ======================================

if ($_SERVER["REQUEST_METHOD"] == "POST" && $_POST["action"] == "create")
{
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $password = $_POST["password"];

    if (empty($name) || empty($password))
    {
        $message = "Name and password are required.";
    }

    else if (empty($email) && empty($phone))
    {
        $message = "Enter at least an email or phone number.";
    }

    else if (strlen($password) < 4)
    {
        $message = "Password must contain at least 4 characters.";
    }

    else
    {
        $name = mysqli_real_escape_string($conn, $name);
        $email = mysqli_real_escape_string($conn, $email);
        $phone = mysqli_real_escape_string($conn, $phone);

        // Check duplicate email or phone
        $sqlCheck = "SELECT user_id FROM users
                     WHERE (email='$email' AND email!='')
                     OR (phone='$phone' AND phone!='')";

        $resultCheck = mysqli_query($conn, $sqlCheck);

        if (mysqli_num_rows($resultCheck) > 0)
        {
            $message = "Email or phone number already exists.";
        }

        else
        {
            // Encrypt password
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            // Create manager account
            $sqlCreate = "INSERT INTO users
                          (full_name, email, phone, password_hash, role, status)
                          VALUES
                          ('$name', '$email', '$phone', '$passwordHash', 'manager', 'active')";

            if (mysqli_query($conn, $sqlCreate))
            {
                $message = "Manager account created successfully.";
            }
            else
            {
                $message = "Failed to create manager account.";
            }
        }
    }
}


// ======================================
// EDIT MANAGER
// ======================================

if ($_SERVER["REQUEST_METHOD"] == "POST" && $_POST["action"] == "edit")
{
    $userId = (int)$_POST["user_id"];

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $password = $_POST["password"];

    if ($userId > 0 && !empty($name) && (!empty($email) || !empty($phone)))
    {
        $name = mysqli_real_escape_string($conn, $name);
        $email = mysqli_real_escape_string($conn, $email);
        $phone = mysqli_real_escape_string($conn, $phone);

        // Check duplicate email or phone
        $sqlCheck = "SELECT user_id FROM users
                     WHERE user_id!=$userId
                     AND (
                         (email='$email' AND email!='')
                         OR (phone='$phone' AND phone!='')
                     )";

        $resultCheck = mysqli_query($conn, $sqlCheck);

        if (mysqli_num_rows($resultCheck) > 0)
        {
            $message = "Email or phone number already exists.";
        }

        else
        {
            // Update manager information
            $sqlUpdate = "UPDATE users
                          SET full_name='$name',
                              email='$email',
                              phone='$phone'
                          WHERE user_id=$userId
                          AND role='manager'";

            $resultUpdate = mysqli_query($conn, $sqlUpdate);

            // Update password only if entered
            if ($resultUpdate && !empty($password))
            {
                if (strlen($password) >= 4)
                {
                    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

                    $sqlPassword = "UPDATE users
                                    SET password_hash='$passwordHash'
                                    , password = ''
                                    WHERE user_id=$userId
                                    AND role='manager'";

                   $passwordResult = mysqli_query($conn, $sqlPassword);
                if(!paswordResult)
                 {
                    $message = "Failed to update manager password.";
                 }
                }
                
                else
                {
                    $message = "Password must contain at least 4 characters.";
                }
            }

            if ($resultUpdate && empty($message))
            {
                $message = "Manager information updated successfully.";
            }
        }
    }
    else
    {
        $message = "Please enter the required information.";
    }
}


// ======================================
// BLOCK / UNBLOCK MANAGER
// ======================================

if ($_SERVER["REQUEST_METHOD"] == "POST" &&
    ($_POST["action"] == "block" || $_POST["action"] == "unblock"))
{
    $userId = (int)$_POST["user_id"];
    $action = $_POST["action"];

    if ($userId > 0)
    {
        if ($action == "block")
        {
            $sqlStatus = "UPDATE users
                          SET status='blocked'
                          WHERE user_id=$userId
                          AND role='manager'";

            $message = "Manager blocked successfully.";
        }
        else
        {
            $sqlStatus = "UPDATE users
                          SET status='active'
                          WHERE user_id=$userId
                          AND role='manager'";

            $message = "Manager unblocked successfully.";
        }

        if (!mysqli_query($conn, $sqlStatus))
        {
            $message = "Unable to update manager status.";
        }

        else if (mysqli_affected_rows($conn) == 0)
        {
            $message = "Manager not found or status was already unchanged.";
        }
    }
}


// ======================================
// GET EDIT MANAGER INFORMATION
// ======================================

$editManager = null;

if (isset($_GET["edit"]))
{
    $editId = (int)$_GET["edit"];

    $sqlEdit = "SELECT * FROM users
                WHERE user_id=$editId
                AND role='manager'";

    $resultEdit = mysqli_query($conn, $sqlEdit);

    if ($resultEdit && mysqli_num_rows($resultEdit) == 1)
    {
        $editManager = mysqli_fetch_assoc($resultEdit);
    }
}


// ======================================
// MANAGER STATISTICS
// ======================================

$sqlTotal = "SELECT COUNT(*) AS total
             FROM users WHERE role='manager'";

$resultTotal = mysqli_query($conn, $sqlTotal);
$rowTotal = mysqli_fetch_assoc($resultTotal);
$totalManagers = $rowTotal["total"];


$sqlActive = "SELECT COUNT(*) AS total
              FROM users
              WHERE role='manager'
              AND status='active'";

$resultActive = mysqli_query($conn, $sqlActive);
$rowActive = mysqli_fetch_assoc($resultActive);
$totalActive = $rowActive["total"];


$sqlBlocked = "SELECT COUNT(*) AS total
               FROM users
               WHERE role='manager'
               AND status='blocked'";

$resultBlocked = mysqli_query($conn, $sqlBlocked);
$rowBlocked = mysqli_fetch_assoc($resultBlocked);
$totalBlocked = $rowBlocked["total"];


// ======================================
// GET ALL MANAGERS
// ======================================

$sqlManagers = "SELECT *
                FROM users
                WHERE role='manager'
                ORDER BY user_id DESC";

$resultManagers = mysqli_query($conn, $sqlManagers);

?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Managers | QueueLess</title>

    <link rel="stylesheet" href="../css/admin-users.css">

    <style>

        .manager-form {
            padding: 25px;
            margin-bottom: 30px;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
        }

        .manager-form h2 {
            margin-bottom: 20px;
        }

        .manager-fields {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        .manager-fields label {
            display: block;
            margin-bottom: 7px;
            font-weight: 600;
            font-size: 14px;
        }

        .manager-fields input {
            width: 100%;
            height: 43px;
            padding: 10px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
        }

        .manager-submit {
            margin-top: 20px;
            padding: 11px 20px;
            background: #0f766e;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-weight: 600;
        }

        .cancel-link {
            margin-left: 12px;
            color: #64748b;
            text-decoration: none;
        }

        .edit-link {
            color: #0f766e;
            font-weight: 600;
            text-decoration: none;
            margin-right: 10px;
        }

        @media(max-width: 650px) {
            .manager-fields {
                grid-template-columns: 1fr;
            }
        }

    </style>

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

        <a href="admin-users.php">Users</a>

        <a href="admin-managers.php" class="active">Managers</a>

    </nav>

    <div class="sidebar-bottom">

        <a href="../php/logout.php">Logout</a>

    </div>

</div>


<!-- MAIN CONTENT -->

<div class="main-content">

    <div class="topbar">

        <div>

            <h2>Manage Managers</h2>

            <p>Create and manage QueueLess platform managers.</p>

        </div>

    </div>


    <div class="content">

        <h2>Manager Management</h2>

        <p class="description">
            Superadmin can create, edit, block and manage platform managers.
        </p>


        <!-- MESSAGE -->

        <?php if (!empty($message)) { ?>

            <div class="message">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php } ?>


        <!-- STATISTICS -->

        <div class="user-stats">

            <div class="user-stat">
                <h3>Total Managers</h3>
                <h1><?php echo $totalManagers; ?></h1>
            </div>

            <div class="user-stat">
                <h3>Active Managers</h3>
                <h1><?php echo $totalActive; ?></h1>
            </div>

            <div class="user-stat">
                <h3>Blocked Managers</h3>
                <h1><?php echo $totalBlocked; ?></h1>
            </div>

        </div>


        <!-- CREATE / EDIT FORM -->

        <div class="manager-form">

            <h2>
                <?php
                if ($editManager != null)
                {
                    echo "Edit Manager";
                }
                else
                {
                    echo "Create New Manager";
                }
                ?>
            </h2>


            <form method="POST" action="admin-managers.php">

                <input
                    type="hidden"
                    name="action"
                    value="<?php echo ($editManager != null) ? 'edit' : 'create'; ?>"
                >

                <?php if ($editManager != null) { ?>

                    <input
                        type="hidden"
                        name="user_id"
                        value="<?php echo $editManager["user_id"]; ?>"
                    >

                <?php } ?>


                <div class="manager-fields">

                    <div>

                        <label>Full Name</label>

                        <input
                            type="text"
                            name="name"
                            required
                            value="<?php
                            if ($editManager != null)
                            {
                                echo htmlspecialchars($editManager["full_name"]);
                            }
                            ?>"
                            placeholder="Enter manager name"
                        >

                    </div>


                    <div>

                        <label>Email</label>

                        <input
                            type="email"
                            name="email"
                            value="<?php
                            if ($editManager != null)
                            {
                                echo htmlspecialchars($editManager["email"]);
                            }
                            ?>"
                            placeholder="manager@example.com"
                        >

                    </div>


                    <div>

                        <label>Phone</label>

                        <input
                            type="text"
                            name="phone"
                            value="<?php
                            if ($editManager != null)
                            {
                                echo htmlspecialchars($editManager["phone"]);
                            }
                            ?>"
                            placeholder="Enter phone number"
                        >

                    </div>


                    <div>

                        <label>
                            <?php
                            if ($editManager != null)
                            {
                                echo "New Password (Optional)";
                            }
                            else
                            {
                                echo "Password";
                            }
                            ?>
                        </label>

                        <input
                            type="password"
                            name="password"
                            <?php
                            if ($editManager == null)
                            {
                                echo "required minlength='4'";
                            }
                            ?>
                            placeholder="Minimum 4 characters"
                        >

                    </div>

                </div>


                <button type="submit" class="manager-submit">

                    <?php
                    if ($editManager != null)
                    {
                        echo "Update Manager";
                    }
                    else
                    {
                        echo "Create Manager";
                    }
                    ?>

                </button>


                <?php if ($editManager != null) { ?>

                    <a href="admin-managers.php" class="cancel-link">
                        Cancel
                    </a>

                <?php } ?>

            </form>

        </div>


        <!-- MANAGER TABLE -->

        <div class="table-heading">

            <h2>Registered Managers</h2>

        </div>


        <div class="table-container">

            <table>

                <thead>

                    <tr>

                        <th>ID</th>

                        <th>Name</th>

                        <th>Email</th>

                        <th>Phone</th>

                        <th>Status</th>

                        <th>Actions</th>

                    </tr>

                </thead>


                <tbody>

                    <?php

                    if ($resultManagers && mysqli_num_rows($resultManagers) > 0)
                    {

                        while ($manager = mysqli_fetch_assoc($resultManagers))
                        {

                    ?>

                        <tr>

                            <td>
                                <?php echo $manager["user_id"]; ?>
                            </td>

                            <td>
                                <strong>
                                    <?php echo htmlspecialchars($manager["full_name"]); ?>
                                </strong>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($manager["email"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($manager["phone"]); ?>
                            </td>

                            <td>

                                <span class="status <?php echo $manager["status"]; ?>">
                                    <?php echo ucfirst($manager["status"]); ?>
                                </span>

                            </td>

                            <td>

                                <a
                                    href="admin-managers.php?edit=<?php echo $manager["user_id"]; ?>"
                                    class="edit-link"
                                >
                                    Edit
                                </a>


                                <form method="POST" action="admin-managers.php" style="display:inline;">

                                    <input
                                        type="hidden"
                                        name="user_id"
                                        value="<?php echo $manager["user_id"]; ?>"
                                    >

                                    <?php if ($manager["status"] == "active") { ?>

                                        <input type="hidden" name="action" value="block">

                                        <button type="submit" class="block-btn">
                                            Block
                                        </button>

                                    <?php } else { ?>

                                        <input type="hidden" name="action" value="unblock">

                                        <button type="submit" class="unblock-btn">
                                            Unblock
                                        </button>

                                    <?php } ?>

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

                            <td colspan="6" class="no-data">
                                No managers have been created yet.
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
