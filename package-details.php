<?php
/**
 * Arba Minch Tourism Management System - Package Details & Booking
 */
include_once('includes/config.php');

if (session_status() === PHP_SESSION_NONE) { 
    session_start(); 
}

// Booking Logic
if(isset($_POST['submit_booking'])) {
    if(!isset($_SESSION['login'])) {
        echo "<script>alert('Please login to book a tour'); window.location.href='login.php';</script>";
    } else {
        $pid = intval($_GET['pkgid']);
        $useremail = $_SESSION['login'];
        $fromdate = mysqli_real_escape_string($conn, $_POST['fromdate']);
        $todate = mysqli_real_escape_string($conn, $_POST['todate']);
        $comment = mysqli_real_escape_string($conn, $_POST['comment']);
        $status = 0;
        
        $sql = "INSERT INTO tblbooking(PackageId, UserEmail, FromDate, ToDate, Comment, status) 
                VALUES('$pid', '$useremail', '$fromdate', '$todate', '$comment', '$status')";
        
        if(mysqli_query($conn, $sql)) {
            echo "<script>alert('Booked Successfully! Track it in your Tour History.'); window.location.href='tour-history.php';</script>";
        } else {
            echo "<script>alert('Something went wrong. Please try again.');</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Package Details | Gateway Arba Minch</title>
    <link rel="stylesheet" href="assets/style.css">

    <script src="assets/index.js" defer></script>
</head>
<body>
    <?php include_once('includes/header.php'); ?>

    <div class="container">
        <?php 
        $pid = intval($_GET['pkgid']);
        $sql = "SELECT * FROM tbltourpackages WHERE PackageId='$pid'";
        $query = mysqli_query($conn, $sql);
        
        if(mysqli_num_rows($query) > 0) {
            while($result = mysqli_fetch_assoc($query)) { 
        ?>
            <div class="package-flex">
                <!-- Left Content: Package Info -->
                <div class="package-main">
                    <img src="admin/pimages/<?php echo htmlentities($result['PackageImage']); ?>" alt="Package Image">
                    
                    <h1><?php echo htmlentities($result['PackageName']); ?></h1>
                    
                    <p class="package-info-line">
                        <i class="fa fa-tag" style="color:var(--primary)"></i> 
                        <b>Type:</b> <?php echo htmlentities($result['PackageType']); ?>
                    </p>
                    <p class="package-info-line">
                        <i class="fa fa-map-marker" style="color:var(--primary)"></i> 
                        <b>Location:</b> <?php echo htmlentities($result['PackageLocation']); ?>
                    </p>
                    
                    <hr class="sidebar-divider">
                    
                    <h3>About this Destination</h3>
                    <div class="package-description">
                        <?php echo nl2br(htmlentities($result['PackageDetails'])); ?>
                    </div>
                </div>

                <!-- Right Content: Booking Form -->
                <div class="package-sidebar">
                    <h2><?php echo number_format($result['PackagePrice'], 0); ?> ETB</h2>
                    <p style="color:#888; font-size:0.9rem;">Price per person</p>
                    
                    <hr class="sidebar-divider">
                    
                    <form method="post" onsubmit="return validateBooking()">
                        <label for="fromdate">From Date</label>
                        <input type="date" name="fromdate" id="fromdate" class="form-control" required>
                        
                        <label for="todate">To Date</label>
                        <input type="date" name="todate" id="todate" class="form-control" required>
                        <label for="comment">Special Requests</label>
                        <textarea name="comment" id="comment" class="form-control" rows="4" placeholder="Any dietary needs or specific interests?"></textarea>
                        
                        <button type="submit" name="submit_booking" class="btn" style="width:100%; margin-top:10px;">
                            Confirm Booking
                        </button>
                    </form>
                </div>
            </div>
        <?php 
            }
        } else {
            echo "<div style='padding:100px 0; text-align:center;'><h2>Package not found.</h2><a href='package-list.php'>Back to Packages</a></div>";
        }
        ?>
    </div>

    <?php include_once('includes/footer.php'); ?>
    
    <!-- Link to your consolidated JS file -->
    <script src="assets/index.js"></script>
</body>
</html>