<?php
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => false,    // true jika HTTPS
    'httponly' => true,
    'samesite' => 'Lax',
]);
ini_set('session.use_strict_mode', 1);
ini_set('session.use_only_cookies', 1);
session_start();
require '../rbac/koneksi.php';   // tabel users dari folder rbac

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['user'] ?? '');
    $pass = $_POST['pass'] ?? '';

    $stmt = $pdo->prepare('SELECT username, password, role FROM users WHERE username = ?');
    $stmt->execute([$user]);
    $u = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($u && password_verify($pass, $u['password'])) {
        session_regenerate_id(true);          // anti session fixation
        $_SESSION['login'] = true;
        $_SESSION['user']  = $u['username'];
        $_SESSION['role']  = $u['role'];      // role di session, bukan cookie
        $_SESSION['last']  = time();          // untuk idle timeout
        header('Location: dashboard.php');
        exit();
    }
    echo 'Login gagal';
}

// output di-escape agar tidak terjadi XSS
echo 'Halo ' . htmlspecialchars($_GET['nama'] ?? '', ENT_QUOTES, 'UTF-8');
