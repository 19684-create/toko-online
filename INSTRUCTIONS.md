# Instruksi Perbaikan Sistem Login dengan Username

## Langkah-langkah yang telah dilakukan:
1. Memodifikasi register.php untuk meminta username saat registrasi
2. Memodifikasi login.php untuk menggunakan username daripada email
3. Memperbarui desain.txt untuk mencerminkan perubahan struktur tabel

## Langkah-langkah untuk menyelesaikan perbaikan:

### 1. Periksa struktur tabel saat ini
- Akses file `test_database.php` melalui browser untuk melihat struktur tabel users saat ini

### 2. Perbaiki struktur tabel users
Berdasarkan hasil pemeriksaan, beberapa field masih belum ada:
- `alamat` (TEXT)
- `no_telepon` (VARCHAR)
- `created_at` (TIMESTAMP)

Jalankan perintah SQL berikut di phpMyAdmin atau tool database MySQL Anda:

```sql
-- Tambahkan kolom alamat (jika belum ada)
ALTER TABLE users ADD COLUMN alamat TEXT;

-- Tambahkan kolom no_telepon (jika belum ada)
ALTER TABLE users ADD COLUMN no_telepon VARCHAR(20);

-- Tambahkan kolom created_at (jika belum ada)
ALTER TABLE users ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP;
```

Alternatif:
- Jalankan file `fix_users_table.php` melalui browser untuk memperbaiki struktur tabel secara otomatis
- Atau jalankan file `add_missing_fields.sql` yang berisi perintah SQL di atas

### 3. Perbaiki tabel pesanan dan detail_pesanan
Error terbaru menunjukkan bahwa kolom `alamat_pengiriman` tidak ada di tabel `pesanan`. Untuk memperbaiki ini:

- Jalankan file `setup_order_tables.php` melalui browser untuk memeriksa dan memperbaiki tabel pesanan
- Atau jalankan perintah berikut di phpMyAdmin:

```sql
-- Perbarui struktur tabel pesanan
ALTER TABLE pesanan ADD COLUMN alamat_pengiriman TEXT;
ALTER TABLE pesanan ADD COLUMN status_pesanan VARCHAR(50) DEFAULT 'Menunggu Pembayaran';
ALTER TABLE pesanan ADD COLUMN tanggal_pesanan TIMESTAMP DEFAULT CURRENT_TIMESTAMP;
```

Alternatif (jika tabel rusak parah):
```sql
-- Hapus dan buat ulang tabel pesanan
DROP TABLE IF EXISTS detail_pesanan;
DROP TABLE IF EXISTS pesanan;

-- Buat tabel pesanan
CREATE TABLE pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_harga DECIMAL(10,2) NOT NULL,
    alamat_pengiriman TEXT,
    status_pesanan VARCHAR(50) DEFAULT 'Menunggu Pembayaran',
    tanggal_pesanan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Buat tabel detail_pesanan
CREATE TABLE detail_pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pesanan_id INT NOT NULL,
    produk_id INT NOT NULL,
    jumlah INT NOT NULL,
    harga_saat_pesan DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (pesanan_id) REFERENCES pesanan(id),
    FOREIGN KEY (produk_id) REFERENCES produk(id)
);
```

### 4. Uji sistem
- Akses halaman register.php dan coba mendaftar dengan username baru
- Akses halaman login.php dan coba login dengan username yang telah didaftarkan
- Tambahkan produk ke keranjang dan coba checkout

### 5. Penanganan error
Jika terjadi error saat menjalankan perintah ALTER TABLE karena kolom sudah ada, abaikan error tersebut dan lanjutkan ke kolom berikutnya.