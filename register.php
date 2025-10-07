<?php
include 'config.php';

if (isset($_POST['register'])) {
  $username = $_POST['username'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

  $cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
  if (mysqli_num_rows($cek) > 0) {
    $error = "⚠️ Username sudah digunakan!";
  } else {
    mysqli_query($conn, "INSERT INTO users(username,password) VALUES('$username','$password')");
    echo "<script>alert('Pendaftaran berhasil! Silakan login.');window.location='login.php';</script>";
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar | Web Aset</title>
  <link rel="stylesheet" href="login.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>
<body class="login-bg">
  <div class="login-wrapper">
    <div class="login-box fade-in">
      <h2>📝 Daftar Akun Baru</h2>
      <p class="subtitle">Buat akun untuk mengakses sistem aset</p>

      <?php if(isset($error)) echo "<p class='error-msg'>$error</p>"; ?>

      <form method="POST">
        <div class="input-group">
          <input type="text" name="username" required>
          <label>Username</label>
        </div>
        <div class="input-group">
          <input type="password" name="password" required>
          <label>Password</label>
        </div>
        <button type="submit" name="register" class="btn-login">Daftar</button>
      </form>

      <p class="register-link">
        Sudah punya akun? 
        <a href="login.php">Login di sini</a>
      </p>
    </div>
  </div>
</body>
</html>
