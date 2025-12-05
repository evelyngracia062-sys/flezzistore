<?php
include "config.php";

// Ambil data dari form
$store_name = $_POST['store_name'];
$phone      = $_POST['phone'];
$whatsapp   = $_POST['whatsapp'];
$email      = $_POST['email'];
$instagram  = $_POST['instagram'];
$address    = $_POST['address'];

// UPDATE hanya kolom yang benar-benar ada di database
$update = "
    UPDATE store_settings SET 
        store_name = '$store_name',
        phone      = '$phone',
        whatsapp   = '$whatsapp',
        email      = '$email',
        instagram  = '$instagram',
        address    = '$address'
    WHERE id = 1
";

if ($conn->query($update)) {
    header("Location: admin_settings.php?success=1");
    exit;
} else {
    echo "Gagal update: " . $conn->error;
}
?>