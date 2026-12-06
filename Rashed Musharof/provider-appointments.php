
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Appointments - QueueLess</title>

    <link rel="stylesheet" href="../../css/style.css">
</head>

<body>

    <div class="layout">

        <!-- Sidebar -->
        <div class="sidebar">

            <span class="brand">QueueLess</span>

            <a href="provider-dashboard.php">Dashboard</a>
            <a href="provider-appointments.php" class="active">Appointments</a>
            <a href="provider-services.php">Services</a>
            <a href="provider-sales.php">Sales</a>
            <a href="provider-profile.php">Shop profile</a>

        </div>


        <!-- Main Content -->
        <div class="main">

            <!-- Topbar -->
            <div class="topbar">

                <h1>Appointments</h1>

                <span>
                    Style Cut Salon |
                    <a href="../../login.php">Logout</a>
                </span>

            </div>


            <!-- Appointment Tabs -->
            <div class="tabs">

                <a class="active" href="#">Pending</a>
                <a href="#">Approved</a>
                <a href="#">All</a>

            </div>


            <!-- Appointment Table -->
            <div class="table-wrap">

                <table>

                    <tr>
                        <th>Customer</th>
                        <th>Service</th>
                        <th>Date and time</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>


                    <!-- Pending Appointment -->
                    <tr>
                        <td>Imran</td>
                        <td>Haircut</td>
                        <td>Mon 8 Nov, 8:00 PM</td>

                        <td>
                            <span class="badge pending">Pending</span>
                        </td>

                        <td>
                            <button class="btn btn-small">Approve</button>
                            <button class="btn btn-small btn-danger">Reject</button>
                        </td>
                    </tr>


                    <!-- Pending Appointment -->
                    <tr>
                        <td>Nila</td>
                        <td>Beard trim</td>
                        <td>Mon 8 Nov, 8:30 PM</td>

                        <td>
                            <span class="badge pending">Pending</span>
                        </td>

                        <td>
                            <button class="btn btn-small">Approve</button>
                            <button class="btn btn-small btn-danger">Reject</button>
                        </td>
                    </tr>


                    <!-- Approved Appointment -->
                    <tr>
                        <td>Karim</td>
                        <td>Beard trim</td>
                        <td>Mon 8 Nov, 5:30 PM</td>

                        <td>
                            <span class="badge approved">Approved</span>
                        </td>

                        <td>
                            <button class="btn btn-small">Completed</button>
                            <button class="btn btn-small btn-danger">No-show</button>
                        </td>
                    </tr>

                </table>

            </div>

        </div>

    </div>

</body>

</html>
