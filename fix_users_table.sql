-- Menambahkan field nama_lengkap jika belum ada
ALTER TABLE users ADD COLUMN nama_lengkap VARCHAR(100) AFTER username;

-- Memodifikasi field username agar tidak null
ALTER TABLE users MODIFY COLUMN username VARCHAR(50) UNIQUE NOT NULL;