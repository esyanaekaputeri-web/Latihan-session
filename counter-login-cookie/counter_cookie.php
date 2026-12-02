<?php
$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // akun demo; pada aplikasi nyata cek ke database dengan password_verify()
    if (($_POST['username'] ?? '') === 'admin' && ($_POST['password'] ?? '') === '123') {
        $n = isset($_COOKIE['login_count']) ? (int)$_COOKIE['login_count'] + 1 : 1;
        setcookie('login_count', (string)$n, [
            'expires'  => time() + 30 * 24 * 3600,   // 30 hari
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        $pesan = "Anda sudah login sebanyak $n kali.";
    } else {
        $pesan = 'Login gagal';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Counter Login</title></head>
<body>
    <?php if ($pesan): ?><p><?= htmlspecialchars($pesan) ?></p><?php endif; ?>
    <form method="post">
        <input type="text" name="username" placeholder="Username"><br>
        <input type="password" name="password" placeholder="Password"><br>
        <button type="submit">Login</button>
    </form>
</body>
</html>
