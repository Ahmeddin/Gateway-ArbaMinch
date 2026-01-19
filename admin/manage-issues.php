<?php
/**
 * Arba Minch Tourism Management System - Manage Issues (Admin)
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
    <title>Manage Issues | Staff Panel</title>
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
        <li><a href="manage-users.php"><i class="fa fa-users"></i> Tourists</a></li>
        <li><a href="manage-enquiries.php"><i class="fa fa-envelope"></i> Enquiries</a></li>
        <li><a href="manage-issues.php" class="active"><i class="fa fa-exclamation-circle"></i> User Issues</a></li>
        <li class="logout-item"><a href="admin_logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</nav>

<div id="main-wrapper">
    <header class="admin-navbar">
        <div id="toggle-btn" class="toggle-btn"><i class="fa fa-bars"></i></div>
        <div class="navbar-title">Technical & Account Issues</div>
    </header>

    <main class="admin-content">
        <div class="content-header">
            <h2>User Reported Issues</h2>
            <p>Track and resolve problems reported by registered tourists.</p>
        </div>

        <div class="table-card">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>User Account</th>
                        <th>Issue Type</th>
                        <th>Description</th>
                        <th>Reported Date</th>
                        <th>Status / Remark</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $sql = "SELECT * from tblissues ORDER BY id DESC";
                    $query = mysqli_query($conn, $sql);
                    $cnt = 1;
                    while($row = mysqli_fetch_array($query)) { 
                        $hasRemark = !empty($row['AdminRemark']);
                    ?>
                    <tr>
                        <td class="text-center"><?php echo $cnt;?></td>
                        <td>
                            <div class="user-email-tag">
                                <i class="fa fa-user-circle"></i> <?php echo htmlentities($row['UserEmail']);?>
                            </div>
                        </td>
                        <td>
                            <span class="issue-tag"><?php echo htmlentities($row['Issue']);?></span>
                        </td>
                        <td class="description-cell">
                            <div class="issue-description"><?php echo htmlentities($row['Description']);?></div>
                        </td>
                        <td class="date-cell">
                            <i class="fa fa-clock-rotate-left"></i> <?php echo htmlentities($row['PostingDate']);?>
                        </td>
                        <td>
                            <?php if($hasRemark): ?>
                                <div class="remark-box solved">
                                    <strong>Remark:</strong> <?php echo htmlentities($row['AdminRemark']);?>
                                </div>
                            <?php else: ?>
                                <div class="remark-box pending">
                                    <i class="fa fa-hourglass-half"></i> Awaiting Resolution
                                </div>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php $cnt++; } ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

</body>
</html>