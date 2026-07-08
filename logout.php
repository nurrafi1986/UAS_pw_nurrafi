<?php
session_start();        // mulai sesi
session_unset();        // hapus semua variabel sesi
session_destroy();      // hancurkan sesi

// arahkan ke halaman login utama
header("Location: index.php");
exit();
?>
