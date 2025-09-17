<?php
include 'includes/header.php';

// 1. Wajib Login
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_message'] = "Anda harus login untuk melanjutkan ke checkout.";
    header('Location: login.php');
    exit();
}

// 2. Keranjang Tidak Boleh Kosong
$keranjang = $_SESSION['cart'] ?? [];
if (empty($keranjang)) {
    header('Location: index.php');
    exit();
}

// Ambil data user yang login
$user_id = $_SESSION['user_id'];
$user_result = mysqli_query($koneksi, "SELECT * FROM users WHERE id = $user_id");
$user = mysqli_fetch_assoc($user_result);

// Ambil detail produk & hitung total
$produk_di_keranjang = [];
$total_harga = 0;
$ids = array_keys($keranjang);
$ids_string = implode(',', $ids);
$sql_produk = "SELECT * FROM produk WHERE id IN ($ids_string)";
$result_produk = mysqli_query($koneksi, $sql_produk);
while ($row = mysqli_fetch_assoc($result_produk)) {
    $produk_di_keranjang[$row['id']] = $row;
}

// Proses pembuatan pesanan saat form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    mysqli_begin_transaction($koneksi);
    try {
        $alamat_pengiriman = $user['alamat']; // Bisa juga diambil dari form jika alamat bisa diubah
        $status_pesanan = 'Menunggu Pembayaran';

        // 1. Insert ke tabel `pesanan`
        $sql_pesanan = "INSERT INTO pesanan (user_id, total_harga, alamat_pengiriman, status_pesanan) VALUES (?, ?, ?, ?)";
        $stmt_pesanan = mysqli_prepare($koneksi, $sql_pesanan);
        
        if (!$stmt_pesanan) {
            throw new Exception("Gagal mempersiapkan statement pesanan: " . mysqli_error($koneksi));
        }
        
        // Hitung ulang total harga di server untuk keamanan
        $final_total = 0;
        foreach ($keranjang as $id => $item) {
            $final_total += $produk_di_keranjang[$id]['harga'] * $item['jumlah'];
        }
        
        // Debug: Tampilkan nilai variabel
        error_log("user_id: " . $user_id);
        error_log("final_total: " . $final_total);
        error_log("alamat_pengiriman: " . $alamat_pengiriman);
        error_log("status_pesanan: " . $status_pesanan);
        
        mysqli_stmt_bind_param($stmt_pesanan, "idss", $user_id, $final_total, $alamat_pengiriman, $status_pesanan);
        
        if (!mysqli_stmt_execute($stmt_pesanan)) {
            throw new Exception("Gagal menyimpan pesanan: " . mysqli_stmt_error($stmt_pesanan));
        }
        
        $pesanan_id = mysqli_insert_id($koneksi);

        // 2. Insert ke tabel `detail_pesanan`
        $sql_detail = "INSERT INTO detail_pesanan (pesanan_id, produk_id, jumlah, harga_saat_pesan) VALUES (?, ?, ?, ?)";
        $stmt_detail = mysqli_prepare($koneksi, $sql_detail);
        
        if (!$stmt_detail) {
            throw new Exception("Gagal mempersiapkan statement detail pesanan: " . mysqli_error($koneksi));
        }
        
        foreach ($keranjang as $id => $item) {
            $harga_saat_pesan = $produk_di_keranjang[$id]['harga'];
            mysqli_stmt_bind_param($stmt_detail, "iiid", $pesanan_id, $id, $item['jumlah'], $harga_saat_pesan);
            
            if (!mysqli_stmt_execute($stmt_detail)) {
                throw new Exception("Gagal menyimpan detail pesanan: " . mysqli_stmt_error($stmt_detail));
            }
        }

        // Commit transaksi
        mysqli_commit($koneksi);

        // Kosongkan keranjang dan redirect ke halaman sukses
        unset($_SESSION['cart']);
        header('Location: pesanan_sukses.php');
        exit();

    } catch (Exception $e) {
        mysqli_rollback($koneksi);
        $error = "Gagal membuat pesanan: " . $e->getMessage();
    }
}

?>

<h2 class="pb-2 border-bottom mb-4">Checkout</h2>

<?php if (isset($error)): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<form method="POST" action="checkout.php">
    <div class="row">
        <!-- Kolom Kiri: Detail Pengiriman -->
        <div class="col-md-7">
            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <h4>Detail Pengiriman</h4>
                </div>
                <div class="card-body">
                    <p><strong>Nama Penerima:</strong><br><?php echo htmlspecialchars($user['nama_lengkap']); ?></p>
                    <p><strong>Email:</strong><br><?php echo htmlspecialchars($user['email']); ?></p>
                    <p><strong>No. Telepon:</strong><br><?php echo htmlspecialchars($user['no_telepon']); ?></p>
                    <p><strong>Alamat Pengiriman:</strong><br><?php echo nl2br(htmlspecialchars($user['alamat'])); ?></p>
                    <div class="alert alert-info small">Pastikan detail di atas sudah benar. Pesanan akan dikirim ke alamat yang tertera.</div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Ringkasan Pesanan -->
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h4>Ringkasan Pesanan</h4>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <?php foreach ($keranjang as $id => $item): 
                            $produk = $produk_di_keranjang[$id];
                            $subtotal = $produk['harga'] * $item['jumlah'];
                            $total_harga += $subtotal;
                        ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <?php echo htmlspecialchars($produk['nama_produk']); ?>
                            <span class="badge bg-secondary rounded-pill">x <?php echo $item['jumlah']; ?></span>
                            <span>Rp <?php echo number_format($subtotal); ?></span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-between h5">
                        <span>Total Pembayaran</span>
                        <strong>Rp <?php echo number_format($total_harga); ?></strong>
                    </div>
                    <div class="d-grid mt-3">
                        <button type="submit" class="btn btn-primary btn-lg">Buat Pesanan Sekarang</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<?php
include 'includes/footer.php';
?>
