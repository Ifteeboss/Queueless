
<?php

include("db.php");

// Turn off MySQLi automatic exceptions
mysqli_report(MYSQLI_REPORT_OFF);


// Initialize variables

$message = "";
$success = false;
$registeredRole = "";

$name = "";
$email = "";
$phone = "";
$password = "";
$confirmPassword = "";
$role = "customer";

$shopName = "";
$categoryId = 0;
$area = "";
$address = "";

$storedImage = "";


// Get all categories from database

$sql = "SELECT * FROM categories ORDER BY category_id";

$categoryQuery = mysqli_query($conn, $sql);

$categories = array();

if ($categoryQuery)
{
    while ($category = mysqli_fetch_assoc($categoryQuery))
    {
        $categories[] = $category;
    }
}


// Check whether the form is submitted

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    // Get form information

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");

    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirmPassword"] ?? "";

    $role = $_POST["role"] ?? "customer";


    // Get shop information

    $shopName = trim($_POST["shopName"] ?? "");
    $categoryId = (int)($_POST["category"] ?? 0);
    $area = trim($_POST["area"] ?? "");
    $address = trim($_POST["address"] ?? "");


    // Check required information

    if ($name == "" || ($email == "" && $phone == "") || $password == "")
    {
        $message = "Please fill in the required information.";
    }

    // Check email format

    else if ($email != "" && !filter_var($email, FILTER_VALIDATE_EMAIL))
    {
        $message = "Please enter a valid email address.";
    }

    // Check password length

    else if (strlen($password) < 4)
    {
        $message = "Password must contain at least 4 characters.";
    }

    // Check password confirmation

    else if ($password != $confirmPassword)
    {
        $message = "Passwords do not match.";
    }

    // Check account role

    else if ($role != "customer" && $role != "provider")
    {
        $message = "Invalid account role.";
    }

    // Check provider information

    else if ($role == "provider" &&
            ($shopName == "" || $categoryId < 1 || $area == "" || $address == ""))
    {
        $message = "Please complete all shop information.";
    }

    else
    {
        // Start database transaction

        mysqli_begin_transaction($conn);


        // Convert password into a secure hash

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);


        // Protect values before using them in SQL

        $name = mysqli_real_escape_string($conn, $name);
        $email = mysqli_real_escape_string($conn, $email);
        $phone = mysqli_real_escape_string($conn, $phone);

        $hashedPassword = mysqli_real_escape_string($conn, $hashedPassword);

        $role = mysqli_real_escape_string($conn, $role);


        // Handle empty email and phone

        if ($email == "")
        {
            $emailValue = "NULL";
        }
        else
        {
            $emailValue = "'$email'";
        }

        if ($phone == "")
        {
            $phoneValue = "NULL";
        }
        else
        {
            $phoneValue = "'$phone'";
        }


        // Insert user information into users table

        $sql = "INSERT INTO users
                (full_name, email, phone, password_hash, role)
                VALUES
                ('$name', $emailValue, $phoneValue, '$hashedPassword', '$role')";

        $result = mysqli_query($conn, $sql);


        // Check whether user information was inserted

        if ($result)
        {
            // Get newly created user ID

            $userId = mysqli_insert_id($conn);


            // Check whether the user is a provider

            if ($role == "provider")
            {
                // Initialize shop image path

                $imagePath = "NULL";


                // Check whether an image was uploaded

                if (isset($_FILES["shopImage"]) &&
                    $_FILES["shopImage"]["error"] != UPLOAD_ERR_NO_FILE)
                {
                    $image = $_FILES["shopImage"];


                    // Check image upload error

                    if ($image["error"] != UPLOAD_ERR_OK)
                    {
                        $message = "Image upload failed. Please try a smaller file.";
                    }

                    // Check image size (20 MB maximum)

                    else if ($image["size"] > 20 * 1024 * 1024)
                    {
                        $message = "Shop image must be under 20 MB.";
                    }

                    else
                    {
                        // Check actual image file type

                        $fileInfo = new finfo(FILEINFO_MIME_TYPE);

                        $mimeType = $fileInfo->file($image["tmp_name"]);


                        // Allowed image extensions

                        $extensions = array(
                            "image/jpeg" => "jpg",
                            "image/png" => "png",
                            "image/gif" => "gif",
                            "image/webp" => "webp",
                            "image/avif" => "avif"
                        );


                        // Check whether image type is allowed

                        if ($mimeType == false || !isset($extensions[$mimeType]))
                        {
                            $message = "Please upload a JPG, PNG, GIF, WEBP, or AVIF image.";
                        }
                        else
                        {
                            // Generate a unique image name

                            $filename = bin2hex(random_bytes(16)) . "." . $extensions[$mimeType];


                            // Set image upload location

                            $uploadFolder = dirname(__DIR__) . DIRECTORY_SEPARATOR . "uploads";


                            // Create uploads folder if it does not exist

                            if (!is_dir($uploadFolder))
                            {
                                mkdir($uploadFolder, 0755, true);
                            }


                            $storedImage = $uploadFolder . DIRECTORY_SEPARATOR . $filename;


                            // Move uploaded image into uploads folder

                            if (move_uploaded_file($image["tmp_name"], $storedImage))
                            {
                                // Save relative image path

                                $imagePath = "'uploads/" . $filename . "'";
                            }
                            else
                            {
                                $message = "Unable to save the uploaded shop image.";
                            }
                        }
                    }
                }


                // Insert provider information if there is no image error

                if ($message == "")
                {
                    // Protect shop information

                    $shopName = mysqli_real_escape_string($conn, $shopName);
                    $area = mysqli_real_escape_string($conn, $area);
                    $address = mysqli_real_escape_string($conn, $address);


                    // Insert provider information into providers table

                    $sql = "INSERT INTO providers
                            (user_id, category_id, shop_name, area, address, image)
                            VALUES
                            ('$userId', '$categoryId', '$shopName', '$area', '$address', $imagePath)";

                    $providerResult = mysqli_query($conn, $sql);


                    if (!$providerResult)
                    {
                        $message = "Provider registration failed.";

                        error_log(mysqli_error($conn));
                    }
                }
            }


            // Check whether registration was successful

            if ($message == "")
            {
                // Save all database changes

                mysqli_commit($conn);

                $success = true;

                $registeredRole = $role;
            }
            else
            {
                // Cancel database changes

                mysqli_rollback($conn);


                // Remove uploaded image if registration failed

                if ($storedImage != "" && is_file($storedImage))
                {
                    unlink($storedImage);
                }
            }
        }
        else
        {
            // Get database error information

            $errorNumber = mysqli_errno($conn);

            $errorMessage = mysqli_error($conn);


            // Cancel database changes

            mysqli_rollback($conn);


            // Check duplicate value error

            if ($errorNumber == 1062)
            {
                if (strpos($errorMessage, "unique_phone") !== false)
                {
                    $message = "This phone number is already registered.";
                }
                else if (strpos($errorMessage, "unique_email") !== false)
                {
                    $message = "This email address is already registered.";
                }
                else if (strpos($errorMessage, "uq_users_phone") !== false)
                {
                    $message = "This phone number is already registered.";
                }
                else
                {
                    $message = "This email or phone number is already registered.";
                }
            }
            else
            {
                error_log($errorMessage);

                $message = "Registration failed. Please try again.";
            }
        }
    }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Create Account | QueueLess</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>


    <header class="topbar">

        <a href="../shops.html" class="logo">QueueLess</a>

        <a href="../login.html" class="topbar-link">Log in</a>

    </header>


    <main class="page">

        <section class="card">

            <?php

            // Check registration result

            if ($success == true)
            {

            ?>

                <div class="success">

                    <div class="success-icon">✓</div>

                    <h2>Account created successfully!</h2>

                    <p class="lead">

                        <?php

                        if ($registeredRole == "provider")
                        {
                            echo "Your shop registration has been submitted. Please wait for admin approval.";
                        }
                        else
                        {
                            echo "Your account is ready. Please log in.";
                        }

                        ?>

                    </p>

                    <a href="../login.html" class="btn">Go to Log in</a>

                </div>

            <?php

            }
            else
            {

            ?>

                <h1>Create your account</h1>

                <p class="lead">Book a time slot, get a token, skip the wait.</p>


                <form id="registerForm" method="POST" action="register.php" enctype="multipart/form-data">


                    <!-- Select account role -->

                    <div class="segmented">

                        <input
                            type="radio"
                            name="role"
                            id="roleCustomer"
                            value="customer"
                            <?php
                            if ($role == "customer")
                            {
                                echo "checked";
                            }
                            ?>
                        >

                        <label for="roleCustomer">I'm a customer</label>


                        <input
                            type="radio"
                            name="role"
                            id="roleProvider"
                            value="provider"
                            <?php
                            if ($role == "provider")
                            {
                                echo "checked";
                            }
                            ?>
                        >

                        <label for="roleProvider">I'm a service provider</label>

                    </div>


                    <!-- Full name -->

                    <div class="field">

                        <label for="fullName">Full name</label>

                        <input
                            type="text"
                            name="name"
                            id="fullName"
                            placeholder="Rahim Uddin"
                            required
                            value="<?php echo htmlspecialchars($name); ?>"
                        >

                    </div>


                    <!-- Email and phone -->

                    <div class="row">

                        <div class="field">

                            <label for="email">Email</label>

                            <input
                                type="email"
                                name="email"
                                id="email"
                                placeholder="you@example.com"
                                value="<?php echo htmlspecialchars($email); ?>"
                            >

                        </div>


                        <div class="field">

                            <label for="phone">Phone</label>

                            <input
                                type="text"
                                name="phone"
                                id="phone"
                                placeholder="01712345678"
                                value="<?php echo htmlspecialchars($phone); ?>"
                            >

                        </div>

                    </div>


                    <p class="hint">Enter at least one. You can log in with either.</p>


                    <!-- Provider information -->

                    <fieldset
                        id="providerFields"
                        class="provider-fields <?php echo ($role == "provider") ? "" : "hidden"; ?>"
                    >

                        <legend>Shop details</legend>


                        <div class="field">

                            <label for="shopName">Shop name</label>

                            <input
                                type="text"
                                name="shopName"
                                id="shopName"
                                placeholder="Style Cut Salon"
                                value="<?php echo htmlspecialchars($shopName); ?>"
                            >

                        </div>


                        <div class="row">

                            <div class="field">

                                <label for="category">Category</label>

                                <select name="category" id="category">

                                    <option value="">Select category</option>

                                    <?php

                                    foreach ($categories as $category)
                                    {

                                    ?>

                                        <option
                                            value="<?php echo $category["category_id"]; ?>"
                                            <?php
                                            if ($categoryId == $category["category_id"])
                                            {
                                                echo "selected";
                                            }
                                            ?>
                                        >

                                            <?php echo htmlspecialchars($category["name"]); ?>

                                        </option>

                                    <?php

                                    }

                                    ?>

                                </select>

                            </div>


                            <div class="field">

                                <label for="area">Area</label>

                                <input
                                    type="text"
                                    name="area"
                                    id="area"
                                    placeholder="Dhanmondi"
                                    value="<?php echo htmlspecialchars($area); ?>"
                                >

                            </div>

                        </div>


                        <div class="field">

                            <label for="address">Address</label>

                            <input
                                type="text"
                                name="address"
                                id="address"
                                placeholder="House 12, Road 5"
                                value="<?php echo htmlspecialchars($address); ?>"
                            >

                        </div>


                        <div class="field">

                            <label for="shopImage">Shop Image</label>

                            <input
                                type="file"
                                id="shopImage"
                                name="shopImage"
                                accept="image/*"
                            >

                        </div>


                        <p class="notice">Your shop will be visible after an admin approves it.</p>

                    </fieldset>


                    <!-- Password fields -->

                    <div class="row">

                        <div class="field">

                            <label for="password">Password</label>

                            <div class="password-wrap">

                                <input
                                    type="password"
                                    name="password"
                                    id="password"
                                    placeholder="At least 4 characters"
                                    minlength="4"
                                    required
                                >

                                <button type="button" class="toggle-pass" data-target="password">
                                    Show
                                </button>

                            </div>

                        </div>


                        <div class="field">

                            <label for="confirmPassword">Confirm password</label>

                            <div class="password-wrap">

                                <input
                                    type="password"
                                    name="confirmPassword"
                                    id="confirmPassword"
                                    placeholder="Repeat password"
                                    required
                                >

                                <button type="button" class="toggle-pass" data-target="confirmPassword">
                                    Show
                                </button>

                            </div>

                        </div>

                    </div>


                    <!-- Password strength bar -->

                    <div class="strength">

                        <span id="strengthBar"></span>

                    </div>


                    <!-- Show error message -->

                    <p class="error">

                        <?php echo htmlspecialchars($message); ?>

                    </p>


                    <button type="submit" class="btn">Create account</button>

                </form>


                <p class="switch">

                    Already have an account?

                    <a href="../login.html">Log in</a>

                </p>


            <?php

            }

            ?>

        </section>

    </main>


    <script src="../js/auth.js"></script>

</body>

</html>
