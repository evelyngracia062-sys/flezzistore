<?php
session_start();
include "config.php";

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

$products = mysqli_query($conn, "SELECT * FROM products ORDER BY product_id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kelola Produk - Admin</title>
    <style>
        body { font-family: Arial; background: #fafafa; margin: 0; }

        .header {
            background: #ff1e78; padding: 15px 30px; color: white;
            display: flex; justify-content: space-between; align-items: center;
        }

        table {
            width: 90%; margin: 30px auto;
            border-collapse: collapse; background: white;
            box-shadow: 0px 3px 12px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px; text-align: left; border-bottom: 1px solid #ddd;
        }
        th {
            background: #ff1e78; color: white; font-weight: bold;
        }
        img {
            width: 70px; height: 70px; object-fit: cover; border-radius: 6px;
        }
        .add-btn {
            background: #ff1e78; color: white; padding: 10px 15px;
            border-radius: 6px; text-decoration: none; margin: 20px;
            display: inline-block; font-weight: bold;
        }
        .edit-btn, .delete-btn {
            padding: 6px 10px; border-radius: 4px; color: white; text-decoration: none;
        }
        .edit-btn { background: #007bff; }
        .delete-btn { background: #dc3545; }
    </style>
</head>
<body>

<div class="header">
    <h2>Kelola Produk</h2>
    <a href="admin_dashboard.php" style="color:white;">Kembali</a>
</div>

<a class="add-btn" href="admin_add_product.php">+ Tambah Produk</a>

<table>
    <tr>
        <th>Gambar</th>
        <th>Nama Produk</th>
        <th>Harga</th>
        <th>Kategori</th>
        <th>Aksi</th>
    </tr>

    <?php while ($p = mysqli_fetch_assoc($products)) : ?>
        <tr>
            <td><img src="images/<?php echo $p['image']; ?>"></td>
            <td><?php echo $p['name']; ?></td>
            <td>Rp <?php echo number_format($p['price'], 0, ',', '.'); ?></td>
            <td><?php echo ucfirst($p['category']); ?></td>

            <td>
                <a class="edit-btn" href="admin_edit_product.php?id=<?php echo $p['product_id']; ?>">Edit</a>
                <a class="delete-btn" href="admin_delete_product.php?id=<?php echo $p['product_id']; ?>"
                   onclick="return confirm('Yakin ingin menghapus produk ini?');">Hapus</a>
            </td>
        </tr>
    <?php endwhile; ?>

</table>

</body>
</html>