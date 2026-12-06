
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard - Today - QueueLess</title>

    <link rel="stylesheet" href="../../css/style.css">
</head>

<body>

    <div class="layout">

        <!-- Sidebar -->
        <div class="sidebar">

            <span class="brand">QueueLess</span>

            <a href="provider-dashboard.php" class="active">Dashboard</a>
            <a href="provider-appointments.php">Appointments</a>
            <a href="provider-services.php">Services</a>
            <a href="provider-sales.php">Sales</a>
            <a href="provider-profile.php">Shop profile</a>

        </div>


        <!-- Main Content -->
        <div class="main">

            <!-- Topbar -->
            <div class="topbar">

                <h1>Dashboard - Today</h1>

                <span>
                    Style Cut Salon |
                    <a href="../../login.php">Logout</a>
                </span>

            </div>


            <!-- Dashboard Statistics -->
            <div class="stats">

                <div class="stat">
                    Today
                    <b>8 appts</b>
                </div>

                <div class="stat">
                    Pending
                    <b>3 requests</b>
                </div>

                <div class="stat">
                    This week
                    <b>12,400 BDT</b>
                </div>

                <div class="stat">
                    This month
                    <b>48,900 BDT</b>
                </div>

            </div>


            <!-- Today's Queue -->
            <h2>Today's queue</h2>

            <div class="table-wrap">

                <table>

                    <tr>
                        <th>#</th>
                        <th>Customer</th>
                        <th>Service</th>
                        <th>Time</th>
                        <th>Status</th>
                    </tr>

                    <tr>
                        <td>1</td>
                        <td>Rahim</td>
                        <td>Haircut</td>
                        <td>5:00 PM</td>
                        <td>
                            <span class="badge completed">Completed</span>
                        </td>
                    </tr>

                    <tr>
                        <td>2</td>
                        <td>Karim</td>
                        <td>Beard trim</td>
                        <td>5:30 PM</td>
                        <td>
                            <span class="badge approved">Approved</span>
                        </td>
                    </tr>

                    <tr>
                        <td>3</td>
                        <td>Sabbir</td>
                        <td>Haircut</td>
                        <td>6:00 PM</td>
                        <td>
                            <span class="badge approved">Approved</span>
                        </td>
                    </tr>

                    <tr>
                        <td>4</td>
                        <td>Tanvir</td>
                        <td>Haircut + Beard</td>
                        <td>6:45 PM</td>
                        <td>
                            <span class="badge approved">Approved</span>
                        </td>
                    </tr>

                </table>

            </div>


            <!-- Weekly Sales Chart -->
            <h2>Weekly sales (BDT)</h2>

            <div class="bars">

                <div style="height:40%">Sat</div>
                <div style="height:60%">Sun</div>
                <div style="height:30%">Mon</div>
                <div style="height:80%">Tue</div>
                <div style="height:50%">Wed</div>
                <div style="height:90%">Thu</div>
                <div style="height:70%">Fri</div>

            </div>

        </div>

    </div>

</body>

</html>
