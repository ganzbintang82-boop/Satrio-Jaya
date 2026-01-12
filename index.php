<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Satrio Jaya Store</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar-modern">
    <div class="nav-left">
        <span class="logo">Satrio Jaya</span>
    </div>

    <div class="nav-center">
        <a href="index.php">Home</a>
        <a href="#laptop">Produk</a>
        <a href="about.php">About</a>
        <a href="checkout.php">Checkout</a>
    </div>

    <div class="nav-right">
    <?php if(isset($_SESSION['user'])): ?>
        <span style="color:white;">Halo, <?= htmlspecialchars($_SESSION['user']['nama']) ?></span>
        <a href="logout.php" class="btn-logout" style="margin-left:10px; background:#ef4444; color:white; padding:5px 10px; border-radius:8px; text-decoration:none;">Logout</a>
    <?php else: ?>
        <a href="login.php" class="icon">👤</a>
    <?php endif; ?>
    <a href="cart.php" class="icon cart-icon">
        🛒
        <span class="badge">
            <?= isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'],'qty')) : 0 ?>
        </span>
    </a>
    <a href="checkout.php" class="btn-order">Order Online</a>
</div>

</nav>

<!-- PRODUK GRID -->
<div class="product-grid">
    <!-- PRODUK 1 -->
    <div class="product-card"
         onclick="showDetail('Laptop','Intel Core i5 • RAM 8GB • SSD 512GB',5000000,'images/laptop.jpg')">
        <div class="product-img">
            <img src="images/laptop.jpg" alt="Laptop">
        </div>
        <div class="product-info">
            <h3>Laptop</h3>
            <p class="price">Rp5.000.000</p>
            <span class="badge">Best Seller</span>
        </div>
    </div>

    <!-- PRODUK 2 -->
    <div class="product-card"
         onclick="showDetail('HP','Android • RAM 6GB • Kamera 48MP',3000000,'images/hp.jpg')">
        <div class="product-img">
            <img src="images/hp.jpg" alt="HP">
        </div>
        <div class="product-info">
            <h3>HP</h3>
            <p class="price">Rp3.000.000</p>
            <span class="badge new">New</span>
        </div>
    </div>

    <!-- PRODUK 3 -->
    <div class="product-card"
         onclick="showDetail('Headset','Wireless • Noise Cancelling',500000,'images/headset.jpg')">
        <div class="product-img">
            <img src="images/headset.jpg" alt="Headset">
        </div>
        <div class="product-info">
            <h3>Headset</h3>
            <p class="price">Rp500.000</p>
        </div>
    </div>

    <!-- PRODUK 4: Charger -->
    <div class="product-card"
         onclick="showDetail('Charger','Charger cepat 18W',150000,'images/charger.jpg')">
        <div class="product-img">
            <img src="images/charger.jpg" alt="Charger">
        </div>
        <div class="product-info">
            <h3>Charger</h3>
            <p class="price">Rp150.000</p>
        </div>
    </div>

    <!-- PRODUK 5: TWS -->
    <div class="product-card"
         onclick="showDetail('TWS','True Wireless Stereo Earbuds',300000,'images/tws.jpg')">
        <div class="product-img">
            <img src="images/tws.jpg" alt="TWS">
        </div>
        <div class="product-info">
            <h3>TWS</h3>
            <p class="price">Rp300.000</p>
        </div>
    </div>

    <!-- PRODUK 6: Powerbank -->
    <div class="product-card"
         onclick="showDetail('Powerbank','Powerbank 10000mAh',250000,'images/powerbank.jpg')">
        <div class="product-img">
            <img src="images/powerbank.jpg" alt="Powerbank">
        </div>
        <div class="product-info">
            <h3>Powerbank</h3>
            <p class="price">Rp250.000</p>
        </div>
    </div>

    <!-- PRODUK 7: Kabel -->
    <div class="product-card"
         onclick="showDetail('Kabel','Kabel USB-C / Lightning',50000,'images/kabel.jpg')">
        <div class="product-img">
            <img src="images/kabel.jpg" alt="Kabel">
        </div>
        <div class="product-info">
            <h3>Kabel</h3>
            <p class="price">Rp50.000</p>
        </div>
    </div>

    <!-- PRODUK 8: Casing HP -->
    <div class="product-card"
         onclick="showDetail('Casing HP','Casing pelindung HP',100000,'images/casing.jpg')">
        <div class="product-img">
            <img src="images/casing.jpg" alt="Casing HP">
        </div>
        <div class="product-info">
            <h3>Casing HP</h3>
            <p class="price">Rp100.000</p>
        </div>
    </div>

    <!-- PRODUK 9: iPad -->
    <div class="product-card"
         onclick="showDetail('iPad','Apple iPad 10.2 inch',4500000,'images/ipad.jpg')">
        <div class="product-img">
            <img src="images/ipad.jpg" alt="iPad">
        </div>
        <div class="product-info">
            <h3>iPad</h3>
            <p class="price">Rp4.500.000</p>
        </div>
    </div>

    <!-- PRODUK 10: Cooler HP -->
    <div class="product-card"
         onclick="showDetail('Cooler HP','Pendingin untuk HP / Smartphone',120000,'images/cooler.jpg')">
        <div class="product-img">
            <img src="images/cooler.jpg" alt="Cooler HP">
        </div>
        <div class="product-info">
            <h3>Cooler HP</h3>
            <p class="price">Rp120.000</p>
        </div>
    </div>
</div>

<!-- USER-->
<div class="nav-right">
    <?php if(isset($_SESSION['user'])): ?>
        <span style="color:white;">Halo, <?= htmlspecialchars($_SESSION['user']['nama']) ?></span>
    <?php else: ?>
        <a href="login.php" class="icon">👤</a>
    <?php endif; ?>
    <a href="cart.php" class="icon cart-icon">
        🛒
        <span class="badge">
            <?= isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'],'qty')) : 0 ?>
        </span>
    </a>
    <a href="checkout.php" class="btn-order">Order Online</a>
</div>

<!-- MODAL DETAIL -->
<div id="modal" class="modal">
    <div class="modal-content">
        <span onclick="closeDetail()" class="close">✖</span>
        <img id="modal-img" alt="Produk">
        <h2 id="modal-name"></h2>
        <p id="modal-spec"></p>
        <p id="modal-price"></p>

        <div class="qty-box">
            <button onclick="changeQty(-1)">−</button>
            <input type="text" id="qty" value="1" readonly>
            <button onclick="changeQty(1)">+</button>
        </div>

        <form action="cart.php" method="POST">
            <input type="hidden" name="name" id="cart-name">
            <input type="hidden" name="price" id="cart-price">
            <input type="hidden" name="qty" id="cart-qty">
            <button class="btn-cart" type="submit">🛒 Tambah ke Keranjang</button>
        </form>
    </div>
</div>

<!-- FOOTER -->
<footer class="footer">
    <p>© <?= date("Y") ?> Universitas ContoDian Nuswantoro • Author: Galih Satrio Gandhi</p>
</footer>

</body>
</html>
