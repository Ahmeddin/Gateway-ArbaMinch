<?php
/**
 * Arba Minch Tourism Management System - Sign Up
 */
include_once('includes/config.php');

$msg = "";
$error = "";

if(isset($_POST['submit'])) {
    $fname = mysqli_real_escape_string($conn, $_POST['fname']);
    $mnumber = mysqli_real_escape_string($conn, $_POST['mobilenumber']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['password']);

    // Check if email already exists
    $checkEmail = mysqli_query($conn, "SELECT EmailId FROM tblusers WHERE EmailId='$email'");
    if(mysqli_num_rows($checkEmail) > 0) {
        $error = "This email is already registered. Please login or use another.";
    } else {
        $sql = "INSERT INTO tblusers(FullName, MobileNumber, EmailId, Password) VALUES('$fname', '$mnumber', '$email', '$password')";
        if(mysqli_query($conn, $sql)) {
            echo "<script>alert('Registration Successful. You can now login.'); document.location='login.php';</script>";
            exit;
        } else {
            $error = "Something went wrong. Please try again.";
        }
    }
}
?>
<!DOCTYPE HTML>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TMS | Sign Up</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="auth-wrapper">

    <div class="auth-box">
        <a href="index.php" style="display: block; text-align: center; margin-bottom: 15px; color: #888; text-decoration: none; font-size: 0.9rem;">&larr; Back to Home</a>
        <h2>Create Account</h2>

        <?php if($error): ?>
            <div class="error-msg" style="font-size: 0.85rem; padding: 10px; margin-bottom: 15px;">
                <strong>Error:</strong> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="post">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="fname" placeholder="Enter your full name" required>
            </div>

            <div class="form-group">
                <label>Mobile Number</label>
                <input type="text" name="mobilenumber" placeholder="e.g. 0912345678" maxlength="10" required>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Create a password" required>
            </div>

            <button type="submit" name="submit" class="btn-auth">Sign Up</button>
            
            <p class="auth-footer">
                Already have an account? <a href="login.php">Sign In</a>
            </p>
        </form>
    </div>

        <script src="assets/index.js"></script>
</body>
</html>