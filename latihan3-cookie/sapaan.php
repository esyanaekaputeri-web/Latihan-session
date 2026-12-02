<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = mb_substr(trim($_POST['nama'] ?? ''), 0, 50);
    if ($nama !== '') {
        setcookie('nama', $nama, [
            'expires'  => time() + 30 * 24 * 3600,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
    header('Location: sapaan.php');
    exit();
}
$nama = $_COOKIE['nama'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Sapaan</title></head>
<body>
<?php if ($nama !== ''): ?>
    <h2>Selamat datang kembali, <?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?></h2>
<?php else: ?>
    <form method="post">
        <input type="text" name="nama" placeholder="Nama Anda" maxlength="50" required>
        <button type="submit">Simpan</button>
    </form>
<?php endif; ?>
</body>
</html>
