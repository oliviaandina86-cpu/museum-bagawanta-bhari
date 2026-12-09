<?php
$hostname = "localhost";
$username = "root";
$password = "";
$database_name = "db_glam_museumbagawantabhari";

$db = mysqli_connect($hostname, $username, $password, $database_name);

if (!$db) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
