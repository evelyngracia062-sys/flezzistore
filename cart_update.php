<?php
session_start();

$id = $_GET['id'];
$action = $_GET['action'];

if ($action == "plus") {
    $_SESSION['cart'][$id]['quantity'] += 1;
}

if ($action == "min") {
    $_SESSION['cart'][$id]['quantity'] -= 1;

    // Jika jumlah kurang dari 1 → hapus produk
    if ($_SESSION['cart'][$id]['quantity'] < 1) {
        unset($_SESSION['cart'][$id]);
    }
}

header("Location: cart.php");
exit;