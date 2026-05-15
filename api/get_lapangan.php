<?php
// ============================================
// api/get_lapangan.php
// API endpoint: ambil data lapangan futsal
// Digunakan oleh Leaflet.js untuk marker peta
// ============================================

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once '../config/database.php';

// Ambil parameter pencarian (opsional)
$search    = isset($_GET['search'])    ? mysqli_real_escape_string($conn, trim($_GET['search'])) : '';
$kecamatan = isset($_GET['kecamatan']) ? (int)$_GET['kecamatan'] : 0;

// Query utama dengan JOIN ke tabel kecamatan
$sql = "SELECT
    lf.id_lapangan,
    lf.nama_lapangan,
    lf.alamat,
    lf.latitude,
    lf.longitude,
    lf.harga_siang,
    lf.harga_malam,
    lf.jam_buka,
    lf.jam_tutup,
    lf.fasilitas,
    lf.kontak,
    lf.foto,
    k.nama_kecamatan
FROM lapangan_futsal lf
JOIN kecamatan k ON lf.id_kecamatan = k.id_kecamatan
WHERE 1=1";

// Filter berdasarkan nama lapangan (pencarian)
if (!empty($search)) {
    $sql .= " AND lf.nama_lapangan LIKE '%$search%'";
}

// Filter berdasarkan kecamatan
if ($kecamatan > 0) {
    $sql .= " AND lf.id_kecamatan = $kecamatan";
}

$sql .= " ORDER BY lf.nama_lapangan ASC";

$result = mysqli_query($conn, $sql);

// Siapkan array hasil
$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    // Format harga ke format Rupiah
    $row['harga_siang_fmt'] = 'Rp ' . number_format($row['harga_siang'], 0, ',', '.');
    $row['harga_malam_fmt'] = 'Rp ' . number_format($row['harga_malam'], 0, ',', '.');
    // Format jam
    $row['jam_buka']  = substr($row['jam_buka'], 0, 5);
    $row['jam_tutup'] = substr($row['jam_tutup'], 0, 5);
    // Path foto
    $row['foto_url'] = !empty($row['foto'])
        ? '../uploads/' . $row['foto']
        : '../assets/img/no-photo.jpg';
    $data[] = $row;
}

// Kembalikan sebagai JSON
echo json_encode([
    'status' => 'success',
    'total'  => count($data),
    'data'   => $data
]);

mysqli_close($conn);
?>
