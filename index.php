<?php
// Halaman Utama - Menampilkan Produk
include 'includes/header.php';
?>

<!-- Hero Section -->
<div class="hero-section text-center mb-5">
    <h1 class="display-4">Kelezatan Kue Tradisional</h1>
    <p class="lead my-3">Dibuat sepenuh hati dari bahan-bahan pilihan terbaik untuk momen spesial Anda.</p>
    <a href="#produk" class="btn btn-light btn-lg mt-3">Lihat Koleksi Kue</a>
</div>

<!-- Keunggulan Section -->
<div class="container my-5">
    <div class="row text-center">
        <div class="col-md-4 mb-3">
            <i class="bi bi-award feature-icon"></i>
            <h4 class="mt-2">Bahan Berkualitas</h4>
            <p class="text-muted">Kami hanya menggunakan bahan baku segar dan pilihan tanpa bahan pengawet.</p>
        </div>
        <div class="col-md-4 mb-3">
            <i class="bi bi-heart feature-icon"></i>
            <h4 class="mt-2">Resep Turun-temurun</h4>
            <p class="text-muted">Rasa otentik yang terjaga dari generasi ke generasi.</p>
        </div>
        <div class="col-md-4 mb-3">
            <i class="bi bi-truck feature-icon"></i>
            <h4 class="mt-2">Pesan Antar</h4>
            <p class="text-muted">Pesan dari rumah dan nikmati kue favorit Anda diantar langsung ke pintu.</p>
        </div>
    </div>
</div>

<!-- Produk Section -->
<div id="produk" class="container my-5">
    <h2 class="text-center section-title">Produk Kami</h2>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">

        <?php
        // Query untuk mengambil semua produk
        $sql = "SELECT * FROM produk ORDER BY id DESC";
        $result = mysqli_query($koneksi, $sql);

        if (mysqli_num_rows($result) > 0) {
            // Loop untuk menampilkan setiap produk
            while ($produk = mysqli_fetch_assoc($result)) {
        ?>
                <div class="col">
                    <div class="card h-100 shadow-sm product-card">
                        <a href="produk_detail.php?id=<?php echo $produk['id']; ?>" class="text-decoration-none text-dark">
                            <img src="asset/img/<?php echo htmlspecialchars($produk['gambar']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($produk['nama_produk']); ?>" style="height: 200px; object-fit: cover;">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?php echo htmlspecialchars($produk['nama_produk']); ?></h5>
                                <p class="card-price mb-4">Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?></p>
                            </div>
                        </a>
                        <div class="card-footer text-center">
                            <form action="cart_action.php" method="POST" class="d-grid">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="produk_id" value="<?php echo $produk['id']; ?>">
                                <input type="hidden" name="jumlah" value="1">
                                <button type="submit" class="btn btn-cart">+ Keranjang</button>
                            </form>
                        </div>
                    </div>
                </div>
        <?php
            }
        } else {
            // Jika tidak ada produk
            echo '<div class="col-12"><div class="alert alert-warning" role="alert">Belum ada produk yang tersedia saat ini. Silakan cek kembali nanti.</div></div>';
        }
        ?>

    </div>
</div>

<?php
include 'includes/footer.php';
?>
