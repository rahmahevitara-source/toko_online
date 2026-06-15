<?php
include 'cek_login.php';

$id_produk = $_GET['id'];
$aksi = $_GET['aksi'];

if($aksi == 'tambah') {
    $_SESSION['keranjang'][$id_produk] += 1;
} elseif($aksi == 'kurang') {
    $_SESSION['keranjang'][$id_produk] -= 1;
    if($_SESSION['keranjang'][$id_produk] <= 0) {
        unset($_SESSION['keranjang'][$id_produk]);
    }
}

header("Location: keranjang.php");
exit();
?>