<?php
/**
 * Arba Minch Tourism Management System - Tour History
 */
include_once('includes/config.php');

if (session_status() === PHP_SESSION_NONE) { 
    session_start(); 
}

// Redirect if not logged in
if(!isset($_SESSION['login'])) { 
    header("location:index.php"); 
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Tour History | Arba Minch</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="assets/index.js" defer></script>
</head>
<body>
    <?php include_once('includes/header.php'); ?>

    <div class="container">
        <div class="page-title-section">
            <h2>My Booking History</h2>
            <p>Review and track your past and upcoming adventures in Arba Minch.</p>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Booking ID</th>
                        <th>Package Name</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Comment</th>
                        <th>Status</th>
                        <th>Date Booked</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $uemail = mysqli_real_escape_string($conn, $_SESSION['login']);
                    $sql = "SELECT b.BookingId, p.PackageName, b.FromDate, b.ToDate, b.Comment, b.status, b.RegDate 
                            FROM tblbooking b 
                            JOIN tbltourpackages p ON p.PackageId=b.PackageId 
                            WHERE b.UserEmail='$uemail' 
                            ORDER BY b.RegDate DESC";
                    
                    $query = mysqli_query($conn, $sql);
                    $cnt = 1;

                    if(mysqli_num_rows($query) > 0) {
                        while($row = mysqli_fetch_array($query)) { 
                    ?>
                        <tr>
                            <td><?php echo $cnt++; ?></td>
                            <td><strong style="color:var(--primary);">#BK-<?php echo htmlentities($row['BookingId']); ?></strong></td>
                            <td><?php echo htmlentities($row['PackageName']); ?></td>
                            <td><?php echo htmlentities($row['FromDate']); ?></td>
                            <td><?php echo htmlentities($row['ToDate']); ?></td>
                            <td><small><?php echo $row['Comment'] ? htmlentities($row['Comment']) : "---"; ?></small></td>
                            <td>
                                <?php 
                                if($row['status'] == 0) echo '<span class="status-badge status-pending">Pending</span>';
                                if($row['status'] == 1) echo '<span class="status-badge status-confirmed">Confirmed</span>';
                                if($row['status'] == 2) echo '<span class="status-badge status-cancelled">Cancelled</span>';
                                ?>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($row['RegDate'])); ?></td>
                        </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='8' style='text-align:center; padding:50px;'>You haven't booked any tours yet. <a href='package-list.php'>Browse packages here.</a></td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php include_once('includes/footer.php'); ?>
</body>
</html>