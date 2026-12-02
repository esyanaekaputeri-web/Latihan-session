# Latihan 1: Konsep Session

## Dasar: temukan cookie session

Langkah: buka situs berbasis PHP (atau halaman localhost yang memanggil `session_start()`), tekan F12, pilih Application > Cookies.

Contoh bentuk hasil pencatatan (isi dengan hasil pengamatan sendiri dari DevTools):

| Kolom | Contoh isi |
| --- | --- |
| Nama cookie | `PHPSESSID` |
| Value | string acak 26 sampai 32 karakter, mis. `k3p9v0u2q8f1m7d4h6s5a0b1c2` |
| Expires | Session (hilang saat browser ditutup) |
| HttpOnly / Secure | HttpOnly dicentang jika sudah diset; Secure hanya jika situs HTTPS |

## Menengah: klasifikasi data

| Data | Penyimpanan terbaik | Alasan |
| --- | --- | --- |
| Tema gelap | Cookie | Preferensi tidak sensitif, perlu bertahan antar kunjungan (mis. 30 hari). |
| Isi keranjang | Session (tamu), database (setelah login) | Berubah-ubah dan milik satu pengguna. Session cukup untuk tamu, database agar tidak hilang setelah login. |
| Password | Database (hasil `password_hash()`) | Tidak boleh di cookie atau session. Disimpan sebagai hash, bukan plaintext. |
| Jumlah kunjungan | Cookie untuk hitungan kasar, database untuk akurat | Session hilang saat browser ditutup, dan cookie bisa diubah pengguna. |
| Role user | Session (diisi dari database saat login) | Dicek di server pada setiap halaman. Di cookie, role bisa diubah menjadi admin oleh pengguna. |

## Tantangan: mengapa keranjang tamu sering hilang saat browser ditutup, tetapi tetap ada setelah login?

1. Tamu belum punya akun, jadi isi keranjang hanya tersimpan di `$_SESSION['cart']` di server. Server mengenali tamu lewat cookie `PHPSESSID`.
2. Cookie `PHPSESSID` biasanya berupa session cookie (`lifetime` 0). Saat browser ditutup, cookie itu dihapus browser. Pada kunjungan berikutnya browser tidak mengirim ID lagi, server membuat session baru yang kosong, dan keranjang lama tidak terhubung ke siapa pun.
3. Setelah login, server tahu identitas pengguna. Isi keranjang dapat disalin dari session ke tabel database yang terkait `user_id`. Data di database tidak bergantung pada cookie session, jadi tetap ada walaupun browser ditutup dan dibuka lagi.
4. Sebagian situs juga menyimpan keranjang tamu di persistent cookie (dengan Expires) agar bisa dipulihkan. Cookie itu terbatas 4 KB dan bisa diubah pengguna, jadi harga tidak boleh dipercaya dari cookie.
