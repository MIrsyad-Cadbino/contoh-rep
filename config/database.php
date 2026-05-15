<?php
// ============================================
// config/database.php
// Konfigurasi koneksi ke database MySQL
// ============================================

define('DB_HOST', 'localhost');      // Host database (biasanya localhost di XAMPP)
define('DB_USER', 'root');           // Username MySQL (default XAMPP: root)
define('DB_PASS', '');               // Password MySQL (default XAMPP: kosong)
define('DB_NAME', 'sig_futsal_ternate'); // Nama database

// Buat koneksi menggunakan MySQLi
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Cek apakah koneksi berhasil
if (!$conn) {
    // Hentikan eksekusi dan tampilkan pesan error
    die(json_encode([
        'status' => 'error',
        'message' => 'Koneksi database gagal: ' . mysqli_connect_error()
    ]));
}

// Set charset ke UTF-8 agar karakter Indonesia tampil benar
mysqli_set_charset($conn, 'utf8mb4');
?>
