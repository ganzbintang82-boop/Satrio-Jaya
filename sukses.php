<?php
session_start();
$pesanan = $_SESSION['pesanan'] ?? null;
if (!$pesanan) {
    header("Location: index.php");
    exit;
}
session_destroy(); // hapus session setelah struk tampil
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pesanan Selesai</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar-modern">
    <div class="nav-left"><span class="logo">Satrio Jaya Store</span></div>
</nav>

<div class="form-box" style="margin: 40px auto; max-width: 600px;">
    <h2>🎉 Terima Kasih, <?= htmlspecialchars($pesanan['nama']) ?>!</h2>
    <p>Pesanan Anda telah berhasil diproses.</p>
    <h3>Struk Pesanan</h3>

    <table class="cart-table">
        <tr>
            <th>No</th>
            <th>Produk</th>
            <th>Qty</th>
            <th>Harga</th>
            <th>Subtotal</th>
        </tr>
        <?php foreach ($pesanan['items'] as $i => $item):
            $subtotal = $item['price'] * $item['qty'];
        ?>
        <tr>
            <td><?= $i+1 ?></td>
            <td><?= htmlspecialchars($item['name']) ?></td>
            <td><?= $item['qty'] ?></td>
            <td>Rp<?= number_format($item['price'],0,',','.') ?></td>
            <td>Rp<?= number_format($subtotal,0,',','.') ?></td>
        </tr>
        <?php endforeach; ?>
        <tr>
            <th colspan="4">Total Bayar</th>
            <th>Rp<?= number_format($pesanan['total'],0,',','.') ?></th>
        </tr>
    </table>

    <h3>Data Pemesan</h3>
    <p><strong>Nama:</strong> <?= htmlspecialchars($pesanan['nama']) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($pesanan['email']) ?></p>
    <p><strong>Alamat:</strong> <?= htmlspecialchars($pesanan['alamat']) ?></p>
    <p><strong>Tanggal Pemesanan:</strong> <?= htmlspecialchars($pesanan['tanggal']) ?></p>

    <a href="index.php" class="btn checkout" style="margin-top:20px;">Kembali ke Toko</a>
</div>

<footer class="footer">
    <p>© <?= date("Y") ?> Universitas Dia Nuswantoro • Author: Galih Satrio Gandhi</p>
</footer>

</body>
</html>
