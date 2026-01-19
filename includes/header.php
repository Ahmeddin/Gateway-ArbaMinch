<?php 
/**
 * Arba Minch Tourism Management System - Clean Professional Header
 */
if(session_status() === PHP_SESSION_NONE) {
    session_start(); 
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gateway Arba Minch</title>
    
    <!-- External Styles & Fonts -->
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Core JS (Handles validation and mobile menu) -->
    <script src="assets/index.js" defer></script>
</head>
<body>

<header class="main-header">
    <div class="nav-container">
        <!-- Logo Section -->
        <a href="index.php" class="logo">
            <i class="fa fa-mountain-sun"></i> 
            <span class="logo-text">GATEWAY <span class="highlight">ARBA MINCH</span></span>
        </a>
        
        <!-- Mobile Toggle Button (Controlled by index.js) -->
        <div class="menu-toggle" id="mobile-menu">
            <i class="fa fa-bars"></i>
        </div>

        <!-- Navigation Menu -->
        <nav class="nav-links" id="nav-menu">
            <a href="index.php" class="nav-item">Home</a>
            <a href="package-list.php" class="nav-item">Tours</a>
            <a href="enquiry.php" class="nav-item">Enquiry</a>
            
            <?php if(isset($_SESSION['login'])): ?>
                <!-- Registered Tourist View -->
                <a href="profile.php" class="nav-item">My Profile</a>
                <a href="tour-history.php" class="nav-item">My Bookings</a>
                <div class="user-welcome">
                    <a href="logout.php" class="logout-link">Logout</a>
                </div>

            <?php elseif(isset($_SESSION['alogin'])): ?>
                <!-- Admin/Staff Fast Access -->
                <a href="admin/dashboard.php" class="admin-panel-link">
                    <i class="fa fa-gauge-high"></i> Admin Dashboard
                </a>
                <a href="admin/admin_logout.php" class="logout-link">Logout</a>

            <?php else: ?>
                <!-- Guest View -->
                <div class="auth-buttons">
                    <a href="signup.php" class="btn-signup">Sign Up</a>
                    <a href="login.php" class="btn-signin">Sign In</a>
                </div>
            <?php endif; ?>
        </nav>
    </div>
</header>