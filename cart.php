<?php
session_start();
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name  = $_POST['name'];
    $price = (int)$_POST['price'];
    $qty   = (int)$_POST['qty'];

    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['name'] === $name) {
            $item['qty'] += $qty;
            $found = true;
            break;
        }
    }
    if (!$found) $_SESSION['cart'][] = ['name'=>$name,'price'=>$price,'qty'=>$qty];
}

if (isset($_GET['plus']) && isset($_SESSION['cart'][$_GET['plus']])) {
    $_SESSION['cart'][$_GET['plus']]['qty']++;
}
if (isset($_GET['minus']) && isset($_SESSION['cart'][$_GET['minus']])) {
    $_SESSION['cart'][$_GET['minus']]['qty']--;
    if ($_SESSION['cart'][$_GET['minus']]['qty'] <= 0) unset($_SESSION['cart'][$_GET['minus']]);
}
if (isset($_GET['remove']) && isset($_SESSION['cart'][$_GET['remove']])) {
    unset($_SESSION['cart'][$_GET['remove']]);
}

$_SESSION['cart'] = array_values($_SESSION['cart']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Keranjang Belanja - Satrio Jaya Store</title>
<link rel="stylesheet" href="style.css">
<style>
/* Container */
.cart-container {
    max-width: 900px;
    margin: 40px auto;
    padding: 20px;
}

/* Tabel modern */
.cart-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}
.cart-table th, .cart-table td {
    padding: 14px;
    text-align: center;
}
.cart-table th {
    background: #2563eb;
    color: white;
    font-weight: 600;
}
.cart-table tr:nth-child(even) {
    background: #f3f4f6;
}
.cart-table tr:hover {
    background: #e0f2fe;
}

/* Total row */
.total-row th {
    background: #fbbf24;
    color: #111;
    font-size: 16px;
}

/* Tombol modern */
.btn {
    display: inline-block;
    padding: 8px 16px;
    border-radius: 12px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
    cursor: pointer;
    text-align: center;
    border: none;
}

.btn.checkout {
    background: #2563eb;
    color: white;
}
.btn.checkout:hover {
    background: #1e40af;
}

.btn.lanjut {
    background: #fbbf24;
    color: #111;
}
.btn.lanjut:hover {
    background: #f59e0b;
}

.btn.hapus {
    background: #ef4444;
    color: white;
    padding: 6px 12px;
    border-radius: 8px;
}
.btn.hapus:hover {
    background: #b91c1c;
}

/* Tombol qty */
.qty-btn {
    display: inline-block;
    padding: 6px 12px;
    background: #2563eb;
    color: white;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    margin: 0 5px;
}
.qty-btn:hover {
    background: #1e40af;
}

/* Kosong */
.cart-empty {
    background: white;
    padding: 40px;
    border-radius: 16px;
    text-align: center;
    box-shadow: 0 15px 30px rgba(0,0,0,0.12);
}

/* Responsif */
@media (max-width:768px){
    .cart-table, .cart-table th, .cart-table td {
        font-size: 14px;
    }
    .cart-table th, .cart-table td {
        padding: 10px;
    }
    .btn {
        padding: 6px 12px;
        font-size: 14px;
    }
}
</style>
</head>
<body>

<nav class="navbar-modern">
    <div class="nav-left"><span class="logo">Satrio Jaya Store</span></div>
    <div class="nav-center">
        <a href="index.php">Home</a>
        <a href="index.php#produk">Produk</a>
        <a href="about.php">About</a>
        <a href="checkout.php">Checkout</a>
    </div>
    <div class="nav-right">
        <a href="login.php" class="icon">👤</a>
        <a href="cart.php" class="icon cart-icon">🛒
            <span class="badge"><?= array_sum(array_column($_SESSION['cart'], 'qty') ?: [0]) ?></span>
        </a>
        <a href="checkout.php" class="btn-order">Order Online</a>
    </div>
</nav>

<div class="cart-container">
<?php if(!empty($_SESSION['cart'])): ?>
<table class="cart-table">
    <tr>
        <th>No</th>
        <th>Produk</th>
        <th>Qty</th>
        <th>Harga</th>
        <th>Subtotal</th>
        <th>Aksi</th>
    </tr>
    <?php 
    $total = 0;
    foreach($_SESSION['cart'] as $i => $c):
        $subtotal = $c['price'] * $c['qty'];
        $total += $subtotal;
    ?>
    <tr>
        <td><?= $i+1 ?></td>
        <td><?= htmlspecialchars($c['name']) ?></td>
        <td>
            <a href="?minus=<?= $i ?>" class="qty-btn">−</a>
            <?= $c['qty'] ?>
            <a href="?plus=<?= $i ?>" class="qty-btn">+</a>
        </td>
        <td>Rp<?= number_format($c['price'],0,',','.') ?></td>
        <td>Rp<?= number_format($subtotal,0,',','.') ?></td>
        <td>
            <a href="?remove=<?= $i ?>" class="btn hapus">Hapus</a>
        </td>
    </tr>
    <?php endforeach; ?>
    <tr class="total-row">
        <th colspan="4">Total Bayar</th>
        <th colspan="2">Rp<?= number_format($total,0,',','.') ?></th>
    </tr>
</table>

<div style="margin-top:20px; display:flex; justify-content:space-between; flex-wrap:wrap;">
    <a href="index.php" class="btn lanjut">⬅ Lanjut Belanja</a>
    <a href="checkout.php" class="btn checkout">Checkout</a>
</div>

<?php else: ?>
<div class="cart-empty">
    <h3>Keranjang masih kosong 😢</h3>
    <a href="index.php" class="btn checkout">Mulai Belanja</a>
</div>
<?php endif; ?>
</div>

<footer class="footer">
    <p>© <?= date("Y") ?> Universitas Dia Nuswantoro • Author: Galih Satrio Gandhi</p>
</footer>

</body>
</html>
