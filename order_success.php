<?php
include "config.php";

if (!isset($_GET['id'])) {
    die("ID pesanan tidak ditemukan.");
}

$order_id = $_GET['id'];

// Ambil data order dari database
$q = $conn->query("SELECT * FROM orders WHERE order_id = $order_id");
$order = $q->fetch_assoc();

if (!$order) {
    die("Pesanan tidak ditemukan.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pesanan Berhasil - Flezzi Store</title>

<style>
    body {
        font-family: Arial;
        background: #fff0f6;
        margin: 0;
        padding: 0;
    }

    .box {
        width: 60%;
        margin: 60px auto;
        background: white;
        padding: 30px;
        border-radius: 14px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        text-align: center;
    }

    h2 {
        color: #ff4d82;
        margin-bottom: 10px;
    }

    .detail {
        text-align: left;
        margin-top: 25px;
        padding: 15px;
        background: #ffe3ef;
        border-radius: 10px;
    }

    a.btn {
        display: inline-block;
        margin-top: 25px;
        padding: 14px 25px;
        background: #ff4d82;
        color: white;
        text-decoration: none;
        border-radius: 8px;
    }

    a.btn:hover {
        background: #ff2d6a;
    }
</style>

</head>
<body>

<div class="box">
    <h2>🎉 Pesanan Berhasil!</h2>
    <p>Terima kasih, pesanan kamu sudah kami terima.</p>

    <div class="detail">
        <p><b>ID Pesanan:</b> <?= $order['order_id']; ?></p>
        <p><b>Nama:</b> <?= $order['nama']; ?></p>
        <p><b>Alamat:</b> <?= $order['alamat']; ?></p>
        <p><b>Ongkir:</b> Rp <?= number_format($order['ongkir'], 0, ',', '.'); ?></p>
        <p><b>Total Belanja:</b> Rp <?= number_format($order['total_amount'], 0, ',', '.'); ?></p>
        <p><b>Total Akhir:</b> <span style="color:#d60049;">
            Rp <?= number_format($order['total_akhir'], 0, ',', '.'); ?>
        </span></p>
        <p><b>Status:</b> <?= ucfirst($order['status']); ?></p>
    </div>

    <!-- FIX DI SINI -->
    <a href="catalog.php" class="btn">Kembali ke Katalog</a>
</div>

</body>
</html>