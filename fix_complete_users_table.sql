-- Memperbaiki struktur tabel users secara keseluruhan
-- Menambahkan field-field yang mungkin hilang

-- Menambahkan field username setelah id (jika belum ada)
ALTER TABLE users ADD COLUMN IF NOT EXISTS username VARCHAR(50) UNIQUE AFTER id;

-- Menambahkan field nama_lengkap setelah username (jika belum ada)
ALTER TABLE users ADD COLUMN IF NOT EXISTS nama_lengkap VARCHAR(100) AFTER username;

-- Menambahkan field email (jika belum ada)
ALTER TABLE users ADD COLUMN IF NOT EXISTS email VARCHAR(100) UNIQUE AFTER nama_lengkap;

-- Menambahkan field password (jika belum ada)
ALTER TABLE users ADD COLUMN IF NOT EXISTS password VARCHAR(255) AFTER email;

-- Menambahkan field alamat (jika belum ada)
ALTER TABLE users ADD COLUMN IF NOT EXISTS alamat TEXT AFTER password;

-- Menambahkan field no_telepon (jika belum ada)
ALTER TABLE users ADD COLUMN IF NOT EXISTS no_telepon VARCHAR(20) AFTER alamat;

-- Menambahkan field created_at (jika belum ada)
ALTER TABLE users ADD COLUMN IF NOT EXISTS created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER no_telepon;