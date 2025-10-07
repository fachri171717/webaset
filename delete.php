<?php
include 'config.php';

// Cek apakah ada parameter id
if (!isset($_GET['id']) || empty($_GET['id'])) {
  echo "<script>alert('ID data tidak ditemukan!');window.location='dashboard.php';</script>";
  exit;
}

$id = intval($_GET['id']); // konversi ke integer untuk keamanan

// Pastikan data ada
$q = mysqli_query($conn, "SELECT * FROM data_barang WHERE id=$id");
if (mysqli_num_rows($q) == 0) {
  echo "<script>alert('Data tidak ditemukan!');window.location='dashboard.php';</script>";
  exit;
}

// Hapus data
if (mysqli_query($conn, "DELETE FROM data_barang WHERE id=$id")) {
  echo "<script>
          alert('✅ Data berhasil dihapus!');
          window.location='dashboard.php';
        </script>";
} else {
  echo "<script>
          alert('❌ Terjadi kesalahan saat menghapus data!');
          window.location='dashboard.php';
        </script>";
}
?>
