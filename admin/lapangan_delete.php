<?php
// ============================================
// admin/lapangan_delete.php
// Hapus data lapangan futsal berdasarkan ID
// ============================================

require_once '../config/session.php';
require_once '../config/database.php';

requireLogin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    // Ambil nama foto sebelum dihapus (agar file foto ikut dihapus)
    $result = mysqli_query($conn, "SELECT foto FROM lapangan_futsal WHERE id_lapangan=$id LIMIT 1");
    $row    = mysqli_fetch_assoc($result);

    if ($row) {
        // Hapus file foto dari folder uploads jika ada
        if (!empty($row['foto'])) {
            $foto_path = '../uploads/' . $row['foto'];
            if (file_exists($foto_path)) {
                unlink($foto_path);
            }
        }
        // Hapus record dari database
        mysqli_query($conn, "DELETE FROM lapangan_futsal WHERE id_lapangan=$id");
    }
}

// Redirect kembali ke dashboard
header('Location: dashboard.php?msg=deleted');
exit;
?>
