-- Periksa struktur tabel pesanan
DESCRIBE pesanan;

-- Tambahkan kolom alamat_pengiriman jika belum ada
ALTER TABLE pesanan ADD COLUMN alamat_pengiriman TEXT;

-- Tambahkan kolom status_pesanan jika belum ada
ALTER TABLE pesanan ADD COLUMN status_pesanan VARCHAR(50) DEFAULT 'Menunggu Pembayaran';

-- Tambahkan kolom tanggal_pesanan jika belum ada
ALTER TABLE pesanan ADD COLUMN tanggal_pesanan TIMESTAMP DEFAULT CURRENT_TIMESTAMP;