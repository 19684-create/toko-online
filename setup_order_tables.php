<?php
// File untuk memeriksa dan memperbaiki tabel pesanan
include 'includes/koneksi.php';

echo "<h2>Memeriksa tabel pesanan dan detail_pesanan...</h2>";

// Periksa apakah tabel pesanan ada
$result = mysqli_query($koneksi, "SHOW TABLES LIKE 'pesanan'");
if (mysqli_num_rows($result) > 0) {
    echo "<p>Tabel 'pesanan' sudah ada.</p>";
    
    // Tampilkan struktur tabel pesanan
    echo "<h3>Struktur tabel 'pesanan':</h3>";
    $result = mysqli_query($koneksi, "DESCRIBE pesanan");
    if ($result) {
        echo "<table border='1'>";
        echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $row['Field'] . "</td>";
            echo "<td>" . $row['Type'] . "</td>";
            echo "<td>" . $row['Null'] . "</td>";
            echo "<td>" . $row['Key'] . "</td>";
            echo "<td>" . $row['Default'] . "</td>";
            echo "<td>" . $row['Extra'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // Periksa apakah kolom-kolom yang diperlukan ada
    $requiredColumns = ['alamat_pengiriman', 'status_pesanan', 'tanggal_pesanan'];
    $existingColumns = [];
    $result = mysqli_query($koneksi, "DESCRIBE pesanan");
    while ($row = mysqli_fetch_assoc($result)) {
        $existingColumns[] = $row['Field'];
    }
    
    echo "<h3>Memperbaiki struktur tabel 'pesanan'...</h3>";
    foreach ($requiredColumns as $column) {
        if (!in_array($column, $existingColumns)) {
            $query = "";
            if ($column == 'alamat_pengiriman') {
                $query = "ALTER TABLE pesanan ADD COLUMN alamat_pengiriman TEXT";
            } elseif ($column == 'status_pesanan') {
                $query = "ALTER TABLE pesanan ADD COLUMN status_pesanan VARCHAR(50) DEFAULT 'Menunggu Pembayaran'";
            } elseif ($column == 'tanggal_pesanan') {
                $query = "ALTER TABLE pesanan ADD COLUMN tanggal_pesanan TIMESTAMP DEFAULT CURRENT_TIMESTAMP";
            }
            
            if (mysqli_query($koneksi, $query)) {
                echo "<p>Berhasil menambahkan kolom: $column</p>";
            } else {
                echo "<p>Gagal menambahkan kolom: $column - " . mysqli_error($koneksi) . "</p>";
            }
        }
    }
} else {
    echo "<p>Tabel 'pesanan' belum ada. Membuat tabel...</p>";
    
    // Buat tabel pesanan
    $create_pesanan = "CREATE TABLE pesanan (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        total_harga DECIMAL(10,2) NOT NULL,
        alamat_pengiriman TEXT,
        status_pesanan VARCHAR(50) DEFAULT 'Menunggu Pembayaran',
        tanggal_pesanan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id)
    )";
    
    if (mysqli_query($koneksi, $create_pesanan)) {
        echo "<p>Berhasil membuat tabel 'pesanan'.</p>";
    } else {
        echo "<p>Gagal membuat tabel 'pesanan': " . mysqli_error($koneksi) . "</p>";
    }
}

echo "<br>";

// Periksa apakah tabel detail_pesanan ada
$result = mysqli_query($koneksi, "SHOW TABLES LIKE 'detail_pesanan'");
if (mysqli_num_rows($result) > 0) {
    echo "<p>Tabel 'detail_pesanan' sudah ada.</p>";
    
    // Tampilkan struktur tabel detail_pesanan
    echo "<h3>Struktur tabel 'detail_pesanan':</h3>";
    $result = mysqli_query($koneksi, "DESCRIBE detail_pesanan");
    if ($result) {
        echo "<table border='1'>";
        echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $row['Field'] . "</td>";
            echo "<td>" . $row['Type'] . "</td>";
            echo "<td>" . $row['Null'] . "</td>";
            echo "<td>" . $row['Key'] . "</td>";
            echo "<td>" . $row['Default'] . "</td>";
            echo "<td>" . $row['Extra'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} else {
    echo "<p>Tabel 'detail_pesanan' belum ada. Membuat tabel...</p>";
    
    // Buat tabel detail_pesanan
    $create_detail = "CREATE TABLE detail_pesanan (
        id INT AUTO_INCREMENT PRIMARY KEY,
        pesanan_id INT NOT NULL,
        produk_id INT NOT NULL,
        jumlah INT NOT NULL,
        harga_saat_pesan DECIMAL(10,2) NOT NULL,
        FOREIGN KEY (pesanan_id) REFERENCES pesanan(id),
        FOREIGN KEY (produk_id) REFERENCES produk(id)
    )";
    
    if (mysqli_query($koneksi, $create_detail)) {
        echo "<p>Berhasil membuat tabel 'detail_pesanan'.</p>";
    } else {
        echo "<p>Gagal membuat tabel 'detail_pesanan': " . mysqli_error($koneksi) . "</p>";
    }
}

mysqli_close($koneksi);
?>