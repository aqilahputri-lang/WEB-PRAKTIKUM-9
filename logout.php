<?php
/*
============================================================
  LOGOUT.PHP — Hapus session & redirect ke beranda
============================================================
*/
require_once 'config.php';

// Hancurkan semua data session
$_SESSION = [];

// Hapus cookie session jika ada
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'] ?? false,
        $params['httponly'] ?? true
    );
}

// Hancurkan session di server
session_destroy();

// Flash message logout
set_flash('Anda telah berhasil logout.', 'success');

// ✅ PERBAIKAN: Redirect ke rio.php (bukan login.php)
header('Location: rio.php');  // ← INI YANG DIUBAH
exit;
?>