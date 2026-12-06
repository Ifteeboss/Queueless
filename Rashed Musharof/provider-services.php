
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Services - QueueLess</title>

    <link rel="stylesheet" href="../../css/style.css">
</head>

<body>

    <div class="layout">

        <!-- Sidebar -->
        <div class="sidebar">

            <span class="brand">QueueLess</span>

            <a href="provider-dashboard.php">Dashboard</a>
            <a href="provider-appointments.php">Appointments</a>
            <a href="provider-services.php" class="active">Services</a>
            <a href="provider-sales.php">Sales</a>
            <a href="provider-profile.php">Shop profile</a>

        </div>


        <!-- Main Content -->
        <div class="main">

            <!-- Topbar -->
            <div class="topbar">

                <h1>Services</h1>

                <span>
                    Style Cut Salon |
                    <a href="../../login.php">Logout</a>
                </span>

            </div>


            <!-- Add Service Button -->
            <p>
                <button class="btn">+ Add service</button>
            </p>

            <br>


            <!-- Services Table -->
            <div class="table-wrap">

                <table>

                    <tr>
                        <th>Service</th>
                        <th>Price</th>
                        <th>Duration</th>
                        <th></th>
                    </tr>

                    <tr>
                        <td>Haircut</td>
                        <td>200 BDT</td>
                        <td>30 min</td>
                        <td>
                            <button class="btn btn-small btn-outline">Edit</button>
                            <button class="btn btn-small btn-danger">Delete</button>
                        </td>
                    </tr>

                    <tr>
                        <td>Beard trim</td>
                        <td>100 BDT</td>
                        <td>15 min</td>
                        <td>
                            <button class="btn btn-small btn-outline">Edit</button>
                            <button class="btn btn-small btn-danger">Delete</button>
                        </td>
                    </tr>

                    <tr>
                        <td>Haircut + Beard</td>
                        <td>280 BDT</td>
                        <td>45 min</td>
                        <td>
                            <button class="btn btn-small btn-outline">Edit</button>
                            <button class="btn btn-small btn-danger">Delete</button>
                        </td>
                    </tr>

                </table>

            </div>


            <!-- Add / Edit Service Form -->
            <form class="card" style="max-width:360px; margin-top:24px">

                <h3>Add / edit service</h3>


                <label>Name</label>
                <input type="text">


                <label>Price (BDT)</label>
                <input type="number">


                <label>Duration (minutes)</label>
                <input type="number">


                <!-- Save Button -->
                <button class="btn" type="button">Save</button>

            </form>

        </div>

    </div>

</body>

</html>
