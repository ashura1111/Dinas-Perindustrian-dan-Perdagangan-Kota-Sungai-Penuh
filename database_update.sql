-- Script SQL untuk menambahkan kolom status ke tabel pengguna
-- Jalankan query ini di database media_promosi

-- Tambah kolom status jika belum ada
ALTER TABLE pengguna 
ADD COLUMN IF NOT EXISTS status ENUM('active', 'pending', 'rejected') NOT NULL DEFAULT 'active';

-- Update status untuk pengguna yang sudah ada
-- Admin tetap active, pelaku_ikm yang sudah ada juga tetap active (karena sudah terdaftar sebelumnya)
UPDATE pengguna SET status = 'active' WHERE status IS NULL OR status = '';

-- Pastikan semua admin memiliki status active
UPDATE pengguna SET status = 'active' WHERE role = 'admin';

-- Buat admin default jika belum ada
INSERT IGNORE INTO pengguna (nama, alamat, telpon, username, password, role, status) 
VALUES ('Administrator', 'Alamat Admin', '081234567890', 'admin', 'admin123', 'admin', 'active');

-- Tampilkan data admin untuk verifikasi
SELECT id_pengguna, nama, username, password, role, status FROM pengguna WHERE role = 'admin';
