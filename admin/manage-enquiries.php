<?php
/**
 * Arba Minch Tourism Management System - Manage Enquiries (Admin)
 */
session_start();
include('../includes/config.php');
include('check-admin.php');

// Security Check
if(!isset($_SESSION['alogin']) || strlen($_SESSION['alogin']) == 0) { 
    header('location:../index.php');
    exit;
}

// Mark as read logic
if(isset($_REQUEST['eid'])) {
    $eid = intval($_GET['eid']);
    $status = 1;
    $sql = "UPDATE tblenquiry SET Status='$status' WHERE id='$eid'";
    mysqli_query($conn, $sql);
    // Refresh to update UI
    header('location:manage-enquiries.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Enquiries | Staff Panel</title>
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
        <li><a href="manage-enquiries.php" class="active"><i class="fa fa-envelope"></i> Enquiries</a></li>
        <li><a href="manage-issues.php"><i class="fa fa-exclamation-circle"></i> User Issues</a></li>
        <li class="logout-item"><a href="admin_logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</nav>

<div id="main-wrapper">
    <header class="admin-navbar">
        <div id="toggle-btn" class="toggle-btn"><i class="fa fa-bars"></i></div>
        <div class="navbar-title">Guest Communications</div>
    </header>

    <main class="admin-content">
        <div class="content-header">
            <h2>Guest Enquiries</h2>
            <p>Manage and respond to messages from potential visitors.</p>
        </div>

        <div class="table-card">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Guest Details</th>
                        <th>Contact info</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $sql = "SELECT * from tblenquiry ORDER BY id DESC";
                    $query = mysqli_query($conn, $sql);
                    while($row = mysqli_fetch_array($query)) { 
                        $isRead = ($row['Status'] == 1);
                    ?>
                    <tr class="<?php echo $isRead ? 'row-read' : 'row-unread'; ?>">
                        <td>
                            <div class="guest-name"><?php echo htmlentities($row['FullName']);?></div>
                            <div class="post-date"><?php echo htmlentities($row['PostingDate']);?></div>
                        </td>
                        <td>
                            <div class="contact-item"><i class="fa fa-envelope"></i> <?php echo htmlentities($row['EmailId']);?></div>
                            <div class="contact-item"><i class="fa fa-phone"></i> <?php echo htmlentities($row['MobileNumber']);?></div>
                        </td>
                        <td class="subject-cell"><?php echo htmlentities($row['Subject']);?></td>
                        <td class="description-cell">
                            <div class="msg-box"><?php echo htmlentities($row['Description']);?></div>
                        </td>
                        <td class="action-cell">
                            <?php if(!$isRead): ?>
                              <a href="manage-enquiries.php?eid=<?php echo $row['id'];?>" 
                                   onclick="return confirm('Mark this enquiry as read?')" 
                                   class="btn-status-action">Mark Read</a>
                            <?php else: ?>
                                <span class="status-label-read"><i class="fa fa-check-double"></i> Read</span>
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