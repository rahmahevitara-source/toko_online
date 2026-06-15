<?php
include 'cek_login.php'; // Harus login dulu sebelum menambah pesanan
include 'koneksi.php';

$id_produk = $_GET['id'];

// Jika keranjang produk sudah ada di session, tinggal jumlahnya ditambah 1
if(isset($_SESSION['keranjang'][$id_produk])){
    $_SESSION['keranjang'][$id_produk] += 1;
} else {
    // Jika belum ada, diisi 1
    $_SESSION['keranjang'][$id_produk] = 1;
}

echo "<script>alert('Produk telah masuk ke keranjang belanja!'); window.location='keranjang.php';</script>";
?>