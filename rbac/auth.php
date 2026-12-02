<?php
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

const IDLE_LIMIT = 900;   // 15 menit tidak aktif

function wajibLogin(): void {
    if (empty($_SESSION['login'])) {
        header('Location: login.php');
        exit();
    }
    if (isset($_SESSION['last']) && time() - $_SESSION['last'] > IDLE_LIMIT) {
        session_unset();
        session_destroy();
        header('Location: login.php?expired=1');
        exit();
    }
    $_SESSION['last'] = time();
}

function wajibRole(array $boleh): void {
    wajibLogin();
    if (!in_array($_SESSION['role'], $boleh, true)) {
        http_response_code(403);
        exit('403 - Akses ditolak');
    }
}
