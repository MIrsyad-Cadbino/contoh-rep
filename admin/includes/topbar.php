<!-- ============================================
     admin/includes/topbar.php
     Topbar panel admin
============================================ -->
<header class="topbar">
  <button class="topbar-toggle" onclick="document.querySelector('.sidebar').classList.toggle('open')">
    <i class="fas fa-bars"></i>
  </button>
  <div class="topbar-title">Panel Administrator</div>
  <div class="topbar-user">
    <i class="fas fa-user-circle"></i>
    <span><?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin') ?></span>
  </div>
</header>
