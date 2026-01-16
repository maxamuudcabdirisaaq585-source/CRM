<?php
include 'db.php';
include 'auth.php';
$success = "";
$error   = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $customer_id = (int)$_POST['customer_id'];
    $staff_id    = (int)$_POST['staff_id'];
    $amount      = floatval($_POST['amount']);
    $sale_date   = $_POST['sale_date'];

    if ($customer_id && $staff_id && $amount && $sale_date) {
        $stmt = $conn->prepare("INSERT INTO sales (customer_id, staff_id, amount, sale_date) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iids", $customer_id, $staff_id, $amount, $sale_date);

        if ($stmt->execute()) {
            $success = "✅ Sale added successfully!";
            // Clear form fields
            $customer_id = $staff_id = $amount = $sale_date = "";
        } else {
            $error = "❌ Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        $error = "❌ Please fill all required fields.";
    }
}

// Fetch customers and staff for dropdowns
$customers = $conn->query("SELECT customer_id, name FROM customers");
$staff     = $conn->query("SELECT staff_id, name FROM staff");

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Sale</title>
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
input, select {
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border-radius:8px;
    border:1px solid #ccc;
    font-size:14px;
}
input:focus, select:focus { outline:none; border-color:#2a5298; }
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
    <h2>➕ Add Sale</h2>

    <?php if($success) echo "<div class='success'>$success</div>"; ?>
    <?php if($error) echo "<div class='error'>$error</div>"; ?>

    <form method="post" action="">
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

        <label>Amount</label>
        <input type="number" step="0.01" name="amount" placeholder="Enter amount" required value="<?= isset($amount) ? htmlspecialchars($amount) : '' ?>">

        <label>Sale Date</label>
        <input type="date" name="sale_date" required value="<?= isset($sale_date) ? htmlspecialchars($sale_date) : '' ?>">

        <button type="submit" name="submit">Add Sale</button>
    </form>

    <div class="back">
        <a href="sales.php">← Back to Sales List</a>
    </div>
</div>

</body>
</html>
