<?php
require_once 'auth.php';
include 'db.php';

/* ====================== AUTH & ROLE PROTECTION ====================== */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION['role'] === 'customer') {
    header("Location: customer_home.php");
    exit;
}

/* ========================== DB Status ========================== */
$db_status = $conn ? "Connected" : "Not Connected";

/* ========================== Total Customers ========================== */
$customersResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM customers");
$totalCustomers = mysqli_fetch_assoc($customersResult)['total'];

/* ========================== Total Tasks ========================== */
$tasksResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tasks");
$totalTasks = mysqli_fetch_assoc($tasksResult)['total'];

/* ========================== Tasks Due Today ========================== */
$todayTasks = mysqli_query(
    $conn,
    "SELECT * FROM tasks 
     WHERE due_date = CURDATE() 
     AND status = 'Pending'"
);
$todayTaskCount = mysqli_num_rows($todayTasks);

/* ========================== Latest Customers ========================== */
$latestCustomers = mysqli_query(
    $conn,
    "SELECT * FROM customers 
     ORDER BY customer_id DESC 
     LIMIT 5"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>CRM Dashboard</title>

<style>
* { box-sizing:border-box; font-family:"Segoe UI", Arial, sans-serif; margin:0; padding:0; }
body { background:#eef2f7; padding:20px; }

.header {
    background:linear-gradient(135deg,#1e3c72,#2a5298);
    color:white;
    padding:25px;
    text-align:center;
    border-radius:15px;
    margin-bottom:30px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

.user-info {
    margin-top:10px;
    font-size:14px;
    opacity:0.9;
}

/* Actions */
.actions {
    display:flex;
    gap:20px;
    margin-bottom:30px;
    flex-wrap:wrap;
}

.action-card {
    flex:1 1 200px;
    background:#2a5298;
    color:white;
    padding:20px;
    border-radius:10px;
    text-align:center;
    text-decoration:none;
    font-weight:bold;
    transition:0.3s;
}
.action-card:hover { background:#1e3c72; }

/* Alerts */
.alert {
    background:#fff3cd;
    border:1px solid #ffeeba;
    padding:15px;
    margin-bottom:20px;
    border-radius:8px;
}
.success { background:#d4edda; border:1px solid #c3e6cb; }

/* Cards */
.cards {
    display:flex;
    gap:20px;
    margin-bottom:30px;
    flex-wrap:wrap;
}

.card {
    background:white;
    padding:20px;
    border-radius:12px;
    flex:1 1 200px;
    box-shadow:0 8px 20px rgba(0,0,0,0.1);
    text-align:center;
}
.card h3 { margin-bottom:10px; color:#2a5298; }

/* Table */
.container {
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

table {
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
}
th, td {
    padding:12px;
    border-bottom:1px solid #ddd;
}
th { background:#2a5298; color:white; }
tr:hover { background:#f4f6f8; }

.logout {
    margin-top:15px;
}
.logout a {
    color:white;
    text-decoration:none;
    font-weight:bold;
}
.logout a:hover { text-decoration:underline; }
</style>
</head>

<body>

<div class="header">
    <h1>📊 CRM Dashboard</h1>
    <div class="user-info">
        Welcome <strong><?= htmlspecialchars($_SESSION['name']); ?></strong> |
        Role: <strong><?= strtoupper($_SESSION['role']); ?></strong>
    </div>
    <div class="logout">
        <a href="logout.php">🚪 Logout</a>
    </div>
</div>

<!-- ================= QUICK ACTIONS ================= -->
<div class="actions">

    <a href="sales.php" class="action-card">➕ Sales</a>
    <a href="customers.php" class="action-card">➕ Customers</a>
    <a href="task.php" class="action-card">➕ Tasks</a>

    <?php if ($_SESSION['role'] === 'admin'): ?>
        <a href="staff.php" class="action-card">➕ Staffs</a>
    <?php endif; ?>

</div>

<!-- ================= TASK REMINDER ================= -->
<?php if ($todayTaskCount > 0): ?>
    <div class="alert">
        ⚠ You have <strong><?= $todayTaskCount; ?></strong> task(s) due today!
    </div>
<?php else: ?>
    <div class="alert success">
        ✅ No tasks due today.
    </div>
<?php endif; ?>

<!-- ================= SUMMARY CARDS ================= -->
<div class="cards">

    <div class="card">
        <h3>👥 Total Customers</h3>
        <p><?= $totalCustomers; ?></p>
    </div>

    <div class="card">
        <h3>📋 Total Tasks</h3>
        <p><?= $totalTasks; ?></p>
    </div>

    <div class="card">
        <h3>⚙ System Status</h3>
        <p><?= $db_status; ?></p>
    </div>

    <div class="card">
        <h3>📅 Tasks Today</h3>
        <p><?= $todayTaskCount; ?></p>
    </div>

</div>

<!-- ================= LATEST CUSTOMERS ================= -->
<div class="container">
    <h2>🆕 Latest Customers</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($latestCustomers)): ?>
        <tr>
            <td><?= $row['customer_id']; ?></td>
            <td><?= htmlspecialchars($row['name']); ?></td>
            <td><?= htmlspecialchars($row['email']); ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>
