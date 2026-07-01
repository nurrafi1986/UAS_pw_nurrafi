<?php
session_start();
include("config.php");

if (isset($_POST['login'])) {
  $username = mysqli_real_escape_string($conn, $_POST['username']);
  $password = mysqli_real_escape_string($conn, $_POST['password']);

  // Cek data di database
  $query = mysqli_query($conn, "SELECT * FROM pengguna WHERE nama_pengguna='$username' AND kata_sandi='$password'");
  $cek = mysqli_num_rows($query);

  if ($cek > 0) {
    $_SESSION['username'] = $username;
    header("Location: dashboard.php");
    exit();
  } else {
    echo "<script>alert('Username atau password salah!');</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login Admin</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="bg-primary d-flex justify-content-center align-items-center vh-100">
  <div class="card shadow-lg p-4" style="width: 350px;">
    <h3 class="text-center mb-3">Login Admin</h3>
    <form method="POST">
      <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
      <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
      <button type="submit" name="login" class="btn btn-dark w-100">Masuk</button>
    </form>
    <p class="text-center mt-3">Belum punya akun? <a href="register.php">Daftar</a></p>
  </div>
</body>
</html>
  