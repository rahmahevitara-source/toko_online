<?php
include 'cek_login.php';
include 'koneksi.php';

// Hitung total belanja lagi
$total_belanja = 0;
foreach ($_SESSION['keranjang'] as $id_produk => $jumlah) {
    $ambil = mysqli_query($koneksi, "SELECT harga_produk FROM produk WHERE id_produk='$id_produk'");
    $pecah = mysqli_fetch_assoc($ambil);
    $total_belanja += ($pecah['harga_produk'] * $jumlah);
}

if(isset($_POST['proses_checkout'])){
    $id_pelanggan = $_SESSION['pelanggan_id']; // ID otomatis didapat dari session login milikmu!
    $tanggal = date("Y-m-d");
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    // 1. Simpan ke tabel pembelian
    mysqli_query($koneksi, "INSERT INTO pembelian (id_pelanggan, tanggal_pembelian, total_pembelian, alamat_pengiriman) 
                            VALUES ('$id_pelanggan', '$tanggal', '$total_belanja', '$alamat')");
    
    // Mendapatkan ID pembelian yang barusan disimpan
    $id_pembelian_barusan = mysqli_insert_id($koneksi);

    // 2. Simpan rinciannya ke tabel pembelian_produk / detail
    foreach ($_SESSION['keranjang'] as $id_produk => $jumlah) {
        mysqli_query($koneksi, "INSERT INTO pembelian_produk (id_pembelian, id_produk, jumlah) 
                                VALUES ('$id_pembelian_barusan', '$id_produk', '$jumlah')");
    }

    // Kosongkan keranjang kembali
    unset($_SESSION['keranjang']);

    echo "<script>alert('Pembelian Sukses!'); window.location='nota.php?id=$id_pembelian_barusan';</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow mx-auto" style="max-width: 600px;">
        <div class="card-body">
            <h3>Konfirmasi Checkout</h3>
            <p>Pelanggan: <strong><?php echo $_SESSION['pelanggan_nama']; ?></strong></p>
            <p>Total Tagihan: <strong>Rp. <?php echo number_format($total_belanja); ?></strong></p>
            <hr>
            <form method="POST">
                <div class="mb-3">
                    <label>Alamat Lengkap Pengiriman</label>
                    <textarea name="alamat" class="form-control" rows="3" required></textarea>
                </div>
                <button type="submit" name="proses_checkout" class="btn btn-success w-100">Buat Pesanan Sekarang</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>