<?php
session_start();
include '../includes/koneksi.php';

// Proteksi halaman: jika admin belum login, redirect ke halaman login
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Mengambil data statistik untuk dashboard
$total_produk = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(id) AS total FROM produk"))['total'];
$total_pesanan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(id) AS total FROM pesanan"))['total'];
$total_user = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(id) AS total FROM users"))['total'];

include 'admin_header.php';
?>

<div class="row">
    <div class="col-md-12">
        <h2>Dashboard</h2>
        <hr>
        <div class="alert alert-info">Selamat datang di halaman admin, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>.</div>
    </div>
</div>

<div class="row">
    <!-- Card Total Produk -->
    <div class="col-md-4 mb-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Total Produk</h5>
                        <h3 class="card-text"><?php echo $total_produk; ?></h3>
                    </div>
                    <i class="bi bi-box-seam fs-1"></i>
                </div>
            </div>
            <a href="kelola_produk.php" class="card-footer text-white text-decoration-none">
                Lihat Detail <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
    </div>

    <!-- Card Total Pesanan -->
    <div class="col-md-4 mb-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Total Pesanan</h5>
                        <h3 class="card-text"><?php echo $total_pesanan; ?></h3>
                    </div>
                    <i class="bi bi-cart-check fs-1"></i>
                </div>
            </div>
            <a href="kelola_pesanan.php" class="card-footer text-white text-decoration-none">
                Lihat Detail <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
    </div>

    <!-- Card Total Pengguna -->
    <div class="col-md-4 mb-4">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Total Pengguna</h5>
                        <h3 class="card-text"><?php echo $total_user; ?></h3>
                    </div>
                    <i class="bi bi-people fs-1"></i>
                </div>
            </div>
            <a href="#" class="card-footer text-white text-decoration-none">
                Lihat Detail <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
    </div>
</div>

<?php
include 'admin_footer.php';
?>