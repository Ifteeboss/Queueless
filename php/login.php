```php
<?php

session_start();

include("db.php");

$identifier = "";
$password = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $identifier = trim($_POST["identifier"] ?? "");
    $password = $_POST["password"] ?? "";

    // Check empty fields

    if (empty($identifier) || empty($password))
    {
        $error = "empty";
    }
    else
    {
        // Protect identifier before SQL query

        $identifier = mysqli_real_escape_string($conn, $identifier);

        // Find user using email or phone

        $sql = "SELECT * FROM users
                WHERE email='$identifier'
                OR phone='$identifier'";

        $result = mysqli_query($conn, $sql);

        // Check whether user exists

        if ($result && mysqli_num_rows($result) == 1)
        {
            $row = mysqli_fetch_assoc($result);

            $passwordIsValid = false;

            // Check hashed password

            if (!empty($row["password_hash"]))
            {
                $passwordIsValid = password_verify(
                    $password,
                    $row["password_hash"]
                );
            }

            // Check old plain text password

            else if (isset($row["password"]) && $password === $row["password"])
            {
                $passwordIsValid = true;

                // Convert old password into hashed password

                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                $userId = $row["user_id"];

                $updateSql = "UPDATE users
                              SET password_hash='$hashedPassword',
                                  password=''
                              WHERE user_id='$userId'";

                $updateResult = mysqli_query($conn, $updateSql);

                // Check whether password update succeeded

                if (!$updateResult)
                {
                    $passwordIsValid = false;
                    $error = "failed";
                }
            }

            // Check password validity

            if ($passwordIsValid)
            {
                // Check account status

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

                    // Redirect according to user role

                    if ($row["role"] == "provider")
                    {
                        header("Location: ../Rashed%20Musharof/provider-dashboard.php");
                        exit;
                    }
                    else if ($row["role"] == "customer")
                    {
                        header("Location: ../shops.html");
                        exit;
                    }
                    else if ($row["role"] == "admin")
                    {
                        header("Location: ../admin/admin-dashboard.php");
                        exit;
                    }
                    else if ($row["role"] == "manager")
                    {
                        header("Location: ../manager/manager-dashboard.php");
                        exit;
                    }
                    else
                    {
                        session_unset();
                        session_destroy();

                        $error = "failed";
                    }
                }
            }
            else if (empty($error))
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

    // Redirect with error message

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