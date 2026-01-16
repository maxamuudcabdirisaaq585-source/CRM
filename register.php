<?php
session_start();
include 'db.php';
$success = "";
$error   = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass  = $_POST['password'];
    $role  = $_POST['role'];

    if ($name && $email && $pass && $role) {

        /* Check if email already exists */
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "❌ Email already exists";
        } else {

            $hashed = password_hash($pass, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)"
            );
            $stmt->bind_param("ssss", $name, $email, $hashed, $role);

            if ($stmt->execute()) {
                $success = "✅ Account created successfully";
            } else {
                $error = "❌ Registration failed";
            }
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
<title>Register</title>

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
    width:400px;
    padding:30px;
    border-radius:15px;
    box-shadow:0 15px 30px rgba(0,0,0,0.25);
}

h2 {
    text-align:center;
    margin-bottom:25px;
    color:#2a5298;
}

input, select {
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border-radius:8px;
    border:1px solid #ccc;
    font-size:14px;
}

input:focus, select:focus {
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

.success {
    background:#d4edda;
    border:1px solid #c3e6cb;
    color:#155724;
    padding:10px;
    margin-bottom:15px;
    border-radius:6px;
    text-align:center;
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

.login {
    text-align:center;
    margin-top:15px;
}

.login a {
    color:#2a5298;
    font-weight:bold;
    text-decoration:none;
}

.login a:hover {
    text-decoration:underline;
}
</style>
</head>

<body>

<div class="container">

    <h2>📝 Register</h2>

    <?php if ($success): ?>
        <div class="success"><?= $success; ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="error"><?= $error; ?></div>
    <?php endif; ?>

    <form method="post">
        <input type="text" name="name" placeholder="Full Name" required>

        <input type="email" name="email" placeholder="Email Address" required>

        <input type="password" name="password" placeholder="Password" required>

        <select name="role" required>
            <option value="">-- Select Role --</option>
            <option value="admin">Admin</option>
            <option value="staff">Staff</option>
            <option value="customer">Customer</option>
        </select>

        <button type="submit">Create Account</button>
    </form>

    <div class="login">
        Already have an account? <a href="login.php">Login</a>
    </div>

</div>

</body>
</html>
