<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit;
}

// Ambil data form
$nama    = htmlspecialchars($_POST['nama']);
$email   = htmlspecialchars($_POST['email']);
$alamat  = htmlspecialchars($_POST['alamat']);
$tanggal = $_POST['tanggal'];
$total   = (int)$_POST['total'];

// Simpan ke session
$_SESSION['pesanan'] = [
    'nama' => $nama,
    'email' => $email,
    'alamat' => $alamat,
    'tanggal' => $tanggal,
    'total' => $total,
    'items' => $_SESSION['cart']
];

// Kosongkan cart
unset($_SESSION['cart']);

// Redirect ke struk sukses
header("Location: sukses.php");
exit;
