<?php
include 'config.php';

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM ongkir WHERE ongkir_id = $id");

header("Location: admin_ongkir.php");
exit();
?>