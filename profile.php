<?php
/**
 * Arba Minch Tourism Management System - User Profile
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

$msg = "";

if(isset($_POST['update'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
    $email = $_SESSION['login'];
    
    $sql = "UPDATE tblusers SET FullName='$name', MobileNumber='$mobile' WHERE EmailId='$email'";
    if(mysqli_query($conn, $sql)) {
        $msg = "Profile Updated Successfully!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | Gateway Arba Minch</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include_once('includes/header.php'); ?>

    <div class="container">
        <div class="profile-container">
            <div class="profile-card">
                <h2>Update Profile</h2>
                
                <?php if($msg): ?>
                    <div class="profile-msg success">
                        <i class="fa fa-check-circle"></i> <?php echo $msg; ?>
                    </div>
                <?php endif; ?>

                <?php 
                $uemail = $_SESSION['login'];
                $res = mysqli_query($conn, "SELECT * FROM tblusers WHERE EmailId='$uemail'");
                if($row = mysqli_fetch_array($res)) { 
                ?>
                    <form method="post">
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" name="name" value="<?php echo htmlentities($row['FullName']); ?>" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Mobile Number</label>
                            <input type="text" name="mobile" value="<?php echo htmlentities($row['MobileNumber']); ?>" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Email Address (Identity)</label>
                            <input type="text" value="<?php echo htmlentities($row['EmailId']); ?>" class="form-control input-readonly" readonly title="Email cannot be changed">
                        </div>

                        <button type="submit" name="update" class="btn" style="width:100%; margin-top:10px;">
                            Save Changes
                        </button>
                    </form>
                <?php } ?>
            </div>
        </div>
    </div>

    <?php include_once('includes/footer.php'); ?>
    
    <script src="assets/index.js"></script>
</body>
</html>