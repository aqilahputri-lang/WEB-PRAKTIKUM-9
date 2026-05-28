<?php
/*
============================================================
  CONFIG.PHP — Koneksi database + helper functions
============================================================
*/

// ─── Konfigurasi Database ────────────────────────────────
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'mata');

// ─── Koneksi MySQLi ──────────────────────────────────────
$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($mysqli->connect_errno) {
    die("Koneksi database gagal: " . $mysqli->connect_error);
}
$mysqli->set_charset('utf8mb4');

// ─── Start Session ───────────────────────────────────────
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => false,
        'httponly'  => true,
        'samesite'  => 'Strict'
    ]);
    session_start();
}

// ─── Helper: Escape HTML ─────────────────────────────────
function e($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

// ─── Helper: Flash Message ───────────────────────────────
function set_flash($message, $type = 'success') {
    $_SESSION['flash_msg']  = $message;
    $_SESSION['flash_type'] = $type;
}

function get_flash() {
    if (isset($_SESSION['flash_msg'])) {
        $msg  = $_SESSION['flash_msg'];
        $type = $_SESSION['flash_type'];
        unset($_SESSION['flash_msg'], $_SESSION['flash_type']);
        return ['msg' => $msg, 'type' => $type];
    }
    return null;
}

// ─── Helper: CSRF Token ──────────────────────────────────
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

function verify_csrf($token) {
    if (empty($_SESSION['csrf_token'])) return false;
    return hash_equals($_SESSION['csrf_token'], $token);
}

// ─── Helper: Proteksi Halaman ────────────────────────────
function require_login() {
    if (empty($_SESSION['logged_in'])) {
        header('Location: login.php');
        exit;
    }
}

// ✅ PERBAIKAN: Redirect ke rio.php (bukan dashboard.php)
function redirect_if_logged_in() {
    if (!empty($_SESSION['logged_in'])) {
        header('Location: rio.php');  // ← INI YANG DIUBAH
        exit;
    }
}
?>