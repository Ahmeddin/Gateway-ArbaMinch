<?php
/**
 * check-admin.php
 * Updated to handle role-based redirection issues.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function check_admin_access() {
    // DEBUGGING: If you are getting redirected, uncomment the line below to see what is in your session
    // print_r($_SESSION); die();

    // 1. Check if the 'login' session variable exists
    if (!isset($_SESSION['login']) || empty($_SESSION['login'])) {
        header("Location: index.php?error=not_logged_in");
        exit();
    }

    // 2. Check the Role
    // IMPORTANT: This must match exactly what you set in your login.php
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        // If the role is 'user' or anything else, kick them to the index/dashboard
        header("Location: index.php?error=insufficient_permissions");
        exit();
    }
}

check_admin_access();
?>