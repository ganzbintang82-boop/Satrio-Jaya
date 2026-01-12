<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>About - Satrio Jaya Store</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* ===================== */
        /* ABOUT PAGE MODERN STYLE */
        /* ===================== */
        body {
            background: linear-gradient(120deg, #fef9c3, #dbeafe);
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .about-box {
            max-width: 800px;
            margin: 60px auto;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.12);
            text-align: center;
            line-height: 1.8;
        }

        .about-box h2 {
            font-size: 32px;
            color: #1e3a8a;
            margin-bottom: 20px;
        }

        .about-box h3 {
            font-size: 24px;
            color: #2563eb;
            margin-top: 30px;
        }

        .about-box p {
            font-size: 16px;
            color: #374151;
            margin-bottom: 16px;
        }

        .about-box ul {
            list-style-type: disc;
            text-align: left;
            padding-left: 40px;
            margin: 10px 0 20px 0;
            color: #374151;
        }

        .about-box ul li {
            margin-bottom: 8px;
        }

        hr {
            border: none;
            height: 1px;
            background: #d1d5db;
            margin: 30px 0;
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 20px;
            background: #111;
            color: white;
            margin-top: auto;
        }
    </style>
</head>
<body>

<nav class="navbar-modern">
    <div class="nav-left">
        <span class="logo">Satrio Jaya</span>
    </div>

    <div class="nav-center">
        <a href="index.php">Home</a>
        <a href="index.php#produk">Produk</a>
        <a href="about.php">About</a>
        <a href="checkout.php">Checkout</a>
    </div>

    <div class="nav-right">
        <a href="login.php" class="icon">👤</a>
        <a href="cart.php" class="icon">🛒</a>
        <a href="checkout.php" class="btn-order">Order Online</a>
    </div>
</nav>

<div class="about-box">
    <h2>Tentang Satrio Jaya Store</h2>
    <p><strong>Satrio Jaya Store</strong> merupakan website e-commerce sederhana yang menyediakan berbagai produk elektronik mulai dari laptop, smartphone, hingga aksesoris seperti headset dan gadget lainnya.</p>
    <p>Website ini dibuat sebagai proyek UAS mata kuliah <em>Pemrograman Web Dasar</em> dengan mengintegrasikan HTML, CSS, JS, dan PHP. Kami berfokus pada pengalaman pengguna yang mudah dan cepat dalam berbelanja.</p>
    <p>Kami percaya bahwa teknologi harus dapat diakses semua orang, sehingga kami menyediakan informasi produk secara jelas dan harga yang kompetitif.</p>

    <hr>

    <h3>Visi & Misi</h3>
    <ul>
        <li>Menyediakan produk berkualitas dan terpercaya</li>
        <li>Memberikan kemudahan berbelanja online dengan interface yang ramah pengguna</li>
        <li>Mengutamakan kepuasan pelanggan dengan layanan cepat dan responsif</li>
        <li>Mendorong pemahaman pelanggan tentang spesifikasi dan manfaat produk</li>
        <li>Membuka akses informasi tentang produk terbaru dan inovatif</li>
    </ul>

    <hr>

    <h3>Sejarah Singkat</h3>
    <p>Satrio Jaya Store didirikan sebagai proyek pengembangan web pada tahun 2026 oleh Galih Satrio Gandhi. Tujuannya adalah memberikan contoh implementasi e-commerce yang sederhana namun fungsional untuk pembelajaran mahasiswa.</p>
    <p>Seiring waktu, website ini terus dikembangkan agar bisa memberikan pengalaman belanja yang nyaman, aman, dan menyenangkan bagi semua pengguna.</p>

    <hr>

    <h3>Kontak Kami</h3>
    <p><strong>Alamat:</strong> Jl. Contoh No.123, Kota Contoh, Indonesia</p>
    <p><strong>Email:</strong> satriojayastore@gmail.com</p>
    <p><strong>Telepon:</strong> 0812-3456-7890</p>
</div>

<footer class="footer">
    <p>© <?= date("Y") ?> Universitas Dia Nuswantoro • Author: Galih Satrio Gandhi</p>
</footer>

</body>
</html>

