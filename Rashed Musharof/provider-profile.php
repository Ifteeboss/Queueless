
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Shop profile - QueueLess</title>

    <link rel="stylesheet" href="../../css/style.css">
</head>

<body>

    <div class="layout">

        <!-- Sidebar -->
        <div class="sidebar">

            <span class="brand">QueueLess</span>

            <a href="provider-dashboard.php">Dashboard</a>
            <a href="provider-appointments.php">Appointments</a>
            <a href="provider-services.php">Services</a>
            <a href="provider-sales.php">Sales</a>
            <a href="provider-profile.php" class="active">Shop profile</a>

        </div>


        <!-- Main Content -->
        <div class="main">

            <!-- Topbar -->
            <div class="topbar">

                <h1>Shop profile</h1>

                <span>
                    Style Cut Salon |
                    <a href="../../login.php">Logout</a>
                </span>

            </div>


            <!-- Shop Profile Form -->
            <form class="form-box" style="margin-left:0">

                <label>Shop name</label>
                <input type="text" value="Style Cut Salon">


                <label>Address</label>
                <input type="text" value="Road 5, Dhanmondi, Dhaka">


                <label>Opening time</label>
                <input type="time" value="10:00">


                <label>Closing time</label>
                <input type="time" value="21:00">


                <label>Off day</label>

                <select>
                    <option>Friday</option>
                    <option>Saturday</option>
                </select>


                <!-- Shop Status Preview -->
                <p>
                    Preview:
                    <span class="badge approved">Open</span>
                    until 9 PM
                </p>


                <!-- Save Button -->
                <button class="btn" type="button">Save</button>

            </form>

        </div>

    </div>

</body>

</html>
