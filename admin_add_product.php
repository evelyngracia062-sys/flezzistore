<?php
include "config.php";

$name = $_POST['name'];
$price = $_POST['price'];
$category = $_POST['category'];

$image = "";
if (!empty($_FILES['image']['name'])) {
    $image = time() . "_" . basename($_FILES['image']['name']);
    $target = "images/" . $image;
    move_uploaded_file($_FILES['image']['tmp_name'], $target);
}

$query = "INSERT INTO products (name, price, category, image)
          VALUES ('$name', '$price', '$category', '$image')";
$conn->query($query);

header("Location: admin_products.php?added=1");
exit;
?>