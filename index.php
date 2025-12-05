<?php
include 'config.php';

// Ambil pengaturan toko
$store = mysqli_query($conn, "SELECT * FROM store_settings LIMIT 1");
$store = mysqli_fetch_assoc($store);

// Default jika belum di-set di Dashboard Admin
$store_name      = $store['store_name']      ?? 'Flezzi Store';
$tag_line        = $store['tag_line']        ?? 'FIND YOUR TRUE STYLE HERE';
$hero_subtitle   = $store['hero_subtitle']   ?? 'SUMMER IS COMING';
$description     = $store['description']     ?? 'Temukan koleksi fashion terbaik dari Flezzi Store.';
$hero_button     = $store['hero_button_text'] ?? 'Mulai Belanja';

// Ambil produk terbaru / terlaris
$produk = mysqli_query(
    $conn,
    "SELECT * FROM products 
     WHERE image IS NOT NULL AND image <> '' 
     ORDER BY product_id DESC LIMIT 4"
);
?>
<!DOCTYPE html>
<html>
<head>
    <title><?= $store_name; ?></title>

    <style>
        body { margin:0; font-family:Arial, sans-serif; background:#fafafa; }

        /* HEADER */
        .header {
            background:white;
            padding:15px 40px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            border-bottom:1px solid #eee;
            position:sticky;
            top:0;
            z-index:10;
        }

        .header-logo {
            font-size:26px;
            font-weight:bold;
            color:#ff1e78;
        }

        .mid-nav a {
            text-decoration:none;
            color:#444;
            margin-right:20px;
            font-weight:bold;
        }
        .mid-nav a:hover { color:#ff1e78; }

        /* HERO SECTION */
        .hero {
            display:flex;
            justify-content:space-between;
            padding:60px;
            align-items:center;
            background:#fff7f9;
        }

        .hero-text { width:50%; }

        .headline {
            font-size:52px;
            font-weight:900;
            line-height:1.1;
            color:#222;
        }

        .sub-tag {
            background:#a7f0ff;
            padding:6px 16px;
            display:inline-block;
            margin-top:15px;
            border-radius:20px;
            color:#03475f;
            font-weight:bold;
            font-size:18px;
        }

        .hero-desc {
            margin-top:20px;
            font-size:16px;
            color:#555;
            width:80%;
        }

        .cta-btn {
            margin-top:25px;
            background:#ff1e78;
            color:white;
            padding:12px 20px;
            border:none;
            border-radius:6px;
            font-size:16px;
            cursor:pointer;
        }

        .hero-img {
            width:380px;
            border-radius:12px;
        }

        /* PRODUK TERLARIS */
        .section-title {
            text-align:center;
            font-size:36px;
            font-weight:900;
            margin-top:40px;
            color:#ff1e78;
        }
        .title-line {
            width:60px;
            height:4px;
            background:#ff1e78;
            margin:10px auto 30px;
            border-radius:5px;
        }

        .product-container {
            display:flex;
            justify-content:center;
            gap:25px;
            padding:20px 40px 60px;
        }

        .product-card {
            width:230px;
            background:white;
            padding:15px;
            border-radius:12px;
            box-shadow:0 4px 12px rgba(0,0,0,0.08);
        }

        .product-card img {
            width:100%;
            height:170px;
            object-fit:cover;
            border-radius:10px;
        }

        .product-name { margin-top:10px; font-weight:bold; color:#222; }
        .product-price { margin-top:5px; color:#ff1e78; font-weight:bold; }

        .btn-order {
            display:block;
            background:#ff1e78;
            color:white;
            padding:10px;
            text-align:center;
            margin-top:10px;
            border-radius:6px;
            text-decoration:none;
            font-weight:bold;
        }
    </style>

</head>
<body>

<!-- HEADER -->
<div class="header">
    <div class="header-logo"><?= $store_name; ?></div>

    <div class="mid-nav">
        <a href="index.php">Beranda</a>
        <a href="catalog.php">Katalog</a>
        <a href="cart.php">Keranjang</a>
        <a href="contact.php">Contact Us</a>
    </div>
</div>

<!-- HERO SECTION -->
<div class="hero">
    <div class="hero-text">

        <div class="headline">
            <?= nl2br($tag_line); ?>
        </div>

        <div class="sub-tag"><?= $hero_subtitle; ?></div>

        <div class="hero-desc"><?= $description; ?></div>

        <button class="cta-btn" onclick="location.href='catalog.php'">
            <?= $hero_button; ?>
        </button>

    </div>

    <img class="hero-img" src="picture/model.png" alt="Model Image">
</div>

<!-- PRODUK TERLARIS -->
<div class="section-title">Produk Terbaru</div>
<div class="title-line"></div>

<div class="product-container">
<?php while ($p = mysqli_fetch_assoc($produk)) : ?>
    <div class="product-card">
        <img src="images/<?= $p['image']; ?>" alt="">
        <div class="product-name"><?= $p['name']; ?></div>
        <div class="product-price">Rp <?= number_format($p['price'], 0, ',', '.'); ?></div>

        <a class="btn-order"
           href="add_to_cart.php?id=<?= $p['product_id']; ?>">
           Tambahkan ke Keranjang
        </a>
    </div>
<?php endwhile; ?>
</div>

</body>
</html>