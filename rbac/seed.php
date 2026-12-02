<?php
// Jalankan sekali lewat browser, lalu HAPUS file ini.
// Password demo hanya untuk latihan lokal.
require 'koneksi.php';

$data = [
    ['admin',   'admin123',  'admin'],
    ['editor1', 'editor123', 'editor'],
    ['viewer1', 'viewer123', 'viewer'],
];

$stmt = $pdo->prepare('INSERT INTO users (username, password, role) VALUES (?, ?, ?)');
foreach ($data as [$u, $p, $r]) {
    $stmt->execute([$u, password_hash($p, PASSWORD_DEFAULT), $r]);
}
echo 'Seed selesai. Hapus seed.php.';
