<?php
require 'auth.php';
wajibRole(['editor', 'admin']);   // kebijakan: admin boleh membuka editor
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Editor</title></head>
<body>
    <h1>Halaman Editor</h1>
    <p>Halo, <?= htmlspecialchars($_SESSION['user']) ?></p>
    <a href="beranda.php">Beranda</a> | <a href="logout.php">Logout</a>
</body>
</html>
