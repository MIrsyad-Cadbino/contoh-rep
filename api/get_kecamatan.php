<?php
// ============================================
// api/get_kecamatan.php
// API endpoint: ambil daftar kecamatan
// Digunakan untuk dropdown filter
// ============================================

header('Content-Type: application/json');
require_once '../config/database.php';

$sql    = "SELECT id_kecamatan, nama_kecamatan FROM kecamatan ORDER BY nama_kecamatan ASC";
$result = mysqli_query($conn, $sql);

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode(['status' => 'success', 'data' => $data]);
mysqli_close($conn);
?>
