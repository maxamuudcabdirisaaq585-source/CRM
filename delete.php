<?php
include 'db.php';
include 'auth.php';
$type = $_GET['type'];
$id   = $_GET['id'];

switch ($type) {

    case 'customer':
        $sql = "DELETE FROM customers WHERE customer_id = $id";
        $redirect = 'customers.php';
        break;

    case 'staff':
        $sql = "DELETE FROM staff WHERE staff_id = $id";
        $redirect = 'staff.php';
        break;

    case 'task':
        $sql = "DELETE FROM tasks WHERE task_id = $id";
        $redirect = 'task.php';
        break;

    case 'sale':
        $sql = "DELETE FROM sales WHERE sale_id = $id";
        $redirect = 'sales_list.php';
        break;

    default:
        die("Invalid delete request");
}

$conn->query($sql);
header("Location: $redirect");
exit;
