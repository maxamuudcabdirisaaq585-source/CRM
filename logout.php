<?php
session_start();
include 'db.php';

// Remove remember token from database
if (isset($_SESSION['user_id'])) {
    $stmt = $conn->prepare(
        "UPDATE users SET remember_token = NULL WHERE id = ?"
    );
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
}

// Destroy session completely
session_unset();
session_destroy();

// Delete remember-me cookie
setcookie("remember_me", "", time() - 3600, "/");

// Redirect to login
header("Location: login.php");
exit;
