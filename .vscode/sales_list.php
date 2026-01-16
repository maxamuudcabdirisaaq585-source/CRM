<?php
include 'db.php';

$sql = "SELECT 
            sales.sale_id,
            sales.amount,
            sales.sale_date,
            customers.name AS customer_name,
            staff.name AS staff_name
        FROM sales
        LEFT JOIN customers ON sales.customer_id = customers.customer_id
        LEFT JOIN staff ON sales.staff_id = staff.staff_id";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sales List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Sales List</h2>

<a href="add_sale.php">➕ Add Sale</a>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Customer</th>
    <th>Staff</th>
    <th>Amount</th>
    <th>Sale Date</th>
    <th>Action</th>
</tr>

<?php while ($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?= $row['sale_id'] ?></td>
    <td><?= $row['customer_name'] ?></td>
    <td><?= $row['staff_name'] ?></td>
    <td>$<?= number_format($row['amount'], 2) ?></td>
    <td><?= $row['sale_date'] ?></td>
    <td>
        <a href="update.php?type=sale&id=<?= $row['sale_id'] ?>">Edit</a> |
        <a href="delete.php?type=sale&id=<?= $row['sale_id'] ?>"
           onclick="return confirm('Delete this sale?')">Delete</a>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>
