<?php
include 'cek_login.php';
include 'koneksi.php';

$id_pembelian = $_GET['id'];

// Ambil data pembelian join dengan pelanggan
$ambil = mysqli_query($koneksi, "SELECT * FROM pembelian JOIN pelanggan 
    ON pembelian.id_pelanggan=pelanggan.id_pelanggan 
    WHERE pembelian.id_pembelian='$id_pembelian'");
$detail = mysqli_fetch_assoc($ambil);

// Keamanan Tambahan: Memastikan pelanggan tidak bisa mengintip nota orang lain
if($detail['id_pelanggan'] !== $_SESSION['pelanggan_id']) {
    echo "<script>alert('Akses Ditolak!'); window.location='index.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Nota Pembelian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow mx-auto" style="max-width: 700px;">
        <div class="card-body">
            <h3 class="text-center text-success mb-4">Nota Pembelian Anda</h3>
            <div class="row mb-3">
                <div class="col-6">
                    <h5>Nota No: #<?php echo $detail['id_pembelian']; ?></h5>
                    Tanggal: <?php echo $detail['tanggal_pembelian']; ?><br>
                    Total: <strong>Rp. <?php echo number_format($detail['total_pembelian']); ?></strong>
                </div>
                <div class="col-6 text-end">
                    <h5>Pelanggan</h5>
                    <strong><?php echo $detail['nama_pelanggan']; ?></strong><br>
                    <?php echo $detail['email']; ?><br>
                    Alamat Kirim: <?php echo $detail['alamat_pengiriman']; ?>
                </div>
            </div>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    $ambil_prod = mysqli_query($koneksi, "SELECT * FROM pembelian_produk JOIN produk 
                        ON pembelian_produk.id_produk=produk.id_produk 
                        WHERE pembelian_produk.id_pembelian='$id_pembelian'");
                    while($pecah_prod = mysqli_fetch_assoc($ambil_prod)){
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $pecah_prod['nama_produk']; ?></td>
                        <td>Rp. <?php echo number_format($pecah_prod['harga_produk']); ?></td>
                        <td><?php echo $pecah_prod['jumlah']; ?></td>
                        <td>Rp. <?php echo number_format($pecah_prod['harga_produk'] * $pecah_prod['jumlah']); ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
            
            <div class="alert alert-success text-center">
                Terima kasih telah melakukan pemesanan di toko kami!
            </div>
            <p class="text-center"><a href="dashboard_pelanggan.php" class="btn btn-primary">Ke Dashboard Saya</a></p>
        </div>
    </div>
</div>
</body>
</html>