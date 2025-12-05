<?php
session_start();
include "config.php";

$id = $_POST['id'];
$status = $_POST['status'];

$conn->query("UPDATE pesanan SET status='$status' WHERE id=$id");

header("Location: admin_order_detail.php?id=$id");
exit();
?>