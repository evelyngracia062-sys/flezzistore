<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $phone   = $_POST['phone'];
    $message = $_POST['message'];

    $query = "INSERT INTO messages (name, email, phone, message)
              VALUES ('$name', '$email', '$phone', '$message')";

    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Pesan berhasil dikirim!');
                window.location.href = 'contact.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal mengirim pesan.');
                window.location.href = 'contact.php';
              </script>";
    }
}
?>