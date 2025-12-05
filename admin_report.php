<?php
session_start();
include 'config.php';

// Ambil semua pesanan
$orders = mysqli_query($conn, "
    SELECT o.order_id, o.nama, o.total_barang, o.ongkir, o.total_akhir, o.created_at
    FROM orders o
    ORDER BY o.order_id DESC
");

// Hitung total pendapatan
$total_pendapatan = 0;
while ($o = mysqli_fetch_assoc($orders)) {
    $total_pendapatan += $o['total_akhir'];
}

// Ambil ulang untuk tabel (karena pointer sebelumnya habis)
$orders = mysqli_query($conn, "
    SELECT o.order_id, o.nama, o.total_barang, o.ongkir, o.total_akhir, o.created_at
    FROM orders o
    ORDER BY o.order_id DESC
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Keuangan - Admin</title>
    <style>
        body { background:#fff0f6; font-family:Arial; margin:0; }

        .header {
            background:#ff7aa8; padding:15px 25px; color:white;
            font-size:22px; font-weight:bold;
        }

        .container {
            width:85%; margin:30px auto; background:white;
            padding:20px; border-radius:10px;
            box-shadow:0 3px 8px rgba(0,0,0,0.1);
        }

        table {
            width:100%; border-collapse:collapse; margin-top:15px;
        }

        th, td {
            padding:12px; border-bottom:1px solid #eee; text-align:left;
        }

        th { background:#ffb6cf; color:#333; }

        .btn {
            padding:10px 15px; border-radius:6px; text-decoration:none;
            font-weight:bold; color:white; cursor:pointer;
        }

        .btn-excel { background:#4caf50; }
        .btn-back { background:#555; }

        .summary-box {
            background:#ffe4ef;
            padding:15px;
            border-radius:8px;
            margin-bottom:20px;
            line-height:1.8;
        }
    </style>
</head>

<body>

<div class="header">Laporan Keuangan</div>

<div class="container">

    <a class="btn btn-back" href="admin_dashboard.php">← Kembali ke Dashboard</a>
    <a class="btn btn-excel" href="export_excel.php">📤 Export Excel</a>

    <div class="summary-box">
        <h3>Ringkasan Keuangan</h3>
        <b>Total Pendapatan:</b> Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?><br>
        <b>Total Transaksi:</b> <?= mysqli_num_rows($orders); ?> pesanan<br>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Total Barang</th>
            <th>Ongkir</th>
            <th>Total Akhir</th>
            <th>Tanggal</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($orders)) : ?>
        <tr>
            <td><?= $row['order_id']; ?></td>
            <td><?= $row['nama']; ?></td>
            <td>Rp <?= number_format($row['total_barang'], 0, ',', '.'); ?></td>
            <td>Rp <?= number_format($row['ongkir'], 0, ',', '.'); ?></td>
            <td style="color:#d60049;"><b>Rp <?= number_format($row['total_akhir'], 0, ',', '.'); ?></b></td>
            <td><?= $row['created_at']; ?></td>
        </tr>
        <?php endwhile; ?>

    </table>

</div>

</body>
</html>