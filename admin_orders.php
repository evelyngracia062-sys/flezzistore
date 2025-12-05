<?php
session_start();
include 'config.php';

// Ambil semua pesanan
$orders = mysqli_query($conn, "SELECT * FROM orders ORDER BY order_id DESC");

// Update status pesanan
if (isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $status   = $_POST['status'];

    mysqli_query($conn, "UPDATE orders SET status='$status' WHERE order_id=$order_id");

    header("Location: admin_orders.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kelola Pesanan - Flezzi Store Admin</title>

    <style>
        body {
            font-family: Arial;
            background: #fff0f6;
            margin: 0;
        }

        .header {
            background: #ff1e78;
            padding: 15px 20px;
            color: white;
            font-size: 20px;
            font-weight: bold;
        }

        .back-btn {
            display: inline-block;
            margin: 20px;
            padding: 10px 18px;
            background: #ff4d88;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
        }

        .back-btn:hover {
            background: #ff1e78;
        }

        table {
            width: 90%;
            margin: 15px auto 40px;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
        }

        th {
            background: #ffb3d1;
            padding: 12px;
        }

        td {
            padding: 12px;
            text-align: center;
        }

        tr:nth-child(even) {
            background: #ffe6f0;
        }

        .btn-save {
            padding: 5px 10px;
            background: green;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .btn-delete {
            color: red;
            font-weight: bold;
            text-decoration: none;
        }

        .btn-detail {
            text-decoration: none;
            color: blue;
            font-weight: bold;
        }
    </style>

</head>
<body>

<div class="header">Kelola Pesanan</div>

<!-- ⭐ TOMBOL KEMBALI KE DASHBOARD ADMIN -->
<a href="admin_dashboard.php" class="back-btn">← Kembali ke Dashboard</a>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Total</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    <?php while ($o = mysqli_fetch_assoc($orders)) : ?>
    <tr>
        <td><?php echo $o['order_id']; ?></td>
        <td><?php echo $o['nama']; ?></td>
        <td>Rp <?php echo number_format($o['total_akhir'], 0, ',', '.'); ?></td>

        <td>
            <form method="POST" style="display:flex; gap:6px; justify-content:center;">
                <input type="hidden" name="order_id" value="<?php echo $o['order_id']; ?>">

                <select name="status">
                    <option value="Pending" <?php if ($o['status']=="Pending") echo "selected"; ?>>Pending</option>
                    <option value="Proses" <?php if ($o['status']=="Proses") echo "selected"; ?>>Proses</option>
                    <option value="Diterima" <?php if ($o['status']=="Diterima") echo "selected"; ?>>Diterima</option>
                </select>

                <button type="submit" name="update_status" class="btn-save">Simpan</button>
            </form>
        </td>

        <td>
            <a class="btn-detail" href="admin_order_detail.php?id=<?php echo $o['order_id']; ?>">Detail</a> |
            <a class="btn-delete"
               href="admin_order_delete.php?id=<?php echo $o['order_id']; ?>"
               onclick="return confirm('Yakin ingin menghapus pesanan ini?')">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>

</table>

</body>
</html>