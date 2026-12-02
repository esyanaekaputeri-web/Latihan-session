<?php
require 'auth.php';
require '../rbac/koneksi.php';   // memakai database dari folder rbac

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([$_POST['username'] ?? '']);
    $u = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['login'] = true;
        $_SESSION['user']  = $u['username'];
        $_SESSION['role']  = $u['role'];
        $_SESSION['last']  = time();
        $_SESSION['fp']    = fingerprint();   // simpan hash User-Agent
        header('Location: beranda.php');
        exit();
    }
    $error = 'Login gagal';
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Login</title></head>
<body>
    <?php if (isset($_GET['expired'])): ?>
        <p style="color:orange">Sesi Anda berakhir.</p>
    <?php endif; ?>
    <?php if (isset($_GET['fp'])): ?>
        <p style="color:orange">Sesi tidak valid (browser berbeda). Silakan login ulang.</p>
    <?php endif; ?>
    <?php if ($error): ?><p style="color:red"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <form method="post">
        <input type="text" name="username" placeholder="Username"><br>
        <input type="password" name="password" placeholder="Password"><br>
        <button type="submit">Login</button>
    </form>
</body>
</html>
