<?php
// Dipakai bersama oleh semua halaman yang mengikuti tema.
$tema = (($_COOKIE['tema'] ?? 'terang') === 'gelap') ? 'gelap' : 'terang';
$bg   = $tema === 'gelap' ? '#1e1e2e' : '#ffffff';
$fg   = $tema === 'gelap' ? '#f0f0f0' : '#111111';
