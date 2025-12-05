<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Flezzi Store</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fff6fa;
            margin: 0;
            padding: 0;
            text-align: center;
        }
        .header {
            background: linear-gradient(90deg, #ff1e78, #ff5fa2);
            color: white;
            padding: 15px 20px;
            font-size: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header h1 {
            font-size: 22px;
            margin: 0;
        }
        .logout-btn {
            background: white;
            color: #ff1e78;
            border: none;
            padding: 8px 15px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }
        .logout-btn:hover {
            background: #ffe6ef;
        }
        .container {
            margin-top: 60px;
        }
        h2 {
            color: #333;
        }
        .menu {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 25px;
            margin-top: 40px;
        }
        .menu a {
            background: white;
            border: 2px solid #ff1e78;
            color: #ff1e78;
            text-decoration: none;
            padding: 20px 40px;
            border-radius: 15px;
            font-weight: bold;
            transition: all 0.2s ease;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        .menu a:hover {
            background: #ff1e78;
            color: white;
            transform: translateY(-3px);
        }
        footer {
            margin-top: 70px;
            color: #888;
            font-size: 13px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Flezzi Store - Admin Dashboard</h1>
        <form action="admin_logout.php" method="POST">
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>

    <div class="container">
        <h2>Halo, Admin 👋</h2>
        <p>Selamat datang di dashboard admin Flezzi Store.</p>

        <div class="menu">
            <a href="admin_products.php">Kelola Produk</a>
            <a href="admin_orders.php">Kelola Pesanan</a>
            <a href="admin_ongkir.php">Kelola Ongkir</a>
            <a href="admin_report.php">Laporan Penjualan</a>
            <a href="admin_settings.php">Pengaturan Toko</a> <!-- ⭐ Fitur baru -->
        </div>
    </div>

    <footer>
        © 2025 Flezzi Store | Simple Admin Dashboard
    </footer>

</body>
</html>