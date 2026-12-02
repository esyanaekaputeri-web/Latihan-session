<?php
// Contoh pemakaian class Auth (ganti require 'auth.php' dan wajibRole()).
require 'Auth.php';
Auth::wajibRole(['admin']);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Admin (OOP)</title></head>
<body>
    <h1>Halaman Admin (class Auth)</h1>
    <p>Halo, <?= htmlspecialchars($_SESSION['user']) ?></p>
    <a href="beranda.php">Beranda</a> | <a href="logout.php">Logout</a>
</body>
</html>
