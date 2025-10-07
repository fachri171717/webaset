<?php
include 'config.php';
session_start();
if (!isset($_SESSION['user'])) header("Location: login.php");

$data = mysqli_query($conn, "SELECT * FROM data_barang");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard | Web Aset</title>
<link rel="stylesheet" href="style.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>
  <div class="sidebar">
    <h2>📊 Web Aset</h2>
    <ul>
      <li><a href="dashboard.php" class="active">🏠 Dashboard</a></li>
      <li><a href="#" onclick="openForm()">➕ Tambah Data</a></li>
      <li><a href="logout.php">🚪 Logout</a></li>
    </ul>
  </div>

  <div class="content">
    <header>
      <h1>Selamat Datang, <span><?= $_SESSION['user']; ?></span> 👋</h1>
      <p>Kelola data barang Anda dengan mudah dan cepat!</p>
    </header>

    <div class="card-container">
      <div class="card">
        <h3>Total Barang</h3>
        <p><?= mysqli_num_rows($data); ?></p>
      </div>
      <div class="card">
        <h3>Kategori Terdaftar</h3>
        <p>
          <?php 
            $kategori = mysqli_query($conn, "SELECT DISTINCT kategori FROM data_barang");
            echo mysqli_num_rows($kategori);
          ?>
        </p>
      </div>
      <div class="card">
        <h3>Stok Terbanyak</h3>
        <p>
          <?php 
            $stok = mysqli_fetch_assoc(mysqli_query($conn, "SELECT MAX(stok) as max_stok FROM data_barang"));
            echo $stok['max_stok'];
          ?>
        </p>
      </div>
    </div>

    <div class="search-box">
      <input type="text" id="search" placeholder="🔍 Cari barang..." onkeyup="cariData()">
    </div>

    <table id="tabel">
      <thead>
        <tr><th>Nama Barang</th><th>Kategori</th><th>Stok</th><th>Aksi</th></tr>
      </thead>
      <tbody>
      <?php while ($row = mysqli_fetch_assoc($data)): ?>
      <tr class="fade-in">
        <td><?= htmlspecialchars($row['nama_barang']); ?></td>
        <td><?= htmlspecialchars($row['kategori']); ?></td>
        <td><?= htmlspecialchars($row['stok']); ?></td>
        <td>
          <a href="edit_data.php?id=<?= $row['id']; ?>" class="btn-edit">✏️ Edit</a>
          <a href="delete.php?id=<?= $row['id']; ?>" class="btn-delete" onclick="return confirm('Hapus data?')">🗑️ Hapus</a>
        </td>
      </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>

  <!-- Modal Tambah Data -->
  <div id="formModal" class="modal">
    <div class="modal-content zoom-in">
      <form action="add_data.php" method="POST">
        <h3>Tambah Data Barang</h3>
        <input type="text" name="nama_barang" placeholder="Nama Barang" required>
        <input type="text" name="kategori" placeholder="Kategori" required>
        <input type="number" name="stok" placeholder="Stok" required>
        <div class="modal-btn">
          <button type="submit" class="btn-save">Simpan</button>
          <button type="button" class="btn-cancel" onclick="closeForm()">Batal</button>
        </div>
      </form>
    </div>
  </div>

<script src="script.js"></script>
</body>
</html>
