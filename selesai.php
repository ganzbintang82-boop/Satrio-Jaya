<?php
session_start();

if(!isset($_SESSION['pesanan'])){
    header("Location: index.php");
    exit;
}

$pesanan = $_SESSION['pesanan'];
$total = $pesanan['total'];
$tanggal = $pesanan['tanggal'];
$nama = htmlspecialchars($pesanan['nama']);
$alamat = htmlspecialchars($pesanan['alamat']);
$telepon = htmlspecialchars($pesanan['telepon']);
$email = htmlspecialchars($pesanan['email']);
$cart = $pesanan['cart'];

// Hapus keranjang dan pesanan jika ingin agar bisa checkout baru
// session_destroy();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Struk Pesanan - Satrio Jaya Store</title>
<link rel="stylesheet" href="style.css">
<style>
body { font-family: Arial, sans-serif; background:#f9fafb; margin:0; padding:0; }
.struk-container { max-width:600px; margin:40px auto; background:white; padding:25px; border-radius:12px; box-shadow:0 10px 25px rgba(0,0,0,0.1); }
h2 { text-align:center; }
.struk-table { width:100%; border-collapse: collapse; margin-top:20px; }
.struk-table th, .struk-table td { border:1px solid #ddd; padding:10px; text-align:center; }
.struk-table th { background:#2563eb; color:white; }
.total-row td { font-weight:bold; background:#fbbf24; }
.info { margin-top:15px; }
.btn-print { margin-top:20px; display:block; width:100%; padding:12px; background:#2563eb; color:white; text-align:center; border:none; border-radius:12px; cursor:pointer; font-size:16px; }
.btn-print:hover { background:#1e40af; }
@media print {
    .btn-print { display:none; }
}
</style>
</head>
<body>

<div class="struk-container">
    <h2>🧾 Struk Pesanan</h2>
    <p><strong>Tanggal:</strong> <?= $tanggal ?></p>
    <p><strong>Nama:</strong> <?= $nama ?></p>
    <p><strong>Alamat:</strong> <?= $alamat ?></p>
    <p><strong>Telepon:</strong> <?= $telepon ?></p>
    <p><strong>Email:</strong> <?= $email ?></p>

    <table class="struk-table">
        <tr>
            <th>No</th>
            <th>Produk</th>
            <th>Qty</th>
            <th>Harga</th>
            <th>Subtotal</th>
        </tr>
        <?php
        $grandTotal = 0;
        foreach($cart as $i => $item):
            $subtotal = $item['price'] * $item['qty'];
            $grandTotal += $subtotal;
        ?>
        <tr>
            <td><?= $i+1 ?></td>
            <td><?= htmlspecialchars($item['name']) ?></td>
            <td><?= $item['qty'] ?></td>
            <td>Rp<?= number_format($item['price'],0,',','.') ?></td>
            <td>Rp<?= number_format($subtotal,0,',','.') ?></td>
        </tr>
        <?php endforeach; ?>
        <tr class="total-row">
            <td colspan="4">Total Bayar</td>
            <td>Rp<?= number_format($grandTotal,0,',','.') ?></td>
        </tr>
    </table>

    <button class="btn-print" onclick="window.print()">🖨️ Cetak / Simpan PDF</button>
</div>

</body>
</html>
