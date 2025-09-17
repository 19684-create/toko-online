<?php
// File untuk memeriksa dan memperbaiki struktur tabel users
include 'includes/koneksi.php';

// Fungsi untuk memeriksa apakah kolom ada dalam tabel
function columnExists($koneksi, $table, $column) {
    $result = mysqli_query($koneksi, "SHOW COLUMNS FROM `$table` LIKE '$column'");
    return mysqli_num_rows($result) > 0;
}

echo "<h2>Memeriksa struktur tabel users...</h2>";

// Daftar kolom yang seharusnya ada
$requiredColumns = [
    'username' => "VARCHAR(50)",
    'nama_lengkap' => "VARCHAR(100)",
    'email' => "VARCHAR(100)",
    'password' => "VARCHAR(255)",
    'alamat' => "TEXT",
    'no_telepon' => "VARCHAR(20)",
    'created_at' => "TIMESTAMP"
];

echo "<h3>Kolom yang diperlukan:</h3>";
echo "<ul>";
foreach ($requiredColumns as $column => $type) {
    $exists = columnExists($koneksi, 'users', $column);
    $status = $exists ? "ADA" : "TIDAK ADA";
    echo "<li>$column ($type) - <strong>$status</strong></li>";
}
echo "</ul>";

echo "<h3>Memperbaiki struktur tabel...</h3>";

// Tambahkan kolom yang belum ada
foreach ($requiredColumns as $column => $type) {
    if (!columnExists($koneksi, 'users', $column)) {
        $query = "";
        if ($column == 'username') {
            $query = "ALTER TABLE users ADD COLUMN `$column` $type UNIQUE";
        } elseif ($column == 'created_at') {
            $query = "ALTER TABLE users ADD COLUMN `$column` $type DEFAULT CURRENT_TIMESTAMP";
        } else {
            $query = "ALTER TABLE users ADD COLUMN `$column` $type";
        }
        
        if (mysqli_query($koneksi, $query)) {
            echo "<p>Berhasil menambahkan kolom: $column</p>";
        } else {
            echo "<p>Gagal menambahkan kolom: $column - " . mysqli_error($koneksi) . "</p>";
        }
    }
}

echo "<h3>Struktur tabel users setelah perbaikan:</h3>";
$result = mysqli_query($koneksi, "DESCRIBE users");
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

mysqli_close($koneksi);
?>