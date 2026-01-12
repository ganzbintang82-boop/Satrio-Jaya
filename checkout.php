<?php
session_start();

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit;
}

// Total belanja
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['qty'];
}

// Tanggal pemesanan
$tanggal = date("d M Y, H:i");

// Proses checkout
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['submit_order'])) {
    // Ambil data user jika sudah login
    if(isset($_SESSION['user'])) {
        $nama = $_SESSION['user']['nama'];
        $email = $_SESSION['user']['email'];
        $telepon = $_SESSION['user']['telepon'] ?? '';
        $alamat = $_SESSION['user']['alamat'];
    } else {
        // Ambil data dari form
        $nama = $_POST['nama'];
        $email = $_POST['email'];
        $telepon = $_POST['telepon'];
        $alamat = $_POST['alamat'];
    }

    // Simpan data pesanan
    $_SESSION['pesanan'] = [
        'nama' => $nama,
        'email' => $email,
        'telepon' => $telepon,
        'alamat' => $alamat,
        'total' => $total,
        'cart' => $_SESSION['cart'],
        'tanggal' => $tanggal
    ];

    // Hapus keranjang
    $_SESSION['cart'] = [];

    header("Location: selesai.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Checkout - Satrio Jaya Store</title>
<link rel="stylesheet" href="style.css">
<style>
.checkout-container {
    max-width: 900px;
    margin: 40px auto;
    padding: 20px;
}

h2 {
    text-align: center;
    margin-bottom: 10px;
    font-size: 28px;
}

.order-date {
    text-align: center;
    margin-bottom: 25px;
    font-style: italic;
    color: #374151;
}

.checkout-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    margin-bottom: 30px;
}
.checkout-table th, .checkout-table td {
    padding: 14px;
    text-align: center;
}
.checkout-table th {
    background: #2563eb;
    color: white;
    font-weight: 600;
}
.checkout-table tr:nth-child(even) {
    background: #f3f4f6;
}

.checkout-form {
    display: flex;
    flex-direction: column;
    gap: 15px;
    background: #f9fafb;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
}

.checkout-form label {
    font-weight: bold;
}

.checkout-form input, .checkout-form textarea {
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #ccc;
    width: 100%;
    font-size: 14px;
}

.checkout-form textarea {
    resize: vertical;
}

.btn-submit, .btn-cancel {
    padding: 12px 20px;
    border: none;
    border-radius: 12px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
    margin-top: 10px;
}

.btn-submit {
    background: #2563eb;
    color: white;
}
.btn-submit:hover {
    background: #1e40af;
}

.btn-cancel {
    background: #ef4444;
    color: white;
}
.btn-cancel:hover {
    background: #b91c1c;
}

.total-row th {
    background: #fbbf24;
    color: #111;
}

@media (max-width:768px){
    .checkout-table th, .checkout-table td {
        font-size: 14px;
        padding: 10px;
    }
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar-modern">
    <div class="nav-left"><span class="logo">Satrio Jaya Store</span></div>
    <div class="nav-center">
        <a href="index.php">Home</a>
        <a href="index.php#laptop">Produk</a>
        <a href="about.php">About</a>
        <a href="checkout.php">Checkout</a>
    </div>
    <div class="nav-right">
        <?php if(isset($_SESSION['user'])): ?>
            <span style="color:white;">Halo, <?= htmlspecialchars($_SESSION['user']['nama']) ?></span>
        <?php else: ?>
            <a href="login.php" class="icon">👤</a>
        <?php endif; ?>
        <a href="cart.php" class="icon">🛒</a>
        <a href="checkout.php" class="btn-order">Order Online</a>
    </div>
</nav>

<div class="checkout-container">
    <h2>📝 Checkout</h2>
    <p class="order-date">Tanggal Pesanan: <strong><?= $tanggal ?></strong></p>

    <!-- Ringkasan belanja -->
    <table class="checkout-table">
        <tr>
            <th>No</th>
            <th>Produk</th>
            <th>Qty</th>
            <th>Harga</th>
            <th>Subtotal</th>
        </tr>
        <?php foreach($_SESSION['cart'] as $i => $c):
            $subtotal = $c['price'] * $c['qty'];
        ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= htmlspecialchars($c['name']) ?></td>
            <td><?= $c['qty'] ?></td>
            <td>Rp<?= number_format($c['price'],0,',','.') ?></td>
            <td>Rp<?= number_format($subtotal,0,',','.') ?></td>
        </tr>
        <?php endforeach; ?>
        <tr class="total-row">
            <th colspan="4">Total Bayar</th>
            <th>Rp<?= number_format($total,0,',','.') ?></th>
        </tr>
    </table>

    <!-- Form data pemesan -->
    <form class="checkout-form" method="POST">
        <?php if(!isset($_SESSION['user'])): ?>
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>

            <label for="telepon">Telepon</label>
            <input type="text" id="telepon" name="telepon" required>

            <label for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat" rows="3" required></textarea>
        <?php else: ?>
            <p>Pesanan akan menggunakan data Anda: <strong><?= htmlspecialchars($_SESSION['user']['nama']) ?></strong></p>
        <?php endif; ?>

        <div style="display:flex; gap:10px;">
            <button type="submit" name="submit_order" class="btn-submit">✅ Pesan Sekarang</button>
            <a href="cart.php" class="btn-cancel">❌ Batal</a>
        </div>
    </form>
</div>

<footer class="footer">
    <p>© <?= date("Y") ?> Universitas Dia Nuswantoro • Author: Galih Satrio Gandhi</p>
</footer>

</body>
</html>
