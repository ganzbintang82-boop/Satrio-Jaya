<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login / Pendaftaran</title>
<link rel="stylesheet" href="style.css">
<style>
body { font-family: Arial, sans-serif; background: #f3f4f6; margin:0; padding:0; }
h1 { text-align:center; margin-top:40px; color:#2563eb; }
.form-box {
    max-width: 400px;
    margin: 40px auto;
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    display: flex;
    flex-direction: column;
    gap: 15px;
}
.form-box label { font-weight: bold; }
.form-box input, .form-box button {
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 14px;
}
.form-box button {
    background:#2563eb; color:white; border:none; font-weight:bold; cursor:pointer;
}
.form-box button:hover { background:#1e40af; }
</style>
</head>
<body>

<h1>Daftar / Login Pembeli</h1>
<form action="process_login.php" method="POST" class="form-box">
    <label>Nama</label>
    <input type="text" name="nama" required>

    <label>Alamat</label>
    <input type="text" name="alamat" required>

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Tanggal Pemesanan</label>
    <input type="date" name="tanggal" required>

    <button type="submit">Daftar & Lanjut Belanja</button>
</form>

<footer class="footer" style="text-align:center; margin-top:50px;">
    <p>© <?= date("Y") ?> Universitas Dia Nuswantoro • Author: Galih Satrio Gandhi</p>
</footer>

</body>
</html>
