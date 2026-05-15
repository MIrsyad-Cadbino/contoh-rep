-- ============================================
-- DATABASE: sig_futsal_ternate
-- Sistem Informasi Geografis Lapangan Futsal
-- Kota Ternate
-- ============================================

CREATE DATABASE IF NOT EXISTS sig_futsal_ternate
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE sig_futsal_ternate;

-- ============================================
-- TABEL: admin
-- Menyimpan data akun administrator
-- ============================================
CREATE TABLE admin (
  id_admin    INT AUTO_INCREMENT PRIMARY KEY,
  username    VARCHAR(50) NOT NULL UNIQUE,
  password    VARCHAR(255) NOT NULL,  -- disimpan dalam bentuk hash (MD5/bcrypt)
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- TABEL: kecamatan
-- Menyimpan daftar kecamatan di Kota Ternate
-- ============================================
CREATE TABLE kecamatan (
  id_kecamatan   INT AUTO_INCREMENT PRIMARY KEY,
  nama_kecamatan VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- ============================================
-- TABEL: lapangan_futsal
-- Menyimpan data lengkap lapangan futsal
-- ============================================
CREATE TABLE lapangan_futsal (
  id_lapangan  INT AUTO_INCREMENT PRIMARY KEY,
  id_kecamatan INT NOT NULL,
  nama_lapangan VARCHAR(150) NOT NULL,
  alamat        TEXT NOT NULL,
  latitude      DECIMAL(10, 8) NOT NULL,   -- koordinat latitude
  longitude     DECIMAL(11, 8) NOT NULL,   -- koordinat longitude
  harga_siang   INT NOT NULL DEFAULT 0,    -- harga per jam siang (Rp)
  harga_malam   INT NOT NULL DEFAULT 0,    -- harga per jam malam (Rp)
  jam_buka      TIME NOT NULL,
  jam_tutup     TIME NOT NULL,
  fasilitas     TEXT,                      -- daftar fasilitas (dipisah koma)
  kontak        VARCHAR(20),               -- nomor HP/WA
  foto          VARCHAR(255),              -- nama file foto
  created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_kecamatan) REFERENCES kecamatan(id_kecamatan)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- DATA: admin
-- Password: admin123 (MD5)
-- ============================================
INSERT INTO admin (username, password) VALUES
('admin', MD5('admin123'));

-- ============================================
-- DATA: kecamatan
-- 8 Kecamatan di Kota Ternate
-- ============================================
INSERT INTO kecamatan (nama_kecamatan) VALUES
('Ternate Selatan'),
('Ternate Utara'),
('Ternate Tengah'),
('Pulau Ternate'),
('Moti'),
('Batang Dua'),
('Hiri'),
('Pulau Tidore Kepulauan');

-- ============================================
-- DATA: lapangan_futsal (dummy data)
-- Koordinat berdasarkan area Kota Ternate
-- ============================================
INSERT INTO lapangan_futsal
  (id_kecamatan, nama_lapangan, alamat, latitude, longitude,
   harga_siang, harga_malam, jam_buka, jam_tutup,
   fasilitas, kontak, foto)
VALUES
(1, 'Futsal Arena Ternate',
   'Jl. Ahmad Yani No. 12, Kel. Kalumata, Ternate Selatan',
   0.77520000, 127.37450000,
   80000, 120000, '08:00:00', '23:00:00',
   'Parkir Luas, Toilet, Kantin, Ruang Ganti, WiFi',
   '081234567890', 'futsal_arena.jpg'),

(1, 'GOR Futsal Kalumata',
   'Jl. Raya Kalumata, Ternate Selatan',
   0.77310000, 127.37680000,
   70000, 110000, '07:00:00', '22:00:00',
   'Parkir, Toilet, Musholla, Kantin',
   '082345678901', 'gor_kalumata.jpg'),

(2, 'Futsal Star Ternate Utara',
   'Jl. Mangga Dua, Kel. Sangadji, Ternate Utara',
   0.80120000, 127.37200000,
   75000, 115000, '08:00:00', '23:00:00',
   'AC, Parkir, Toilet, Ruang Ganti, Kafe',
   '083456789012', 'futsal_star.jpg'),

(2, 'Lapangan Futsal Sangadji',
   'Jl. Sangadji Raya, Ternate Utara',
   0.80450000, 127.37350000,
   65000, 100000, '09:00:00', '22:00:00',
   'Parkir, Toilet, Kantin',
   '084567890123', 'futsal_sangadji.jpg'),

(3, 'Futsal Center Gamalama',
   'Jl. Pahlawan Revolusi, Kel. Gamalama, Ternate Tengah',
   0.78950000, 127.37820000,
   85000, 130000, '07:00:00', '24:00:00',
   'AC, Parkir Luas, Toilet, Musholla, Kantin, WiFi, Tribun',
   '085678901234', 'futsal_center.jpg'),

(3, 'GOR Mini Ternate Tengah',
   'Jl. Pasar Baru, Ternate Tengah',
   0.78720000, 127.37610000,
   70000, 110000, '08:00:00', '22:00:00',
   'Parkir, Toilet, Ruang Ganti',
   '086789012345', 'gor_mini.jpg'),

(1, 'Futsal King Bastiong',
   'Jl. Bastiong Karance, Ternate Selatan',
   0.77100000, 127.37250000,
   75000, 115000, '08:00:00', '23:00:00',
   'Parkir, Toilet, Kantin, WiFi',
   '087890123456', 'futsal_king.jpg'),

(2, 'Lapangan Sport Sasa',
   'Jl. Sasa, Ternate Utara',
   0.81200000, 127.37500000,
   60000, 95000, '09:00:00', '22:00:00',
   'Parkir, Toilet',
   '088901234567', 'futsal_sasa.jpg');
