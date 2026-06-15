<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_toko_online"; // <-- SUDAH DISESUAIKAN

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (mysqli_connect_errno()) {
    echo "Koneksi database gagal : " . mysqli_connect_error();
}
?>