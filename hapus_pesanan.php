<?php
include 'cek_login.php';

$id_produk = $_GET['id'];
unset($_SESSION['keranjang'][$id_produk]);

echo "<script>alert('Produk dihapus dari keranjang.'); window.location='keranjang.php';</script>";
?>