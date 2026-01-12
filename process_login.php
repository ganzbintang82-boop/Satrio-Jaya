<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

$_SESSION['user'] = [
    'nama'   => htmlspecialchars($_POST['nama']),
    'alamat' => htmlspecialchars($_POST['alamat']),
    'email'  => htmlspecialchars($_POST['email']),
    'tanggal'=> $_POST['tanggal']
];

header("Location: index.php");
exit;
