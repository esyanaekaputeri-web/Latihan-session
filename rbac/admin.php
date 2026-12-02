<?php
require 'auth.php';
wajibRole(['admin']);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Admin</title></head>
<body>
    <h1>Halaman Admin</h1>
    <p>Halo, <?= htmlspecialchars($_SESSION['user']) ?> (<?= htmlspecialchars($_SESSION['role']) ?>)</p>
    <a href="beranda.php">Beranda</a> | <a href="logout.php">Logout</a>
</body>
</html>
