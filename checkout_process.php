<?php
session_start();
include "config.php";

// pastikan keranjang tidak kosong
if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    header("Location: cart.php");
    exit();
}

// pastikan request via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ambil data dari form checkout
    $nama     = $_POST['nama'];
    $alamat   = $_POST['alamat'];
    $telepon  = $_POST['telepon'];
    $zona_id  = isset($_POST['zona']) ? $_POST['zona'] : null;
    $ongkir   = isset($_POST['ongkir']) ? (int)$_POST['ongkir'] : 0;

    // hitung subtotal keranjang
    $subtotal = 0;
    foreach ($_SESSION['cart'] as $item) {
        $subtotal += $item['price'];
    }

    // total keseluruhan
    $total_harga = $subtotal + $ongkir;

    // simpan ke tabel pesanan
    $sql = "INSERT INTO pesanan (nama, alamat, telepon, zona_id, ongkir, total_harga, status, tanggal)
            VALUES ('$nama', '$alamat', '$telepon', '$zona_id', '$ongkir', '$total_harga', 'Menunggu Konfirmasi', NOW())";
    $conn->query($sql);

    // ambil ID pesanan terakhir
    $order_id = $conn->insert_id;

    // simpan detail produk ke tabel detail_pesanan (jika kamu punya)
    foreach ($_SESSION['cart'] as $item) {
        $produk = $conn->real_escape_string($item['name']);
        $harga  = $item['price'];
        $conn->query("INSERT INTO detail_pesanan (pesanan_id, produk, harga) VALUES ('$order_id', '$produk', '$harga')");
    }

    // kosongkan keranjang setelah checkout
    unset($_SESSION['cart']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Berhasil - Flezzi Store</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fafafa;
            text-align: center;
            padding-top: 60px;
        }

        .box {
            width: 50%;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.08);
        }

        .box h2 {
            color: #ff1e78;
            font-size: 28px;
        }

        .box p {
            font-size: 16px;
            color: #444;
        }

        .btn-home {
            margin-top: 20px;
            background: #ff1e78;
            padding: 10px 20px;
            border-radius: 6px;
            color: white;
            text-decoration: none;
            font-size: 16px;
        }

        .btn-home:hover {
            opacity: 0.9;
        }

        .info {
            margin-top: 10px;
            font-size: 15px;
            color: #666;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Checkout Berhasil!</h2>
    <p>Terima kasih, pesanan kamu sedang diproses ❤</p>
    <div class="info">
        <p><b>Nama:</b> <?= htmlspecialchars($nama); ?></p>
        <p><b>Alamat:</b> <?= htmlspecialchars($alamat); ?></p>
        <p><b>Telepon:</b> <?= htmlspecialchars($telepon); ?></p>
        <p><b>Total Bayar:</b> Rp <?= number_format($total_harga,0,',','.'); ?></p>
    </div>
    <a class="btn-home" href="index.php">Kembali ke Beranda</a>
</div>

</body>
</html>