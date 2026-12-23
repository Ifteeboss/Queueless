<?php

include("db.php");

$email = "";
$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    // Check empty fields
    if (empty($email) || empty($password) || empty($confirmPassword))
    {
        $error = "Please fill in all fields.";
    }

    // Check password length
    else if (strlen($password) < 4)
    {
        $error = "Password must be at least 4 characters.";
    }

    // Check password confirmation
    else if ($password != $confirmPassword)
    {
        $error = "Passwords do not match.";
    }

    // Check email format
    else if (!filter_var($email, FILTER_VALIDATE_EMAIL))
    {
        $error = "Please enter a valid email address.";
    }

    else
    {
        // Escape email and password
        $email = mysqli_real_escape_string($conn, $email);
        $password = mysqli_real_escape_string($conn, $password);

        // Check whether email exists
        $sql = "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) == 1)
        {
            // Update password
            $updateSql = "UPDATE users
                          SET password='$password'
                          WHERE email='$email'";

            if (mysqli_query($conn, $updateSql))
            {
                $success = "Password changed successfully. You can now login.";
                $email = "";
            }
            else
            {
                $error = "Something went wrong. Please try again.";
            }
        }
        else
        {
            $error = "Email address not found.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Forgot Password - QueueLess</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <div class="auth-container">

        <div class="card">

            <h2>Forgot Password</h2>

            <p class="lead">
                Enter your registered email and create a new password.
            </p>

            <?php
            if (!empty($error))
            {
                echo "<p class='error'>" . htmlspecialchars($error) . "</p>";
            }

            if (!empty($success))
            {
                echo "<p class='success'>" . htmlspecialchars($success) . "</p>";
            }
            ?>

            <form method="POST" action="">

                <div class="field">
                    <label>Email Address</label>

                    <input
                        type="email"
                        name="email"
                        placeholder="Enter your registered email"
                        value="<?php echo htmlspecialchars($email); ?>"
                        required
                    >
                </div>

                <div class="field">
                    <label>New Password</label>

                    <input
                        type="password"
                        name="password"
                        placeholder="Enter new password"
                        required
                    >
                </div>

                <div class="field">
                    <label>Confirm New Password</label>

                    <input
                        type="password"
                        name="confirm_password"
                        placeholder="Confirm new password"
                        required
                    >
                </div>

                <button type="submit" class="btn">
                    Reset Password
                </button>

            </form>

            <p class="switch">
                Remember your password?
                <a href="../login.html">Login</a>
            </p>

        </div>

    </div>

    <script src="../js/auth.js"></script>

</body>
</html>