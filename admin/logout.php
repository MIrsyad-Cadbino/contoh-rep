<?php
// ============================================
// admin/logout.php
// Hapus sesi dan redirect ke halaman login
// ============================================

require_once '../config/session.php';

destroySession();
header('Location: login.php?msg=logout');
exit;
?>
