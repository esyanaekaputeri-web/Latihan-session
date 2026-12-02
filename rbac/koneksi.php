<?php
// Pengaturan XAMPP default. Ubah sesuai lingkungan Anda.
$pdo = new PDO(
    'mysql:host=localhost;dbname=latihan_session;charset=utf8mb4',
    'root',
    '',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);
