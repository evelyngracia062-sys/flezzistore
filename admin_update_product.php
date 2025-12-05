<?php
session_start();
include "config.php";

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id       = $_POST['id'];
    $name     = $_POST['name'];
    $price    = $_POST['price'];
    $category = $_POST['category'];

    // Jika admin upload gambar baru
    if (!empty($_FILES['image']['name'])) {
        $image_name = $_FILES['image']['name'];
        $tmp_name   = $_FILES['image']['tmp_name'];

        // pindahkan file gambar
        move_uploaded_file($tmp_name, "images/" . $image_name);

        // query update beserta gambar
        $update = mysqli_query($conn, 
            "UPDATE products SET 
                name='$name',
                price='$price',
                category='$category',
                image='$image_name'
             WHERE product_id='$id'"
        );
    } else {
        // update tanpa gambar
        $update = mysqli_query($conn, 
            "UPDATE products SET 
                name='$name',
                price='$price',
                category='$category'
             WHERE product_id='$id'"
        );
    }

    if ($update) {
        echo "<script>alert('Produk berhasil diperbarui!'); window.location='admin_products.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui produk!'); window.location='admin_products.php';</script>";
    }
}
?>