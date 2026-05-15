<!-- ============================================
     admin/includes/sidebar.php
     Sidebar navigasi panel admin
============================================ -->
<?php
// Tentukan halaman aktif
$current = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar">
  <div class="sidebar-logo">
    <i class="fas fa-futbol"></i>
    <span>SIG Futsal</span>
  </div>

  <nav class="sidebar-nav">
    <div class="nav-section-label">Menu Utama</div>

    <a href="dashboard.php" class="sidebar-link <?= $current === 'dashboard.php' ? 'active' : '' ?>">
      <i class="fas fa-tachometer-alt"></i>
      <span>Dashboard</span>
    </a>

    <a href="lapangan_form.php" class="sidebar-link <?= $current === 'lapangan_form.php' ? 'active' : '' ?>">
      <i class="fas fa-plus-circle"></i>
      <span>Tambah Lapangan</span>
    </a>

    <div class="nav-section-label" style="margin-top:1rem;">Lainnya</div>

    <a href="../index.php" class="sidebar-link" target="_blank">
      <i class="fas fa-map"></i>
      <span>Lihat Peta</span>
    </a>

    <a href="logout.php" class="sidebar-link logout">
      <i class="fas fa-sign-out-alt"></i>
      <span>Logout</span>
    </a>
  </nav>
</aside>
