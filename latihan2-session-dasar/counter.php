<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset'])) {
    unset($_SESSION['kunjungan']);
    header('Location: counter.php');
    exit();
}

$_SESSION['kunjungan'] = ($_SESSION['kunjungan'] ?? 0) + 1;
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Counter</title></head>
<body>
    <p>Anda mengunjungi halaman ini <?= (int)$_SESSION['kunjungan'] ?> kali.</p>
    <form method="post">
        <button name="reset" value="1">Reset</button>
    </form>
</body>
</html>
