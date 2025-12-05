<?php
session_start();

// Hapus semua session admin
session_unset();
session_destroy();

// Kembali ke login admin
header("Location: admin_login.php");
exit();
?>