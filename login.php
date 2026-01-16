<?php
session_start();
include 'db.php';

$error = "";

/* =========================
   IF ALREADY LOGGED IN
========================= */
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

/* =========================
   AUTO LOGIN USING COOKIE
========================= */
if (isset($_COOKIE['remember_me'])) {

    $cookie = $_COOKIE['remember_me'];

    if (strpos($cookie, ':') !== false) {
        list($uid, $token) = explode(":", $cookie, 2);

        if (ctype_digit($uid)) {
            $stmt = $conn->prepare(
                "SELECT id, name, role, remember_token FROM users WHERE id=?"
            );
            $stmt->bind_param("i", $uid);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($user = $result->fetch_assoc()) {
                if ($user['remember_token'] && password_verify($token, $user['remember_token'])) {

                    session_regenerate_id(true);

                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['name'] = $user['name'];
                    $_SESSION['role'] = $user['role'];
                    $_SESSION['LAST_ACTIVITY'] = time();

                    if ($user['role'] === 'customer') {
                        header("Location: customer_home.php");
                    } else {
                        header("Location: dashboard.php");
                    }
                    exit;
                }
            }
        }
    }

    // Invalid cookie → delete it
    setcookie("remember_me", "", time() - 3600, "/");
}

/* =========================
   NORMAL LOGIN
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);
    $pass = $_POST['password'];

    if ($email && $pass) {

        $stmt = $conn->prepare(
            "SELECT id, name, password, role FROM users WHERE email=?"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {

            $user = $result->fetch_assoc();

            if (password_verify($pass, $user['password'])) {

                // Login success
                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['LAST_ACTIVITY'] = time();

                /* =========================
                   REMEMBER ME COOKIE
                ========================= */
                if (isset($_POST['remember'])) {

                    $token = bin2hex(random_bytes(32));
                    $hash = password_hash($token, PASSWORD_DEFAULT);

                    $stmt = $conn->prepare(
                        "UPDATE users SET remember_token=? WHERE id=?"
                    );
                    $stmt->bind_param("si", $hash, $user['id']);
                    $stmt->execute();

                    setcookie(
                        "remember_me",
                        $user['id'] . ":" . $token,
                        time() + (30 * 24 * 60 * 60), // 30 days
                        "/",
                        "",
                        false,
                        true
                    );
                }

                // Redirect based on role
                if ($user['role'] === 'customer') {
                    header("Location: customer_home.php");
                } else {
                    header("Location: dashboard.php");
                }
                exit;

            } else {
                $error = "❌ Incorrect password";
            }

        } else {
            $error = "❌ Email not found";
        }

    } else {
        $error = "❌ All fields are required";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login</title>
<style>
* { box-sizing:border-box; font-family:"Segoe UI", Arial, sans-serif; margin:0; padding:0; }

body {
    background: linear-gradient(135deg,#1e3c72,#2a5298);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.container {
    background:white;
    width:380px;
    padding:30px;
    border-radius:15px;
    box-shadow:0 15px 30px rgba(0,0,0,0.25);
}

h2 {
    text-align:center;
    margin-bottom:25px;
    color:#2a5298;
}

input {
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border-radius:8px;
    border:1px solid #ccc;
    font-size:14px;
}

input:focus {
    outline:none;
    border-color:#2a5298;
}

button {
    width:100%;
    padding:12px;
    background:#2a5298;
    color:white;
    border:none;
    border-radius:8px;
    font-size:16px;
    cursor:pointer;
    font-weight:bold;
}

button:hover {
    background:#1e3c72;
}

.error {
    background:#f8d7da;
    border:1px solid #f5c6cb;
    color:#721c24;
    padding:10px;
    margin-bottom:15px;
    border-radius:6px;
    text-align:center;
}

.remember {
    display:flex;
    align-items:center;
    margin-bottom:15px;
    font-size:14px;
}

.remember input {
    width:auto;
    margin-right:8px;
}

.register {
    text-align:center;
    margin-top:15px;
}

.register a {
    color:#2a5298;
    font-weight:bold;
    text-decoration:none;
}

.register a:hover {
    text-decoration:underline;
}
</style>
</head>

<body>

<div class="container">

    <h2>🔐 Login</h2>

    <!-- SESSION EXPIRED MESSAGE -->
    <?php if (isset($_GET['expired'])): ?>
        <div class="error">⏱ Session expired. Please log in again.</div>
    <?php endif; ?>

    <!-- NORMAL ERROR MESSAGE -->
    <?php if ($error): ?>
        <div class="error"><?= $error; ?></div>
    <?php endif; ?>

    <form method="post">
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>

        <div class="remember">
            <input type="checkbox" name="remember" id="remember">
            <label for="remember">Remember Me</label>
        </div>

        <button type="submit">Login</button>
    </form>

    <div class="register">
        Don’t have an account? <a href="register.php">Register</a>
    </div>

</div>

</body>
</html>
