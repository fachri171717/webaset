<?php
include 'config.php';
$id = $_GET['id'];
$q = mysqli_query($conn, "SELECT * FROM data_barang WHERE id=$id");
$data = mysqli_fetch_assoc($q);

if (isset($_POST['update'])) {
  $nama = $_POST['nama_barang'];
  $kategori = $_POST['kategori'];
  $stok = $_POST['stok'];
  mysqli_query($conn, "UPDATE data_barang SET nama_barang='$nama', kategori='$kategori', stok='$stok' WHERE id=$id");
  echo "<script>alert('Data berhasil diperbarui!');window.location='dashboard.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Data Barang | Web Aset</title>
  <link rel="stylesheet" href="login.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>
<body class="login-bg">
  <div class="login-wrapper">
    <div class="login-box fade-in">
      <h2>✏️ Edit Data Barang</h2>
      <p class="subtitle">Ubah data barang di bawah ini</p>

      <form method="POST">
        <div class="input-group">
          <input type="text" name="nama_barang" value="<?= htmlspecialchars($data['nama_barang']); ?>" required>
          <label>Nama Barang</label>
        </div>
        <div class="input-group">
          <input type="text" name="kategori" value="<?= htmlspecialchars($data['kategori']); ?>" required>
          <label>Kategori</label>
        </div>
        <div class="input-group">
          <input type="number" name="stok" value="<?= htmlspecialchars($data['stok']); ?>" required>
          <label>Stok</label>
        </div>
        <button type="submit" name="update" class="btn-login">💾 Simpan Perubahan</button>
      </form>

      <p class="register-link">
        <a href="dashboard.php">⬅️ Kembali ke Dashboard</a>
      </p>
    </div>
  </div>
</body>
</html>
