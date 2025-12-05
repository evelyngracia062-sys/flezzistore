<?php
session_start();
include 'config.php';

$email    = mysqli_real_escape_string($conn, $_POST['email']);
$password = mysqli_real_escape_string($conn, $_POST['password']);

$pass_hash = md5($password);

// Cek user di database
$query = mysqli_query($conn, "
    SELECT * FROM users 
    WHERE email='$email' AND password='$pass_hash'
");

if (mysqli_num_rows($query) > 0) {
    $user = mysqli_fetch_assoc($query);

    // simpan data user ke session
    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['name']    = $user['name'];
    $_SESSION['email']   = $user['email'];

    header("Location: index.php");
    exit();
} else {
    header("Location: login.php?error=Email atau password salah!");
    exit();
}
?>