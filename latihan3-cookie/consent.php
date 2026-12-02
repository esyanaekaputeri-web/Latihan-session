<?php
// Di-include di awal halaman, sebelum output apa pun.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['setuju'])) {
    setcookie('consent', '1', [
        'expires'  => time() + 365 * 24 * 3600,   // 1 tahun
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
    exit();
}
$tampilBanner = !isset($_COOKIE['consent']);
