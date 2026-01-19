<?php
/**
 * Arba Minch Tourism Management System - Manage Packages (Admin)
 */
session_start();
include('../includes/config.php');
include('check-admin.php');

// Security Check
if(!isset($_SESSION['alogin']) || strlen($_SESSION['alogin']) == 0) { 
    header('location:../index.php');
    exit;
}

// ADD THIS DELETION LOGIC HERE
if(isset($_GET['del'])) {
    $id = intval($_GET['del']);
    $sql = "DELETE FROM tbltourpackages WHERE PackageId = $id";
    if(mysqli_query($conn, $sql)) {
        echo "<script>alert('Package deleted successfully');</script>";
        echo "<script>window.location.href='manage-packages.php'</script>";
    } else {
        echo "<script>alert('Error deleting record: " . mysqli_error($conn) . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Tour Packages | Staff Panel</title>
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
        <li><a href="manage-packages.php" class="active"><i class="fa fa-box"></i> Packages</a></li>
        <li><a href="manage-users.php"><i class="fa fa-users"></i> Tourists</a></li>
        <li><a href="manage-enquiries.php"><i class="fa fa-envelope"></i> Enquiries</a></li>
        <li><a href="manage-issues.php"><i class="fa fa-exclamation-circle"></i> User Issues</a></li>
        <li class="logout-item"><a href="admin_logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</nav>

<div id="main-wrapper">
    <header class="admin-navbar">
        <div id="toggle-btn" class="toggle-btn"><i class="fa fa-bars"></i></div>
        <div class="navbar-title">Package Inventory</div>
    </header>

    <main class="admin-content">
        <div class="content-header admin-flex-between">
            <div>
                <h2>Tour Packages</h2>
                <p>Add, update, or remove tourism packages for Arba Minch.</p>
            </div>
            <a href="create-package.php" class="btn btn-primary"><i class="fa fa-plus"></i> Create New</a>
        </div>

        <div class="table-card">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Package Identity</th>
                        <th>Type & Location</th>
                        <th>Pricing</th>
                        <th>Date Created</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $sql = "SELECT * from tbltourpackages ORDER BY PackageId DESC";
                    $query = mysqli_query($conn, $sql);
                    $cnt = 1;
                    while($row = mysqli_fetch_array($query)) { ?>
                    <tr>
                        <td><?php echo $cnt;?></td>
                        <td>
                            <div class="package-name-cell"><?php echo htmlentities($row['PackageName']);?></div>
                        </td>
                        <td>
                            <div class="package-meta">
                                <span class="type-tag"><?php echo htmlentities($row['PackageType']);?></span>
                                <span class="location-text"><i class="fa fa-location-dot"></i> <?php echo htmlentities($row['PackageLocation']);?></span>
                            </div>
                        </td>
                        <td>
                            <div class="price-tag">$<?php echo htmlentities($row['PackagePrice']);?></div>
                        </td>
                        <td class="date-cell">
                            <?php echo htmlentities($row['Creationdate']);?>
                        </td>
                        <td>
                            <div class="action-cell">
                                <a href="update-package.php?pid=<?php echo $row['PackageId'];?>" class="btn-action btn-edit" title="Edit Package">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <a href="manage-packages.php?del=<?php echo $row['PackageId'];?>" class="btn-action btn-delete" onclick="return confirm('Do you really want to delete this package?')" title="Delete Package">
                                    <i class="fa fa-trash"></i>
                                </a>
                            </div>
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