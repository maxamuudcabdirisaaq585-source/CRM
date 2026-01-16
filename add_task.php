<?php
include 'db.php';
include 'auth.php';
$success = "";
$error   = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $title       = trim($_POST['title']);
    $description = trim($_POST['description']);
    $customer_id = (int)$_POST['customer_id'];
    $staff_id    = (int)$_POST['staff_id'];
    $due_date    = $_POST['due_date'];
    $status      = $_POST['status'];

    if ($title && $customer_id && $staff_id && $due_date && $status) {
        $stmt = $conn->prepare("INSERT INTO tasks (title, description, customer_id, staff_id, due_date, status, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("ssiiss", $title, $description, $customer_id, $staff_id, $due_date, $status);

        if($stmt->execute()) {
            $success = "✅ Task added successfully!";
            // Clear form fields
            $title = $description = $customer_id = $staff_id = $due_date = $status = "";
        } else {
            $error = "❌ Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        $error = "❌ Please fill all required fields.";
    }
}

// Fetch customers & staff for dropdowns
$customers = $conn->query("SELECT customer_id, name FROM customers");
$staff     = $conn->query("SELECT staff_id, name FROM staff");

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Task</title>
<style>
* { box-sizing:border-box; font-family:"Segoe UI", Arial, sans-serif; margin:0; padding:0; }
body {
    background: linear-gradient(135deg, #1e3c72, #2a5298);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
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
    margin-bottom:20px;
    color:#2a5298;
}
input, textarea, select {
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border-radius:8px;
    border:1px solid #ccc;
    font-size:14px;
}
textarea { resize: vertical; height:100px; }
input:focus, select:focus, textarea:focus { outline:none; border-color:#2a5298; }
button {
    width:100%;
    padding:12px;
    background:#2a5298;
    color:white;
    border:none;
    border-radius:8px;
    font-size:16px;
    cursor:pointer;
}
button:hover { background:#1e3c72; }
.success { background:#d4edda; border:1px solid #c3e6cb; padding:12px; margin-bottom:15px; border-radius:8px; text-align:center; }
.error   { background:#f8d7da; border:1px solid #f5c6cb; padding:12px; margin-bottom:15px; border-radius:8px; text-align:center; }
.back { text-align:center; margin-top:15px; }
.back a { text-decoration:none; color:#2a5298; font-weight:bold; }
.back a:hover { text-decoration:underline; }
label { font-weight:bold; color:#555; margin-bottom:5px; display:block; }
</style>
</head>
<body>

<div class="container">
    <h2>➕ Add Task</h2>

    <?php if($success) echo "<div class='success'>$success</div>"; ?>
    <?php if($error) echo "<div class='error'>$error</div>"; ?>

    <form method="post" action="">
        <label>Task Title</label>
        <input type="text" name="title" placeholder="Enter task title" required value="<?= isset($title) ? htmlspecialchars($title) : '' ?>">

        <label>Description</label>
        <textarea name="description" placeholder="Enter description"><?= isset($description) ? htmlspecialchars($description) : '' ?></textarea>

        <label>Customer</label>
        <select name="customer_id" required>
            <option value="">-- Select Customer --</option>
            <?php while($c = $customers->fetch_assoc()): ?>
                <option value="<?= $c['customer_id']; ?>" <?= (isset($customer_id) && $customer_id==$c['customer_id'])?'selected':'' ?>><?= htmlspecialchars($c['name']); ?></option>
            <?php endwhile; ?>
        </select>

        <label>Staff</label>
        <select name="staff_id" required>
            <option value="">-- Select Staff --</option>
            <?php while($s = $staff->fetch_assoc()): ?>
                <option value="<?= $s['staff_id']; ?>" <?= (isset($staff_id) && $staff_id==$s['staff_id'])?'selected':'' ?>><?= htmlspecialchars($s['name']); ?></option>
            <?php endwhile; ?>
        </select>

        <label>Due Date</label>
        <input type="date" name="due_date" required value="<?= isset($due_date) ? htmlspecialchars($due_date) : '' ?>">

        <label>Status</label>
        <select name="status" required>
            <option value="Pending" <?= (isset($status) && $status=='Pending')?'selected':'' ?>>Pending</option>
            <option value="Completed" <?= (isset($status) && $status=='Completed')?'selected':'' ?>>Completed</option>
        </select>

        <button type="submit" name="submit">Add Task</button>
    </form>

    <div class="back">
        <a href="task.php">← Back to Task</a>
    </div>
</div>

</body>
</html>
