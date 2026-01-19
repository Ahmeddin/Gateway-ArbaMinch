<?php
session_start();
include('../includes/config.php');
include('check-admin.php');

if(!isset($_SESSION['alogin']) || strlen($_SESSION['alogin']) == 0) { 
    header('location:../index.php');
    exit;
}

$msg = "";

if(isset($_REQUEST['bkid'])) {
    $bid = intval($_GET['bkid']);
    $sql = "UPDATE tblbooking SET status='1', CancelledBy='a' WHERE BookingId='$bid'";
    if(mysqli_query($conn, $sql)) { $msg = "Booking Confirmed"; }
}

if(isset($_REQUEST['bkid_c'])) {
    $bid = intval($_GET['bkid_c']);
    $sql = "UPDATE tblbooking SET status='2', CancelledBy='a' WHERE BookingId='$bid'";
    if(mysqli_query($conn, $sql)) { $msg = "Booking Cancelled"; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Bookings | Staff Panel</title>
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
        <li><a href="manage-bookings.php" class="active"><i class="fa fa-calendar-check"></i> Bookings</a></li>
        <li><a href="manage-packages.php"><i class="fa fa-box"></i> Packages</a></li>
        <li><a href="manage-users.php"><i class="fa fa-users"></i> Tourists</a></li>
        <li><a href="manage-enquiries.php"><i class="fa fa-envelope"></i> Enquiries</a></li>
        <li><a href="manage-issues.php"><i class="fa fa-exclamation-circle"></i> User Issues</a></li>
        <li class="logout-item"><a href="admin_logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</nav>

<div id="main-wrapper">
    <header class="admin-navbar">
        <div id="toggle-btn" class="toggle-btn"><i class="fa fa-bars"></i></div>
        <div class="navbar-title">Booking Management</div>
    </header>

    <main class="admin-content">
        <div class="content-header">
            <h2>Manage Bookings</h2>
            <p>Review and process tourist tour requests.</p>
        </div>

        <?php if($msg): ?>
            <div class="alert alert-success"><?php echo $msg; ?></div>
        <?php endif; ?>

        <div class="table-card">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User Email</th>
                        <th>Package</th>
                        <th>Duration</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $sql = "SELECT tblbooking.BookingId as bookid, tblusers.EmailId as email, tbltourpackages.PackageName as pckname, tblbooking.FromDate as fdate, tblbooking.ToDate as tdate, tblbooking.status as status from tblbooking join tblusers on tblusers.EmailId=tblbooking.UserEmail join tbltourpackages on tbltourpackages.PackageId=tblbooking.PackageId ORDER BY tblbooking.BookingId DESC";
                    $query = mysqli_query($conn, $sql);
                    while($row = mysqli_fetch_array($query)) { ?>
                    <tr>
                        <td>#<?php echo $row['bookid'];?></td>
                        <td><?php echo $row['email'];?></td>
                        <td><?php echo $row['pckname'];?></td>
                        <td><?php echo $row['fdate'];?> to <?php echo $row['tdate'];?></td>
                        <td>
                            <span class="status-badge status-<?php echo $row['status']; ?>">
                                <?php 
                                    if($row['status']==0) echo "Pending";
                                    if($row['status']==1) echo "Confirmed";
                                    if($row['status']==2) echo "Cancelled";
                                ?>
                            </span>
                        </td>
                        <td class="action-cell">
                            <?php if($row['status']==0): ?>
                                <a href="manage-bookings.php?bkid=<?php echo $row['bookid'];?>" class="btn-action btn-confirm" title="Confirm"><i class="fa fa-check"></i></a>
                                <a href="manage-bookings.php?bkid_c=<?php echo $row['bookid'];?>" class="btn-action btn-cancel" title="Cancel"><i class="fa fa-times"></i></a>
                            <?php else: ?>
                                <span class="text-muted">Completed</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

</body>
</html>