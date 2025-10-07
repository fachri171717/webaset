<?php
include 'config.php';
session_start();

if (isset($_POST['login'])) {
  $username = $_POST['username'];
  $password = $_POST['password'];

  $result = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
  $row = mysqli_fetch_assoc($result);

  if ($row && password_verify($password, $row['password'])) {
    $_SESSION['user'] = $username;
    header("Location: dashboard.php");
  } else {
    $error = "⚠️ Username atau Password salah!";
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login | Web Aset</title>
  <link rel="stylesheet" href="login.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>
<body class="login-bg">
  <div class="login-wrapper">
    <div class="login-box fade-in">
      <h2>🔐 Login Aplikasi Aset</h2>
      <p class="subtitle">Masuk untuk mengelola data barang Anda</p>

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
        <button type="submit" name="login" class="btn-login">Masuk</button>
      </form>

      <p class="register-link">Belum punya akun? 
        <a href="register.php">Daftar disini</a>
      </p>
    </div>
  </div>
</body>
</html>
