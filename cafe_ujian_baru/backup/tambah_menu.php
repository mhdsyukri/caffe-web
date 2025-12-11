<?php
session_start();
// Mundur satu folder untuk cari koneksi
include '../database/connection.php';

// Cek login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Logika saat tombol Simpan ditekan
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    $kategory = $_POST['kategory'];

    // Upload Gambar
    $gambar = $_FILES['gambar']['nama'];
    $tmp = $_FILES['gambar']['tmp_name'];
    
    // Rename nama gambar biar gak bentrok (opsional tapi disarankan)
    $fotobaru = date('dmYHis').$foto;

    // Folder tujuan
    $path = "../assets/img_uploads/".$fotobaru;

    if (move_uploaded_file($tmp, $path)) {
        // Query Insert
        $query = "INSERT INTO product (nama, deskripsi, harga, gambar, kategory)
                  VALUES ('$nama', '$deskripsi', '$harga', '$fotobaru', '$kategory')";
        
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Menu berhasil ditambahkan!');window.location='admin.php';</script>";
        } else {
            echo "Gagal database: " . mysqli_error($conn);
        }
    } else {
        echo "Gagal upload gambar.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="card shadow col-md-8 mx-auto">
            <div class="card-header">
                <h5>Tambah Menu Baru</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label>Nama Menu</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Kategori</label>
                        <select name="kategory" class="form-select">
                            <option value="coffee">Coffee</option>
                            <option value="dessert">Dessert</option>
                            <option value="snacks">Snacks</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control"></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Foto Menu</label>
                        <input type="file" name="gambar" class="form-control" required>
                    </div>
                    
                    <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                    <a href="admin.php" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>

</body>
</html>