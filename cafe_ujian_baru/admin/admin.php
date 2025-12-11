<?php
session_start();
include '../database/connection.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// --- LOGIKA 1: TAMBAH MENU ---
if (isset($_POST['simpan_tambah'])) {
    $nama = $_POST['nama'];
    $kategory = $_POST['kategory'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];

    $foto = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    $foto_baru = date('dmYHis') . $foto;
    $path = "../assets/img_uploads/" . $foto_baru;

    if (move_uploaded_file($tmp, $path)) {
        mysqli_query($conn, "INSERT INTO product (nama, deskripsi, harga, gambar, kategory) VALUES ('$nama', '$deskripsi', '$harga', '$foto_baru', '$kategory')");
        $_SESSION['notifikasi'] = "Menu berhasil ditambahkan!";
        $_SESSION['tipe_notif'] = "success";
    } else {
        $_SESSION['notifikasi'] = "Gagal upload gambar!";
        $_SESSION['tipe_notif'] = "error";
    }
    header("Location: admin.php");
    exit;
}

// --- LOGIKA 2: UPDATE MENU ---
if (isset($_POST['simpan_update'])) {
    $id = $_POST['id_edit']; // ID dari input hidden
    $nama = $_POST['nama'];
    $kategory = $_POST['kategory'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    $foto_lama = $_POST['foto_lama'];

    // Cek ganti gambar atau tidak
    if ($_FILES['gambar']['error'] === 4) {
        $foto_baru = $foto_lama;
    } else {
        $foto = $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];
        $foto_baru = date('dmYHis') . $foto;
        move_uploaded_file($tmp, "../assets/img_uploads/" . $foto_baru);
        if (file_exists("../assets/img_uploads/" . $foto_lama)) unlink("../uploads/" . $foto_lama);
    }

    $query = "UPDATE product SET nama='$nama', kategory='$kategory', harga='$harga', deskripsi='$deskripsi', gambar='$foto_baru' WHERE id='$id'";
    
    if (mysqli_query($conn, $query)) {
        $_SESSION['notifikasi'] = "Data berhasil diperbarui!";
        $_SESSION['tipe_notif'] = "success";
    } else {
        $_SESSION['notifikasi'] = "Gagal update data!";
        $_SESSION['tipe_notif'] = "error";
    }
    header("Location: admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom shadow-sm mb-4">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-bold" href="#"><i class="fas fa-coffee me-2"></i>Admin Cafe</a>
            <div class="d-flex align-items-center">
                <span class="text-white me-3">Halo, <?= $_SESSION['admin_name']; ?></span>
                <a href="login.php" class="btn btn-sm btn-logout-custom fw-bold">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-4">
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card card-custom">
                    <div class="card-header bg-white pt-4 pb-0 border-0">
                        <h5 class="fw-bold text-custom"><i class="fas fa-plus-circle me-2"></i>Tambah Menu</h5>
                    </div>
                    <div class="card-body">
                        <form action="" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="small fw-bold">Nama Menu</label>
                                <input type="text" name="nama" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="small fw-bold">Kategori</label>
                                <select name="kategory" class="form-select" required>
                                    <option value="Coffee">Coffee</option>
                                    <option value="Dessert">Dessert</option>
                                    <option value="Snacks">Snacks</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="small fw-bold">Harga</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" name="harga" class="form-control" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="small fw-bold">Deskripsi</label>
                                <textarea name="deskripsi" class="form-control" rows="2"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="small fw-bold">Foto</label>
                                <input type="file" name="gambar" class="form-control" required>
                            </div>
                            <button type="submit" name="simpan_tambah" class="btn btn-primary w-100 fw-bold">Simpan</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card card-custom p-3">
                    
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Daftar Menu</h5>
                        <span class="badge bg-custom p-2">
                            Total Menu: <span id="total-rows"><?= mysqli_num_rows(mysqli_query($conn, "SELECT * FROM product")); ?></span>
                        </span>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-8">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                                <input type="text" id="adminSearchInput" class="form-control border-start-0" placeholder="Cari nama menu...">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <select id="adminCategoryFilter" class="form-select cursor-pointer">
                                <option value="all">Semua Kategori</option>
                                <option value="Coffee">Coffee</option>
                                <option value="Dessert">Dessert</option>
                                <option value="Snacks">Snacks</option>
                            </select>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle" id="tableMenu">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Info Menu</th>
                                    <th>Kategori</th>
                                    <th>Harga</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $q = mysqli_query($conn, "SELECT * FROM product ORDER BY id DESC");
                                $no = 1;
                                while ($row = mysqli_fetch_assoc($q)) {
                                ?>
                                <tr class="menu-row"> <td><?= $no++; ?></td>
                                    
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="../assets/img_uploads/<?= $row['gambar']; ?>" class="img-thumbnail me-2 rounded" style="width:50px; height:50px; object-fit: cover;">
                                            <div>
                                                <div class="fw-bold nama-menu"><?= $row['nama']; ?></div> <small class="text-muted" style="font-size: 10px;"><?= substr($row['deskripsi'], 0, 30); ?>...</small>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <td>
                                        <span class="badge bg-secondary kategori-badge"><?= $row['kategory']; ?></span>
                                    </td>
                                    
                                    <td class="fw-bold text-primary">Rp <?= number_format($row['harga']); ?></td>
                                    <td>
                                        <button class="btn btn-warning btn-sm text-white btn-edit"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEdit"
                                            data-id="<?= $row['id']; ?>"
                                            data-nama="<?= $row['nama']; ?>"
                                            data-kategory="<?= $row['kategory']; ?>"
                                            data-harga="<?= $row['harga']; ?>"
                                            data-deskripsi="<?= $row['deskripsi']; ?>"
                                            data-foto="<?= $row['gambar']; ?>">
                                            <i class="fas fa-pencil-alt"></i>
                                        </button>

                                        <a href="hapus_menu.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm btn-hapus" onclick="return confirm('Yakin hapus menu ini?');">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                        
                        <div id="noDataFound" class="text-center py-4 d-none">
                            <p class="text-muted fw-bold">Menu tidak ditemukan.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalEdit" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title fw-bold text-white">Edit Menu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id_edit" id="edit_id">
                        <input type="hidden" name="foto_lama" id="edit_foto_lama">

                        <div class="mb-3">
                            <label class="fw-bold">Nama Menu</label>
                            <input type="text" name="nama" id="edit_nama" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold">Kategori</label>
                            <select name="kategory" id="edit_kategori" class="form-select">
                                <option value="Coffee">Coffee</option>
                                <option value="Dessert">Dessert</option>
                                <option value="Snacks">Snacks</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold">Harga</label>
                            <input type="number" name="harga" id="edit_harga" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold">Deskripsi</label>
                            <textarea name="deskripsi" id="edit_deskripsi" class="form-control"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold">Ganti Foto (Opsional)</label>
                            <br>
                            <small class="text-muted">Foto saat ini:</small>
                            <div id="preview_foto" class="mb-2 text-muted fst-italic"></div>
                            <input type="file" name="gambar" class="form-control">
                        </div>
                        
                        <div class="d-flex justify-content-end">
                            <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" name="simpan_update" class="btn btn-warning text-white fw-bold">Update Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../assets/scripts/admin.js"></script>

    <script>
    <?php if (isset($_SESSION['notifikasi'])): ?>
        Swal.fire({
            icon: '<?= $_SESSION['tipe_notif']; ?>',
            title: '<?= $_SESSION['notifikasi']; ?>',
            showConfirmButton: false,
            timer: 1500
        });
        <?php unset($_SESSION['notifikasi']); ?>
    <?php endif; ?>
    </script>

</body>
</html>