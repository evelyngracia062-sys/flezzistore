<?php
include "config.php";
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

$order_id = $_POST['order_id'];
$status = $_POST['status'];

mysqli_query($conn, "UPDATE orders SET status='$status' WHERE order_id='$order_id'");

header("Location: admin_orders.php");
exit();
?>