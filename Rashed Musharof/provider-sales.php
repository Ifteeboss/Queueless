
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sales - QueueLess</title>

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
            <a href="provider-sales.php" class="active">Sales</a>
            <a href="provider-profile.php">Shop profile</a>

        </div>


        <!-- Main Content -->
        <div class="main">

            <!-- Topbar -->
            <div class="topbar">

                <h1>Sales</h1>

                <span>
                    Style Cut Salon |
                    <a href="../../login.php">Logout</a>
                </span>

            </div>


            <!-- Sales Tabs -->
            <div class="tabs">

                <a class="active" href="#">Weekly</a>
                <a href="#">Monthly</a>

            </div>


            <!-- Weekly Sales Chart -->
            <div class="bars">

                <div style="height:40%">Sat</div>
                <div style="height:60%">Sun</div>
                <div style="height:30%">Mon</div>
                <div style="height:80%">Tue</div>
                <div style="height:50%">Wed</div>
                <div style="height:90%">Thu</div>
                <div style="height:70%">Fri</div>

            </div>


            <br>


            <!-- Sales Details Table -->
            <div class="table-wrap">

                <table>

                    <tr>
                        <th>Day</th>
                        <th>Completed appointments</th>
                        <th>Sales</th>
                    </tr>

                    <tr>
                        <td>Sat</td>
                        <td>6</td>
                        <td>1,400 BDT</td>
                    </tr>

                    <tr>
                        <td>Sun</td>
                        <td>8</td>
                        <td>2,000 BDT</td>
                    </tr>

                    <tr>
                        <td>Mon</td>
                        <td>4</td>
                        <td>900 BDT</td>
                    </tr>

                    <tr>
                        <td>Total</td>
                        <td>18</td>
                        <td>4,300 BDT</td>
                    </tr>

                </table>

            </div>

        </div>

    </div>

</body>

</html>
