-- Perintah untuk menambahkan field-field yang hilang di tabel users

-- Tambahkan field alamat (jika belum ada)
ALTER TABLE users ADD COLUMN alamat TEXT;

-- Tambahkan field no_telepon (jika belum ada)
ALTER TABLE users ADD COLUMN no_telepon VARCHAR(20);

-- Tambahkan field created_at (jika belum ada)
ALTER TABLE users ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP;