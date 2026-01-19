<?php
/**
 * Arba Minch Tourism Management System - Unified Sign In
 */
include_once('includes/config.php');

if (session_status() === PHP_SESSION_NONE) { 
    session_start(); 
}

$error = "";

if(isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['password']);
    
    // Select the Role column
    $sql = "SELECT EmailId, Password, Role FROM tblusers WHERE EmailId='$email' AND Password='$password'";
    $result = mysqli_query($conn, $sql);
    
    if(mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $userRole = strtolower(trim($row['Role']));
        
        // Common Session
        $_SESSION['login'] = $row['EmailId'];
        $_SESSION['role'] = $userRole;

        // Role-based redirection and specific session setting
        if($userRole === 'admin') {
            // Your dashboard.php looks for 'alogin', so we must set it here
            $_SESSION['alogin'] = $row['EmailId']; 
            header("location:admin/dashboard.php");
        } else {
            header("location:tour-history.php");
        }
        exit;
    } else {
        $error = "Invalid email or password. Please try again.";
    }
}
?>
<!DOCTYPE HTML>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TMS | Sign In</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="auth-wrapper">

    <div class="auth-box">
        <a href="index.php" style="display: block; text-align: center; margin-bottom: 15px; color: #888; text-decoration: none; font-size: 0.9rem;">&larr; Back to Home</a>
        <h2>Sign In</h2>

        <?php if($error): ?>
            <div class="error-msg" style="background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 0.85rem;">
                <strong>Error:</strong> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="post">
            <div class="form-group">
                <label>Email Address / Username</label>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>
            
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password" required>
            </div>
            
            <button type="submit" name="login" class="btn-auth">Login</button>
            
            <p class="auth-footer">
                Don't have an account? <a href="signup.php">Sign Up</a>
            </p>
        </form>
    </div>

</body>
</html>