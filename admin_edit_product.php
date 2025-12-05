<?php
include "config.php";

$id = $_POST['id'];
$name = $_POST['name'];
$price = $_POST['price'];
$category = $_POST['category'];

$image = $_POST['image_old']; // default gambar lama

// Jika upload gambar baru
if (!empty($_FILES['image']['name'])) {
    $image = time() . "_" . basename($_FILES['image']['name']);
    $target = "images/" . $image;
    move_uploaded_file($_FILES['image']['tmp_name'], $target);
}

$query = "UPDATE products SET 
          name='$name',
          price='$price',
          category='$category',
          image='$image'
          WHERE product_id='$id'";

$conn->query($query);

header("Location: admin_products.php?updated=1");
exit;
?>