<?php
require 'auth.php';
wajibLogin();
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Beranda</title></head>
<body>
    <h1>Beranda (timeout 2 menit)</h1>
    <p>Halo, <?= htmlspecialchars($_SESSION['user']) ?>. Diamkan halaman ini lebih dari 2 menit, lalu muat ulang.</p>
    <a href="logout.php">Logout</a>
</body>
</html>
