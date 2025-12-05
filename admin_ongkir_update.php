<?php
include "config.php";

$id = $_POST['id'];
$zona = $_POST['zona'];
$ongkir = $_POST['ongkir'];

$conn->query("UPDATE ongkir SET zona='$zona', ongkir='$ongkir' WHERE id=$id");

header("Location: admin_ongkir.php");
exit();
?>