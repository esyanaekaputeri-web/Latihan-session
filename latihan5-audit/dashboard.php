<?php
session_start();

if (empty($_SESSION['login'])) {
    header('Location: perbaikan.php');
    exit();
}
echo 'Dashboard. Halo, ' . htmlspecialchars($_SESSION['user'], ENT_QUOTES, 'UTF-8');
