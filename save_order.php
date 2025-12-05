<?php
session_start();
include "config.php";

// Jika keranjang kosong
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    die("Keranjang kosong.");
}

// Ambil data dari checkout
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$ongkir = intval($_POST['ongkir']);
$total_barang = $_POST['total_barang'];
$total_amount = $_POST['total_amount'];

// Hitung total akhir
$total_akhir = $total_amount + $ongkir;

// Simpan ke tabel orders
$insertOrder = $conn->query("
    INSERT INTO orders (user_id, total_amount, status, ongkir, total_barang, total_akhir, created_at, nama, alamat)
    VALUES (1, '$total_amount', 'pending', '$ongkir', '$total_barang', '$total_akhir', NOW(), '$nama', '$alamat')
");

if (!$insertOrder) {
    die("Error Order: " . $conn->error);
}

$order_id = $conn->insert_id;

// Simpan item ke tabel order_items
foreach ($_SESSION['cart'] as $pid => $item) {
    $product_id = $pid;
    $qty = $item['quantity'];
    $subtotal = $item['price'] * $qty;

    $conn->query("
        INSERT INTO order_items (order_id, product_id, quantity, subtotal)
        VALUES ('$order_id', '$product_id', '$qty', '$subtotal')
    ");
}

// Hapus keranjang
unset($_SESSION['cart']);

// Redirect ke halaman sukses
header("Location: order_success.php?id=$order_id");
exit();
?>