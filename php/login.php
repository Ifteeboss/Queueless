
<?php

session_start();

include("db.php");

// Initialize variables
$identifier = "";
$password = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    // Get form values
    $identifier = trim($_POST["identifier"]);
    $password = $_POST["password"];

    // Check empty fields
    if (empty($identifier))
    {
        $error = "Enter Email or Phone Number";
    }

    else if (empty($password))
    {
        $error = "Enter Password";
    }

    else
    {
        // Search user in database
        $identifier = mysqli_real_escape_string($conn, $identifier);

        $sql = "SELECT * FROM users
                WHERE email='$identifier'
                OR phone='$identifier'";

        $result = mysqli_query($conn, $sql);

        // Check whether user exists
        if ($result && mysqli_num_rows($result) == 1)
        {
            // Get user information
            $row = mysqli_fetch_assoc($result);

            // Check password
            if (password_verify($password, $row["password_hash"]))
            {
                // Check whether account is blocked
                if ($row["status"] == "blocked")
                {
                    $error = "Your account has been blocked. Contact Superadmin.";
                }

                else
                {
                    // Store user information in session
                    $_SESSION["user"] = [
                        "id" => $row["user_id"],
                        "name" => $row["full_name"],
                        "email" => $row["email"],
                        "phone" => $row["phone"],
                        "role" => $row["role"]
                    ];

                    // Provider Dashboard
                    if ($row["role"] == "provider")
                    {
                        header("Location: ../Rashed%20Musharof/provider-dashboard.php");
                        exit;
                    }

                    // Customer Dashboard
                    else if ($row["role"] == "customer")
                    {
                        header("Location: ../shops.html");
                        exit;
                    }

                    // Superadmin Dashboard
                    else if ($row["role"] == "admin")
                    {
                        header("Location: ../admin/admin-dashboard.php");
                        exit;
                    }

                    // Manager Dashboard
                    else if ($row["role"] == "manager")
                    {
                        header("Location: ../manager/manager-dashboard.php");
                        exit;
                    }
                }
            }

            else
            {
                $error = "Invalid Email/Phone or Password";
            }
        }

        else
        {
            $error = "Invalid Email/Phone or Password";
        }
    }
}

?>
