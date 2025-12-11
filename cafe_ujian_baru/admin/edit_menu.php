<?php
session_start();
include '../database/connection.php';

$id = $_GET['id'];

// Mengambil data berdasarkan ID
$query = mysqli_query($conn, "SELECT * FROM product WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);

// Update menu
if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    $kategory = $_POST['kategory'];
    $foto_lama = $_POST['foto_lama']; 

    if ($_FILES['gambar']['error'] === 4) {
        $gambar = $foto_lama; 
    } else {
        $nama_file = $_FILES['gambar']['name'];
        $tmp_file = $_FILES['gambar']['tmp_name'];
        
        $gambar = date('dmYHis') . $nama_file;
        
        move_uploaded_file($tmp_file, '../assets/img_uploads/' . $gambar);

        if (file_exists('../assets/img_uploads/' . $foto_lama)) {
            unlink('../assets/img_uploads/' . $foto_lama);
        }
    }

    $query_update = "UPDATE product SET 
                    nama = '$nama',
                    harga = '$harga',
                    deskripsi = '$deskripsi',
                    kategory = '$kategory',
                    gambar = '$gambar'
                    WHERE id = '$id'";

    if (mysqli_query($conn, $query_update)) {
        echo "<script>alert('Data berhasil diupdate!'); window.location='admin.php';</script>";
    } else {
        echo "Gagal: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5 mb-5">
    <div class="card shadow col-md-8 mx-auto">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">Edit Menu</h5>
        </div>
        <div class="card-body">
            <form action="" method="POST" enctype="multipart/form-data">
                
                <input type="hidden" name="foto_lama" value="<?= $data['gambar']; ?>">

                <div class="mb-3">
                    <label>Nama Menu</label>
                    <input type="text" name="nama" class="form-control" value="<?= $data['nama']; ?>" required>
                </div>

                <div class="mb-3">
                    <label>Kategori</label>
                    <select name="kategory" class="form-select">
                        <option value="Coffee" <?= ($data['kategory'] == 'Coffee') ? 'selected' : ''; ?>>Coffee</option>
                        <option value="Dessert" <?= ($data['kategory'] == 'Dessert') ? 'selected' : ''; ?>>Dessert</option>
                        <option value="Snacks" <?= ($data['kategory'] == 'Snacks') ? 'selected' : ''; ?>>Snacks</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Harga (Rp)</label>
                    <input type="number" name="harga" class="form-control" value="<?= $data['harga']; ?>" required>
                </div>

                <div class="mb-3">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3"><?= $data['deskripsi']; ?></textarea>
                </div>

                <div class="mb-3">
                    <label>Foto Menu</label><br>
                    <img src="../uploads/<?= $data['gambar']; ?>" width="100" class="mb-2 border">
                    <input type="file" name="gambar" class="form-control">
                    <small class="text-muted">Kosongkan saja jika tidak mengganti foto</small>
                </div>
                
                <button type="submit" name="update" class="btn btn-warning">Update Data</button>
                <a href="admin.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

</body>
</html>