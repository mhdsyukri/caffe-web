<?php
session_start();
include 'database/connection.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Self Order - Cafe Sederhana</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="assets/css/user.css?v=<?= time(); ?>">
</head>
<body class="bg-light pb-5">

    <div id="top-notification"></div>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#"><i class="fas fa-mug-hot me-2"></i>Cafe</a>
            <div class="d-flex align-items-center">
                <button type="button" class="btn btn-warning position-relative me-3" onclick="bukaKeranjang()">
                    <i class="fas fa-shopping-basket me-1"></i> Keranjang
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cart-count">
                        <?= isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0; ?>
                    </span>
                </button>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="container mt-5 mb-5">
        <div class="text-center mb-4">
            <h2 class="fw-bold text-dark">Mau pesan apa? :v</h2>
            <p class="text-muted small">Cari menu yang kamu ingin dan tambahkan ke keranjang!</p>
        </div>

        <div class="search-container">
            <div class="search-box">
                <i class="fas fa-search text-muted"></i>
                <input type="text" id="searchInput" class="search-input" placeholder="Cari kopi, snack, atau dessert...">
            </div>
        </div>

        <div class="filter-scroll">
            <button class="btn btn-filter active" onclick="filterMenu('all', this)">
                <i class="fas fa-th-large me-1"></i> Semua
            </button>
            <button class="btn btn-filter" onclick="filterMenu('Coffee', this)">
                <i class="fas fa-mug-hot me-1"></i> Coffee
            </button>
            <button class="btn btn-filter" onclick="filterMenu('Dessert', this)">
                <i class="fas fa-cookie me-1"></i> Dessert
            </button>
            <button class="btn btn-filter" onclick="filterMenu('Snacks', this)">
                <i class="fas fa-hamburger me-1"></i> Snacks
            </button>
        </div>
    </div>
    </div>

    <div class="container">
        <div class="row g-4" id="menuContainer">
            <?php
            $query = mysqli_query($conn, "SELECT * FROM product ORDER BY kategory ASC");
            while ($row = mysqli_fetch_assoc($query)) {
            ?>
            <div class="col-6 col-md-3 menu-item" data-kategori="<?= $row['kategory']; ?>" data-nama="<?= strtolower($row['nama']); ?>">
                <div class="card shadow-sm border-0 h-100 product-card">
                    <div class="position-relative">
                        <img src="assets/img_uploads/<?= $row['gambar']; ?>" class="card-img-top" alt="<?= $row['nama']; ?>">
                        <span class="badge bg-dark position-absolute top-0 start-0 m-2"><?= $row['kategory']; ?></span>
                    </div>
                    
                    <div class="card-body p-3">
                        <h6 class="card-title fw-bold mb-1"><?= $row['nama']; ?></h6>
                        <small class="text-muted d-block mb-2" style="font-size: 12px; line-height: 1.2;">
                            <?= substr($row['deskripsi'], 0, 50); ?>
                        </small>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="fw-bold text-primary">Rp <?= number_format($row['harga']); ?></span>
                            <button class="btn btn-sm btn-outline-warning rounded-circle"
                                    onclick="tambahKeKeranjang(<?= $row['id']; ?>, '<?= addslashes($row['nama']); ?>')">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
        <div id="noMenuFound" class="text-center py-5 d-none">
            <h5 class="text-muted">Menu tidak ditemukan :D</h5>
        </div>
    </div>

    <div class="modal fade" id="modalKeranjang" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg"> <div class="modal-content border-0 shadow-lg p-4">
                
                <button type="button" class="btn-close position-absolute top-0 end-0 m-3" data-bs-dismiss="modal"></button>

                <div class="modal-body">
                    <div class="text-center mb-4">
                        <div class="cart-icon-box">
                            <i class="fas fa-shopping-basket fa-3x"></i>
                        </div>
                        <h3 class="fw-bold mb-1">Keranjang</h3>
                        <p class="text-muted small">Cek kembali pesanan sebelum bayar!</p>
                    </div>

                    <div id="isi-keranjang" class="mb-4 border rounded p-3 bg-white">
                        </div>

                    <div class="d-flex justify-content-between align-items-center pt-2">
                        <button type="button" class="btn btn-light text-danger fw-bold small rounded-pill px-3" onclick="kosongkanKeranjang()">
                            <i class="fas fa-trash-alt me-1"></i> Hapus Semua
                        </button>
                        
                        <div class="text-end d-flex align-items-center gap-3">
                            <div class="fw-bold fs-5 text-dark" id="total-harga-footer">Total: Rp 0</div>
                            <button type="button" class="btn btn-dark fw-bold px-4 py-2" onclick="tampilkanFormBayar()" style="border-radius: 50px;">
                                Lanjut Bayar <i class="fas fa-arrow-right ms-1"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalCheckout" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg p-4">
                <button type="button" class="btn-close position-absolute top-0 end-0 m-3" data-bs-dismiss="modal"></button>

                <div class="modal-body">
                    <div class="text-center">
                        <h3 class="fw-bold mb-1">Nama Pesanan</h3>
                        <p class="text-muted small mb-4">Lengkapi nama dan nomor meja!</p>
                    </div>

                    <form id="formCheckout">
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted ms-2">Nama Pemesan</label>
                            <input type="text" id="nama_cust" class="form-control form-control-clean" placeholder="Contoh: kucing" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-muted ms-2">Nomor Meja</label>
                            <input type="number" id="no_meja" class="form-control form-control-clean" placeholder="Contoh: 3" required>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-success fw-bold py-2 shadow-sm" onclick="prosesBayar()" style="border-radius: 50px;">
                                <i class="fas fa-check-circle me-2"></i>Buat Pesanan
                            </button>
                            <button type="button" class="btn btn-light text-muted py-2" data-bs-dismiss="modal" style="border-radius: 50px;">
                                Batal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalSukses" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg p-3">
                <div class="modal-body text-center">
                    <div class="success-icon-box mb-3">
                        <i class="fas fa-check fa-3x text-success"></i>
                    </div>
                    
                    <h3 class="fw-bold mb-2">Pesanan Berhasil!</h3>
                    <p class="text-muted mb-4">
                        Mohon tunggu, pesanan kamu segera disiapkan.
                    </p>
                    
                    <button type="button" class="btn btn-success w-100 fw-bold py-2" data-bs-dismiss="modal" style="border-radius: 50px;">
                        Okehh.
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalKosong" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg p-4">
                <div class="modal-body text-center">
                    <div class="warning-icon-box mb-3">
                        <i class="fas fa-exclamation fa-3x"></i>
                    </div>
                    
                    <h3 class="fw-bold mb-2">Keranjang Kosong</h3>
                    <p class="text-muted mb-4">
                        Kamu belum memilih menu!
                    </p>
                    
                    <button type="button" class="btn btn-warning w-100 fw-bold py-2 text-dark" data-bs-dismiss="modal" style="border-radius: 50px;">
                        Pilih menu
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script src="assets/scripts/user.js?v=<?= time(); ?>"></script>

</body>
</html>