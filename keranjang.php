<?php
session_start(); // Memulai session agar bisa membaca $_SESSION['keranjang']
include 'koneksi.php';

// PERBAIKAN 1: Menghapus include 'cek_login.php' karena filenya tidak ada di foldermu
?>
<!DOCTYPE html>
<html>
<head>
    <title>Keranjang Belanja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-body">
            <h3 class="mb-4">Keranjang Belanja Anda</h3>
            <table class="table table-bordered align-middle">
                <thead class="table-success">
                    <tr>
                        <th>No</th>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    $total = 0;
                    if(!empty($_SESSION['keranjang'])) {
                        foreach ($_SESSION['keranjang'] as $id_produk => $jumlah): 
                            $ambil = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk='$id_produk'");
                            $pecah = mysqli_fetch_assoc($ambil);
                            
                            // PERBAIKAN 2: Mengubah 'harga_produk' menjadi 'harga' sesuai kolom database kamu
                            $subtotal = $pecah['harga'] * $jumlah;
                            $total += $subtotal;
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $pecah['nama_produk']; ?></td>
                            <td>Rp. <?php echo number_format($pecah['harga'], 0, ',', '.'); ?></td>
                            <td><?php echo $jumlah; ?></td>
                            <td>Rp. <?php echo number_format($subtotal, 0, ',', '.'); ?></td>
                            <td>
                                <a href="update_pesanan.php?id=<?php echo $id_produk; ?>&aksi=tambah" class="btn btn-sm btn-primary">+</a>
                                <a href="update_pesanan.php?id=<?php echo $id_produk; ?>&aksi=kurang" class="btn btn-sm btn-warning">-</a>
                                <a href="hapus_pesanan.php?id=<?php echo $id_produk; ?>" class="btn btn-sm btn-danger">Hapus</a>
                            </td>
                        </tr>
                        <?php endforeach; 
                    } else {
                        echo "<tr><td colspan='6' class='text-center'>Keranjang kosong</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
            <div class="d-flex justify-content-between">
                <h4>Total Belanja: <strong>Rp. <?php echo number_format($total, 0, ',', '.'); ?></strong></h4>
                <div>
                    <a href="produk.php" class="btn btn-secondary">Lanjut Belanja</a>
                    <?php if(!empty($_SESSION['keranjang'])): ?>
                        <a href="chekout.php" class="btn btn-success">Checkout</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>