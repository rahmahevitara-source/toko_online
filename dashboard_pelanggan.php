<?php
include 'cek_login.php';
include 'koneksi.php';

$id_pelanggan = $_SESSION['pelanggan_id'];
$nama_pelanggan = $_SESSION['pelanggan_nama'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Pelanggan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h4>Dashboard Pelanggan</h4>
        </div>
        <div class="card-body">
            <h5>Halo, <strong><?php echo $nama_pelanggan; ?></strong>!</h5>
            <p>Selamat datang di panel akun Anda. Di sini Anda dapat mengelola pesanan Anda.</p>
            <hr>
            <a href="index.php" class="btn btn-secondary">Kembali Belanja</a>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
    </div>
</div>
</body>
</html>