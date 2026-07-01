<?php
include("config.php");

if(isset($_POST['register'])){
  $username = $_POST['username'];
  $email = $_POST['email'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

  $query = "INSERT INTO users (username,email,password) VALUES ('$username','$email','$password')";
  if(mysqli_query($conn, $query)){
    echo "<script>alert('Registrasi berhasil!'); window.location='index.php';</script>";
  } else {
    echo "<script>alert('Registrasi gagal!');</script>";
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <h2>Register</h2>
  <form method="POST">
    <input type="text" name="username" placeholder="Username" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="register">Register</button>
    <p>Sudah punya akun? <a href="index.php">Login</a></p>
  </form>
</div>
</body>
</html>
