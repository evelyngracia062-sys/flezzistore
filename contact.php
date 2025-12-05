<?php
include "config.php";
$store = $conn->query("SELECT * FROM store_settings LIMIT 1")->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Contact Us - Flezzi Store</title>
    <style>
        body { margin:0; font-family:Poppins; background:#fff6fa; }
        .header {
            background:white; padding:15px 40px;
            display:flex; justify-content:space-between;
            border-bottom:1px solid #eee;
        }
        .header-logo { font-size:26px; font-weight:bold; color:#ff1e78; }
        .container {
            width:60%; margin:40px auto;
            background:white; padding:30px;
            border-radius:12px; box-shadow:0 4px 14px rgba(0,0,0,0.1);
        }
        a { color:#ff1e78; text-decoration:none; }
    </style>
</head>
<body>

<div class="header">
    <div class="header-logo">Flezzi Store</div>
    <a href="index.php">Beranda</a>
</div>

<div class="container">
    <h2 style="color:#ff1e78;">Contact Us</h2>
    <p>Hubungi kami kapan saja 💗</p>

    <p><b>Nama Toko:</b><br><?= $store['store_name']; ?></p>
    <p><b>Telepon:</b><br><?= $store['phone']; ?></p>
    <p><b>WhatsApp:</b><br><?= $store['whatsapp']; ?></p>
    <p><b>Email:</b><br><?= $store['email']; ?></p>
    <p><b>Instagram:</b><br><?= $store['instagram']; ?></p>
    <p><b>Alamat:</b><br><?= nl2br($store['address']); ?></p>

    <br>
    <a href="index.php">← Kembali</a>
</div>

</body>
</html>