<?php
include 'config.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM ongkir WHERE ongkir_id = $id");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['submit'])) {
    $daerah = $_POST['daerah'];
    $harga = $_POST['harga'];

    mysqli_query($conn, "UPDATE ongkir SET daerah='$daerah', harga='$harga' WHERE ongkir_id=$id");
    header("Location: admin_ongkir.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Ongkir</title>
    <style>
        body { background:#fff0f6; font-family:Arial; }

        .container {
            width:50%; margin:50px auto; background:white; padding:25px;
            border-radius:10px; box-shadow:0 3px 8px rgba(0,0,0,0.1);
        }

        input {
            width:100%; padding:12px; margin-top:10px;
            border-radius:6px; border:1px solid #ccc;
        }

        .btn {
            margin-top:20px; padding:12px; width:100%;
            background:#4caf50; border:none; color:white;
            font-size:16px; border-radius:6px; cursor:pointer;
        }

        .back-btn {
            display:inline-block; margin-top:15px; color:#444;
            text-decoration:none;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Ongkir</h2>

    <form method="POST">
        <label>Nama Daerah</label>
        <input type="text" name="daerah" value="<?= $row['daerah']; ?>" required>

        <label>Harga Ongkir</label>
        <input type="number" name="harga" value="<?= $row['harga']; ?>" required>

        <button type="submit" name="submit" class="btn">Update</button>
    </form>

    <a href="admin_ongkir.php" class="back-btn">← Kembali</a>
</div>

</body>
</html>