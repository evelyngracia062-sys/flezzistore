<?php
session_start();
include 'config.php';

// Ambil data ongkir
$data = mysqli_query($conn, "SELECT * FROM ongkir ORDER BY ongkir_id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kelola Ongkir - Admin</title>
    <style>
        body { font-family: Arial; background:#fff0f6; margin:0; }

        .header {
            background:#ff7aa8; padding:15px 25px; color:white;
            font-size:22px; font-weight:bold;
        }

        .container {
            width:80%; margin:30px auto; background:white;
            padding:20px; border-radius:10px;
            box-shadow:0 3px 8px rgba(0,0,0,0.1);
        }

        table {
            width:100%; border-collapse:collapse; margin-top:15px;
        }

        th, td {
            padding:12px; border-bottom:1px solid #eee; text-align:left;
        }

        th {
            background:#ffb6cf; color:#333;
        }

        .btn {
            padding:8px 14px; border:none; border-radius:6px;
            text-decoration:none; font-size:14px; cursor:pointer;
        }

        .btn-add { background:#ff3e78; color:white; }
        .btn-edit { background:#4caf50; color:white; }
        .btn-delete { background:#f44336; color:white; }

        .back-btn {
            background:#555; color:white; padding:10px 15px;
            border-radius:6px; text-decoration:none;
            margin-bottom:20px; display:inline-block;
        }
    </style>
</head>

<body>

<div class="header">Kelola Ongkir</div>

<div class="container">

    <a href="admin_dashboard.php" class="back-btn">← Kembali ke Dashboard</a>
    <a href="admin_ongkir_add.php" class="btn btn-add">+ Tambah Ongkir</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Daerah</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($data)) : ?>
        <tr>
            <td><?= $row['ongkir_id']; ?></td>
            <td><?= $row['daerah']; ?></td>
            <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>

            <td>
                <a href="admin_ongkir_edit.php?id=<?= $row['ongkir_id']; ?>" class="btn btn-edit">Edit</a>
                <a href="admin_ongkir_delete.php?id=<?= $row['ongkir_id']; ?>" class="btn btn-delete"
                   onclick="return confirm('Yakin ingin menghapus ongkir ini?');">
                   Hapus
                </a>
            </td>
        </tr>
        <?php endwhile; ?>

    </table>

</div>

</body>
</html>