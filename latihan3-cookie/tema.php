<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['reset'])) {
        setcookie('tema', '', ['expires' => time() - 3600, 'path' => '/']);   // hapus cookie
    } elseif (in_array($_POST['tema'] ?? '', ['terang', 'gelap'], true)) {    // whitelist
        setcookie('tema', $_POST['tema'], [
            'expires'  => time() + 30 * 24 * 3600,   // 30 hari
            'path'     => '/',
            'secure'   => false,                     // true jika HTTPS
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
    header('Location: tema.php');
    exit();
}
require 'tema_baca.php';
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Pilih Tema</title></head>
<body style="background:<?= $bg ?>;color:<?= $fg ?>">
    <h2>Tema saat ini: <?= $tema ?></h2>
    <form method="post">
        <label><input type="radio" name="tema" value="terang" <?= $tema === 'terang' ? 'checked' : '' ?>> Terang</label>
        <label><input type="radio" name="tema" value="gelap"  <?= $tema === 'gelap'  ? 'checked' : '' ?>> Gelap</label>
        <button type="submit">Simpan</button>
        <button type="submit" name="reset" value="1">Reset</button>
    </form>
    <p><a href="halaman_lain.php" style="color:<?= $fg ?>">Ke halaman lain</a></p>
</body>
</html>
