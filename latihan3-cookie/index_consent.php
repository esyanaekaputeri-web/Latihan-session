<?php
require 'consent.php';
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Banner Persetujuan</title></head>
<body>
    <h1>Halaman contoh</h1>
    <?php if ($tampilBanner): ?>
        <div style="position:fixed;bottom:0;left:0;right:0;background:#222;color:#fff;padding:12px">
            Situs ini memakai cookie untuk menyimpan preferensi Anda.
            <form method="post" style="display:inline">
                <button name="setuju" value="1">Setuju</button>
            </form>
        </div>
    <?php endif; ?>
</body>
</html>
