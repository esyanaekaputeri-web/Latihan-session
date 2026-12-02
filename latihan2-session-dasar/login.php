<?php
// Flash message: pesan error tampil sekali saja
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = $_POST['username'] ?? '';
    $p = $_POST['password'] ?? '';

    // akun demo; pada aplikasi nyata cek ke database (lihat folder rbac)
    if ($u === 'admin' && $p === '123') {
        session_regenerate_id(true);
        $_SESSION['login'] = true;
        $_SESSION['user']  = $u;
        header('Location: dashboard.php');
        exit();
    }

    $_SESSION['flash'] = 'Username atau password salah.';
    header('Location: login.php');   // pola Post/Redirect/Get
    exit();
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);          // hapus setelah dibaca
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Login</title></head>
<body>
    <?php if ($flash): ?>
        <p style="color:red"><?= htmlspecialchars($flash) ?></p>
    <?php endif; ?>
    <form method="post">
        <input type="text" name="username" placeholder="Username"><br>
        <input type="password" name="password" placeholder="Password"><br>
        <button type="submit">Login</button>
    </form>
</body>
</html>
