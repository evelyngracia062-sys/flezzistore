<?php
include 'config.php';

// AMBIL SEMUA PRODUK
$produk = mysqli_query($conn, "SELECT * FROM products ORDER BY product_id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Katalog Produk</title>
    <style>
        body { margin:0; font-family:Arial; background:#fafafa; }

        .header {
            background:white; padding:15px 40px;
            display:flex; justify-content:space-between;
            align-items:center; border-bottom:1px solid #eee;
        }

        .header-logo { font-size:26px; font-weight:bold; color:#ff1e78; }

        .catalog-title {
            margin:30px 0; text-align:center;
            font-size:32px; font-weight:900; color:#ff1e78;
        }

        .catalog-container {
            display:grid;
            grid-template-columns:repeat(5, 1fr);
            gap:25px;
            padding:0 60px 60px;
        }

        .product-card {
            background:white; padding:15px;
            border-radius:12px;
            box-shadow:0 4px 15px rgba(0,0,0,0.08);
        }

        .product-card img {
            width:100%; height:160px;
            object-fit:cover; border-radius:10px;
        }

        .product-name { font-weight:bold; margin-top:8px; }
        .product-price { color:#ff1e78; font-weight:bold; }

        .btn-order {
            display:block; margin-top:10px;
            background:#ff1e78; color:white;
            padding:10px; border-radius:8px;
            text-align:center; font-weight:bold;
            text-decoration:none;
        }
    </style>
</head>
<body>

<div class="header">
    <div class="header-logo">Flezzi Store</div>
    <div>
        <a href="index.php">Beranda</a>
    </div>
</div>

<h2 class="catalog-title">Katalog Produk</h2>

<div class="catalog-container">
    <?php while ($p = mysqli_fetch_assoc($produk)) : ?>
        <div class="product-card">

            <?php if (!empty($p['image'])): ?>
                <img src="images/<?= htmlspecialchars($p['image']); ?>">
            <?php else: ?>
                <div style="background:#eee;height:160px;border-radius:10px;display:flex;align-items:center;justify-content:center;">
                    Tidak ada gambar
                </div>
            <?php endif; ?>

            <div class="product-name"><?= htmlspecialchars($p['name']); ?></div>
            <div class="product-price">Rp <?= number_format($p['price'],0,',','.'); ?></div>

            <a class="btn-order"
               href="add_to_cart.php?id=<?= $p['product_id']; ?>&name=<?= urlencode($p['name']); ?>&price=<?= $p['price']; ?>&image=<?= urlencode($p['image']); ?>">
                Tambahkan ke Keranjang
            </a>

        </div>
    <?php endwhile; ?>
</div>

</body>
</html>