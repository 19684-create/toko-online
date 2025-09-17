<?php
include 'includes/header.php';

$id_produk = $_GET['id'] ?? 0;

if ($id_produk == 0) {
    header("Location: index.php");
    exit();
}

$sql = "SELECT * FROM produk WHERE id = $id_produk";
$result = mysqli_query($koneksi, $sql);
$produk = mysqli_fetch_assoc($result);

if (!$produk) {
    echo '<div class="alert alert-warning text-center">Produk tidak ditemukan.</div>';
    include 'includes/footer.php';
    exit();
}
?>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm border-0">
            <img src="asset/img/<?php echo htmlspecialchars($produk['gambar']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($produk['nama_produk']); ?>" style="object-fit: cover;">
        </div>
    </div>
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <h1 class="card-title display-5 mb-3"><?php echo htmlspecialchars($produk['nama_produk']); ?></h1>
                <p class="card-text lead">Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?></p>
                <hr>
                <p class="card-text"><?php echo nl2br(htmlspecialchars($produk['deskripsi'])); ?></p>
                <p class="card-text"><strong>Stok:</strong> <?php echo $produk['stok']; ?> unit</p>

                <?php if ($produk['stok'] > 0): ?>
                    <form action="cart_action.php" method="POST" class="mt-4">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="produk_id" value="<?php echo $produk['id']; ?>">
                        <div class="mb-3 d-flex align-items-center">
                            <label for="jumlah" class="form-label me-3 mb-0">Jumlah:</label>
                            <input type="number" class="form-control w-25" id="jumlah" name="jumlah" value="1" min="1" max="<?php echo $produk['stok']; ?>" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-cart-plus me-2"></i>Tambah ke Keranjang</button>
                    </form>
                <?php else: ?>
                    <div class="alert alert-danger mt-4">Stok habis!</div>
                <?php endif; ?>

                <a href="index.php" class="btn btn-outline-secondary mt-3"><i class="bi bi-arrow-left me-2"></i>Kembali ke Produk</a>
            </div>
        </div>
    </div>
</div>

<?php
include 'includes/footer.php';
?>
