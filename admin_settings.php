<?php
session_start();
include 'config.php';

// Optional: cek kalau admin belum login (kalau ada sistem login)
// if (!isset($_SESSION['admin_id'])) {
//     header("Location: admin_login.php");
//     exit();
// }

// Ambil 1 baris pengaturan toko
$result = $conn->query("SELECT * FROM store_settings LIMIT 1");

if ($result && $result->num_rows > 0) {
    $settings = $result->fetch_assoc();
} else {
    // Jika belum ada data, isi default kosong supaya tidak muncul warning
    $settings = [
        'store_name'         => 'Flezzi Store',
        'store_description'  => '',
        'phone'              => '',
        'whatsapp'           => '',
        'email'              => '',
        'instagram'          => '',
        'address'            => '',
        'opening_hours'      => '',
        'payment_transfer'   => 0,
        'payment_cod'        => 0,
        'payment_qris'       => 0,
        'payment_ewallet'    => 0,
        'notif_whatsapp'     => 0,
        'notif_email'        => 0,
        'theme_color'        => 'pink',
        'banner_text'        => '',
        'global_discount'    => 0,
        'maintenance_mode'   => 0,
        'maintenance_message'=> ''
    ];
}

// Helper untuk checkbox
function is_checked($settings, $key) {
    return !empty($settings[$key]) ? 'checked' : '';
}

