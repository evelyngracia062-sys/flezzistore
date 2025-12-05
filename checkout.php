<?php
session_start();

// Jika keranjang kosong → balik ke katalog
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: catalog.php");
    exit();
}

// Hitung total barang
$total_barang = 0;
foreach ($_SESSION['cart'] as $item) {
    $total_barang += $item['price'] * $item['quantity'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Checkout - Flezzi Store</title>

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
        color: white;
        font-size: 18px;
        display: flex;
        gap: 25px;
        font-weight: bold;
    }

    .navbar a {
        color: white;
        text-decoration: none;
    }

    .checkout-box {
        width: 70%;
        margin: 30px auto;
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    }

    h2 {
        text-align: center;
        margin-bottom: 20px;
    }

    label {
        font-weight: bold;
    }

    input, textarea, select {
        width: 100%;
        padding: 12px;
        margin: 10px 0 20px;
        border: 1px solid #ccc;
        border-radius: 6px;
    }

    .order-box {
        background: #ffe3ef;
        padding: 15px;
        border-radius: 10px;
        margin-bottom: 20px;
    }

    .btn-submit {
        width: 100%;
        padding: 15px;
        background: #ff4d82;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 18px;
        cursor: pointer;
    }

    .btn-submit:hover {
        background: #ff2d6a;
    }
</style>

</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <a href="index.php">Beranda</a>
    <a href="catalog.php">Katalog</a>
</div>

<div class="checkout-box">

<h2>Checkout Pesanan</h2>

<div class="order-box">
    <h3>Ringkasan Pesanan</h3>

    <?php foreach ($_SESSION['cart'] as $item): ?>
        <p>
            <strong><?= $item['name']; ?></strong>  
            (<?= $item['quantity']; ?> x Rp <?= number_format($item['price'], 0, ',', '.'); ?>)
        </p>
    <?php endforeach; ?>

    <h3>Total Barang: Rp <?= number_format($total_barang, 0, ',', '.'); ?></h3>

    <h3 id="ongkir_text">Ongkir: Rp 0</h3>

    <h2 id="total_text" style="color:#d60049;">
        Total Akhir: Rp <?= number_format($total_barang, 0, ',', '.'); ?>
    </h2>
</div>

<form method="POST" action="save_order.php">

    <label>Nama Lengkap</label>
    <input type="text" name="nama" required>

    <label>Nomor WhatsApp</label>
    <input type="text" name="wa" required>

    <label>Alamat Lengkap</label>
    <textarea name="alamat" rows="2" required></textarea>

    <label>Catatan Tambahan</label>
    <textarea name="catatan" rows="2"></textarea>

    <!-- PILIH ONGKIR -->
    <label>Pilih Daerah (Ongkir)</label>
    <select name="ongkir" id="ongkir" required>
        <option value="">-- Pilih Ongkir --</option>
        <option value="3000">Pangkalpinang (Rp 3.000)</option>
        <option value="4000">Air Hitam (Rp 4.000)</option>
    </select>

    <!-- METODE PEMBAYARAN (FITUR BARU) -->
    <label>Metode Pembayaran</label>
    <select name="pembayaran" required>
        <option value="">-- Pilih Pembayaran --</option>
        <option value="COD">COD</option>
        <option value="Transfer Bank">Transfer Bank</option>
        <option value="DANA">DANA</option>
        <option value="ShopeePay">ShopeePay</option>
    </select>

    <input type="hidden" name="total_barang" id="total_barang" value="<?= $total_barang; ?>">
    <input type="hidden" name="total_akhir" id="total_akhir" value="<?= $total_barang; ?>">

    <button type="submit" class="btn-submit">Pesan Sekarang</button>
</form>

</div>

<script>
    // Hitung ongkir otomatis
    document.getElementById('ongkir').addEventListener('change', function () {
        let ongkir = parseInt(this.value);
        let totalBarang = parseInt(document.getElementById('total_barang').value);

        let totalAkhir = totalBarang + ongkir;

        document.getElementById('ongkir_text').innerHTML = "Ongkir: Rp " + ongkir.toLocaleString('id-ID');
        document.getElementById('total_text').innerHTML = "Total Akhir: Rp " + totalAkhir.toLocaleString('id-ID');

        document.getElementById('total_akhir').value = totalAkhir;
    });
</script>

</body>
</html>