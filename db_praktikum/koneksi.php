<?php
$host = "localhost";
$user = "root";
$pass = "";            // kosongkan jika belum pernah mengatur password MySQL
$db   = "db_praktikum";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>