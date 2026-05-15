<?php
// ============================================
// admin/dashboard.php
// Halaman utama dashboard admin
// Menampilkan statistik dan daftar lapangan
// ============================================

require_once '../config/session.php';
require_once '../config/database.php';

requireLogin(); // Redirect ke login jika belum login

// Hitung total lapangan
$totalLapangan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM lapangan_futsal"))['total'];
// Hitung total kecamatan yang punya lapangan
$totalKec      = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT id_kecamatan) as total FROM lapangan_futsal"))['total'];
// Harga rata-rata malam
$avgHarga      = mysqli_fetch_assoc(mysqli_query($conn, "SELECT AVG(harga_malam) as avg FROM lapangan_futsal"))['avg'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard Admin — SIG Futsal Ternate</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="../assets/css/admin.css" />
</head>
<body>

<?php include 'includes/sidebar.php'; ?>

<div class="admin-main">
  <?php include 'includes/topbar.php'; ?>

  <div class="page-content">
    <div class="page-header">
      <h1 class="page-title">Dashboard</h1>
      <p class="page-subtitle">Selamat datang, <strong><?= htmlspecialchars($_SESSION['admin_username']) ?></strong>! Berikut ringkasan data sistem.</p>
    </div>

    <!-- Stat Cards -->
    <div class="stats-grid">
      <div class="stat-card green">
        <div class="stat-icon"><i class="fas fa-futbol"></i></div>
        <div class="stat-body">
          <div class="stat-num"><?= $totalLapangan ?></div>
          <div class="stat-label">Total Lapangan</div>
        </div>
      </div>
      <div class="stat-card blue">
        <div class="stat-icon"><i class="fas fa-map-marker-alt"></i></div>
        <div class="stat-body">
          <div class="stat-num"><?= $totalKec ?></div>
          <div class="stat-label">Kecamatan Tercakup</div>
        </div>
      </div>
      <div class="stat-card orange">
        <div class="stat-icon"><i class="fas fa-moon"></i></div>
        <div class="stat-body">
          <div class="stat-num">Rp <?= number_format($avgHarga, 0, ',', '.') ?></div>
          <div class="stat-label">Rata-rata Harga Malam</div>
        </div>
      </div>
    </div>

    <!-- Tombol Tambah -->
    <div style="display:flex;justify-content:flex-end;margin-bottom:1rem;">
      <a href="lapangan_form.php" class="btn-primary">
        <i class="fas fa-plus"></i> Tambah Lapangan Baru
      </a>
    </div>

    <!-- Tabel Lapangan -->
    <div class="card">
      <div class="card-header">
        <h2 class="card-title"><i class="fas fa-list"></i> Daftar Lapangan Futsal</h2>
      </div>
      <div class="table-wrapper">
        <table class="data-table">
          <thead>
            <tr>
              <th>#</th>
              <th>Nama Lapangan</th>
              <th>Kecamatan</th>
              <th>Harga Siang</th>
              <th>Harga Malam</th>
              <th>Jam Buka</th>
              <th>Kontak</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            // Query semua lapangan dengan join kecamatan
            $sql = "SELECT lf.*, k.nama_kecamatan
                    FROM lapangan_futsal lf
                    JOIN kecamatan k ON lf.id_kecamatan = k.id_kecamatan
                    ORDER BY lf.nama_lapangan ASC";
            $result = mysqli_query($conn, $sql);
            $no = 1;
            while ($row = mysqli_fetch_assoc($result)):
            ?>
            <tr>
              <td><?= $no++ ?></td>
              <td>
                <div style="font-weight:700;"><?= htmlspecialchars($row['nama_lapangan']) ?></div>
                <div style="font-size:.75rem;color:var(--gray-400);margin-top:.15rem;">
                  <?= htmlspecialchars(substr($row['alamat'], 0, 50)) ?>...
                </div>
              </td>
              <td><span class="badge-kec"><?= htmlspecialchars($row['nama_kecamatan']) ?></span></td>
              <td>Rp <?= number_format($row['harga_siang'], 0, ',', '.') ?></td>
              <td>Rp <?= number_format($row['harga_malam'], 0, ',', '.') ?></td>
              <td><?= substr($row['jam_buka'],0,5) ?> – <?= substr($row['jam_tutup'],0,5) ?></td>
              <td><?= htmlspecialchars($row['kontak'] ?: '-') ?></td>
              <td>
                <div class="action-btns">
                  <a href="lapangan_form.php?id=<?= $row['id_lapangan'] ?>" class="btn-edit" title="Edit">
                    <i class="fas fa-edit"></i>
                  </a>
                  <a href="lapangan_delete.php?id=<?= $row['id_lapangan'] ?>"
                     class="btn-delete"
                     title="Hapus"
                     onclick="return confirm('Yakin hapus lapangan ini?')">
                    <i class="fas fa-trash"></i>
                  </a>
                </div>
              </td>
            </tr>
            <?php endwhile; ?>
            <?php if ($no === 1): ?>
            <tr><td colspan="8" style="text-align:center;padding:2rem;color:var(--gray-400);">Belum ada data lapangan.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div><!-- /page-content -->
</div><!-- /admin-main -->

</body>
</html>
