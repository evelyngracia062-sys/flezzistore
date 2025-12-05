<?php
include 'config.php';

// Ambil data dari form
$name     = mysqli_real_escape_string($conn, $_POST['name']);
$email    = mysqli_real_escape_string($conn, $_POST['email']);
$password = mysqli_real_escape_string($conn, $_POST['password']);
$phone    = mysqli_real_escape_string($conn, $_POST['phone']);

// Validasi field wajib
if (empty($name) || empty($email) || empty($password)) {
    header("Location: register.php?error=Semua field wajib diisi!");
    exit();
}

// Cek email sudah digunakan atau belum
$cek = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
if (mysqli_num_rows($cek) > 0) {
    header("Location: register.php?error=Email sudah digunakan!");
    exit();
}

// Hash password
$pass_hash = md5($password);

// Simpan ke database
$query = mysqli_query($conn, "
    INSERT INTO users (name, email, password, phone, created_at)
    VALUES ('$name', '$email', '$pass_hash', '$phone', NOW())
");

if ($query) {
    header("Location: register.php?success=Registrasi berhasil! Silakan login.");
    exit();
} else {
    header("Location: register.php?error=Terjadi kesalahan, coba lagi.");
    exit();
}
?>