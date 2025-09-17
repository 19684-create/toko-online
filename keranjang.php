<?php
include 'includes/header.php';

$keranjang = $_SESSION['cart'] ?? [];
$produk_di_keranjang = [];
$total_harga = 0;

if (!empty($keranjang)) {
    $ids = array_keys($keranjang);
    $ids_string = implode(',', $ids);
    
    $sql = "SELECT * FROM produk WHERE id IN ($ids_string)";
    $result = mysqli_query($koneksi, $sql);
    
    while ($row = mysqli_fetch_assoc($result)) {
        $produk_di_keranjang[$row['id']] = $row;
    }
}
?>

<h2 class="pb-2 border-bottom mb-4">Keranjang Belanja</h2>

<?php if (empty($keranjang)): ?>
    <div class="row justify-content-center">
        <div class="col-md-8 text-center">
            <div class="card shadow-sm p-5">
                <i class="bi bi-cart-x" style="font-size: 5rem; color: #6c757d;"></i>
                <h4 class="mt-3">Keranjang Anda masih kosong</h4>
                <p class="text-muted">Sepertinya Anda belum menambahkan produk apa pun. Mari kita cari sesuatu yang lezat!</p>
                <div class="mt-3">
                    <a href="index.php" class="btn btn-primary">Mulai Belanja</a>
                </div>
            </div>
        </div>
    </div>
<?php else: ?>
    <form action="cart_action.php" method="POST">
        <input type="hidden" name="action" value="update">
        <div class="row">
            <!-- Daftar Item -->
            <div class="col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <?php foreach ($keranjang as $id => $item): 
                            $produk = $produk_di_keranjang[$id];
                            $subtotal = $produk['harga'] * $item['jumlah'];
                            $total_harga += $subtotal;
                        ?>
                        <div class="row mb-4 align-items-center">
                            <div class="col-md-2">
                                <img src="asset/img/<?php echo htmlspecialchars($produk['gambar']); ?>" class="img-fluid rounded">
                            </div>
                            <div class="col-md-4">
                                <h5><?php echo htmlspecialchars($produk['nama_produk']); ?></h5>
                                <small class="text-muted">Rp <?php echo number_format($produk['harga']); ?></small>
                            </div>
                            <div class="col-md-3">
                                <label for="jumlah-<?php echo $id; ?>" class="form-label small">Jumlah</label>
                                <input type="number" id="jumlah-<?php echo $id; ?>" name="jumlah[<?php echo $id; ?>]" class="form-control form-control-sm" value="<?php echo $item['jumlah']; ?>" min="1" max="<?php echo $produk['stok']; ?>">
                            </div>
                            <div class="col-md-2 text-end">
                                <strong>Rp <?php echo number_format($subtotal); ?></strong>
                            </div>
                            <div class="col-md-1 text-end">
                                <button type="submit" form="form-hapus-<?php echo $id; ?>" class="btn btn-sm btn-outline-danger">&times;</button>
                            </div>
                        </div>
                        <hr>
                        <?php endforeach; ?>
                        <div class="d-flex justify-content-between">
                            <a href="index.php" class="btn btn-outline-secondary">&larr; Lanjut Belanja</a>
                            <button type="submit" class="btn btn-info">Perbarui Keranjang</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ringkasan Belanja -->
            <div class="col-lg-4">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-light">
                        <h5 class="my-1">Ringkasan Belanja</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <strong>Rp <?php echo number_format($total_harga); ?></strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Biaya Pengiriman</span>
                            <strong>Gratis</strong>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between h4">
                            <span>Total</span>
                            <strong>Rp <?php echo number_format($total_harga); ?></strong>
                        </div>
                        <div class="d-grid mt-4">
                            <a href="checkout.php" class="btn btn-primary btn-lg">Lanjutkan ke Checkout</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <!-- Form tersembunyi untuk tombol hapus -->
    <?php foreach ($keranjang as $id => $item): ?>
    <form action="cart_action.php" method="POST" id="form-hapus-<?php echo $id; ?>">
        <input type="hidden" name="action" value="remove">
        <input type="hidden" name="produk_id" value="<?php echo $id; ?>">
    </form>
    <?php endforeach; ?>
<?php endif; ?>

<?php
include 'includes/footer.php';
?>
