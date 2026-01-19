<?php
/**
 * Arba Minch Tourism Management System - Manage Users (Admin)
 */
session_start();
include('../includes/config.php');
include('check-admin.php');

// Security Check
if(!isset($_SESSION['alogin']) || strlen($_SESSION['alogin']) == 0) { 
    header('location:../index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Tourists | Staff Panel</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="../assets/index.js" defer></script>
</head>
<body class="admin-body">

<nav id="sidebar">
    <div class="sidebar-header">
        <h3>Staff Panel</h3>
    </div>
    <ul class="sidebar-menu">
        <li><a href="dashboard.php"><i class="fa fa-tachometer-alt"></i> Dashboard</a></li>
        <li><a href="manage-bookings.php"><i class="fa fa-calendar-check"></i> Bookings</a></li>
        <li><a href="manage-packages.php"><i class="fa fa-box"></i> Packages</a></li>
        <li><a href="manage-users.php" class="active"><i class="fa fa-users"></i> Tourists</a></li>
        <li><a href="manage-enquiries.php"><i class="fa fa-envelope"></i> Enquiries</a></li>
        <li><a href="manage-issues.php"><i class="fa fa-exclamation-circle"></i> User Issues</a></li>
        <li class="logout-item"><a href="admin_logout.php"><i class="fa fa-sign-out-alt"></i> Logout Staff</a></li>
    </ul>
</nav>

<div id="main-wrapper">
    <header class="admin-navbar">
        <div id="toggle-btn" class="toggle-btn"><i class="fa fa-bars"></i></div>
        <div class="navbar-title">Registered Tourist Database</div>
    </header>

    <main class="admin-content">
        <div class="content-header">
            <h2>Manage Registered Users</h2>
            <p>View and monitor accounts of tourists registered on the portal.</p>
        </div>

        <div class="table-card">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Full Name</th>
                        <th>Contact Number</th>
                        <th>Email Address</th>
                        <th>Registration Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $sql = "SELECT * from tblusers ORDER BY id DESC";
                    $query = mysqli_query($conn, $sql);
                    $cnt = 1;
                    if(mysqli_num_rows($query) > 0) {
                        while($row = mysqli_fetch_array($query)) { ?>
                        <tr>
                            <td class="text-muted"><?php echo $cnt;?></td>
                            <td>
                                <div class="user-identity">
                                    <span class="user-avatar-small"><?php echo strtoupper(substr($row['FullName'], 0, 1)); ?></span>
                                    <strong><?php echo htmlentities($row['FullName']);?></strong>
                                </div>
                            </td>
                            <td><i class="fa fa-phone-flip text-icon"></i> <?php echo htmlentities($row['MobileNumber']);?></td>
                            <td><i class="fa fa-envelope text-icon"></i> <?php echo htmlentities($row['EmailId']);?></td>
                            <td class="date-cell"><?php echo htmlentities($row['RegDate']);?></td>
                        </tr>
                        <?php $cnt++; } 
                    } else { ?>
                        <tr><td colspan="5" class="text-center py-5">No registered users found.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

</body>
</html>