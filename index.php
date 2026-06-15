<?php
session_start();
include 'koneksi.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Toko Online - Beranda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="index.php">Toko Online</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link active" href="index.php">Home</a>
            <a class="nav-link" href="produk.php">Produk</a>
            <a class="nav-link" href="keranjang.php">Keranjang</a>
            <a class="nav-link" href="login.php">Login</a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="p-5 mb-4 bg-white rounded-3 shadow">
        <h2>Selamat Datang di Toko Online Kami</h2>
        <p class="lead">Silahkan temukan produk terbaik kebutuhan Anda di sini.</p>
        <hr class="my-4">
        <p>Silahkan klik tombol di bawah ini untuk melihat daftar produk pilihan kami.</p>
        <a href="produk.php" class="btn btn-success btn-lg">Lihat Produk</a>
    </div>
</div>

</body>
</html>