<?php
include 'db.php';
include 'auth.php';
// Fetch all customers
$result = $conn->query("SELECT * FROM customers ORDER BY customer_id DESC");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customers</title>
    <style>
        * { box-sizing: border-box; font-family: "Segoe UI", Arial, sans-serif; }

        body { background: #eef2f7; margin: 0; padding: 0; }

        /* Header */
        .header {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: white;
            padding: 20px;
            text-align: center;
        }

        /* Container */
        .container {
            max-width: 1000px;
            margin: 30px auto;
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .top h2 { color: #2a5298; }

        .top a {
            background: #2a5298;
            color: white;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }

        .top a:hover { background: #1e3c72; }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table th {
            background: #2a5298;
            color: white;
            padding: 12px;
            text-align: left;
        }

        table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        table tr:hover { background: #f4f6f8; }

        /* Action buttons */
        .btn-edit {
            color: white;
            background: #2980b9;
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            margin-right: 5px;
        }

        .btn-edit:hover { background: #1c5980; }

        .btn-delete {
            color: white;
            background: #e74c3c;
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-delete:hover { background: #c0392b; }

        .back { margin-top: 20px; }

        .back a {
            text-decoration: none;
            color: #2a5298;
            font-weight: bold;
        }

        .back a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="header">
    <h1>Customer Management</h1>
</div>

<div class="container">

    <div class="top">
        <h2>Customers List</h2>
        <a href="add.php">➕ Add Customer</a>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Address</th>
            <th>Action</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['customer_id']; ?></td>
            <td><?= htmlspecialchars($row['name']); ?></td>
            <td><?= htmlspecialchars($row['email']); ?></td>
            <td><?= htmlspecialchars($row['phone'] ?? ''); ?></td>
            <td><?= htmlspecialchars($row['address'] ?? ''); ?></td>
            <td>
                <a class="btn-edit" href="update.php?type=customer&id=<?= $row['customer_id']; ?>">Edit</a>
                <a class="btn-delete" href="delete.php?type=customer&id=<?= $row['customer_id']; ?>" onclick="return confirm('Are you sure you want to delete this customer?');">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <div class="back">
        <a href="dashboard.php">← Back to Dashboard</a>
    </div>

</div>

</body>
</html>
