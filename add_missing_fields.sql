-- Tambahkan kolom alamat (jika belum ada)
ALTER TABLE users ADD COLUMN alamat TEXT;

-- Tambahkan kolom no_telepon (jika belum ada)
ALTER TABLE users ADD COLUMN no_telepon VARCHAR(20);

-- Tambahkan kolom created_at (jika belum ada)
ALTER TABLE users ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP;