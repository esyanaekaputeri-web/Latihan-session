<?php
// Versi auth.php untuk Latihan 4: idle timeout 2 menit + fingerprint User-Agent.
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => false,   // ubah true jika memakai HTTPS
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    ini_set('session.use_strict_mode', 1);
    ini_set('session.use_only_cookies', 1);
    session_start();
}

const IDLE_LIMIT = 120;   // 2 menit tidak aktif

function fingerprint(): string {
    return hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? '');
}

function logoutPaksa(string $query): void {
    session_unset();
    session_destroy();
    header('Location: login.php?' . $query);
    exit();
}

function wajibLogin(): void {
    if (empty($_SESSION['login'])) {
        header('Location: login.php');
        exit();
    }
    // idle timeout
    if (isset($_SESSION['last']) && time() - $_SESSION['last'] > IDLE_LIMIT) {
        logoutPaksa('expired=1');
    }
    // fingerprint sederhana (lihat catatan kelemahan di dokumen)
    if (!isset($_SESSION['fp']) || !hash_equals($_SESSION['fp'], fingerprint())) {
        logoutPaksa('fp=1');
    }
    $_SESSION['last'] = time();   // diperbarui setiap request
}
