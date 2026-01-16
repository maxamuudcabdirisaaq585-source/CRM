<?php
include 'db.php';
$result = $conn->query("SELECT * FROM staff");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Staff List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Staff List</h2>
<a href="add_staff.php">➕ Add Staff</a>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Role</th>
        <th>Action</th>
    </tr>

<?php while ($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?= $row['staff_id'] ?></td>
    <td><?= $row['name'] ?></td>
    <td><?= $row['email'] ?></td>
    <td><?= $row['phone'] ?></td>
    <td><?= $row['role'] ?></td>
    <td>
        <a href="update_staff.php?staff_id=<?= $row['staff_id'] ?>">Edit</a> |
        <a href="delete_staff.php?staff_id=<?= $row['staff_id'] ?>"
           onclick="return confirm('Delete this staff?')">Delete</a>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>
