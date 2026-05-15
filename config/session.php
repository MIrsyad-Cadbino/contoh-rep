<?php
// ============================================
// config/session.php
// Helper untuk manajemen sesi admin
// ============================================

// Mulai sesi PHP
session_start();

/**
 * Cek apakah admin sudah login
 * Jika belum, redirect ke halaman login
 */
function requireLogin() {
    if (!isset($_SESSION['admin_id'])) {
        header('Location: ../admin/login.php');
        exit;
    }
}

/**
 * Cek apakah admin sudah login (return boolean)
 */
function isLoggedIn() {
    return isset($_SESSION['admin_id']);
}

/**
 * Set sesi setelah login berhasil
 */
function setSession($admin) {
    $_SESSION['admin_id']       = $admin['id_admin'];
    $_SESSION['admin_username'] = $admin['username'];
}

/**
 * Hapus semua sesi (logout)
 */
function destroySession() {
    session_unset();
    session_destroy();
}
?>
