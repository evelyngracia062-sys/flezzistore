<?php
session_start();

// Hitung total
$total = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['quantity'];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Keranjang Belanja</title>

<style>
    body {
        font-family: Arial;
        background: #fff0f6;
        margin: 0;
        padding: 0;
    }

    .navbar {
        background: #ff7aa8;
        padding: 15px 25px;
        display: flex;
        gap: 25px;
        font-size: 18px;
        font-weight: bold;
    }

    .navbar a {
        color: white;
        text-decoration: none;
    }

    .container {
        width: 80%;
        margin: 40px auto;
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    th {
        background: #ffb3c6;
        padding: 12px;
    }

    td {
        padding: 12px;
        border-bottom: 1px solid #eee;
        text-align: center;
    }

    .btn {
        padding: 10px 20px;
        border-radius: 6px;
        font-weight: bold;
        text-decoration: none;
        cursor: pointer;
        margin: 5px;
    }

    .btn-del {
        background: #ff4d4d;
        color: white;
    }

    .btn-clear {
        background: black;
        color: white;
    }

    .btn-checkout {
        background: #28a745;
        color: white;
    }

    .btn-add, .btn-min {
        padding: 5px 10px;
        background: #ff7aa8;
        color: white;
        border-radius: 4px;
        font-weight: bold;
        text-decoration: none;
        margin: 0 4px;
    }

    .btn-belanja {
        background: #ff4d82;
        color: white;
        padding: 14px 26px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 18px;
        font-weight: bold;
    }

    h1 {
        text-align: center;
    }
</style>
</head>

<body>

<div class="navbar">
    <a href="index.php">Beranda</a>
    <a href="catalog.php">Katalog</a>
</div>

<div class="container">

<h1>Keranjang Belanja</h1>

<?php if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])): ?>

    <h3 style="text-align:center;">Keranjang masih kosong.</h3>
    <div style="text-align:center; margin-top:20px;">
        <a href="catalog.php" class="btn-belanja">Belanja Sekarang</a>
    </div>

<?php else: ?>

<table>
<tr>
    <th>Nama Produk</th>
    <th>Harga</th>
    <th>Jumlah</th>
    <th>Total</th>
    <th>Aksi</th>
</tr>

<?php foreach ($_SESSION['cart'] as $id => $item): ?>
<tr>
    <td><?= $item['name']; ?></td>
    <td>Rp <?= number_format($item['price'], 0, ',', '.'); ?></td>

    <td>
        <a href="cart_update.php?id=<?= $id; ?>&action=min" class="btn-min">−</a>
        <?= $item['quantity']; ?>
        <a href="cart_update.php?id=<?= $id; ?>&action=plus" class="btn-add">+</a>
    </td>

    <td>Rp <?= number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?></td>

    <td>
        <a href="cart_remove.php?id=<?= $id; ?>" class="btn btn-del">Hapus</a>
    </td>
</tr>
<?php endforeach; ?>

</table>

<h2 style="text-align:right;">Total Belanja: Rp <?= number_format($total, 0, ',', '.'); ?></h2>

<div style="text-align:right; margin-top:10px;">
    <a href="cart_clear.php" class="btn btn-clear">Hapus Semua</a>
    <a href="checkout.php" class="btn btn-checkout">Checkout</a>
</div>

<?php endif; ?>

</div>
</body>
</html>