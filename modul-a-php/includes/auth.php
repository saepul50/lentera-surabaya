<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Detect base path dynamically
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$appRoot = '';
if (preg_match('#^(.*?/modul-a-php)#', $scriptName, $m)) {
    $appRoot = $m[1];
}
if (!defined('APP_BASE')) {
    define('APP_BASE', $appRoot);
}

if (!function_exists('baseUrl')) {
    function baseUrl($path = '') {
        return APP_BASE . '/' . ltrim($path, '/');
    }
}

function requireLogin() {
    if (!isset($_SESSION['user'])) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        header('Location: ' . baseUrl('auth/login.php'));
        exit;
    }
}

function requireRole($allowedRoles) {
    requireLogin();
    if (is_string($allowedRoles)) {
        $allowedRoles = [$allowedRoles];
    }
    $role = $_SESSION['user']['role'] ?? '';
    if (!in_array($role, $allowedRoles)) {
        http_response_code(403);
        echo "<h1 style='text-align:center;margin-top:50px;'>403 - Akses Ditolak</h1>";
        echo "<p style='text-align:center;'>Anda tidak memiliki izin untuk mengakses halaman ini.</p>";
        echo "<p style='text-align:center;'><a href='" . baseUrl() . "'>Kembali ke Beranda</a></p>";
        exit;
    }
}

function currentUser() {
    return $_SESSION['user'] ?? null;
}