// Helper untuk select tema
function selected_theme($settings, $value) {
    return (isset($settings['theme_color']) && $settings['theme_color'] === $value) ? 'selected' : '';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengaturan Toko - Flezzi Store</title>
    <style>
        body{
            margin:0;
            font-family: Arial, sans-serif;
            background:#fff5f9;
        }

        .topbar{
            background:#ff4b8b;
            color:#fff;
            padding:12px 30px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }
        .topbar-title{
            font-size:20px;
            font-weight:bold;
        }
        .topbar a{
            color:#fff;
            text-decoration:none;
            background:#ff7fb0;
            padding:8px 14px;
            border-radius:6px;
            font-size:14px;
        }
        .topbar a:hover{
            background:#ff5b9a;
        }

        .container{
            max-width:1000px;
            margin:25px auto 40px;
            background:#fff;
            padding:25px 30px 30px;
            border-radius:12px;
            box-shadow:0 4px 14px rgba(0,0,0,0.06);
        }

        h2{
            text-align:center;
            margin-top:0;
            color:#ff2d75;
        }

        .section-title{
            margin-top:25px;
            margin-bottom:10px;
            color:#ff2d75;
            font-weight:bold;
            border-bottom:1px solid #ffe0ee;
            padding-bottom:4px;
        }

        .row{
            display:flex;
            gap:20px;
        }
        .col{
            flex:1;
        }

        label{
            display:block;
            font-size:14px;
            margin-top:10px;
            margin-bottom:5px;
            font-weight:bold;
        }
        input[type="text"],
        input[type="email"],
        input[type="number"],
        textarea,
        select{
            width:100%;
            padding:9px 10px;
            border-radius:6px;
            border:1px solid #ddd;
            font-size:14px;
            box-sizing:border-box;
        }
        textarea{
            resize:vertical;
        }

        .checkbox-group{
            margin-top:8px;
        }
        .checkbox-group label{
            font-weight:normal;
            display:inline-block;
            margin-right:20px;
        }

        .footer-form{
            margin-top:25px;
            text-align:center;
        }
        .btn-save{
            background:#ff2d75;
            border:none;
            color:#fff;
            padding:10px 22px;
            border-radius:8px;
            font-size:15px;
            cursor:pointer;
        }
        .btn-save:hover{
            background:#e91b63;
        }

        .alert-success{
            background:#e0ffef;
            border:1px solid #27ae60;
            color:#1e8449;
            padding:10px 14px;
            border-radius:6px;
            margin-bottom:15px;
            font-size:14px;
        }
    </style>
</head>
<body>

<div class="topbar">
    <div class="topbar-title">Pengaturan Toko</div>
    <a href="admin_dashboard.php">← Kembali ke Dashboard</a>
</div>

<div class="container">

    <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
        <div class="alert-success">
            Pengaturan toko berhasil disimpan.
        </div>
    <?php endif; ?>

    <h2>Pengaturan Toko Flezzi Store</h2>

    <form action="admin_settings_update.php" method="POST">
        <!-- INFORMASI TOKO -->
        <div class="section-title">Informasi Toko</div>

        <label>Nama Toko</label>
        <input type="text" name="store_name"
               value="<?php echo htmlspecialchars($settings['store_name'] ?? '', ENT_QUOTES); ?>">

        <label>Deskripsi Toko</label>
        <textarea name="store_description" rows="3"><?php
            echo htmlspecialchars($settings['store_description'] ?? '', ENT_QUOTES);
        ?></textarea>

        <div class="row">
            <div class="col">
                <label>Telepon</label>
                <input type="text" name="phone"
                       value="<?php echo htmlspecialchars($settings['phone'] ?? '', ENT_QUOTES); ?>">
            </div>
            <div class="col">
                <label>WhatsApp</label>
                <input type="text" name="whatsapp"
                       value="<?php echo htmlspecialchars($settings['whatsapp'] ?? '', ENT_QUOTES); ?>">
            </div>
        </div>

        <div class="row">
            <div class="col">
                <label>Email Toko</label>
                <input type="email" name="email"
                       value="<?php echo htmlspecialchars($settings['email'] ?? '', ENT_QUOTES); ?>">
            </div>
            <div class="col">
                <label>Instagram</label>
                <input type="text" name="instagram"
                       value="<?php echo htmlspecialchars($settings['instagram'] ?? '', ENT_QUOTES); ?>">
            </div>
        </div>

        <label>Alamat Toko</label>
        <textarea name="address" rows="2"><?php
            echo htmlspecialchars($settings['address'] ?? '', ENT_QUOTES);
        ?></textarea>

        <label>Jam Operasional</label>
        <input type="text" name="opening_hours"
               value="<?php echo htmlspecialchars($settings['opening_hours'] ?? '', ENT_QUOTES); ?>">

        <!-- METODE PEMBAYARAN -->
        <div class="section-title">Metode Pembayaran</div>
        <div class="checkbox-group">
            <label>
                <input type="checkbox" name="payment_transfer" value="1" <?php echo is_checked($settings,'payment_transfer'); ?>>
                Transfer Bank
            </label>
            <label>
                <input type="checkbox" name="payment_cod" value="1" <?php echo is_checked($settings,'payment_cod'); ?>>
                COD
            </label>
            <label>
                <input type="checkbox" name="payment_qris" value="1" <?php echo is_checked($settings,'payment_qris'); ?>>
                QRIS
            </label>
            <label>
                <input type="checkbox" name="payment_ewallet" value="1" <?php echo is_checked($settings,'payment_ewallet'); ?>>
                E-Wallet
            </label>
        </div>

        <!-- NOTIFIKASI -->
        <div class="section-title">Notifikasi</div>
        <div class="checkbox-group">
            <label>
                <input type="checkbox" name="notif_whatsapp" value="1" <?php echo is_checked($settings,'notif_whatsapp'); ?>>
                Kirim Notifikasi ke WhatsApp
            </label>
            <label>
                <input type="checkbox" name="notif_email" value="1" <?php echo is_checked($settings,'notif_email'); ?>>
                Kirim Notifikasi ke Email
            </label>
        </div>

        <!-- TAMPILAN -->
        <div class="section-title">Tampilan</div>

        <label>Tema Warna</label>
        <select name="theme_color">
            <option value="pink"  <?php echo selected_theme($settings,'pink');  ?>>Pink (Default)</option>
            <option value="purple"<?php echo selected_theme($settings,'purple');?>>Ungu Soft</option>
            <option value="blue"  <?php echo selected_theme($settings,'blue');  ?>>Biru Pastel</option>
        </select>

        <label>Teks Banner Homepage</label>
        <textarea name="banner_text" rows="2"><?php
            echo htmlspecialchars($settings['banner_text'] ?? '', ENT_QUOTES);
        ?></textarea>

        <!-- PROMO & DISKON -->
        <div class="section-title">Promo & Diskon</div>

        <label>Diskon Global (%) untuk semua produk</label>
        <input type="number" name="global_discount" min="0" max="100"
               value="<?php echo htmlspecialchars($settings['global_discount'] ?? 0, ENT_QUOTES); ?>">

        <!-- MAINTENANCE -->
        <div class="section-title">Maintenance Toko</div>

        <div class="checkbox-group">
            <label>
                <input type="checkbox" name="maintenance_mode" value="1" <?php echo is_checked($settings,'maintenance_mode'); ?>>
                Aktifkan mode maintenance (toko tutup sementara)
            </label>
        </div>

        <label>Pesan Maintenance</label>
        <textarea name="maintenance_message" rows="3"><?php
            echo htmlspecialchars($settings['maintenance_message'] ?? '', ENT_QUOTES);
        ?></textarea>

        <div class="footer-form">
            <button type="submit" class="btn-save">Simpan Pengaturan</button>
        </div>
    </form>
</div>

</body>
</html>