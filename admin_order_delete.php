<?php
include 'config.php';

if (!isset($_GET['id'])) {
    header("Location: admin_orders.php");
    exit();
}

$order_id = $_GET['id'];

// Hapus item pesanan dulu (agar relasi bersih)
mysqli_query($conn, "DELETE FROM order_items WHERE order_id = $order_id");

// Hapus pesanan utama
mysqli_query($conn, "DELETE FROM orders WHERE order_id = $order_id");

// Kembali ke halaman pesanan
header("Location: admin_orders.php");
exit();
?>