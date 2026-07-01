<?php
session_start();
include("config.php");

// Cek login
if(!isset($_SESSION['username'])){
  header("Location: index.php");
  exit();
}

// CREATE
if(isset($_POST['add'])){
  $nama_barang = $_POST['nama_barang'];
  $harga = $_POST['harga'];
  $stok = $_POST['stok'];
  mysqli_query($conn, "INSERT INTO barang (nama_barang, harga, stok) VALUES ('$nama_barang', '$harga', '$stok')");
}

// DELETE
if(isset($_GET['delete'])){
  $id_barang = $_GET['delete'];
  mysqli_query($conn, "DELETE FROM barang WHERE id_barang=$id_barang");
}

// READ
$result = mysqli_query($conn, "SELECT * FROM barang");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Penjualan Toko</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <h2>Dashboard Penjualan Toko</h2>
  <form method="POST">
    <input type="text" name="nama_barang" placeholder="Nama Barang" required>
    <input type="number" name="harga" placeholder="Harga" required>
    <input type="number" name="stok" placeholder="Stok" required>
    <button type="submit" name="add">Tambah Barang</button>
  </form>

  <table border="1" style="margin-top:20px; width:100%; background:#fff; color:#000;">
    <tr><th>ID</th><th>Nama Barang</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
    <?php while($row = mysqli_fetch_assoc($result)){ ?>
      <tr>
        <td><?= $row['id_barang'] ?></td>
        <td><?= $row['nama_barang'] ?></td>
        <td><?= number_format($row['harga'], 0, ',', '.') ?></td>
        <td><?= $row['stok'] ?></td>
        <td><a href="dashboard.php?delete=<?= $row['id_barang'] ?>">Hapus</a></td>
      </tr>
    <?php } ?>
  </table>

  <p><a href="logout.php">Logout</a></p>
</div>
</body>
</html>
