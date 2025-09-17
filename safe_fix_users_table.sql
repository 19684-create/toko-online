-- Perintah untuk memeriksa struktur tabel users
DESCRIBE users;

-- Perintah untuk menambahkan kolom satu per satu (tanpa IF NOT EXISTS untuk kompatibilitas)
-- Kita akan menambahkannya secara bertahap

-- 1. Tambahkan username setelah id
ALTER TABLE users ADD COLUMN username VARCHAR(50) UNIQUE;

-- 2. Tambahkan nama_lengkap
ALTER TABLE users ADD COLUMN nama_lengkap VARCHAR(100);

-- 3. Tambahkan alamat
ALTER TABLE users ADD COLUMN alamat TEXT;

-- 4. Tambahkan no_telepon
ALTER TABLE users ADD COLUMN no_telepon VARCHAR(20);

-- 5. Tambahkan created_at
ALTER TABLE users ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP;