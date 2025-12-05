<?php
include 'config.php';

// Ambil data pesanan
$data = mysqli_query($conn, "
    SELECT order_id, nama, total_barang, ongkir, total_akhir, created_at
    FROM orders ORDER BY order_id DESC
");

// Header untuk download Excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Keuangan_Flezzi.xls");

echo "<table border='1'>";
echo "
<tr>
    <th>ID</th>
    <th>Nama</th>
    <th>Total Barang</th>
    <th>Ongkir</th>
    <th>Total Akhir</th>
    <th>Tanggal</th>
</tr>
";

while ($row = mysqli_fetch_assoc($data)) {
    echo "
    <tr>
        <td>{$row['order_id']}</td>
        <td>{$row['nama']}</td>
        <td>{$row['total_barang']}</td>
        <td>{$row['ongkir']}</td>
        <td>{$row['total_akhir']}</td>
        <td>{$row['created_at']}</td>
    </tr>
    ";
}

echo "</table>";
?>