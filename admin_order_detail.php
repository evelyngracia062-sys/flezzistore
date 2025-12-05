<?php
session_start();
include "config.php";

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

$order_id = $_GET['id'];

// Ambil data pesanan
$order = mysqli_query($conn, "SELECT * FROM orders WHERE order_id = '$order_id'");
$data = mysqli_fetch_assoc($order);

// Ambil daftar item (JOIN ke tabel products)
$items = mysqli_query($conn, "
    SELECT oi.*, p.name AS product_name, p.price 
    FROM order_items oi
    JOIN products p ON oi.product_id = p.product_id
    WHERE oi.order_id = '$order_id'
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Pesanan</title>

<style>
body { font-family: Arial; background:#fff0f6; padding:20px; }
.table { width:100%; border-collapse: collapse; margin-top:20px; }
.table th, .table td { border:1px solid #ddd; padding:12px; text-align:center; }
.table th { background:#ff9ac2; color:white; }
.btn { padding:10px 14px; background:#ff5e8e; color:white; border:none; border-radius:6px; text-decoration:none; }
</style>

</head>
<body>

<h2>Detail Pesanan #<?= $order_id; ?></h2>

<p><strong>Nama:</strong> <?= $data['nama']; ?></p>
<p><strong>Nomor WA:</strong> <?= $data['wa']; ?></p>
<p><strong>Alamat:</strong> <?= $data['alamat']; ?></p>
<p><strong>Catatan:</strong> <?= $data['catatan']; ?></p>
<p><strong>Ongkir:</strong> Rp <?= number_format($data['ongkir'],0,',','.'); ?></p>
<p><strong>Metode Pembayaran:</strong> <?= $data['pembayaran']; ?></p>

<h3 style="color:#d60049">Total Barang: Rp <?= number_format($data['total_barang'],0,',','.'); ?></h3>
<h3 style="color:#d60049">Total Akhir: Rp <?= number_format($data['total_akhir'],0,',','.'); ?></h3>

<h2>Daftar Produk</h2>

<table class="table">
<tr>
    <th>Produk</th>
    <th>Harga</th>
    <th>Jumlah</th>
    <th>Subtotal</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($items)) : ?>
<tr>
    <td><?= $row['product_name']; ?></td>
    <td>Rp <?= number_format($row['price'],0,',','.'); ?></td>
    <td><?= $row['quantity']; ?></td>
    <td>Rp <?= number_format($row['subtotal'],0,',','.'); ?></td>
</tr>
<?php endwhile; ?>

</table>

<br>
<a href="admin_orders.php" class="btn">Kembali</a>

</body>
</html>