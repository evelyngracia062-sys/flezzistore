<?php
session_start();

$id = $_GET['id'];
$name = $_GET['name'];
$price = $_GET['price'];

// Jika cart belum ada, buat array baru
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Jika produk sudah ada di keranjang → tambah quantity
if (isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id]['quantity'] += 1;
} 
else {
    // Jika produk baru → buat struktur lengkap
    $_SESSION['cart'][$id] = [
        'name' => $name,
        'price' => $price,
        'quantity' => 1
    ];
}

header("Location: cart.php");
exit;