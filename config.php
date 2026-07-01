<?php
$host = "localhost";
$user = "root";
$pass = ""; // kosong kalau belum set password
$dbname = "db_penjualan_toko";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
  die("Koneksi gagal: " . mysqli_connect_error());
}
?>
