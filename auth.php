<?php
// ============================
// auth.php - protect pages
// ============================

session_start();

// ============================
// Set timeout (seconds)
// ============================
$timeout = 300; // 300 seconds for testing, change to 300 for 5 min

// ============================
// Check if user is logged in
// ============================
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// ============================
// Check inactivity timeout
// ============================
if (isset($_SESSION['LAST_ACTIVITY'])) {

    $inactive = time() - $_SESSION['LAST_ACTIVITY'];

    if ($inactive > $timeout) {
        // Destroy session
        session_unset();
        session_destroy();

        // Delete remember-me cookie if exists
        if (isset($_COOKIE['remember_me'])) {
            setcookie("remember_me", "", time() - 3600, "/");
        }

        // Redirect to login with expired message
        header("Location: login.php?expired=1");
        exit;
    }
}

// ============================
// Update last activity timestamp
// ============================
$_SESSION['LAST_ACTIVITY'] = time();
