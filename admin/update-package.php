<?php
/**
 * Arba Minch Tourism Management System - Update Package (Admin)
 */
session_start();
include('../includes/config.php');
include('check-admin.php');

// Security Check
if(strlen($_SESSION['alogin'])==0) { 
    header('location:../index.php'); 
    exit;
}

$pid = intval($_GET['pid']);
$msg = "";
$error = "";

if(isset($_POST['submit'])) {
    $pname = mysqli_real_escape_string($conn, $_POST['packagename']);
    $ptype = mysqli_real_escape_string($conn, $_POST['packagetype']);
    $plocation = mysqli_real_escape_string($conn, $_POST['packagelocation']);
    $pprice = mysqli_real_escape_string($conn, $_POST['packageprice']);
    $pfeatures = mysqli_real_escape_string($conn, $_POST['packagefeatures']);
    $pdetails = mysqli_real_escape_string($conn, $_POST['packagedetails']);
    
    $sql = "UPDATE tbltourpackages SET PackageName='$pname', PackageType='$ptype', PackageLocation='$plocation', PackagePrice='$pprice', PackageFeatures='$pfeatures', PackageDetails='$pdetails' WHERE PackageId='$pid'";
    
    if(mysqli_query($conn, $sql)) {
        $msg = "Package Updated Successfully!";
    } else {
        $error = "Error updating record: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Package | Staff Panel</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="../assets/index.js" defer></script>
</head>
<body class="admin-body">

    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h3>Staff Panel</h3>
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
    </aside>

    <div class="admin-main-content" id="main-wrapper">
        <header class="admin-top-bar" style="display: flex; align-items: center; padding: 20px; background: #fff; border-bottom: 1px solid #ddd; margin-bottom: 25px;">
            <button id="toggle-btn" style="background:none; border:1px solid #ddd; padding: 8px 12px; border-radius: 5px; cursor: pointer; color: var(--dark); font-size: 1.2rem;">
                <i class="fa fa-bars"></i>
            </button>
            <h2 style="margin-left: 20px;">Edit Package</h2>
        </header>

        <div style="padding: 0 30px;">
            <?php if($msg): ?>
                <div class="profile-msg success" style="max-width: 800px; margin-bottom: 25px; padding: 15px; background: #c6f6d5; color: #22543d; border-radius: 10px;">
                    <i class="fa fa-check-circle"></i> <?php echo $msg; ?>
                </div>
            <?php endif; ?>

            <div class="form-card" style="max-width: 800px;">
                <?php 
                $sql = "SELECT * FROM tbltourpackages WHERE PackageId='$pid'";
                $query = mysqli_query($conn, $sql);
                while($result = mysqli_fetch_array($query)) { 
                ?>
                <form method="post">
                    <div class="input-group">
                        <label>Package Name</label>
                        <input type="text" name="packagename" value="<?php echo htmlentities($result['PackageName']);?>" required>
                    </div>

                    <div style="display: flex; gap: 20px;">
                        <div class="input-group" style="flex:1">
                            <label>Package Type</label>
                            <input type="text" name="packagetype" value="<?php echo htmlentities($result['PackageType']);?>" required>
                        </div>
                        <div class="input-group" style="flex:1">
                            <label>Location</label>
                            <input type="text" name="packagelocation" value="<?php echo htmlentities($result['PackageLocation']);?>" required>
                        </div>
                    </div>

                    <div style="display: flex; gap: 20px;">
                        <div class="input-group" style="flex:1">
                            <label>Price (ETB)</label>
                            <input type="number" name="packageprice" value="<?php echo htmlentities($result['PackagePrice']);?>" required>
                        </div>
                        <div class="input-group" style="flex:1">
                            <label>Features</label>
                            <input type="text" name="packagefeatures" value="<?php echo htmlentities($result['PackageFeatures']);?>" required>
                        </div>
                    </div>

                    <div class="input-group">
                        <label>Details</label>
                        <textarea name="packagedetails" rows="5" required><?php echo htmlentities($result['PackageDetails']);?></textarea>
                    </div>

                    <div class="form-actions" style="margin-top: 20px;">
                        <button type="submit" name="submit" class="btn-submit">Update Package</button>
                        <a href="manage-packages.php" class="btn-cancel" style="margin-left: 15px;">Back</a>
                    </div>
                </form>
                <?php } ?>
            </div>
        </div>
    </div>
</body>
</html>