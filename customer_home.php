<?php

include 'db.php';
include 'auth.php';
/* ================= AUTH ================= */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php");
    exit;
}

/* ================= CUSTOMER INFO ================= */
$customer_id = $_SESSION['user_id'];
$customer_name = $_SESSION['name'];
$customer_email = $_SESSION['email'] ?? ''; // safe fallback

/* ================= FETCH TASKS ================= */
$tasks = $conn->query("
    SELECT title, due_date, status 
    FROM tasks 
    WHERE customer_id = $customer_id
    ORDER BY due_date ASC
");

/* ================= FETCH SALES ================= */
$sales = $conn->query("
    SELECT amount, sale_date 
    FROM sales 
    WHERE customer_id = $customer_id
    ORDER BY sale_date DESC
");

?>
session_start();
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Customer Dashboard</title>
<style>
* { box-sizing:border-box; font-family:"Segoe UI", Arial, sans-serif; margin:0; padding:0; }
body { background:#eef2f7; padding:20px; }

/* Header */
.header {
    background:linear-gradient(135deg,#1e3c72,#2a5298);
    color:white;
    padding:25px;
    text-align:center;
    border-radius:15px;
    margin-bottom:30px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

/* Dashboard containers */
.container {
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
    margin-bottom:30px;
}

h2 { color:#2a5298; margin-bottom:15px; }

/* Tables */
table {
    width:100%;
    border-collapse:collapse;
}

th, td {
    padding:12px;
    border-bottom:1px solid #ddd;
}

th { background:#2a5298; color:white; }

tr:hover { background:#f4f6f8; }

/* Logout button */
.logout {
    text-align:center;
    margin-top:20px;
}

.logout a {
    text-decoration:none;
    color:white;
    background:#2a5298;
    padding:12px 20px;
    border-radius:8px;
    font-weight:bold;
}

.logout a:hover { background:#1e3c72; }
</style>
</head>

<body>

<div class="header">
    <h1>👋 Welcome, <?= htmlspecialchars($customer_name); ?></h1>
    <p>Email: <?= htmlspecialchars($customer_email); ?> | Customer Dashboard (Read-Only)</p>
</div>

<!-- ================= TASKS ================= -->
<div class="container">
    <h2>📋 Your Tasks</h2>

    <?php if ($tasks->num_rows > 0): ?>
        <table>
            <tr>
                <th>Title</th>
                <th>Due Date</th>
                <th>Status</th>
            </tr>
            <?php while ($t = $tasks->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($t['title']); ?></td>
                <td><?= $t['due_date']; ?></td>
                <td><?= $t['status']; ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No tasks assigned.</p>
    <?php endif; ?>
</div>

<!-- ================= SALES ================= -->
<div class="container">
    <h2>💰 Your Sales</h2>

    <?php if ($sales->num_rows > 0): ?>
        <table>
            <tr>
                <th>Amount</th>
                <th>Date</th>
            </tr>
            <?php while ($s = $sales->fetch_assoc()): ?>
            <tr>
                <td>$<?= number_format($s['amount'], 2); ?></td>
                <td><?= $s['sale_date']; ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No sales records found.</p>
    <?php endif; ?>
</div>

<div class="logout">
    <a href="logout.php">🚪 Logout</a>
</div>

</body>
</html>
