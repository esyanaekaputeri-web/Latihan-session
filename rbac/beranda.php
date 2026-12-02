<?php
require 'auth.php';
wajibRole(['admin', 'editor', 'viewer']);
$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Beranda</title></head>
<body>
    <h1>Beranda</h1>
    <p>Selamat datang, <?= htmlspecialchars($_SESSION['user']) ?> (<?= htmlspecialchars($role) ?>)</p>
    <?php if (in_array($role, ['admin', 'editor'], true)): ?><a href="editor.php">Editor</a><?php endif; ?>
    <?php if ($role === 'admin'): ?> | <a href="admin.php">Admin</a><?php endif; ?>
    | <a href="logout.php">Logout</a>
</body>
</html>
