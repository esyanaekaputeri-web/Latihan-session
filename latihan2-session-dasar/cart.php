<?php
session_start();

$produk = [
    1 => ['nama' => 'Buku Tulis', 'harga' => 15000],
    2 => ['nama' => 'Pulpen',     'harga' => 5000],
    3 => ['nama' => 'Tas Ransel', 'harga' => 150000],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    if (isset($_POST['tambah']) && isset($produk[$id])) {
        $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
    }
    if (isset($_POST['hapus'])) {
        unset($_SESSION['cart'][$id]);
    }
    header('Location: cart.php');
    exit();
}

$cart  = $_SESSION['cart'] ?? [];
$total = 0;
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Keranjang</title></head>
<body>
    <h2>Produk</h2>
    <?php foreach ($produk as $id => $p): ?>
        <form method="post">
            <?= htmlspecialchars($p['nama']) ?> - Rp <?= number_format($p['harga'], 0, ',', '.') ?>
            <input type="hidden" name="id" value="<?= $id ?>">
            <button name="tambah" value="1">Tambah</button>
        </form>
    <?php endforeach; ?>

    <h2>Isi Keranjang</h2>
    <?php if (!$cart): ?>
        <p>Keranjang kosong.</p>
    <?php else: ?>
        <table border="1" cellpadding="6">
            <tr><th>Produk</th><th>Jumlah</th><th>Subtotal</th><th></th></tr>
            <?php foreach ($cart as $id => $qty):
                $sub = $produk[$id]['harga'] * $qty;
                $total += $sub; ?>
                <tr>
                    <td><?= htmlspecialchars($produk[$id]['nama']) ?></td>
                    <td><?= $qty ?></td>
                    <td>Rp <?= number_format($sub, 0, ',', '.') ?></td>
                    <td>
                        <form method="post">
                            <input type="hidden" name="id" value="<?= $id ?>">
                            <button name="hapus" value="1">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <tr><td colspan="2"><b>Total</b></td><td colspan="2"><b>Rp <?= number_format($total, 0, ',', '.') ?></b></td></tr>
        </table>
    <?php endif; ?>
</body>
</html>
