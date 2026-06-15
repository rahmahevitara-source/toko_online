<?php
session_start();
include 'koneksi.php';

// PERBAIKAN: Kode pemblokir login otomatis sudah dihapus agar form selalu bisa diakses kapan saja

if(isset($_POST['login'])){

    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    // Cek ke tabel pelanggan
    $query = mysqli_query($koneksi,
        "SELECT * FROM pelanggan
         WHERE email='$email'
         AND password='$password'");

    if(mysqli_num_rows($query) > 0){

        $data = mysqli_fetch_assoc($query);

        // Simpan session login pelanggan
        $_SESSION['pelanggan_id'] = $data['id_pelanggan'];
        $_SESSION['pelanggan_nama'] = $data['nama_lengkap']; 
        $_SESSION['login'] = true;

        echo "<script>
                alert('Login Berhasil! Selamat Datang " . $data['nama_lengkap'] . "');
                window.location='index.php';
              </script>";
        exit();

    } else {
        echo "<script>
                alert('Email atau Password salah!');
                window.location='login.php';
              </script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Pelanggan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card mx-auto shadow" style="max-width:400px;">
        <div class="card-body">
            <h3 class="text-center mb-4">Login Pelanggan</h3>

            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Masukkan Email" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan Password" required>
                </div>

                <button type="submit" name="login" class="btn btn-success w-100">
                    Login
                </button>
            </form>
            <div class="text-center mt-3">
                <small><a href="index.php" class="text-muted">Kembali ke Toko</a></small>
            </div>
        </div>
    </div>
</div>

</body>
</html>