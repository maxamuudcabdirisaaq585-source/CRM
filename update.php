<?php
include 'db.php';
include 'auth.php';
// ======================
// Get type and id
// ======================
if(!isset($_GET['type']) || !isset($_GET['id'])){
    die("Invalid request. Type or ID not provided.");
}

$type = $_GET['type']; // 'task', 'staff', 'customer'
$id   = (int) $_GET['id'];

// ======================
// Handle form submission
// ======================
if($_SERVER['REQUEST_METHOD'] === 'POST'){

    if($type === 'staff'){
        $name  = $_POST['name'];
        $email = $_POST['email'];
        $phone = isset($_POST['phone']) ? $_POST['phone'] : ''; // safe default
        $role  = $_POST['role'];

        $stmt = $conn->prepare("UPDATE staff SET name=?, email=?, phone=?, role=? WHERE staff_id=?");
        $stmt->bind_param("ssssi", $name, $email, $phone, $role, $id);
        $stmt->execute();

        $success = "✅ Staff updated successfully!";
    }

    elseif($type === 'customer'){
        $name    = $_POST['name'];
        $email   = $_POST['email'];
        $phone   = isset($_POST['phone']) ? $_POST['phone'] : '';
        $address = isset($_POST['address']) ? $_POST['address'] : '';

        $stmt = $conn->prepare("UPDATE customers SET name=?, email=?, phone=?, address=? WHERE customer_id=?");
        $stmt->bind_param("ssssi", $name, $email, $phone, $address, $id);
        $stmt->execute();

        $success = "✅ Customer updated successfully!";
    }

    elseif($type === 'task'){
        $title       = trim($_POST['title']);
        $description = trim($_POST['description']);
        $customer_id = (int) $_POST['customer_id'];
        $staff_id    = (int) $_POST['staff_id'];
        $due_date    = $_POST['due_date'];
        $status      = $_POST['status'];

        $stmt = $conn->prepare("UPDATE tasks SET title=?, description=?, customer_id=?, staff_id=?, due_date=?, status=? WHERE task_id=?");
        $stmt->bind_param("ssiissi", $title, $description, $customer_id, $staff_id, $due_date, $status, $id);
        $stmt->execute();

        $success = "✅ Task updated successfully!";
    }
}

// ======================
// Load existing data
// ======================
if($type === 'staff'){
    $res = $conn->query("SELECT * FROM staff WHERE staff_id=$id");
    $row = $res->fetch_assoc();
    if(!$row) die("Staff not found.");
}

elseif($type === 'customer'){
    $res = $conn->query("SELECT * FROM customers WHERE customer_id=$id");
    $row = $res->fetch_assoc();
    if(!$row) die("Customer not found.");
}

elseif($type === 'task'){
    $res = $conn->query("SELECT * FROM tasks WHERE task_id=$id");
    $row = $res->fetch_assoc();
    if(!$row) die("Task not found.");

    $customers = $conn->query("SELECT customer_id, name FROM customers");
    $staff     = $conn->query("SELECT staff_id, name FROM staff");
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Update <?php echo ucfirst($type); ?></title>
<style>
* { box-sizing: border-box; font-family: "Segoe UI", Arial, sans-serif; margin:0; padding:0; }
body { background:#eef2f7; padding:20px; }

.header {
    background: linear-gradient(135deg,#1e3c72,#2a5298);
    color:white; padding:25px; text-align:center; border-radius:15px; box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

.container {
    max-width:600px; margin:30px auto; background:white; padding:25px; border-radius:15px; box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

h2 { color:#2a5298; margin-bottom:20px; }

input, textarea, select {
    width:100%; padding:10px; margin-bottom:15px; border:1px solid #ccc; border-radius:8px;
}

textarea { resize:vertical; height:100px; }

button {
    background:#2a5298; color:white; padding:10px 18px; border:none; border-radius:8px; cursor:pointer; font-weight:bold;
}

button:hover { background:#1e3c72; }

.success { background:#d4edda; border:1px solid #c3e6cb; padding:10px; margin-bottom:15px; border-radius:5px; }
.error   { background:#f8d7da; border:1px solid #f5c6cb; padding:10px; margin-bottom:15px; border-radius:5px; }

.back { margin-top:20px; }
.back a { text-decoration:none; color:#2a5298; font-weight:bold;}
.back a:hover { text-decoration:underline;}
</style>
</head>
<body>

<div class="header">
    <h1>Edit <?php echo ucfirst($type); ?></h1>
</div>

<div class="container">

<?php if(!empty($success)): ?>
    <div class="success"><?= $success ?></div>
<?php endif; ?>

<form method="post">

<?php if($type === 'staff'): ?>
    <input type="text" name="name" value="<?= htmlspecialchars($row['name']); ?>" placeholder="Full Name" required>
    <input type="email" name="email" value="<?= htmlspecialchars($row['email']); ?>" placeholder="Email">
    <input type="text" name="phone" value="<?= htmlspecialchars($row['phone'] ?? ''); ?>" placeholder="Phone">
    <input type="text" name="role" value="<?= htmlspecialchars($row['role']); ?>" placeholder="Role">

<?php elseif($type === 'customer'): ?>
    <input type="text" name="name" value="<?= htmlspecialchars($row['name']); ?>" placeholder="Full Name" required>
    <input type="email" name="email" value="<?= htmlspecialchars($row['email']); ?>" placeholder="Email">
    <input type="text" name="phone" value="<?= htmlspecialchars($row['phone'] ?? ''); ?>" placeholder="Phone">
    <input type="text" name="address" value="<?= htmlspecialchars($row['address'] ?? ''); ?>" placeholder="Address">

<?php elseif($type === 'task'): ?>
    <input type="text" name="title" value="<?= htmlspecialchars($row['title']); ?>" placeholder="Task Title" required>
    <textarea name="description" placeholder="Description"><?= htmlspecialchars($row['description']); ?></textarea>

    <label>Customer</label>
    <select name="customer_id" required>
        <option value="">-- Select Customer --</option>
        <?php while($c = mysqli_fetch_assoc($customers)): ?>
            <option value="<?= $c['customer_id']; ?>" <?= ($c['customer_id']==$row['customer_id'])?'selected':''; ?>>
                <?= htmlspecialchars($c['name']); ?>
            </option>
        <?php endwhile; ?>
    </select>

    <label>Staff</label>
    <select name="staff_id" required>
        <option value="">-- Select Staff --</option>
        <?php while($s = mysqli_fetch_assoc($staff)): ?>
            <option value="<?= $s['staff_id']; ?>" <?= ($s['staff_id']==$row['staff_id'])?'selected':''; ?>>
                <?= htmlspecialchars($s['name']); ?>
            </option>
        <?php endwhile; ?>
    </select>

    <input type="date" name="due_date" value="<?= $row['due_date']; ?>" required>

    <label>Status</label>
    <select name="status" required>
        <option value="Pending" <?= ($row['status']=='Pending')?'selected':''; ?>>Pending</option>
        <option value="Completed" <?= ($row['status']=='Completed')?'selected':''; ?>>Completed</option>
    </select>

<?php endif; ?>

<button type="submit">💾 Update <?= ucfirst($type); ?></button>
</form>

<div class="back">
    <?php if($type === 'staff') echo '<a href="staff.php">← Back to Staff List</a>'; ?>
    <?php if($type === 'customer') echo '<a href="customers.php">← Back to Customers</a>'; ?>
    <?php if($type === 'task') echo '<a href="task.php">← Back to Task List</a>'; ?>
</div>

</div>
</body>
</html>
