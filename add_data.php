<?php
include 'config.php';
$nama = $_POST['nama_barang'];
$kategori = $_POST['kategori'];
$stok = $_POST['stok'];

mysqli_query($conn, "INSERT INTO data_barang(nama_barang,kategori,stok) VALUES('$nama','$kategori','$stok')");
header("Location: dashboard.php");
?>
