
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
    $identifier = trim($_POST["identifier"] ?? "");
    $password = $_POST["password"] ?? "";


    // Check empty fields
    if (empty($identifier) || empty($password))
    {
        $error = "empty";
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
                    $error = "blocked";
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

                    // Admin Dashboard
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

                    else
                    {
                        $error = "failed";
                    }
                }
            }

            else
            {
                $error = "invalid";
            }
        }

        else if ($result && mysqli_num_rows($result) == 0)
        {
            $error = "invalid";
        }

        else
        {
            $error = "failed";
        }
    }


    // Return to login page with error
    if (!empty($error))
    {
        header("Location: ../login.html?error=" . $error);
        exit;
    }
}

else
{
    header("Location: ../login.html");
    exit;
}

?>
