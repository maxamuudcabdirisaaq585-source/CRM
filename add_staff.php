<?php
include 'db.php';
include 'auth.php';
$success = false; // Flag to show success message

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $role  = trim($_POST['role']);

    if ($name != "" && $email != "") {
        $stmt = $conn->prepare("INSERT INTO staff (name, email, phone, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $phone, $role);

        if ($stmt->execute()) {
            $success = true; // Show success message
            // Clear form fields after submission
            $name = $email = $phone = $role = "";
        } else {
            echo "<p style='color:red;'>Error: " . $stmt->error . "</p>";
        }

        $stmt->close();
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Staff</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            background: white;
            width: 380px;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.25);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #2a5298;
        }

        label {
            font-weight: bold;
            color: #555;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        input:focus {
            outline: none;
            border-color: #2a5298;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #2a5298;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #1e3c72;
        }

        .back {
            text-align: center;
            margin-top: 15px;
        }

        .back a {
            text-decoration: none;
            color: #2a5298;
            font-weight: bold;
        }

        .back a:hover {
            text-decoration: underline;
        }

        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #c3e6cb;
            border-radius: 8px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Add Staff</h2>

    <?php if($success): ?>
        <div class="success-message">
            Staff added successfully!
        </div>
    <?php endif; ?>

    <form method="POST">
        <label>Full Name</label>
        <input type="text" name="name" placeholder="Enter full name" required value="<?= isset($name) ? htmlspecialchars($name) : '' ?>">

        <label>Email</label>
        <input type="email" name="email" placeholder="Enter email address" required value="<?= isset($email) ? htmlspecialchars($email) : '' ?>">

        <label>Phone</label>
        <input type="text" name="phone" placeholder="Enter phone number" value="<?= isset($phone) ? htmlspecialchars($phone) : '' ?>">

        <label>Role</label>
        <input type="text" name="role" placeholder="Enter role" value="<?= isset($role) ? htmlspecialchars($role) : '' ?>">

        <button type="submit">Save Staff</button>
    </form>

    <div class="back">
        <a href="staff.php">← Back to Staff List</a>
    </div>
</div>

</body>
</html>
