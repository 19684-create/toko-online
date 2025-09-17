<?php
// File untuk menguji koneksi dan struktur tabel
include 'includes/koneksi.php';

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

echo "<h2>Koneksi database berhasil!</h2>";

// Periksa apakah tabel users ada
$result = mysqli_query($koneksi, "SHOW TABLES LIKE 'users'");
if (mysqli_num_rows($result) > 0) {
    echo "<p>Tabel 'users' ditemukan.</p>";
    
    // Tampilkan struktur tabel
    echo "<h3>Struktur tabel 'users':</h3>";
    $result = mysqli_query($koneksi, "DESCRIBE users");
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
    echo "<p>Tabel 'users' tidak ditemukan.</p>";
}

mysqli_close($koneksi);
?>