<?php
session_start();
include "config.php";

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM products WHERE product_id='$id'");

header("Location: admin_products.php");
exit();
?>