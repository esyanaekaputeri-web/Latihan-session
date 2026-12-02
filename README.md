# Latihan Pertemuan 8: Session dan Cookie

Jawaban latihan mata kuliah Pengembangan Aplikasi Web (PHP): session, cookie, keamanan, dan RBAC.

## Struktur

| Folder | Isi |
| --- | --- |
| `latihan2-session-dasar/` | Counter kunjungan, keranjang belanja, flash message |
| `rbac/` | Login database, role admin/editor/viewer, `auth.php`, versi OOP `Auth.php`, logout lengkap |
| `latihan3-cookie/` | Tema 30 hari, sapaan pengunjung, banner persetujuan |
| `latihan4-timeout/` | Idle timeout 2 menit dan fingerprint User-Agent |
| `latihan5-audit/` | Kode rentan (`vulnerable.php`) dan versi perbaikannya |
| `counter-login-cookie/` | Penghitung login dengan cookie dan versi database |

Latihan 1 (konsep session) dan penjelasan tiap latihan ada di dokumen jawaban.

## Cara menjalankan

1. Salin folder ini ke `htdocs` XAMPP, lalu jalankan Apache dan MySQL.
2. Import `rbac/database.sql` lewat phpMyAdmin.
3. Cek `rbac/koneksi.php` (default XAMPP: user `root`, password kosong).
4. Buka `rbac/seed.php` satu kali di browser, lalu hapus file itu.
5. Buka `rbac/login.php`.

Akun demo hasil seed (hanya untuk latihan lokal):

| Username | Password | Role |
| --- | --- | --- |
| admin | admin123 | admin |
| editor1 | editor123 | editor |
| viewer1 | viewer123 | viewer |

Folder `latihan4-timeout/` dan `latihan5-audit/` memakai `rbac/koneksi.php` dan tabel `users`, jadi folder `rbac/` harus ada.

## Catatan keamanan

- `secure` pada cookie diset `false` agar jalan di localhost. Ubah ke `true` jika memakai HTTPS.
- `latihan5-audit/vulnerable.php` sengaja rentan sebagai bahan audit. Jangan dipakai di aplikasi nyata.
- Jangan unggah kredensial database asli ke repository.
