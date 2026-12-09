<?php
session_start();

// Menghapus semua variabel sesi
$_SESSION = [];
session_unset();

// Menghancurkan sesi yang aktif
session_destroy();

// Mengarahkan kembali ke halaman login (formulir.php)
header("Location: login.php");
exit;
?>
