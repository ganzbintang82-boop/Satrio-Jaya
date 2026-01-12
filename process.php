<?php
$nama = $_POST['nama'];
$produkData = $_POST['produk'];
$jumlah = $_POST['jumlah'];

list($namaProduk, $harga) = explode("|", $produkData);
$total = $harga * $jumlah;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Pesanan</title>

    <!-- Font Google -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            height: 100vh;
            margin: 0;

            display: flex;
            justify-content: center;
            align-items: center;
        }

        .box {
            background: white;
            padding: 30px;
            width: 350px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        h2 {
            font-family: 'Poppins', sans-serif;
            text-align: center;
            margin-bottom: 20px;
        }

        .detail {
            margin-bottom: 10px;
        }

        .detail span {
            float: right;
            font-weight: bold;
        }

        hr {
            margin: 15px 0;
        }

        .total {
            font-size: 18px;
            font-weight: bold;
        }

        a {
            display: block;
            margin-top: 20px;
            text-align: center;
            text-decoration: none;
            background: #4facfe;
            color: white;
            padding: 10px;
            border-radius: 5px;
        }

        a:hover {
            background: #00c6fb;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Struk Pesanan</h2>

    <div class="detail">Nama Pembeli <span><?php echo $nama; ?></span></div>
    <div class="detail">Produk <span><?php echo $namaProduk; ?></span></div>
    <div class="detail">Jumlah <span><?php echo $jumlah; ?></span></div>

    <hr>

    <div class="detail total">Total Bayar
        <span>Rp<?php echo number_format($total); ?></span>
    </div>

    <a href="index.php">Kembali ke Toko</a>
</div>

</body>
</html>
