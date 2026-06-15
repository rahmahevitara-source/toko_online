<?php
session_start();
include 'koneksi.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3 class="mb-4 text-center">Produk Pilihan Kami</h3>
    <div class="row">
        <?php
        // Mengambil data dari tabel produk
        $ambil = mysqli_query($koneksi, "SELECT * FROM produk");
        if(mysqli_num_rows($ambil) > 0) {
            while($perproduk = mysqli_fetch_assoc($ambil)){
            ?>
            <div class="col-md-3 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $perproduk['nama_produk']; ?></h5>
                        
                        <p class="text-success fw-bold">Rp. <?php echo number_format($perproduk['harga'], 0, ',', '.'); ?></p>
                        
                        <a href="tambah_pesanan.php?id=<?php echo $perproduk['id_produk']; ?>" class="btn btn-success w-100">Tambah ke Keranjang</a>
                    </div>
                </div>
            </div>
            <?php 
            }
        } else {
            echo "<p class='text-center'>Belum ada produk yang tersedia.</p>";
        }
        ?>
    </div>
    <p class="text-center mt-3"><a href="index.php" class="btn btn-secondary">Kembali</a></p>
</div>
</body>
</html>