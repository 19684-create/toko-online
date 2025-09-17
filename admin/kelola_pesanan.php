<?php
session_start();
include '../includes/koneksi.php';

// Proteksi halaman
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$action = $_GET['action'] ?? 'view';
$id = $_GET['id'] ?? 0;

// Proses Update Status Pesanan
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $pesanan_id = (int)$_POST['pesanan_id'];
    $new_status = mysqli_real_escape_string($koneksi, $_POST['status_pesanan']);

    $sql = "UPDATE pesanan SET status_pesanan = ? WHERE id = ?";
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, "si", $new_status, $pesanan_id);
    mysqli_stmt_execute($stmt);
    header("Location: kelola_pesanan.php");
    exit();
}

// Proses Hapus Pesanan
if ($action == 'hapus' && $id > 0) {
    mysqli_begin_transaction($koneksi);
    try {
        // Hapus detail pesanan terlebih dahulu
        $sql_detail = "DELETE FROM detail_pesanan WHERE pesanan_id = ?";
        $stmt_detail = mysqli_prepare($koneksi, $sql_detail);
        mysqli_stmt_bind_param($stmt_detail, "i", $id);
        mysqli_stmt_execute($stmt_detail);

        // Hapus pesanan
        $sql_pesanan = "DELETE FROM pesanan WHERE id = ?";
        $stmt_pesanan = mysqli_prepare($koneksi, $sql_pesanan);
        mysqli_stmt_bind_param($stmt_pesanan, "i", $id);
        mysqli_stmt_execute($stmt_pesanan);

        mysqli_commit($koneksi);
        header("Location: kelola_pesanan.php");
        exit();
    } catch (Exception $e) {
        mysqli_rollback($koneksi);
        // Handle error
    }
}

include 'admin_header.php';
?>

<div class="row">
    <div class="col-md-12">
        <h2>Kelola Pesanan</h2>
        <hr>

        <?php if ($action == 'detail' && $id > 0): 
            $pesanan_result = mysqli_query($koneksi, "SELECT p.*, u.nama_lengkap, u.email FROM pesanan p JOIN users u ON p.user_id = u.id WHERE p.id = $id");
            $pesanan = mysqli_fetch_assoc($pesanan_result);
            
            $detail_result = mysqli_query($koneksi, "SELECT dp.*, pr.nama_produk FROM detail_pesanan dp JOIN produk pr ON dp.produk_id = pr.id WHERE dp.pesanan_id = $id");
        ?>
            <h3>Detail Pesanan #<?php echo $pesanan['id']; ?></h3>
            <div class="card mb-4">
                <div class="card-body">
                    <p><strong>Pelanggan:</strong> <?php echo htmlspecialchars($pesanan['nama_lengkap']); ?> (<?php echo htmlspecialchars($pesanan['email']); ?>)</p>
                    <p><strong>Tanggal Pesanan:</strong> <?php echo $pesanan['tanggal_pesanan']; ?></p>
                    <p><strong>Alamat Pengiriman:</strong> <?php echo nl2br(htmlspecialchars($pesanan['alamat_pengiriman'])); ?></p>
                    <p><strong>Total Harga:</strong> Rp <?php echo number_format($pesanan['total_harga']); ?></p>
                    <p><strong>Status:</strong> 
                        <?php
                            $status_class = '';
                            switch ($pesanan['status_pesanan']) {
                                case 'Menunggu Pembayaran': $status_class = 'bg-warning text-dark'; break;
                                case 'Diproses': $status_class = 'bg-info'; break;
                                case 'Dikirim': $status_class = 'bg-primary'; break;
                                case 'Selesai': $status_class = 'bg-success'; break;
                                case 'Dibatalkan': $status_class = 'bg-danger'; break;
                                default: $status_class = 'bg-secondary'; break;
                            }
                        ?>
                        <span class="badge <?php echo $status_class; ?>"><?php echo htmlspecialchars($pesanan['status_pesanan']); ?></span>
                    </p>

                    <h5>Produk Dipesan:</h5>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Jumlah</th>
                                <th>Harga Satuan</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($detail = mysqli_fetch_assoc($detail_result)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($detail['nama_produk']); ?></td>
                                <td><?php echo $detail['jumlah']; ?></td>
                                <td>Rp <?php echo number_format($detail['harga_saat_pesan']); ?></td>
                                <td>Rp <?php echo number_format($detail['jumlah'] * $detail['harga_saat_pesan']); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                    <a href="kelola_pesanan.php" class="btn btn-secondary">Kembali ke Daftar Pesanan</a>
                </div>
            </div>

        <?php else: // Tampilan Daftar Pesanan ?>
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Email Pelanggan</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql_pesanan = "SELECT p.*, u.nama_lengkap, u.email FROM pesanan p JOIN users u ON p.user_id = u.id ORDER BY p.tanggal_pesanan DESC";
                    $result_pesanan = mysqli_query($koneksi, $sql_pesanan);

                    if (mysqli_num_rows($result_pesanan) > 0) {
                        while ($pesanan = mysqli_fetch_assoc($result_pesanan)) {
                            echo "<tr>";
                            echo "<td>" . $pesanan['id'] . "</td>";
                            echo "<td>" . htmlspecialchars($pesanan['nama_lengkap']) . "</td>";
                            echo "<td>" . htmlspecialchars($pesanan['email']) . "</td>";
                            echo "<td>Rp " . number_format($pesanan['total_harga']) . "</td>";
                            
                            $status_class = '';
                            switch ($pesanan['status_pesanan']) {
                                case 'Menunggu Pembayaran': $status_class = 'bg-warning text-dark'; break;
                                case 'Diproses': $status_class = 'bg-info'; break;
                                case 'Dikirim': $status_class = 'bg-primary'; break;
                                case 'Selesai': $status_class = 'bg-success'; break;
                                case 'Dibatalkan': $status_class = 'bg-danger'; break;
                                default: $status_class = 'bg-secondary'; break;
                            }
                            echo '<td><span class="badge ' . $status_class . '">' . htmlspecialchars($pesanan['status_pesanan']) . '</span></td>';

                            echo "<td>" . $pesanan['tanggal_pesanan'] . "</td>";
                            echo '<td>
                                    <a href="kelola_pesanan.php?action=detail&id=' . $pesanan['id'] . '" class="btn btn-info btn-sm me-1">Detail</a>
                                    <a href="kelola_pesanan.php?action=hapus&id=' . $pesanan['id'] . '" class="btn btn-danger btn-sm" onclick="return confirm(\'Yakin ingin menghapus pesanan ini?\')">Hapus</a>
                                  </td>';
                            echo "</tr>";
                        }
                    } else {
                        echo '<tr><td colspan="7" class="text-center">Belum ada pesanan masuk.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        <?php endif; ?>

    </div>
</div>

<?php
include 'admin_footer.php';
?>
