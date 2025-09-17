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

// Proses Hapus Produk
if ($action == 'hapus' && $id > 0) {
    // Ambil nama file gambar untuk dihapus dari folder
    $query_gambar = mysqli_query($koneksi, "SELECT gambar FROM produk WHERE id = $id");
    if ($data_gambar = mysqli_fetch_assoc($query_gambar)) {
        $file_gambar = '../asset/img/' . $data_gambar['gambar'];
        if (file_exists($file_gambar)) {
            unlink($file_gambar); // Hapus file gambar
        }
    }
    // Hapus data dari database
    mysqli_query($koneksi, "DELETE FROM produk WHERE id = $id");
    header("Location: kelola_produk.php");
    exit();
}

// Proses Tambah atau Edit Produk
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_produk = $_POST['id_produk'] ?? 0;
    $nama_produk = mysqli_real_escape_string($koneksi, $_POST['nama_produk']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $harga = (int)$_POST['harga'];
    $stok = (int)$_POST['stok'];
    $gambar_lama = $_POST['gambar_lama'] ?? '';
    $gambar_nama = $_FILES['gambar']['name'];

    if (!empty($gambar_nama)) {
        $target_dir = "../asset/img/";
        $target_file = $target_dir . basename($gambar_nama);
        move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file);
    } else {
        $gambar_nama = $gambar_lama;
    }

    if ($id_produk > 0) { // Update
        $sql = "UPDATE produk SET nama_produk='$nama_produk', deskripsi='$deskripsi', harga=$harga, stok=$stok, gambar='$gambar_nama' WHERE id=$id_produk";
    } else { // Insert
        $sql = "INSERT INTO produk (nama_produk, deskripsi, harga, stok, gambar) VALUES ('$nama_produk', '$deskripsi', $harga, $stok, '$gambar_nama')";
    }

    mysqli_query($koneksi, $sql);
    header("Location: kelola_produk.php");
    exit();
}

// Include header admin
ob_start(); // Mulai output buffering
include 'admin_header.php';
$header = ob_get_clean(); // Simpan header ke variabel

// Include footer admin
ob_start();
include 'admin_footer.php';
$footer = ob_get_clean(); // Simpan footer ke variabel

echo $header;

switch ($action) {
    case 'tambah':
    case 'edit':
        $produk = ['id' => '', 'nama_produk' => '', 'deskripsi' => '', 'harga' => '', 'stok' => '', 'gambar' => ''];
        $form_title = "Tambah Produk Baru";
        if ($action == 'edit' && $id > 0) {
            $result = mysqli_query($koneksi, "SELECT * FROM produk WHERE id = $id");
            $produk = mysqli_fetch_assoc($result);
            $form_title = "Edit Produk";
        }
?>
        <h3><?php echo $form_title; ?></h3>
        <hr>
        <form method="POST" action="kelola_produk.php" enctype="multipart/form-data">
            <input type="hidden" name="id_produk" value="<?php echo $produk['id']; ?>">
            <input type="hidden" name="gambar_lama" value="<?php echo $produk['gambar']; ?>">
            <div class="mb-3">
                <label for="nama_produk" class="form-label">Nama Produk</label>
                <input type="text" class="form-control" id="nama_produk" name="nama_produk" value="<?php echo htmlspecialchars($produk['nama_produk']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" required><?php echo htmlspecialchars($produk['deskripsi']); ?></textarea>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="harga" class="form-label">Harga (Rp)</label>
                    <input type="number" class="form-control" id="harga" name="harga" value="<?php echo $produk['harga']; ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="stok" class="form-label">Stok</label>
                    <input type="number" class="form-control" id="stok" name="stok" value="<?php echo $produk['stok']; ?>" required>
                </div>
            </div>
            <div class="mb-3">
                <label for="gambar" class="form-label">Gambar Produk</label>
                <input class="form-control" type="file" id="gambar" name="gambar">
                <?php if ($produk['gambar']): ?>
                    <small class="form-text text-muted">Gambar saat ini: <?php echo $produk['gambar']; ?></small><br>
                    <img src="../asset/img/<?php echo $produk['gambar']; ?>" width="100" class="mt-2">
                <?php endif; ?>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Produk</button>
            <a href="kelola_produk.php" class="btn btn-secondary">Batal</a>
        </form>
<?php
        break;

    default: // View
?>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Daftar Produk</h3>
            <a href="kelola_produk.php?action=tambah" class="btn btn-primary">+ Tambah Produk Baru</a>
        </div>
        <hr>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Gambar</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY id DESC");
                if (mysqli_num_rows($result) > 0) {
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . $no++ . "</td>";
                        echo "<td><img src='../asset/img/" . htmlspecialchars($row['gambar']) . "' width='100'></td>";
                        echo "<td>" . htmlspecialchars($row['nama_produk']) . "</td>";
                        echo "<td>Rp " . number_format($row['harga']) . "</td>";
                        echo "<td>" . $row['stok'] . "</td>";
                        echo '<td>
                                <a href="kelola_produk.php?action=edit&id=' . $row['id'] . '" class="btn btn-warning btn-sm">Edit</a>
                                <a href="kelola_produk.php?action=hapus&id=' . $row['id'] . '" class="btn btn-danger btn-sm" onclick="return confirm(\'Yakin ingin menghapus produk ini?\')">Hapus</a>
                              </td>';
                        echo "</tr>";
                    }
                } else {
                    echo '<tr><td colspan="6" class="text-center">Belum ada produk.</td></tr>';
                }
                ?>
            </tbody>
        </table>
<?php
        break;
}

echo $footer;
?>