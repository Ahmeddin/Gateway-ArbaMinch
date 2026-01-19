<?php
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
    <title>Dashboard | Admin Panel</title>
    <!-- CSS & Fonts -->
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,500,700" rel="stylesheet">
    <!-- JS -->
    <script src="../assets/index.js" defer></script>
</head>
<body style="display: flex; background: #f4f7f6;">

<nav id="sidebar">
    <div style="padding: 25px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1);">
        <h3 style="margin:0; font-size:1.1rem; color:var(--primary);">Staff Panel</h3>
    </div>
    <ul class="sidebar-menu">
        <li><a href="dashboard.php" class="active"><i class="fa fa-tachometer-alt"></i> Dashboard</a></li>
        <li><a href="manage-bookings.php"><i class="fa fa-calendar-check"></i> Manage Bookings</a></li>
        <li><a href="manage-packages.php"><i class="fa fa-box"></i> Tour Packages</a></li>
        <li><a href="manage-users.php"><i class="fa fa-users"></i> Manage Tourists</a></li>
        <li><a href="manage-enquiries.php"><i class="fa fa-envelope-open"></i> Enquiries</a></li>
        <li><a href="manage-issues.php"><i class="fa fa-exclamation-circle"></i> User Issues</a></li>
        <li><a href="admin_logout.php" style="color: #ff7675;"><i class="fa fa-sign-out-alt"></i> Logout Staff</a></li>
    </ul>
</nav>

<div id="main-wrapper">
    <div class="admin-navbar">
        <div id="toggle-btn" class="toggle-btn"><i class="fa fa-bars"></i></div>
        <div style="font-weight: 500; color: #666;">
            Welcome, <span style="color:var(--primary);"><?php echo htmlentities($_SESSION['alogin']); ?></span>
        </div>
    </div>

    <div class="admin-content">
        <div class="page-title-section" style="text-align: left; margin-top: 0;">
            <h2>System Overview</h2>
            <p>Arba Minch Tourism Management System Real-time Data.</p>
        </div>

        <div class="stat-grid">
            <!-- Card 1: Users -->
            <div class="stat-card">
                <div class="stat-info">
                    <h4>Tourists</h4>
                    <p><?php echo mysqli_num_rows(mysqli_query($conn, "SELECT id FROM tblusers")); ?></p>
                </div>
                <i class="fa fa-users stat-icon"></i>
            </div>

            <!-- Card 2: Bookings -->
            <div class="stat-card" style="border-left-color: #3498db;">
                <div class="stat-info">
                    <h4>Bookings</h4>
                    <p><?php echo mysqli_num_rows(mysqli_query($conn, "SELECT BookingId FROM tblbooking")); ?></p>
                </div>
                <i class="fa fa-ticket-alt stat-icon" style="color:#3498db;"></i>
            </div>

            <!-- Card 3: Enquiries -->
            <div class="stat-card" style="border-left-color: #f1c40f;">
                <div class="stat-info">
                    <h4>New Enquiries</h4>
                    <p><?php echo mysqli_num_rows(mysqli_query($conn, "SELECT id FROM tblenquiry WHERE Status IS NULL")); ?></p>
                </div>
                <i class="fa fa-comment-dots stat-icon" style="color:#f1c40f;"></i>
            </div>

            <!-- Card 4: Packages -->
            <div class="stat-card" style="border-left-color: #9b59b6;">
                <div class="stat-info">
                    <h4>Tour Packages</h4>
                    <p><?php echo mysqli_num_rows(mysqli_query($conn, "SELECT PackageId FROM tbltourpackages")); ?></p>
                </div>
                <i class="fa fa-map stat-icon" style="color:#9b59b6;"></i>
            </div>
        </div>

        <!-- Recent Booking Table Preview could go here -->
    </div>
</div>

</body>
</html>