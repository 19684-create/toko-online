<?php
include 'includes/koneksi.php';

$result = mysqli_query($koneksi, "SELECT id, nama_produk, harga FROM produk WHERE nama_produk = 'Naga Sari'");

if (mysqli_num_rows($result) > 1) {
    echo "Ada beberapa produk Naga Sari di database. Mohon sebutkan ID atau detail lain untuk menghapus yang spesifik:\n";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "ID: " . $row['id'] . ", Nama: " . $row['nama_produk'] . ", Harga: " . $row['harga'] . "\n";
    }
} elseif (mysqli_num_rows($result) == 1) {
    $produk = mysqli_fetch_assoc($result);
    $id_to_delete = $produk['id'];
    
    // Hapus file gambar terkait jika ada
    $query_gambar = mysqli_query($koneksi, "SELECT gambar FROM produk WHERE id = $id_to_delete");
    if ($data_gambar = mysqli_fetch_assoc($query_gambar)) {
        $file_gambar = 'asset/img/' . $data_gambar['gambar'];
        if (file_exists($file_gambar)) {
            // unlink($file_gambar); // Uncomment ini jika ingin menghapus file fisik
        }
    }

    mysqli_query($koneksi, "DELETE FROM produk WHERE id = $id_to_delete");
    echo "Satu produk Naga Sari (ID: " . $id_to_delete . ") berhasil dihapus.";
} else {
    echo "Produk Naga Sari tidak ditemukan di database.";
}

mysqli_close($koneksi);
?>
