<?php

require_once "db.php";

$message = "";
$success = false;
$registeredRole = "";

$categoryQuery = $conn->query("SELECT * FROM categories ORDER BY category_id");
$categories = $categoryQuery->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirmPassword"] ?? "";
    $role = $_POST["role"] ?? "customer";

    $shopName = trim($_POST["shopName"] ?? "");
    $categoryId = (int)($_POST["category"] ?? 0);
    $area = trim($_POST["area"] ?? "");
    $address = trim($_POST["address"] ?? "");

    if ($name === "" || ($email === "" && $phone === "") || $password === "") {
        $message = "Please fill in the required information.";
    } elseif ($email !== "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
    } elseif (strlen($password) < 4) {
        $message = "Password must contain at least 4 characters.";
    } elseif ($password !== $confirmPassword) {
        $message = "Passwords do not match.";
    } elseif ($role !== "customer" && $role !== "provider") {
        $message = "Invalid account role.";
    } elseif ($role === "provider" && ($shopName === "" || $categoryId < 1 || $area === "" || $address === "")) {
        $message = "Please complete all shop information.";
    } else {
        $storedImage = null;

        try {
            $conn->beginTransaction();

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "INSERT INTO users (full_name, email, phone, password_hash, role)
                 VALUES (:name, :email, :phone, :password, :role)"
            );
            $stmt->execute([
                ":name" => $name,
                ":email" => $email === "" ? null : $email,
                ":phone" => $phone === "" ? null : $phone,
                ":password" => $hashedPassword,
                ":role" => $role
            ]);

            $userId = $conn->lastInsertId();

            if ($role === "provider") {
                $imagePath = null;

                if (isset($_FILES["shopImage"]) && $_FILES["shopImage"]["error"] !== UPLOAD_ERR_NO_FILE) {
                    $image = $_FILES["shopImage"];

                    if ($image["error"] !== UPLOAD_ERR_OK) {
                        throw new RuntimeException("Image upload failed. Please try a smaller file.");
                    }

                    if ($image["size"] > 20 * 1024 * 1024) {
                        throw new RuntimeException("Shop image must be under 20 MB.");
                    }

                    $mimeType = (new finfo(FILEINFO_MIME_TYPE))->file($image["tmp_name"]);
                    $extensions = [
                        "image/jpeg" => "jpg",
                        "image/png" => "png",
                        "image/gif" => "gif",
                        "image/webp" => "webp",
                        "image/avif" => "avif"
                    ];

                    if ($mimeType === false || !isset($extensions[$mimeType])) {
                        throw new RuntimeException("Please upload a JPG, PNG, GIF, WEBP, or AVIF image.");
                    }

                    $filename = bin2hex(random_bytes(16)) . "." . $extensions[$mimeType];
                    $storedImage = dirname(__DIR__) . DIRECTORY_SEPARATOR . "uploads" . DIRECTORY_SEPARATOR . $filename;

                    if (!move_uploaded_file($image["tmp_name"], $storedImage)) {
                        throw new RuntimeException("Unable to save the uploaded shop image.");
                    }

                    $imagePath = "uploads/" . $filename;
                }

                $stmt = $conn->prepare(
                    "INSERT INTO providers (user_id, category_id, shop_name, area, address, image)
                     VALUES (:user_id, :category_id, :shop_name, :area, :address, :image)"
                );
                $stmt->execute([
                    ":user_id" => $userId,
                    ":category_id" => $categoryId,
                    ":shop_name" => $shopName,
                    ":area" => $area,
                    ":address" => $address,
                    ":image" => $imagePath
                ]);
            }

            $conn->commit();
            $success = true;
            $registeredRole = $role;
        } catch (RuntimeException $error) {
            if ($conn->inTransaction()) {
                $conn->rollBack();
            }
            $message = $error->getMessage();
        } catch (PDOException $error) {
            // Remove any uploaded file if saving the provider record fails
            if ($storedImage !== null && is_file($storedImage)) {
                unlink($storedImage);
            }
            if ($conn->inTransaction()) {
                $conn->rollBack();
            }

            if ($error->getCode() === "23000") {
                $message = "This email or another unique value may already be registered.";
            } else {
                error_log($error->getMessage());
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
            <?php if ($success) { ?>
                <div class="success">
                    <div class="success-icon">✓</div>
                    <h2>Account created successfully!</h2>
                    <p class="lead">
                        <?php if ($registeredRole === "provider") { ?>
                            Your shop registration has been submitted. Please wait for admin approval.
                        <?php } else { ?>
                            Your account is ready. Please log in.
                        <?php } ?>
                    </p>
                    <a href="../login.html" class="btn">Go to Log in</a>
                </div>
            <?php } else { ?>
                <h1>Create your account</h1>
                <p class="lead">Book a time slot, get a token, skip the wait.</p>

                    <form id="registerForm" method="POST" action="register.php" enctype="multipart/form-data">
                        <div class="segmented">
                            <input
                                type="radio"
                                name="role"
                                id="roleCustomer"
                                value="customer"
                                <?php echo (($_POST["role"] ?? "customer") === "customer") ? "checked" : ""; ?>
                            >
                            <label for="roleCustomer">I'm a customer</label>

                            <input
                                type="radio"
                                name="role"
                                id="roleProvider"
                                value="provider"
                                <?php echo (($_POST["role"] ?? "") === "provider") ? "checked" : ""; ?>
                            >
                            <label for="roleProvider">I'm a service provider</label>
                        </div>

                        <div class="field">
                            <label for="fullName">Full name</label>
                            <input
                                type="text"
                                name="name"
                                id="fullName"
                                placeholder="Rahim Uddin"
                                required
                                value="<?php echo htmlspecialchars($_POST["name"] ?? ""); ?>"
                            >
                        </div>

                        <div class="row">
                            <div class="field">
                                <label for="email">Email</label>
                                <input
                                    type="email"
                                    name="email"
                                    id="email"
                                    placeholder="you@example.com"
                                    value="<?php echo htmlspecialchars($_POST["email"] ?? ""); ?>"
                                >
                            </div>

                            <div class="field">
                                <label for="phone">Phone</label>
                                <input
                                    type="text"
                                    name="phone"
                                    id="phone"
                                    placeholder="01712345678"
                                    value="<?php echo htmlspecialchars($_POST["phone"] ?? ""); ?>"
                                >
                            </div>
                        </div>

                        <p class="hint">Enter at least one. You can log in with either.</p>

                        <fieldset
                            id="providerFields"
                            class="provider-fields <?php echo (($_POST["role"] ?? "") === "provider") ? "" : "hidden"; ?>"
                        >
                            <legend>Shop details</legend>

                            <div class="field">
                                <label for="shopName">Shop name</label>
                                <input
                                    type="text"
                                    name="shopName"
                                    id="shopName"
                                    placeholder="Style Cut Salon"
                                    value="<?php echo htmlspecialchars($_POST["shopName"] ?? ""); ?>"
                                >
                            </div>

                            <div class="row">
                                <div class="field">
                                    <label for="category">Category</label>
                                    <select name="category" id="category">
                                        <option value="">Select category</option>
                                        <?php foreach ($categories as $category) { ?>
                                            <option
                                                value="<?php echo $category["category_id"]; ?>"
                                                <?php echo ((int)($_POST["category"] ?? 0) === (int)$category["category_id"]) ? "selected" : ""; ?>
                                            >
                                                <?php echo htmlspecialchars($category["name"]); ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>

                                <div class="field">
                                    <label for="area">Area</label>
                                    <input
                                        type="text"
                                        name="area"
                                        id="area"
                                        placeholder="Dhanmondi"
                                        value="<?php echo htmlspecialchars($_POST["area"] ?? ""); ?>"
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
                                    value="<?php echo htmlspecialchars($_POST["address"] ?? ""); ?>"
                                >
                            </div>

                            <div class="field">
                                <label for="shopImage">Shop Image</label>
                                <input type="file" id="shopImage" name="shopImage" accept="image/*">
                            </div>

                            <p class="notice">Your shop will be visible after an admin approves it.</p>
                        </fieldset>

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
                                    <button type="button" class="toggle-pass" data-target="password">Show</button>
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
                                    <button type="button" class="toggle-pass" data-target="confirmPassword">Show</button>
                                </div>
                            </div>
                        </div>

                        <div class="strength">
                            <span id="strengthBar"></span>
                        </div>

                        <p class="error"><?php echo htmlspecialchars($message); ?></p>

                        <button type="submit" class="btn">Create account</button>
                    </form>

                <p class="switch">
                    Already have an account?
                    <a href="../login.html">Log in</a>
                </p>
            <?php } ?>
        </section>
    </main>

    <script src="../js/auth.js"></script>
</body>
</html>
