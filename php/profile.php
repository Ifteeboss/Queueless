
<?php

session_start();

include("db.php");


// Check customer login

if (!isset($_SESSION["user"]) || $_SESSION["user"]["role"] !== "customer")
{
    header("Location: ../login.html");
    exit;
}


// Get user ID

$userId = (int)$_SESSION["user"]["id"];

$message = "";
$error = "";


// --------------------------------
// GET USER INFORMATION
// --------------------------------

$sql = "SELECT user_id, full_name, email, phone, password, password_hash
        FROM users
        WHERE user_id = ?
        AND role = 'customer'";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $userId);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$user = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$user)
{
    die("User not found.");
}


// --------------------------------
// UPDATE PROFILE
// --------------------------------

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update_profile"]))
{
    $full_name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");


    // Validate fields

    if (empty($full_name) || empty($email) || empty($phone))
    {
        $error = "Please fill in all required fields.";
    }
    else if (!filter_var($email, FILTER_VALIDATE_EMAIL))
    {
        $error = "Please enter a valid email address.";
    }
    else
    {
        // Check duplicate email or phone

        $sql = "SELECT user_id
                FROM users
                WHERE (email = ? OR phone = ?)
                AND user_id != ?";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param($stmt, "ssi", $email, $phone, $userId);

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) > 0)
        {
            $error = "Email or phone number is already used by another user.";
        }

        mysqli_stmt_close($stmt);


        // Update profile if no duplicate exists

        if (empty($error))
        {
            $sql = "UPDATE users
                    SET full_name = ?,
                        email = ?,
                        phone = ?
                    WHERE user_id = ?
                    AND role = 'customer'";

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "sssi",
                $full_name,
                $email,
                $phone,
                $userId
            );

            if (mysqli_stmt_execute($stmt))
            {
                $message = "Profile updated successfully.";

                // Update session

                $_SESSION["user"]["name"] = $full_name;
                $_SESSION["user"]["email"] = $email;
                $_SESSION["user"]["phone"] = $phone;
            }
            else
            {
                $error = "Unable to update profile.";
            }

            mysqli_stmt_close($stmt);
        }
    }
}


// --------------------------------
// CHANGE PASSWORD
// --------------------------------

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update_password"]))
{
    $current_password = $_POST["current_password"] ?? "";
    $new_password = $_POST["new_password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";


    // Validate password fields

    if (empty($current_password) || empty($new_password) || empty($confirm_password))
    {
        $error = "Please fill in all password fields.";
    }
    else if ($new_password !== $confirm_password)
    {
        $error = "New password and confirm password do not match.";
    }
    else if (strlen($new_password) < 8)
    {
        $error = "New password must be at least 8 characters long.";
    }
    else
    {
        $passwordIsValid = false;


        // Check password_hash column

        if (!empty($user["password_hash"]))
        {
            $passwordIsValid = password_verify(
                $current_password,
                $user["password_hash"]
            );
        }

        // Check old password column

        else if (!empty($user["password"]))
        {
            if (password_verify($current_password, $user["password"]))
            {
                $passwordIsValid = true;
            }
            else if ($current_password === $user["password"])
            {
                $passwordIsValid = true;
            }
        }


        // Verify current password

        if (!$passwordIsValid)
        {
            $error = "Current password is incorrect.";
        }
        else
        {
            // Hash new password

            $new_password_hash = password_hash(
                $new_password,
                PASSWORD_DEFAULT
            );


            // Update database

            $sql = "UPDATE users
                    SET password_hash = ?,
                        password = ''
                    WHERE user_id = ?
                    AND role = 'customer'";

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "si",
                $new_password_hash,
                $userId
            );

            if (mysqli_stmt_execute($stmt))
            {
                $message = "Password updated successfully.";
            }
            else
            {
                $error = "Unable to update password.";
            }

            mysqli_stmt_close($stmt);
        }
    }
}


// --------------------------------
// GET UPDATED USER INFORMATION
// --------------------------------

$sql = "SELECT user_id, full_name, email, phone
        FROM users
        WHERE user_id = ?
        AND role = 'customer'";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $userId);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$user = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);


// --------------------------------
// CLEAN FUNCTION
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

    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Profile | QueueLess</title>

    <link rel="stylesheet" href="../css/style.css">
    

    <style>

        .profile-container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .profile-card {
            background-color: #fff;
            padding: 25px;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .profile-card h3 {
            margin-top: 0;
        }

        .profile-container h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .profile-card label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .profile-card input[type="text"],
        .profile-card input[type="email"],
        .profile-card input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .profile-card button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .profile-message {
            color: green;
            margin-bottom: 15px;
        }

        .profile-error {
            color: red;
            margin-bottom: 15px;
        }

    </style>

</head>


<body>


    <header class="navbar">

        <div class="logo">
            <a href="../shops.html">QueueLess</a>
        </div>

        <nav class="nav-links">

            <a href="my-appointments.php">My Appointments</a>

            <a href="profile.php">Profile</a>

            <a href="logout.php">Logout</a>

        </nav>

    </header>


    <div class="profile-container">

        <h2>Profile</h2>


        <?php if (!empty($message)): ?>

            <div class="profile-message">
                <?php echo clean($message); ?>
            </div>

        <?php endif; ?>


        <?php if (!empty($error)): ?>

            <div class="profile-error">
                <?php echo clean($error); ?>
            </div>

        <?php endif; ?>


        <!-- Update Profile -->

        <div class="profile-card">

            <form method="POST" action="">

                <label for="full_name">Full Name:</label>

                <input
                    type="text"
                    id="full_name"
                    name="full_name"
                    value="<?php echo clean($user['full_name']); ?>"
                    required
                >


                <label for="email">Email:</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?php echo clean($user['email']); ?>"
                    required
                >


                <label for="phone">Phone:</label>

                <input
                    type="text"
                    id="phone"
                    name="phone"
                    value="<?php echo clean($user['phone']); ?>"
                    required
                >


                <button type="submit" name="update_profile">
                    Update Profile
                </button>

            </form>

        </div>


        <h3>Change Password</h3>


        <!-- Change Password -->

        <div class="profile-card">

            <form method="POST" action="">

                <input type="hidden" name="update_password" value="1">


                <label for="current_password">Current Password:</label>

                <input
                    type="password"
                    id="current_password"
                    name="current_password"
                    required
                >


                <label for="new_password">New Password:</label>

                <input
                    type="password"
                    id="new_password"
                    name="new_password"
                    required
                >


                <label for="confirm_password">Confirm New Password:</label>

                <input
                    type="password"
                    id="confirm_password"
                    name="confirm_password"
                    required
                >


                <button type="submit">
                    Change Password
                </button>

            </form>

        </div>

    </div>


</body>

</html>
```