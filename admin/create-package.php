<?php
/**
 * Arba Minch Tourism Management System - Create Package (Admin)
 * Secured Version
 */
session_start();
include('../includes/config.php');
include('check-admin.php');

// Security Check
if(strlen($_SESSION['alogin'])==0) { 
    header('location:../index.php'); 
    exit;
}

$msg = "";
$error = "";

if(isset($_POST['submit'])) {
    // Collect Inputs
    $pname = $_POST['packagename'];
    $ptype = $_POST['packagetype'];
    $plocation = $_POST['packagelocation'];
    $pprice = $_POST['packageprice'];
    $pfeatures = $_POST['packagefeatures'];
    $pdetails = $_POST['packagedetails'];
    
    // Image Processing
    $pimage = $_FILES["packageimage"]["name"];
    $temp_name = $_FILES["packageimage"]["tmp_name"];
    $file_error = $_FILES["packageimage"]["error"];
    
    // 1. Basic File Upload Check
    if($file_error !== UPLOAD_ERR_OK) {
        $error = "File upload failed with error code: " . $file_error;
    } else {
        // 2. Verify it's actually an image (MIME check)
        $check = getimagesize($temp_name);
        if($check === false) {
            $error = "File is not a valid image.";
        } else {
            // 3. Extension Whitelist
            $extension = strtolower(pathinfo($pimage, PATHINFO_EXTENSION));
            $allowed = array("jpg", "jpeg", "png", "gif");
            
            if(!in_array($extension, $allowed)) {
                $error = "Invalid file type. Only JPG, PNG, and GIF allowed.";
            } else {
                // Create directory if not exists (Secure permissions)
                if (!is_dir("pimages")) {
                    mkdir("pimages", 0755, true);
                }

                // 4. Generate a random unique filename to prevent Web Shell attacks
                $new_image_name = bin2hex(random_bytes(8)) . "_" . time() . "." . $extension;
                
                if(move_uploaded_file($temp_name, "pimages/" . $new_image_name)) {
                    // 5. Use Prepared Statements to prevent SQL Injection
                    $sql = "INSERT INTO tbltourpackages(PackageName, PackageType, PackageLocation, PackagePrice, PackageFeatures, PackageDetails, PackageImage) 
                            VALUES(?, ?, ?, ?, ?, ?, ?)";
                    
                    if($stmt = mysqli_prepare($conn, $sql)) {
                        mysqli_stmt_bind_param($stmt, "sssssss", $pname, $ptype, $plocation, $pprice, $pfeatures, $pdetails, $new_image_name);
                        
                        if(mysqli_stmt_execute($stmt)) {
                            $msg = "Package Created Successfully!";
                        } else {
                            $error = "Database Error: Could not execute query.";
                        }
                        mysqli_stmt_close($stmt);
                    } else {
                        $error = "Database Error: Could not prepare statement.";
                    }
                } else {
                    $error = "Failed to move uploaded file. Check folder permissions.";
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Package | Staff Panel</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="../assets/index.js" defer></script>
</head>
<body class="admin-layout">

    <div class="admin-flex-container">
        
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <h3>Staff Panel</h3>
                <p>Arba Minch Tourism</p>
            </div>
            <ul class="sidebar-menu">
                <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Dashboard</a></li>
                <li><a href="manage-bookings.php"><i class="fa fa-calendar"></i> Bookings</a></li>
                <li class="active"><a href="manage-packages.php"><i class="fa fa-map"></i> Packages</a></li>
                <li><a href="manage-users.php"><i class="fa fa-users"></i> Tourists</a></li>
                <li><a href="manage-enquiries.php"><i class="fa fa-envelope"></i> Inquiries</a></li>
                <li><a href="manage-issues.php"><i class="fa fa-exclamation-circle"></i> User Issues</a></li>
                <li style="margin-top: 50px;"><a href="logout.php" style="color: #ff7675;"><i class="fa fa-sign-out"></i> Logout</a></li>
            </ul>
        </aside>

        <div class="admin-main-content" id="main-wrapper">
            
            <header class="admin-top-bar" style="display: flex; align-items: center; padding: 20px; background: #fff; border-bottom: 1px solid #ddd; margin-bottom: 25px;">
                <button id="toggle-btn" style="background:none; border:1px solid #ddd; padding: 8px 12px; border-radius: 5px; cursor: pointer; color: var(--dark); font-size: 1.2rem;">
                    <i class="fa fa-bars"></i>
                </button>
                <h2 style="margin-left: 20px;">Create New Package</h2>
            </header>

            <div class="container-fluid" style="padding: 0 20px;">
                
                <?php if($msg): ?>
                    <div class="profile-msg success" style="max-width: 800px; margin-bottom: 20px;">
                        <i class="fa fa-check-circle"></i> <?php echo $msg; ?>
                    </div>
                <?php endif; ?>

                <?php if($error): ?>
                    <div class="error-msg" style="max-width: 800px; margin-bottom: 20px; background: #fee2e2; color: #b91c1c; padding: 15px; border-radius: 8px;">
                        <i class="fa fa-times-circle"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <div class="form-card" style="max-width: 800px; margin: 0; background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                    <form method="post" enctype="multipart/form-data">
                        
                        <div class="input-group">
                            <label>Package Name</label>
                            <input type="text" name="packagename" placeholder="e.g. Nechisar Safari & Boat Trip" required>
                        </div>

                        <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                            <div class="input-group" style="flex: 1; min-width: 250px;">
                                <label>Package Type</label>
                                <input type="text" name="packagetype" placeholder="e.g. Adventure, Family" required>
                            </div>
                            <div class="input-group" style="flex: 1; min-width: 250px;">
                                <label>Location</label>
                                <input type="text" name="packagelocation" placeholder="e.g. Nechisar National Park" required>
                            </div>
                        </div>

                        <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                            <div class="input-group" style="flex: 1; min-width: 250px;">
                                <label>Price (ETB)</label>
                                <input type="number" name="packageprice" placeholder="e.g. 5000" required>
                            </div>
                            <div class="input-group" style="flex: 1; min-width: 250px;">
                                <label>Key Features</label>
                                <input type="text" name="packagefeatures" placeholder="e.g. Guide, Meals, Transport" required>
                            </div>
                        </div>

                        <div class="input-group">
                            <label>Detailed Itinerary & Description</label>
                            <textarea name="packagedetails" rows="6" placeholder="Describe the trip details..." required></textarea>
                        </div>

                        <div class="input-group">
                            <label>Package Image</label>
                            <input type="file" name="packageimage" accept="image/*" required style="border: 2px dashed #ddd; padding: 20px; cursor: pointer; width: 100%; background: #fafafa;">
                        </div>

                        <div class="form-actions" style="margin-top: 30px;">
                            <button type="submit" name="submit" class="btn" style="background: var(--primary); color: #fff; padding: 12px 35px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">
                                <i class="fa fa-plus-circle"></i> Create Package
                            </button>
                            <a href="manage-packages.php" style="margin-left: 20px; text-decoration: none; color: #888;">Cancel</a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

</body>
</html>